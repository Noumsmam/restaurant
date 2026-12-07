<?php

namespace app\models;

use Flight;

class UtilisateurModel
{
    private $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function getAllUtilisateurs(): array
    {
        $query = 'SELECT id, nom, prenom, email FROM utilisateur';
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getUtilisateurById(int $id): ?array
    {
        $query = 'SELECT id, nom, prenom, email, id_role FROM utilisateur WHERE id = :id';
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        $utilisateur = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $utilisateur === false ? null : $utilisateur;
    }

    public function getUtilisateurByEmail(string $email): ?array
    {
        $query = 'SELECT id, nom, prenom, email, mot_de_passe, id_role FROM utilisateur WHERE email = :email';
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, \PDO::PARAM_STR);
        $stmt->execute();
        $utilisateur = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $utilisateur === false ? null : $utilisateur;
    }

    public function createUtilisateur(string $nom, string $prenom, string $email, string $motDePasse, int $idRole = 2): bool
    {
        $query = 'INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, id_role)
                  VALUES (:nom, :prenom, :email, :mot_de_passe, :id_role)';
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':nom', $nom, \PDO::PARAM_STR);
        $stmt->bindValue(':prenom', $prenom, \PDO::PARAM_STR);
        $stmt->bindValue(':email', $email, \PDO::PARAM_STR);
        $stmt->bindValue(':mot_de_passe', password_hash($motDePasse, PASSWORD_DEFAULT), \PDO::PARAM_STR);
        $stmt->bindValue(':id_role', $idRole, \PDO::PARAM_INT); // Par défaut, un nouvel utilisateur est un client

        return $stmt->execute();
    }

    public function updateUtilisateur(
        int $id,
        string $nom,
        string $prenom,
        string $email,
        string $motDePasse,
        int $idRole = 2
    ): bool {
        $query = 'UPDATE utilisateur
                  SET nom = :nom, prenom = :prenom, email = :email, mot_de_passe = :mot_de_passe, id_role = :id_role
                  WHERE id = :id';
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->bindValue(':nom', $nom, \PDO::PARAM_STR);
        $stmt->bindValue(':prenom', $prenom, \PDO::PARAM_STR);
        $stmt->bindValue(':email', $email, \PDO::PARAM_STR);
        $stmt->bindValue(':mot_de_passe', password_hash($motDePasse, PASSWORD_DEFAULT), \PDO::PARAM_STR);
        $stmt->bindValue(':id_role', $idRole, \PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function deleteUtilisateur(int $id): bool
    {
        $query = 'DELETE FROM utilisateur WHERE id = :id';
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function utilisateurExists(string $email, string $emailChanger): bool
    {
        $query = 'SELECT COUNT(*) FROM utilisateur WHERE email = :email AND email != :emailChanger';
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, \PDO::PARAM_STR);
        $stmt->bindValue(':emailChanger', $emailChanger, \PDO::PARAM_STR);
        $stmt->execute();

        return (bool) $stmt->fetchColumn();
    }
}
