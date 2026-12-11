<?php

namespace app\models;

use Flight;

class PasswordResetModel
{
    private $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function getPasswordResetByToken(string $token): ?array
    {
        $query = 'SELECT id, email, token, expiration_date
                  FROM password_reset
                  WHERE token = :token';
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':token', hash('sha256', $token), \PDO::PARAM_STR);
        $stmt->execute();
        $passwordReset = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $passwordReset === false ? null : $passwordReset;
    }

    public function getPasswordResetByEmail(string $email): ?array
    {
        $query = 'SELECT id, email, token, expiration_date
                  FROM password_reset
                  WHERE email = :email
                  ORDER BY id DESC
                  LIMIT 1';
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, \PDO::PARAM_STR);
        $stmt->execute();
        $passwordReset = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $passwordReset === false ? null : $passwordReset;
    }

    public function createPasswordReset(string $email, string $token, string $expirationDate): bool
    {
        $this->deletePasswordResetsByEmail($email);

        $query = 'INSERT INTO password_reset (email, token, expiration_date)
                  VALUES (:email, :token, :expiration_date)';
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, \PDO::PARAM_STR);
        $stmt->bindValue(':token', hash('sha256', $token), \PDO::PARAM_STR);
        $stmt->bindValue(':expiration_date', $expirationDate, \PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function deletePasswordResetByToken(string $token): bool
    {
        $query = 'DELETE FROM password_reset WHERE token = :token';
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':token', hash('sha256', $token), \PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function deletePasswordResetsByEmail(string $email): bool
    {
        $query = 'DELETE FROM password_reset WHERE email = :email';
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, \PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function deleteExpiredPasswordResets(): bool
    {
        $query = 'DELETE FROM password_reset
                  WHERE expiration_date < :now';
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':now', date('Y-m-d H:i:s'), \PDO::PARAM_STR);

        return $stmt->execute();
    }
}
