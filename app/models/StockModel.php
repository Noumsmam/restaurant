<?php

namespace app\models;

use Flight;

class StockModel
{
    private $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function getAllStocks(): array
    {
        $stmt = $this->db->prepare(
            'SELECT stock.id, stock.id_ingredient, ingredient.libelle AS ingredient_libelle,
                    stock.quantite, stock."date" AS date, stock.montant
             FROM stock
             JOIN ingredient ON ingredient.id = stock.id_ingredient
             ORDER BY stock."date" DESC, stock.id DESC'
        );
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getStockById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT stock.id, stock.id_ingredient, ingredient.libelle AS ingredient_libelle,
                    stock.quantite, stock."date" AS date, stock.montant
             FROM stock
             JOIN ingredient ON ingredient.id = stock.id_ingredient
             WHERE stock.id = :id'
        );
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        $stock = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $stock === false ? null : $stock;
    }

    public function createStock(int $idIngredient, float $quantite, string $date, float $montant): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO stock (id_ingredient, quantite, "date", montant)
             VALUES (:id_ingredient, :quantite, :date, :montant)'
        );
        $stmt->bindValue(':id_ingredient', $idIngredient, \PDO::PARAM_INT);
        $stmt->bindValue(':quantite', $quantite);
        $stmt->bindValue(':date', $date, \PDO::PARAM_STR);
        $stmt->bindValue(':montant', $montant);

        return $stmt->execute();
    }

    public function updateStock(
        int $id,
        int $idIngredient,
        float $quantite,
        string $date,
        float $montant
    ): bool {
        $stmt = $this->db->prepare(
            'UPDATE stock
             SET id_ingredient = :id_ingredient, quantite = :quantite,
                 "date" = :date, montant = :montant
             WHERE id = :id'
        );
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->bindValue(':id_ingredient', $idIngredient, \PDO::PARAM_INT);
        $stmt->bindValue(':quantite', $quantite);
        $stmt->bindValue(':date', $date, \PDO::PARAM_STR);
        $stmt->bindValue(':montant', $montant);

        return $stmt->execute();
    }

    public function deleteStock(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM stock WHERE id = :id');
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function quantiteStock(): array
    {
        $stmt = $this->db->prepare(
            'SELECT ingredient.libelle, COALESCE(SUM(stock.quantite), 0) AS total_quantite,
                    ingredient.unite, ingredient.alerte_stock
             FROM ingredient
             LEFT JOIN stock ON stock.id_ingredient = ingredient.id
             GROUP BY ingredient.id, ingredient.libelle, ingredient.unite, ingredient.alerte_stock
             ORDER BY ingredient.libelle'
        );
        $stmt->execute();
        $result = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        return $result;
    }
}
