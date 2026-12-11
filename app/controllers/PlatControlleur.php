<?php

namespace app\controllers;

use app\models\ActionSensibleModel;
use app\models\PlatModel;
use app\models\CategorieModel;
use flight\Engine;
use Flight;
use Valitron\Validator;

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

    public function menuPublic() {
        $platModel = new PlatModel();
        $plats = $platModel->getAllPlats();
        Flight::render('menuPublic', ['plats' => $plats]);
    }

    public function ajouterPlat() {
        $categorieModel = new CategorieModel();
        $categories = $categorieModel->getAllCategories();
        Flight::render('creerPlat', ['categories'=>$categories]);
    }

    public function createPlat() {
        $libelle = Flight::request()->data->libelle;
        $description = trim((string) (Flight::request()->data->description ?? ''));
        $idCategorie = Flight::request()->data->id_categorie;
        $prix = Flight::request()->data->prix;

        $donnees = [
            'libelle' => $libelle,
            'description' => $description,
            'id_categorie' => $idCategorie,
            'prix' => $prix,
        ];
        $validator = new Validator($donnees, [], 'fr');
        $validator->labels([
            'libelle' => 'Le libellé',
            'description' => 'La description',
            'id_categorie' => 'La catégorie',
            'prix' => 'Le prix',
        ]);
        $validator->rule('required', ['libelle', 'id_categorie', 'prix', 'description']);
        $validator->rule('integer', ['id_categorie']);
        $validator->rule('numeric', ['prix']);

        if (!$validator->validate()) {
            Flight::redirect('/plats/ajouter?error=' . urlencode('Veuillez remplir correctement le formulaire.'));
            return;
        }

        $platModel = new PlatModel();
        $platModel->createPlats($libelle, $description, $idCategorie, $prix);

        Flight::redirect('/plat');
    }

    public function supprimerPlat(int $id): void {
        $platModel = new PlatModel();
        if ($platModel->deletePlats($id)) {
            (new ActionSensibleModel())->ajouterActionSenssible(
                (int) $_SESSION['user']['id'],
                'SUPPRESSION'
            );
        }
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
        $description = trim((string) (Flight::request()->data->description ?? ''));
        $idCategorie = Flight::request()->data->id_categorie;
        $prix = Flight::request()->data->prix;

        $donnees = [
            'libelle' => $libelle,
            'description' => $description,
            'id_categorie' => $idCategorie,
            'prix' => $prix,
        ];
        $validator = new Validator($donnees, [], 'fr');
        $validator->labels([
            'libelle' => 'Le libellé',
            'description' => 'La description',
            'id_categorie' => 'La catégorie',
            'prix' => 'Le prix',
        ]);
        $validator->rule('required', ['libelle', 'id_categorie', 'prix', 'description']);
        $validator->rule('integer', ['id_categorie']);
        $validator->rule('numeric', ['prix']);

        if (!$validator->validate()) {
            $errorMessages = [];
            foreach ($validator->errors() as $fieldErrors) {
                $errorMessages = array_merge($errorMessages, $fieldErrors);
            }

            Flight::redirect(
                '/plats/modifier/' . $id . '?error=' . urlencode(implode(' ', $errorMessages))
            );
            return;
        }

        $platModel = new PlatModel();
        $platModel->updatePlats($id, $libelle, $description, $idCategorie, $prix);

        Flight::redirect('/plat');  
    }

    public function detailsPlat($id) {
        $platModel = new PlatModel();
        $plat = $platModel->getPlatsById($id);
        $categorieModel = new CategorieModel();
        $categories = $categorieModel->getCategorieById($plat['id_categorie'] ?? null);
        Flight::render('detailsPlat', ['plat'=>$plat, 'categories'=>$categories]);
    }
}