<?php

namespace app\controllers;

use app\models\PlatModel;
use app\models\CategorieModel;
use flight\Engine;
use Flight;

class PlatControlleur {

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

	public function getPlats() {
        $platModel = new PlatModel();
        $plats = $platModel->getAllPlats();
        Flight::render('plats', ['plats'=>$plats]);
    }

    public function ajouterPlat() {
        $categorieModel = new CategorieModel();
        $categories = $categorieModel->getAllCategories();
        Flight::render('creerPlat', ['categories'=>$categories]);
    }

    public function createPlat() {
        $libelle = Flight::request()->data->libelle;
        $idCategorie = Flight::request()->data->id_categorie;
        $prix = Flight::request()->data->prix;

        $platModel = new PlatModel();
        $platModel->createPlats($libelle, $idCategorie, $prix);

        Flight::redirect('/plat');
    }

    public function supprimerPlat($id) {
        $platModel = new PlatModel();
        $platModel->deletePlats($id);
        Flight::redirect('/plat');
    }

    public function modifierPlat($id) {
        $platModel = new PlatModel();
        $plat = $platModel->getPlatsById($id);
        $categorieModel = new CategorieModel();
        $categories = $categorieModel->getAllCategories();
        Flight::render('modifierPlat', ['plat'=>$plat, 'categories'=>$categories]);
    }

    public function updatePlat($id) {
        $libelle = Flight::request()->data->libelle;
        $idCategorie = Flight::request()->data->id_categorie;
        $prix = Flight::request()->data->prix;

        $platModel = new PlatModel();
        $platModel->updatePlats($id, $libelle, $idCategorie, $prix);

        Flight::redirect('/plat');  
    }
}