<?php

namespace App\Services;

use App\Repositories\TicketRepositoryInterface;
use App\Entities\Ticket;
use App\Entities\Utilisateur;

class TicketService
{
    public function __construct(
        private TicketRepositoryInterface $repository
    ) {
    }

    public function createTicket(
        string $title,
        string $description,
        Utilisateur $creator
    ): int {

        if (trim($title) === "") {
            throw new \InvalidArgumentException("Le titre est obligatoire.");
        }

        if (strlen(trim($description)) < 10) {
            throw new \InvalidArgumentException("La description doit contenir au moins 10 caractères.");
        }

        $ticket = new Ticket(
            0,
            $title,
            $description,
            "medium",
            "open",
            $creator
        );

        return $this->repository->create($ticket);
    }

    public function getTicket(int $id): array
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new \RuntimeException("Ticket introuvable.");
        }

        return $ticket;
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function closeTicket(int $id): bool
    {
        $ticket = $this->getTicket($id);

        if ($ticket["status"] === "closed") {
            throw new \RuntimeException("Ce ticket est déjà fermé.");
        }

        $creator = new Utilisateur(
            (int) $ticket["user_id"],
            "",
            ""
        );

        $ticketObject = new Ticket(
            (int) $ticket["id"],
            $ticket["title"],
            $ticket["description"],
            $ticket["priority"],
            "closed",
            $creator
        );

        return $this->repository->update($ticketObject);
    }

    public function deleteTicket(int $id): bool
    {
        $this->getTicket($id);

        return $this->repository->delete($id);
    }
}
