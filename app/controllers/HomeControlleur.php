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
        $liste = $commandeModel->getAllCommande();
        Flight::render('home',['listeCommande' => $liste]);
    }
}