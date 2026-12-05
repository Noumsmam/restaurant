<?php

namespace app\controllers;

use app\models\CategorieModel;
use flight\Engine;
use Flight;

class CategorieControlleur {

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

	public function getCategories() {
        $categorieModel = new CategorieModel();
        $categories = $categorieModel->getAllCategories();
        Flight::render('categorie', ['liste'=>$categories, 'user'=>$_SESSION['user']]);
    }
}