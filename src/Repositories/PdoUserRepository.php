<?php

namespace App\Repositories;

use PDO;

class PdoUserRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(array $user): bool
{
    $sql = "INSERT INTO users (firstname, lastname, email, password, role)
            VALUES (:firstname, :lastname, :email, :password, :role)";

    $stmt = $this->pdo->prepare($sql);

    return $stmt->execute([
        "firstname" => $user["firstname"],
        "lastname" => $user["lastname"],
        "email" => $user["email"],
        "password" => $user["password"],
        "role" => $user["role"]
    ]);
}

public function findById(int $id): ?array
{
    $sql = "SELECT * FROM users WHERE id = :id";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
        "id" => $id
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    return $user ?: null;
}

public function findAll(): array
{
    $sql = "SELECT * FROM users";

    $stmt = $this->pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function findByEmail(string $email): ?array
{
    $sql = "SELECT * FROM users WHERE email = :email";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
        "email" => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    return $user ?: null;
}
}