<?php

namespace app\models;

use Flight;

class RoleModel
{
    private $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function getAllRoles(): array
    {
        $query = 'SELECT id, libelle FROM role';
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getRoleById(int $id): ?array
    {
        $query = 'SELECT id, libelle FROM role WHERE id = :id';
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        $role = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $role === false ? null : $role;
    }

    public function createRole(string $libelle): bool
    {
        $query = 'INSERT INTO role (libelle) VALUES (:libelle)';
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':libelle', $libelle, \PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function updateRole(int $id, string $libelle): bool
    {
        $query = 'UPDATE role SET libelle = :libelle WHERE id = :id';
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->bindValue(':libelle', $libelle, \PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function deleteRole(int $id): bool
    {
        $query = 'DELETE FROM role WHERE id = :id';
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);

        return $stmt->execute();
    }
}
