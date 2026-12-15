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
    }
