<?php

namespace app\models;

use Flight;

class IngredientModel
{
    private $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function getAllIngredients(): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, libelle, unite, alerte_stock FROM ingredient ORDER BY libelle'
        );
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getIngredientById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, libelle, unite, alerte_stock FROM ingredient WHERE id = :id'
        );
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        $ingredient = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $ingredient === false ? null : $ingredient;
    }

    public function createIngredient(string $libelle, string $unite, int $alerteStock): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO ingredient (libelle, unite, alerte_stock)
             VALUES (:libelle, :unite, :alerte_stock)'
        );
        $stmt->bindValue(':libelle', $libelle, \PDO::PARAM_STR);
        $stmt->bindValue(':unite', $unite, \PDO::PARAM_STR);
        $stmt->bindValue(':alerte_stock', $alerteStock, \PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function updateIngredient(int $id, string $libelle, string $unite, int $alerteStock): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE ingredient
             SET libelle = :libelle, unite = :unite, alerte_stock = :alerte_stock
             WHERE id = :id'
        );
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->bindValue(':libelle', $libelle, \PDO::PARAM_STR);
        $stmt->bindValue(':unite', $unite, \PDO::PARAM_STR);
        $stmt->bindValue(':alerte_stock', $alerteStock, \PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function deleteIngredient(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM ingredient WHERE id = :id');
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);

        return $stmt->execute();
    }
}
