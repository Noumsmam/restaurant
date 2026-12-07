<?php

namespace app\controllers;

use app\models\CommandeModel;
use flight\Engine;
use Flight;

class HomeControlleur {

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

	public function index() {
        $commandeModel = new CommandeModel();
        $liste = $commandeModel->getCommandeEnAttente();
		$user = $_SESSION['user'];
        Flight::render('home', ['listeCommande' => $liste, 'user' => $user]);
    }

    public function dashboard() {
        $commandeModel = new CommandeModel();
        $liste = $commandeModel->getAllCommande();
        $user = $_SESSION['user'];
        Flight::render('dashboard', [
            'listeCommande' => $liste,
            'stats' => $commandeModel->getTodaySummary(),
            'user' => $user,
        ]);
    }
}