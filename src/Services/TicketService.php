<?php

namespace App\Services;

use App\Repositories\TicketRepositoryInterface;
use App\Entities\Ticket;
use App\Entities\Utilisateur;

class TicketService
{
    private int $nextId = 1;

    public function __construct(
        private TicketRepositoryInterface $repository
    ) {
    }

    // Créer un ticket
    public function createTicket(
        string $title,
        string $description,
        Utilisateur $creator
    ): Ticket {

        if (trim($title) === "") {
            throw new \InvalidArgumentException("Le titre est obligatoire.");
        }

        if (trim($description) === "") {
            throw new \InvalidArgumentException("La description est obligatoire.");
        }

        $ticket = new Ticket(
            $this->nextId,
            $title,
            $description,
            "normale",
            "ouvert",
            $creator
        );

        $this->nextId++;

        return $this->repository->save($ticket);
    }

    // Consulter un ticket
    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new \RuntimeException("Ticket introuvable.");
        }

        return $ticket;
    }

    // Consulter tous les tickets
    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    // Fermer un ticket
    public function closeTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);

        if ($ticket->getStatus() === "ferme") {
            throw new \RuntimeException("Ce ticket est déjà fermé.");
        }

        $ticket->close();

        return $this->repository->save($ticket);
    }

    // Supprimer un ticket
    public function deleteTicket(int $id): bool
    {
        $this->getTicket($id);

        return $this->repository->delete($id);
    }
}
