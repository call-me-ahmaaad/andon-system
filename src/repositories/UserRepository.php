<?php

namespace App\Repositories;

use App\Exceptions\{DatabaseException, NotFoundException, AuthException};
use PDO;
use PDOException;

class UserRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function check(string $username, string $password)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT username, password FROM users WHERE username = :username");

            $stmt->execute([
                ":username" => $username
            ]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$result) {
                throw new NotFoundException("Username '$username' isn't registered");
            } else if (!password_verify($password, $result['password'])) {
                throw new AuthException("Invalid password");
            }

            return $result['username'];
        } catch (PDOException $error) {
            throw new DatabaseException("Failed to fetch user from database");
        }
    }
}