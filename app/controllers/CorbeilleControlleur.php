<?php

namespace app\controllers;

use app\models\CommandeModel;
use app\models\PlatModel;
use Flight;

class CorbeilleControlleur
{
    public function index(): void
    {
        Flight::render('corbeille', [
            'commandes' => (new CommandeModel())->getDeletedCommandes(),
            'plats' => (new PlatModel())->getDeletedPlats(),
            'user' => $_SESSION['user'],
            'restauration' => $_GET['restauration'] ?? null,
        ]);
    }

    public function restaurerCommande(int $idCommande): void
    {
        $restauree = (new CommandeModel())->restoreCommande($idCommande);
        Flight::redirect(
            $restauree ? '/corbeille?restauration=success' : '/corbeille?restauration=indisponible'
        );
    }

    public function restaurerPlat(int $id): void
    {
        $restaure = (new PlatModel())->restorePlat($id);
        Flight::redirect(
            $restaure ? '/corbeille?restauration=success' : '/corbeille?restauration=indisponible'
        );
    }
}
