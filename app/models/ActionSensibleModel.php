<?php

namespace app\models;

use Flight;

class ActionSensibleModel
{
    private $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function ajouterActionSenssible(int $idUser, string $typeAction): bool
    {
        if (!in_array($typeAction, ['SUPPRESSION', 'CONNEXION'], true)) {
            throw new \InvalidArgumentException('Type d’action non pris en charge.');
        }

        $typeQuery = 'SELECT id FROM type_action WHERE libelle = :libelle';
        $typeStmt = $this->db->prepare($typeQuery);
        $typeStmt->bindValue(':libelle', $typeAction, \PDO::PARAM_STR);
        $typeStmt->execute();
        $idType = $typeStmt->fetchColumn();

        if ($idType === false) {
            throw new \RuntimeException('Le type d’action demandé est absent de la table type_action.');
        }

        $query = "INSERT INTO action_sensible (id_user, date_action, id_type)
                  VALUES (:id_user, datetime('now', 'localtime'), :id_type)";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id_user', $idUser, \PDO::PARAM_INT);
        $stmt->bindValue(':id_type', (int) $idType, \PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function getActionsSensibles(int $limit, int $offset): array
    {
        $query = 'SELECT action_sensible.id, action_sensible.date_action,
                         utilisateur.nom, utilisateur.prenom, utilisateur.email,
                         type_action.libelle AS type_action
                  FROM action_sensible
                  JOIN utilisateur ON utilisateur.id = action_sensible.id_user
                  LEFT JOIN type_action ON type_action.id = action_sensible.id_type
                  ORDER BY action_sensible.date_action DESC, action_sensible.id DESC
                  LIMIT :limit OFFSET :offset';
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function countActionsSensibles(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) FROM action_sensible');

        return (int) $stmt->fetchColumn();
    }
}
