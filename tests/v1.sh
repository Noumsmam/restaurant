#!/usr/bin/env bash
# Capture a baseline once with --record; run without arguments to compare against it.
set -euo pipefail

BASE_URL="${BASE_URL:-http://localhost:8000/api/v1}"
SCRIPT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
BASELINE_DIR="${SCRIPT_DIR}/v1-baseline"
TEMP_DIR="$(mktemp -d)"
trap 'rm -rf "$TEMP_DIR"' EXIT

capture() {
    local name="$1"
    shift

    local status
    status="$(curl --silent --show-error \
        --connect-timeout 5 \
        --max-time 30 \
        --output "${TEMP_DIR}/${name}.json" \
        --write-out '%{http_code}' \
        "$@")"
    printf '%s\n' "$status" > "${TEMP_DIR}/${name}.status"
}

capture list "$BASE_URL/commandes"
capture details "$BASE_URL/commandes/1"
capture missing_details "$BASE_URL/commandes/99999"
capture unknown_route "$BASE_URL/route-inconnue"
capture invalid_json \
    --request POST \
    --header 'Content-Type: application/json' \
    --data '{' \
    "$BASE_URL/commandes"
capture invalid_create \
    --request POST \
    --header 'Content-Type: application/json' \
    --data '{"idTable":0,"lignes":[],"idUser":1}' \
    "$BASE_URL/commandes"
capture invalid_update \
    --request PUT \
    --header 'Content-Type: application/json' \
    --data '{"idTable":0,"lignes":[]}' \
    "$BASE_URL/commandes/1"
capture missing_delete \
    --request DELETE \
    "$BASE_URL/commandes/99999"

if [[ "${1:-}" == "--record" ]]; then
    mkdir -p "$BASELINE_DIR"
    for name in list details missing_details unknown_route invalid_json invalid_create invalid_update missing_delete; do
        cp "${TEMP_DIR}/${name}.json" "${BASELINE_DIR}/${name}.json"
        cp "${TEMP_DIR}/${name}.status" "${BASELINE_DIR}/${name}.status"
    done
    printf 'Réponses de référence enregistrées dans %s\n' "$BASELINE_DIR"
    exit 0
fi

if [[ ! -d "$BASELINE_DIR" ]]; then
    printf 'Référence absente. Lancez d’abord : %s --record\n' "$0" >&2
    exit 2
fi

failed=0
for name in list details missing_details unknown_route invalid_json invalid_create invalid_update missing_delete; do
    for extension in status json; do
        baseline_file="${BASELINE_DIR}/${name}.${extension}"
        current_file="${TEMP_DIR}/${name}.${extension}"
        if [[ ! -f "$baseline_file" ]]; then
            printf 'Fichier de référence absent : %s\n' "$baseline_file" >&2
            failed=1
        elif ! diff -u "$baseline_file" "$current_file"; then
            failed=1
        fi
    done
done

if (( failed != 0 )); then
    printf 'Échec : une ou plusieurs réponses v1 diffèrent de la référence.\n' >&2
    exit 1
fi

printf 'Succès : les statuts et corps des réponses v1 sont inchangés.\n'
