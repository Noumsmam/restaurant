<?php
    namespace app\models;
    use Flight;

    class CommandeModel{
        private $db;

         public function __construct(){
            $this->db = Flight::db();
        }

        public function getAllCommande(){
            $query = "SELECT commande.id,id_table,status_commande.libelle,date_commande
                      FROM commande
                      JOIN status_commande ON commande.id_status = status_commande.id
                      WHERE commande.delete_at IS NULL
                      ORDER BY commande.date_commande DESC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        public function getCurrentLocalDate(): string {
            return (string) $this->db->query("SELECT date('now', 'localtime')")->fetchColumn();
        }

        public function getCommandesForDateRange(
            string $dateDebut,
            string $dateFinExclusive,
            int $limit,
            int $offset
        ): array {
            $query = "SELECT commande.id, commande.id_table, status_commande.libelle, commande.date_commande
                      FROM commande
                      JOIN status_commande ON commande.id_status = status_commande.id
                      WHERE commande.date_commande >= :date_debut
                        AND commande.date_commande < :date_fin
                        AND commande.delete_at IS NULL
                      ORDER BY commande.date_commande DESC
                      LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($query);
            $stmt->bindValue(':date_debut', $dateDebut, \PDO::PARAM_STR);
            $stmt->bindValue(':date_fin', $dateFinExclusive, \PDO::PARAM_STR);
            $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        public function countCommandesForDateRange(string $dateDebut, string $dateFinExclusive): int {
            $query = "SELECT COUNT(*)
                      FROM commande
                      WHERE delete_at IS NULL
                        AND date_commande >= :date_debut
                        AND date_commande < :date_fin";
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                'date_debut' => $dateDebut,
                'date_fin' => $dateFinExclusive,
            ]);

            return (int) $stmt->fetchColumn();
        }

        public function getSummaryForDateRange(string $dateDebut, string $dateFinExclusive): array {
            $query = "SELECT COUNT(DISTINCT commande.id) AS nombre_commandes,
                             COALESCE(SUM(ligne_commande.quantite * ligne_commande.prix_unitaire), 0) AS chiffre_affaires
                      FROM commande
                      LEFT JOIN ligne_commande ON ligne_commande.id_commande = commande.id
                      WHERE commande.delete_at IS NULL
                        AND commande.date_commande >= :date_debut
                        AND commande.date_commande < :date_fin";
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                'date_debut' => $dateDebut,
                'date_fin' => $dateFinExclusive,
            ]);
            $summary = $stmt->fetch(\PDO::FETCH_ASSOC);

            return [
                'nombreCommandes' => (int) $summary['nombre_commandes'],
                'chiffreAffaires' => (float) $summary['chiffre_affaires'],
            ];
        }

        public function getCommandeEnAttente() {
            $query = "SELECT commande.id,id_table,status_commande.libelle,date_commande
                      FROM commande
                      JOIN status_commande ON commande.id_status = status_commande.id
                      WHERE status_commande.id = 1 AND commande.delete_at IS NULL
                      ORDER BY commande.date_commande DESC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        public function getTodaySummary(): array {
            $query = "SELECT COUNT(DISTINCT commande.id) AS nombre_commandes,
                             COALESCE(SUM(ligne_commande.quantite * ligne_commande.prix_unitaire), 0) AS chiffre_affaires
                      FROM commande
                      LEFT JOIN ligne_commande ON ligne_commande.id_commande = commande.id
                      WHERE commande.delete_at IS NULL
                        AND date(commande.date_commande) = date('now', 'localtime')";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $summary = $stmt->fetch(\PDO::FETCH_ASSOC);

            return [
                'nombreCommandes' => (int) $summary['nombre_commandes'],
                'chiffreAffaires' => (float) $summary['chiffre_affaires'],
            ];
        }

        public function getPaidRevenueForDate(string $date): float {
            $query = "SELECT COALESCE(SUM(ligne_commande.quantite * ligne_commande.prix_unitaire), 0)
                      FROM commande
                      JOIN ligne_commande ON ligne_commande.id_commande = commande.id
                      WHERE commande.delete_at IS NULL
                        AND EXISTS (
                            SELECT 1
                            FROM histo_changement_commande
                            JOIN status_commande
                              ON status_commande.id = histo_changement_commande.id_status
                            WHERE histo_changement_commande.id_commande = commande.id
                              AND status_commande.libelle = 'Payée'
                              AND date(histo_changement_commande.date_changement) = :date
                        )";
            $stmt = $this->db->prepare($query);
            $stmt->bindValue(':date', $date, \PDO::PARAM_STR);
            $stmt->execute();

            return (float) $stmt->fetchColumn();
        }

        public function createCommande(int $idTable, array $lignes, int $idUser): int {
            if ($lignes === []) {
                throw new \InvalidArgumentException('Une commande doit contenir au moins un plat.');
            }

            foreach ($lignes as $ligne) {
                if (
                    !isset($ligne['id_plat'], $ligne['quantite'])
                    || !is_int($ligne['id_plat'])
                    || !is_int($ligne['quantite'])
                    || $ligne['id_plat'] < 1
                    || $ligne['quantite'] < 1
                ) {
                    throw new \InvalidArgumentException('Les plats et quantités de la commande sont invalides.');
                }
            }

            $this->db->beginTransaction();

            try {
                $statusQuery = "INSERT INTO status_commande (libelle)
                                SELECT 'En attente'
                                WHERE NOT EXISTS (
                                    SELECT 1 FROM status_commande WHERE libelle = 'En attente'
                                )";
                $this->db->exec($statusQuery);

                $statusStmt = $this->db->prepare(
                    "SELECT id FROM status_commande WHERE libelle = 'En attente' LIMIT 1"
                );
                $statusStmt->execute();
                $idStatus = $statusStmt->fetchColumn();
                if ($idStatus === false) {
                    throw new \RuntimeException('Le statut initial de la commande est introuvable.');
                }

                $commandeStmt = $this->db->prepare(
                    "INSERT INTO commande (id_table, id_status, date_commande)
                     VALUES (:table, :status, datetime('now', 'localtime'))"
                );
                $commandeStmt->bindValue(':table', $idTable, \PDO::PARAM_INT);
                $commandeStmt->bindValue(':status', (int) $idStatus, \PDO::PARAM_INT);
                $commandeStmt->execute();
                $idCommande = (int) $this->db->lastInsertId();

                $platStmt = $this->db->prepare(
                    "SELECT prix FROM plats WHERE id = :id AND delete_at IS NULL"
                );
                $ligneStmt = $this->db->prepare(
                    "INSERT INTO ligne_commande (id_commande, id_plat, quantite, prix_unitaire)
                     VALUES (:commande, :plat, :quantite, :prix)"
                );

                foreach ($lignes as $ligne) {
                    $platStmt->bindValue(':id', $ligne['id_plat'], \PDO::PARAM_INT);
                    $platStmt->execute();
                    $prix = $platStmt->fetchColumn();

                    if ($prix === false) {
                        throw new \InvalidArgumentException('Un des plats sélectionnés est introuvable.');
                    }

                    $ligneStmt->bindValue(':commande', $idCommande, \PDO::PARAM_INT);
                    $ligneStmt->bindValue(':plat', $ligne['id_plat'], \PDO::PARAM_INT);
                    $ligneStmt->bindValue(':quantite', $ligne['quantite'], \PDO::PARAM_INT);
                    $ligneStmt->bindValue(':prix', $prix);
                    $ligneStmt->execute();
                }

                if (!$this->ajouterHistoriqueChangementCommande($idCommande, $idUser, (int) $idStatus)) {
                    throw new \RuntimeException('Impossible d’enregistrer l’historique de la commande.');
                }
                $this->db->commit();
                return $idCommande;
            } catch (\Throwable $exception) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }

                throw $exception;
            }
        }

        public function updateCommande(int $idCommande, int $idTable, array $lignes): bool {
            if ($idCommande < 1 || $idTable < 1 || $lignes === []) {
                throw new \InvalidArgumentException('La commande, la table et les plats sont obligatoires.');
            }

            foreach ($lignes as $ligne) {
                if (
                    !isset($ligne['id_plat'], $ligne['quantite'])
                    || !is_int($ligne['id_plat'])
                    || !is_int($ligne['quantite'])
                    || $ligne['id_plat'] < 1
                    || $ligne['quantite'] < 1
                ) {
                    throw new \InvalidArgumentException('Les plats et quantités de la commande sont invalides.');
                }
            }

            $this->db->beginTransaction();

            try {
                $commandeStmt = $this->db->prepare(
                    "SELECT id FROM commande WHERE id = :id AND delete_at IS NULL"
                );
                $commandeStmt->bindValue(':id', $idCommande, \PDO::PARAM_INT);
                $commandeStmt->execute();

                if ($commandeStmt->fetchColumn() === false) {
                    $this->db->rollBack();
                    return false;
                }

                $updateStmt = $this->db->prepare(
                    "UPDATE commande
                     SET id_table = :table
                     WHERE id = :id AND delete_at IS NULL"
                );
                $updateStmt->bindValue(':table', $idTable, \PDO::PARAM_INT);
                $updateStmt->bindValue(':id', $idCommande, \PDO::PARAM_INT);
                $updateStmt->execute();

                $deletedPlatLinesStmt = $this->db->prepare(
                    "SELECT ligne_commande.id_plat, ligne_commande.quantite, ligne_commande.prix_unitaire
                     FROM ligne_commande
                     JOIN plats ON plats.id = ligne_commande.id_plat
                     WHERE ligne_commande.id_commande = :id
                       AND plats.delete_at IS NOT NULL"
                );
                $deletedPlatLinesStmt->bindValue(':id', $idCommande, \PDO::PARAM_INT);
                $deletedPlatLinesStmt->execute();
                $deletedPlatLines = $deletedPlatLinesStmt->fetchAll(\PDO::FETCH_ASSOC);

                $deleteLignesStmt = $this->db->prepare(
                    "DELETE FROM ligne_commande WHERE id_commande = :id"
                );
                $deleteLignesStmt->bindValue(':id', $idCommande, \PDO::PARAM_INT);
                $deleteLignesStmt->execute();

                $platStmt = $this->db->prepare(
                    "SELECT prix FROM plats WHERE id = :id AND delete_at IS NULL"
                );
                $ligneStmt = $this->db->prepare(
                    "INSERT INTO ligne_commande (id_commande, id_plat, quantite, prix_unitaire)
                     VALUES (:commande, :plat, :quantite, :prix)"
                );

                foreach ($lignes as $ligne) {
                    $platStmt->bindValue(':id', $ligne['id_plat'], \PDO::PARAM_INT);
                    $platStmt->execute();
                    $prix = $platStmt->fetchColumn();

                    if ($prix === false) {
                        throw new \InvalidArgumentException('Un des plats sélectionnés est introuvable.');
                    }

                    $ligneStmt->bindValue(':commande', $idCommande, \PDO::PARAM_INT);
                    $ligneStmt->bindValue(':plat', $ligne['id_plat'], \PDO::PARAM_INT);
                    $ligneStmt->bindValue(':quantite', $ligne['quantite'], \PDO::PARAM_INT);
                    $ligneStmt->bindValue(':prix', $prix);
                    $ligneStmt->execute();
                }

                foreach ($deletedPlatLines as $ligne) {
                    $ligneStmt->bindValue(':commande', $idCommande, \PDO::PARAM_INT);
                    $ligneStmt->bindValue(':plat', (int) $ligne['id_plat'], \PDO::PARAM_INT);
                    $ligneStmt->bindValue(':quantite', (int) $ligne['quantite'], \PDO::PARAM_INT);
                    $ligneStmt->bindValue(':prix', $ligne['prix_unitaire']);
                    $ligneStmt->execute();
                }

                $this->db->commit();
                return true;
            } catch (\Throwable $exception) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }

                throw $exception;
            }
        }

        public function getCommandeById(int $idCommande): ?array {
            $query = "SELECT commande.id, id_table, status_commande.libelle AS statut, date_commande
                      FROM commande
                      JOIN status_commande ON commande.id_status = status_commande.id
                      WHERE commande.id = :id AND commande.delete_at IS NULL";
            $stmt = $this->db->prepare($query);
            $stmt->bindValue(':id', $idCommande, \PDO::PARAM_INT);
            $stmt->execute();
            $commande = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$commande) {
                return null;
            }

            $ligneQuery = "SELECT ligne_commande.id_plat, plats.libelle AS plat,
                                  ligne_commande.quantite, ligne_commande.prix_unitaire
                           FROM ligne_commande
                           JOIN plats ON ligne_commande.id_plat = plats.id
                           WHERE ligne_commande.id_commande = :id";
            $ligneStmt = $this->db->prepare($ligneQuery);
            $ligneStmt->bindValue(':id', $idCommande, \PDO::PARAM_INT);
            $ligneStmt->execute();
            $lignes = $ligneStmt->fetchAll(\PDO::FETCH_ASSOC);

            return [
                'commande' => $commande,
                'lignes' => $lignes,
            ];
        }

        public function deleteCommande(int $idCommande): bool {
            $stmt = $this->db->prepare(
                "UPDATE commande
                 SET delete_at = datetime('now', 'localtime')
                 WHERE id = :id AND delete_at IS NULL"
            );
            $stmt->bindValue(':id', $idCommande, \PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->rowCount() === 1;
        }

        public function getDeletedCommandes(): array {
            $query = "SELECT commande.id, commande.id_table, status_commande.libelle,
                             commande.date_commande, commande.delete_at
                      FROM commande
                      JOIN status_commande ON status_commande.id = commande.id_status
                      WHERE commande.delete_at IS NOT NULL
                      ORDER BY commande.delete_at DESC, commande.id DESC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        public function restoreCommande(int $idCommande): bool {
            $stmt = $this->db->prepare(
                "UPDATE commande SET delete_at = NULL
                 WHERE id = :id AND delete_at IS NOT NULL"
            );
            $stmt->bindValue(':id', $idCommande, \PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->rowCount() === 1;
        }

        public function payerCommande(int $idCommande, int $idUser): bool {
            $this->db->beginTransaction();

            try {
                $statusQuery = "INSERT INTO status_commande (libelle)
                                SELECT 'Payée'
                                WHERE NOT EXISTS (
                                    SELECT 1 FROM status_commande WHERE libelle = 'Payée'
                                )";
                $this->db->exec($statusQuery);

                $statusStmt = $this->db->prepare(
                    "SELECT id FROM status_commande WHERE libelle = 'Payée' LIMIT 1"
                );
                $statusStmt->execute();
                $idStatus = $statusStmt->fetchColumn();
                if ($idStatus === false) {
                    throw new \RuntimeException('Le statut payé de la commande est introuvable.');
                }

                $updateStmt = $this->db->prepare(
                    "UPDATE commande
                     SET id_status = :id_status
                     WHERE id = :id
                       AND delete_at IS NULL
                       AND id_status = (
                           SELECT id FROM status_commande WHERE libelle = 'En attente' LIMIT 1
                       )"
                );
                $updateStmt->bindValue(':id_status', (int) $idStatus, \PDO::PARAM_INT);
                $updateStmt->bindValue(':id', $idCommande, \PDO::PARAM_INT);
                $updateStmt->execute();

                if ($updateStmt->rowCount() !== 1) {
                    $this->db->rollBack();
                    return false;
                }

                $missingRecipeStmt = $this->db->prepare(
                    "SELECT COUNT(*)
                     FROM ligne_commande AS ligne
                     WHERE ligne.id_commande = :id
                       AND NOT EXISTS (
                           SELECT 1
                           FROM ingredient_plats
                           WHERE ingredient_plats.id_plat = ligne.id_plat
                       )"
                );
                $missingRecipeStmt->bindValue(':id', $idCommande, \PDO::PARAM_INT);
                $missingRecipeStmt->execute();

                if ((int) $missingRecipeStmt->fetchColumn() > 0) {
                    throw new \DomainException('La recette d’un ou plusieurs plats de la commande est incomplète.');
                }

                $ingredientsStmt = $this->db->prepare(
                    "SELECT ingredient_plats.id_ingredient,
                            SUM(ingredient_plats.quantite * ligne_commande.quantite) AS quantite
                     FROM ligne_commande
                     JOIN ingredient_plats ON ingredient_plats.id_plat = ligne_commande.id_plat
                     WHERE ligne_commande.id_commande = :id
                     GROUP BY ingredient_plats.id_ingredient"
                );
                $ingredientsStmt->bindValue(':id', $idCommande, \PDO::PARAM_INT);
                $ingredientsStmt->execute();
                $ingredients = $ingredientsStmt->fetchAll(\PDO::FETCH_ASSOC);

                if ($ingredients === []) {
                    throw new \DomainException('La commande ne contient aucun plat associé à une recette.');
                }

                $stockStmt = $this->db->prepare(
                    'INSERT INTO stock (id_ingredient, quantite, "date", montant)
                     VALUES (:id_ingredient, :quantite, datetime(\'now\', \'localtime\'), NULL)'
                );

                foreach ($ingredients as $ingredient) {
                    $stockStmt->bindValue(':id_ingredient', (int) $ingredient['id_ingredient'], \PDO::PARAM_INT);
                    $stockStmt->bindValue(':quantite', -(float) $ingredient['quantite']);
                    $stockStmt->execute();
                }

                if (!$this->ajouterHistoriqueChangementCommande($idCommande, $idUser, (int) $idStatus)) {
                    throw new \RuntimeException('Impossible d’enregistrer l’historique de la commande.');
                }
                $this->db->commit();
                return true;
            } catch (\Throwable $th) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }

                throw $th;
            }
        }

        public function ajouterHistoriqueChangementCommande(
            int $idCommande,
            int $idUser,
            int $idStatus
        ): bool {
            $query = "INSERT INTO histo_changement_commande
                      (id_commande, id_user, id_status, date_changement)
                      VALUES (:id_commande, :id_user, :id_status, datetime('now', 'localtime'))";
            $stmt = $this->db->prepare($query);
            $stmt->bindValue(':id_commande', $idCommande, \PDO::PARAM_INT);
            $stmt->bindValue(':id_user', $idUser, \PDO::PARAM_INT);
            $stmt->bindValue(':id_status', $idStatus, \PDO::PARAM_INT);

            return $stmt->execute();
        }

        public function getHistoriqueChangementsCommandes(int $limit, int $offset): array {
            $query = "SELECT histo.id, histo.id_commande, histo.date_changement,
                             status_commande.libelle AS statut,
                             COALESCE(resto_table.libelle, 'Commande supprimée') AS table_libelle,
                             utilisateur.nom, utilisateur.prenom
                      FROM histo_changement_commande AS histo
                      LEFT JOIN commande ON commande.id = histo.id_commande
                      LEFT JOIN resto_table ON resto_table.id = commande.id_table
                      JOIN utilisateur ON utilisateur.id = histo.id_user
                      JOIN status_commande ON status_commande.id = histo.id_status
                      WHERE commande.delete_at IS NULL
                      ORDER BY histo.date_changement DESC, histo.id DESC
                      LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($query);
            $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        public function countHistoriqueChangementsCommandes(): int {
            $stmt = $this->db->query('SELECT COUNT(*) FROM histo_changement_commande');

            return (int) $stmt->fetchColumn();
        }
    }
?>