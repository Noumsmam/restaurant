<?php

namespace app\controllers;

use flight\Engine;
use Flight;
use Valitron\Validator;

use app\models\IngredientModel;
use app\models\StockModel;

class StockControlleur
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        $stockModel = new StockModel();
        $stocks = $stockModel->quantiteStock();
        Flight::render('stock', ['stocks' => $stocks]);
    }

    public function historiqueMouvements(): void
    {
        $stockModel = new StockModel();
        Flight::render('historiqueMouvementsStock', [
            'mouvements' => $stockModel->getAllStocks(),
        ]);
    }

    public function charger(): void
    {
        $ingredientModel = new IngredientModel();
        $ingredients = $ingredientModel->getAllIngredients();
        Flight::render('chargerStock', ['ingredients' => $ingredients]);
    }

    public function store(): void
    {
        $requestData = Flight::request()->data;
        $values = [];
        foreach (['id_ingredient', 'quantite', 'date', 'montant'] as $field) {
            $input = $requestData->{$field} ?? '';
            $values[$field] = is_scalar($input) ? (string) $input : '';
        }

        $validator = new Validator($values, [], 'fr');
        $validator->labels([
            'id_ingredient' => 'L’ingrédient',
            'quantite' => 'La quantité',
            'date' => 'La date',
            'montant' => 'Le montant',
        ]);
        $validator->rule('required', ['id_ingredient', 'quantite', 'date', 'montant']);
        $validator->rule('integer', 'id_ingredient');
        $validator->rule('numeric', ['quantite', 'montant']);
        $validator->rule('min', 'quantite', 0.01);
        $validator->rule('min', 'montant', 0);
        $validator->rule('date', ['date']);

        $errors = [];
        if (!$validator->validate()) {
            $errors = $validator->errors();
        }

        if (empty($errors['id_ingredient']) && $values['id_ingredient'] !== '') {
            $ingredientModel = new IngredientModel();
            if ($ingredientModel->getIngredientById((int) $values['id_ingredient']) === null) {
                $errors['id_ingredient'][] = 'L’ingrédient sélectionné est introuvable.';
            }
        }

        if ($errors !== []) {
            $ingredientModel = new IngredientModel();
            Flight::render('chargerStock', [
                'ingredients' => $ingredientModel->getAllIngredients(),
                'errors' => $errors,
                'values' => $values,
            ]);
            return;
        }

        $stockModel = new StockModel();
        $success = $stockModel->createStock(
            (int) $values['id_ingredient'],
            (float) $values['quantite'],
            $values['date'],
            (float) $values['montant']
        );

        if ($success) {
            Flight::redirect('/stock');
        } else {
            Flight::halt(500, 'Erreur lors de l\'ajout du stock.');
        }
    }
}
