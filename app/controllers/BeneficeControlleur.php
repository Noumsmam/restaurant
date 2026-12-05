<?php

namespace app\controllers;

use app\models\BeneficeModel;
use flight\Engine;
use app\models\Produit;
use Flight;

class BeneficeControlleur {

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

	public function getBenef($critere) {
		// You could actually pull data from the database if you had one set up
		// $users = $this->app->db()->fetchAll("SELECT * FROM users");
		$jour=new BeneficeModel(Flight::db());
		$all=$jour->getBy($critere);

		Flight::render('benefice', ['liste'=>$all]);

		// You actually could overwrite the json() method if you just wanted to
		// to ->json($users); and it would auto set pretty print for you.
		// https://flightphp.com/learn#overriding
	}
}