<?php

namespace App\Repositories;

use App\Database\Database;
use PDO;
use App\Entities\Ticket;

class TicketRepository implements TicketRepositoryInterface
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function findAll(): array
{
    $sql = "SELECT * FROM tickets";

    $stmt = $this->pdo->query($sql);

    return $stmt->fetchAll();
}
public function findById(int $id): ?array
{
    $sql = "SELECT * FROM tickets WHERE id = :id";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(["id" => $id]);

    $ticket = $stmt->fetch();

    return $ticket ?: null;
}
public function findByUserId(int $userId): array
{
    $sql = "SELECT * FROM tickets WHERE user_id = :user_id";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(["user_id" => $userId]);

    return $stmt->fetchAll();
}

public function create(Ticket $ticket): int
{
    $sql = "INSERT INTO tickets (title, description, priority, status, user_id)
            VALUES (:title, :description, :priority, :status, :user_id)";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
        "title" => $ticket->getTitle(),
        "description" => $ticket->getDescription(),
        "priority" => $ticket->getPriority(),
        "status" => $ticket->getStatus(),
        "user_id" => $ticket->getUserId()
    ]);

    return (int) $this->pdo->lastInsertId();
}
public function update(Ticket $ticket): bool
{
    $sql = "UPDATE tickets
            SET title = :title,
                description = :description,
                priority = :priority,
                status = :status
            WHERE id = :id";

    $stmt = $this->pdo->prepare($sql);

    return $stmt->execute([
        "title" => $ticket->getTitle(),
        "description" => $ticket->getDescription(),
        "priority" => $ticket->getPriority(),
        "status" => $ticket->getStatus(),
        "id" => $ticket->getId()
    ]);
}

public function delete(int $id): bool
{
    $sql = "DELETE FROM tickets WHERE id = :id";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(["id" => $id]);

    return $stmt->rowCount() > 0;
}
}