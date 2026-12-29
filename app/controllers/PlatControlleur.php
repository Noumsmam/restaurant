<?php

namespace app\controllers;

use app\models\ActionSensibleModel;
use app\models\PlatModel;
use app\models\CategorieModel;
use app\models\IngredientModel;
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
        $this->renderCreateForm();
    }

    private function renderCreateForm(array $values = [], ?string $error = null): void {
        $categorieModel = new CategorieModel();
        $ingredientModel = new IngredientModel();
        Flight::render('creerPlat', [
            'categories' => $categorieModel->getAllCategories(),
            'ingredients' => $ingredientModel->getAllIngredients(),
            'values' => $values,
            'error' => $error,
        ]);
    }

    private function validateIngredients($rawIngredients, array &$values): ?array {
        $values['ingredients'] = [];
        if (!is_array($rawIngredients)) {
            return null;
        }

        $ingredients = [];
        $ingredientsInvalides = false;
        $ingredientModel = new IngredientModel();
        foreach ($rawIngredients as $ingredientRow) {
            if (is_object($ingredientRow)) {
                $ingredientRow = (array) $ingredientRow;
            }
            if (!is_array($ingredientRow)) {
                $ingredientsInvalides = true;
                continue;
            }

            $rawIdIngredient = $ingredientRow['id_ingredient'] ?? '';
            $rawQuantite = $ingredientRow['quantite'] ?? '';
            if (!is_scalar($rawIdIngredient) || !is_scalar($rawQuantite)) {
                $ingredientsInvalides = true;
                continue;
            }

            $idIngredient = trim((string) $rawIdIngredient);
            $quantite = trim((string) $rawQuantite);
            if ($idIngredient === '' && $quantite === '') {
                continue;
            }

            $values['ingredients'][] = [
                'id_ingredient' => $idIngredient,
                'quantite' => $quantite,
            ];
            if (
                filter_var($idIngredient, FILTER_VALIDATE_INT) === false
                || (int) $idIngredient < 1
                || !is_numeric($quantite)
                || !is_finite((float) $quantite)
                || (float) $quantite <= 0
            ) {
                $ingredientsInvalides = true;
                continue;
            }

            if ($ingredientModel->getIngredientById((int) $idIngredient) === null) {
                $ingredientsInvalides = true;
                continue;
            }

            $ingredients[] = [
                'id_ingredient' => (int) $idIngredient,
                'quantite' => (float) $quantite,
            ];
        }

        if ($ingredientsInvalides || $ingredients === []) {
            return null;
        }

        return $ingredients;
    }

    public function createPlat() {
        $requestData = Flight::request()->data;
        $libelle = $requestData->libelle ?? '';
        $rawDescription = $requestData->description ?? '';
        $description = is_scalar($rawDescription) ? trim((string) $rawDescription) : '';
        $idCategorie = $requestData->id_categorie ?? '';
        $prix = $requestData->prix ?? '';
        $rawIngredients = $requestData->ingredients ?? [];
        $values = [
            'libelle' => is_scalar($libelle) ? (string) $libelle : '',
            'description' => $description,
            'id_categorie' => is_scalar($idCategorie) ? (string) $idCategorie : '',
            'prix' => is_scalar($prix) ? (string) $prix : '',
            'ingredients' => [],
        ];

        $donnees = [
            'libelle' => $values['libelle'],
            'description' => $values['description'],
            'id_categorie' => $values['id_categorie'],
            'prix' => $values['prix'],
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

        $ingredients = $this->validateIngredients($rawIngredients, $values);
        if (!$validator->validate()) {
            $this->renderCreateForm($values, 'Veuillez remplir correctement le formulaire.');
            return;
        }

        if ($ingredients === null) {
            $this->renderCreateForm($values, 'Ajoutez au moins un ingrédient et vérifiez ses quantités.');
            return;
        }

        $platModel = new PlatModel();
        $platModel->createPlats($libelle, $description, $idCategorie, $prix, $ingredients);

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
        $this->renderUpdateForm((int) $id);
    }

    private function renderUpdateForm(int $id, array $values = [], ?string $error = null): void {
        $platModel = new PlatModel();
        $plat = $platModel->getPlatsById($id);
        $categorieModel = new CategorieModel();
        $categories = $categorieModel->getAllCategories();
        $ingredientModel = new IngredientModel();
        Flight::render('modifierPlat', [
            'plat' => $plat,
            'categories' => $categories,
            'ingredients' => $ingredientModel->getAllIngredients(),
            'ingredientsPlat' => $plat ? $platModel->getIngredientsByPlatId($id) : [],
            'values' => $values,
            'error' => $error,
        ]);
    }

    public function updatePlat($id) {
        $requestData = Flight::request()->data;
        $libelle = $requestData->libelle ?? '';
        $rawDescription = $requestData->description ?? '';
        $description = is_scalar($rawDescription) ? trim((string) $rawDescription) : '';
        $idCategorie = $requestData->id_categorie ?? '';
        $prix = $requestData->prix ?? '';
        $rawIngredients = $requestData->ingredients ?? [];
        $values = [
            'libelle' => is_scalar($libelle) ? (string) $libelle : '',
            'description' => $description,
            'id_categorie' => is_scalar($idCategorie) ? (string) $idCategorie : '',
            'prix' => is_scalar($prix) ? (string) $prix : '',
            'ingredients' => [],
        ];

        $donnees = [
            'libelle' => $values['libelle'],
            'description' => $values['description'],
            'id_categorie' => $values['id_categorie'],
            'prix' => $values['prix'],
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

        $ingredients = $this->validateIngredients($rawIngredients, $values);
        if (!$validator->validate()) {
            $this->renderUpdateForm((int) $id, $values, 'Veuillez remplir correctement le formulaire.');
            return;
        }

        if ($ingredients === null) {
            $this->renderUpdateForm(
                (int) $id,
                $values,
                'Ajoutez au moins un ingrédient et vérifiez ses quantités.'
            );
            return;
        }

        $platModel = new PlatModel();
        $platModel->updatePlats($id, $libelle, $description, $idCategorie, $prix, $ingredients);

        Flight::redirect('/plat');  
    }

    public function detailsPlat($id) {
        $platModel = new PlatModel();
        $plat = $platModel->getPlatsById($id);
        $categorieModel = new CategorieModel();
        $categories = $categorieModel->getCategorieById($plat['id_categorie'] ?? null);
        Flight::render('detailsPlat', ['plat'=>$plat, 'categories'=>$categories, 'ingredients'=>$platModel->getIngredientsDetailsByPlatId($id)]);
    }
}