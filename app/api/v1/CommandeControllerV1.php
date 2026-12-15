<?php
    namespace App\Api\V1;
    use app\models\CommandeModel;
    use Flight;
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
        }
    }
