<?php
    namespace app\api\v1;

    use app\models\CommandeModel;
    use Flight;
    use app\api\Response;
    class CommandeControllerV1
    {
        public static function lister(): void
        {
            $commandeModel = new CommandeModel();
            $liste = $commandeModel->getAllCommande();
            $liste = array_map([CommandePresenterV1::class, 'presenter'], $liste);
            Flight::json($liste);
        }

        public static function lire(int $id): void
        {
            // TODO : trouver la commande, répondre 200 avec l'objet
            //        ou 404 si elle n'existe pas (voir partie 3)
            
            $cm = new CommandeModel();
            $commande = $cm->getCommandeById($id);
            if($commande) {
                Response::ok($commande);
            } else {
                Response::erreur('Commande introuvable',404);
            }

        }

        public static function supprimer(int $id) : void {
            $cm = new CommandeModel();
            $commande = $cm->getCommandeById($id);
            if($commande) {
                $cm->deleteCommande($id);
                Response::ok('commande supprimee',204);
            } else {
                Response::erreur('commande introuvable',404);
            }
        } 

        public static function creer(): void
        {
            $commandeModel = new CommandeModel();
            $data = json_decode(Flight::request()->getBody(), true);
            if (!is_array($data)) {
                Response::erreur('Corps JSON invalide', 400);
                return;
            }
            $idTable = $data['idTable'];
            $lignes = [];
            foreach (($data['lignes'] ?? []) as $ligne) {
                if (!is_array($ligne)) {
                    Response::erreur('Une ligne de commande est invalide', 400);
                    return;
                }

                $lignes[] = [
                    'id_plat' => (int) ($ligne['idPlat'] ?? 0),
                    'quantite' => (int) ($ligne['quantite'] ?? 0),
                ];
            }
            $iduser = $data['idUser'];
            $commande = $commandeModel->createCommande($idTable, $lignes, $iduser);

            if (isset($commande['lignes']) || isset($commande['idTable'])) {
                Response::erreur($commande['lignes'] ?? $commande['idTable'], 400);
                return;
            }

            if($commande) {
                Response::ok($commande, 201);
            } else {
                Response::erreur('Erreur lors de la création de la commande',400);
            }
        }

        public static function modifier(int $id): void
        {
            $commandeModel = new CommandeModel();
            $data = json_decode(Flight::request()->getBody(), true);

            $verification = $commandeModel->getCommandeById($id);
            if(!$verification) {
                Response::erreur('Commande introuvable',404);
                return;
            }

            if (!is_array($data)) {
                Response::erreur('Corps JSON invalide', 400);
                return;
            }
            $idTable = $data['idTable'];
            $lignes = [];
            foreach (($data['lignes'] ?? []) as $ligne) {
                if (!is_array($ligne)) {
                    Response::erreur('Une ligne de commande est invalide', 400);
                    return;
                }

                $lignes[] = [
                    'id_plat' => (int) ($ligne['idPlat'] ?? 0),
                    'quantite' => (int) ($ligne['quantite'] ?? 0),
                ];
            }
            $commande = $commandeModel->updateCommande($id, $idTable, $lignes);

            if (is_array($commande) && isset($commande['erreurs'])) {
                Response::erreur($commande['erreurs'], 400);
                return;
            }

            if($commande) {
                Response::ok($commande, 200);
            } else {
                Response::erreur('Erreur lors de la modification de la commande',400);
            }
        }
    }
