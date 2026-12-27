<?php

namespace app\controllers;

use app\models\IngredientModel;
use Flight;

class IngredientApiControlleur
{
    public function getUnite($id): void
    {
        $ingredientId = filter_var($id, FILTER_VALIDATE_INT);
        if ($ingredientId === false || $ingredientId < 1) {
            Flight::json(['error' => 'Identifiant d’ingrédient invalide.'], 400);
            return;
        }

        $ingredient = (new IngredientModel())->getIngredientById($ingredientId);
        if ($ingredient === null) {
            Flight::json(['error' => 'Ingrédient introuvable.'], 404);
            return;
        }

        Flight::json(['unite' => $ingredient['unite']]);
    }
}
