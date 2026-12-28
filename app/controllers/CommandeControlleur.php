<?php

namespace app\controllers;

use app\models\ActionSensibleModel;
use app\models\CommandeModel;
use app\models\PlatModel;
use app\models\TableModel;
use Flight;
use Valitron\Validator;

class CommandeControlleur {

    public function create(): void {
        $platModel = new PlatModel();
        $commandeModel = new CommandeModel();
        $tables = (new TableModel())->getAllTable();
        $plats = $platModel->getAllPlats();
        $categories = $platModel->getCategoriesWithPlats();
        $selectedTable = '';
        $quantites = [];
        $errorMessage = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $donnees = [
                'table' => $_POST['table'] ?? '',
                'quantites' => $_POST['quantites'] ?? [],
            ];
            $validator = new Validator($donnees, [], 'fr');
            $validator->labels([
                'table' => 'La table',
                'quantites' => 'Les quantités',
            ]);
            $validator->rule('required', ['table']);
            $validator->rule('integer', ['table']);

            if (!$validator->validate()) {
                $errorMessage = 'Valeur invalide pour la table.';
                Flight::redirect('/commande?error=' . urlencode($errorMessage));
                return;
            }

            $selectedTable = is_scalar($_POST['table'] ?? null) ? (string) $_POST['table'] : '';
            $tableId = filter_var($selectedTable, FILTER_VALIDATE_INT);
            $tableIds = array_column($tables, 'id');
            $quantitiesInput = $_POST['quantites'] ?? [];
            $lignes = [];

            if (is_array($quantitiesInput)) {
                foreach ($quantitiesInput as $idPlat => $quantityInput) {
                    $platId = filter_var((string) $idPlat, FILTER_VALIDATE_INT);
                    $quantity = is_scalar($quantityInput)
                        ? filter_var((string) $quantityInput, FILTER_VALIDATE_INT)
                        : false;

                    if ($platId === false || $quantity === false || $quantity < 0) {
                        $errorMessage = 'Les quantités saisies doivent être des nombres entiers positifs.';
                        break;
                    }

                    $quantites[(int) $platId] = (int) $quantity;

                    if ($quantity > 0) {
                        $lignes[] = ['id_plat' => (int) $platId, 'quantite' => (int) $quantity];
                    }
                }
            } else {
                $errorMessage = 'La sélection des plats est invalide.';
            }

            if ($errorMessage === null && ($tableId === false || !in_array((int) $tableId, $tableIds, true))) {
                $errorMessage = 'Veuillez choisir une table valide.';
            }

            $platIds = array_map('intval', array_column($plats, 'id'));
            if ($errorMessage === null && $lignes === []) {
                $errorMessage = 'Veuillez ajouter au moins un plat à la commande.';
            }

            foreach ($lignes as $ligne) {
                if (!in_array($ligne['id_plat'], $platIds, true)) {
                    $errorMessage = 'Un des plats sélectionnés est introuvable.';
                    break;
                }
            }

            if ($errorMessage === null) {
                $commandeModel->createCommande(
                    (int) $tableId,
                    $lignes,
                    (int) $_SESSION['user']['id']
                );
                Flight::redirect('/commande?success=1');
                return;
            }
        }

        Flight::render('commandeCreation', [
            'tables' => $tables,
            'plats' => $plats,
            'categories' => $categories,
            'selectedTable' => $selectedTable,
            'quantites' => $quantites,
            'errorMessage' => $errorMessage,
            'success' => ($_GET['success'] ?? '') === '1',
        ]);
    }

    public function modifierCommande(int $idCommande): void {
        $platModel = new PlatModel();
        $commandeModel = new CommandeModel();
        $tables = (new TableModel())->getAllTable();
        $plats = $platModel->getAllPlats();
        $categories = $platModel->getCategoriesWithPlats();
        $details = $commandeModel->getCommandeById($idCommande);

        if ($details === null) {
            Flight::redirect('/home?modification=indisponible');
            return;
        }

        $selectedTable = (string) $details['commande']['id_table'];
        $quantites = [];
        foreach ($details['lignes'] as $ligne) {
            $quantites[(int) $ligne['id_plat']] = (int) $ligne['quantite'];
        }
        $errorMessage = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tableInput = $_POST['table'] ?? null;
            $selectedTable = is_scalar($tableInput) ? (string) $tableInput : '';
            $tableId = filter_var($selectedTable, FILTER_VALIDATE_INT);
            $tableIds = array_map('intval', array_column($tables, 'id'));
            $quantitiesInput = $_POST['quantites'] ?? [];
            $lignes = [];

            if (is_array($quantitiesInput)) {
                foreach ($quantitiesInput as $idPlat => $quantityInput) {
                    $platId = filter_var((string) $idPlat, FILTER_VALIDATE_INT);
                    $quantity = is_scalar($quantityInput)
                        ? filter_var((string) $quantityInput, FILTER_VALIDATE_INT)
                        : false;

                    if ($platId === false || $platId < 1 || $quantity === false || $quantity < 0) {
                        $errorMessage = 'Les quantités saisies doivent être des nombres entiers positifs.';
                        break;
                    }

                    $quantites[(int) $platId] = (int) $quantity;

                    if ($quantity > 0) {
                        $lignes[] = ['id_plat' => (int) $platId, 'quantite' => (int) $quantity];
                    }
                }
            } else {
                $errorMessage = 'La sélection des plats est invalide.';
            }

            if ($errorMessage === null && ($tableId === false || !in_array((int) $tableId, $tableIds, true))) {
                $errorMessage = 'Veuillez choisir une table valide.';
            }

            $platIds = array_map('intval', array_column($plats, 'id'));
            if ($errorMessage === null && $lignes === []) {
                $errorMessage = 'Veuillez ajouter au moins un plat à la commande.';
            }

            foreach ($lignes as $ligne) {
                if (!in_array($ligne['id_plat'], $platIds, true)) {
                    $errorMessage = 'Un des plats sélectionnés est introuvable.';
                    break;
                }
            }

            if ($errorMessage === null) {
                $updated = $commandeModel->updateCommande($idCommande, (int) $tableId, $lignes);
                Flight::redirect($updated ? '/home?modification=success' : '/home?modification=indisponible');
                return;
            }
        }

        Flight::render('commandeModification', [
            'idCommande' => $idCommande,
            'tables' => $tables,
            'plats' => $plats,
            'categories' => $categories,
            'selectedTable' => $selectedTable,
            'quantites' => $quantites,
            'errorMessage' => $errorMessage,
        ]);
    }

    public function getCommandeDetails(int $idCommande) {
        $commandeModel = new CommandeModel();
        $details = $commandeModel->getCommandeById($idCommande);
        Flight::render('commandeDetails', ['details' => $details]);
    }

    public function supprimerCommande(int $idCommande): void {
        $commandeModel = new CommandeModel();
        if ($commandeModel->deleteCommande($idCommande)) {
            (new ActionSensibleModel())->ajouterActionSenssible(
                (int) $_SESSION['user']['id'],
                'SUPPRESSION'
            );
        }
        Flight::redirect('/home');
    }

    public function payeCommande(): void {
        $idInput = $_POST['id'] ?? null;
        $idCommande = is_scalar($idInput)
            ? filter_var((string) $idInput, FILTER_VALIDATE_INT)
            : false;

        if ($idCommande === false || $idCommande < 1) {
            Flight::redirect('/home?paiement=indisponible');
            return;
        }

        $commandeModel = new CommandeModel();
        try {
            $paiementEffectue = $commandeModel->payerCommande(
                (int) $idCommande,
                (int) $_SESSION['user']['id']
            );
        } catch (\DomainException $exception) {
            Flight::redirect('/home?paiement=recette_manquante');
            return;
        }

        Flight::redirect($paiementEffectue ? '/home?paiement=success' : '/home?paiement=indisponible');
    }
}
