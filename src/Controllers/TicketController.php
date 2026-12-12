<?php

namespace App\Controllers;

use App\Services\TicketService;
use App\Entities\Utilisateur;

class TicketController
{
    public function __construct(
        private TicketService $ticketService
    ) {
    }

    public function index(): array
    {
        return $this->ticketService->getAllTickets();
    }

    public function show(int $id): array
    {
        return $this->ticketService->getTicket($id);
    }

    public function create(
        string $title,
        string $description,
        Utilisateur $creator
    ): int {
        return $this->ticketService->createTicket(
            $title,
            $description,
            $creator
        );
    }

    public function close(int $id): bool
    {
        return $this->ticketService->closeTicket($id);
    }

    public function delete(int $id): bool
    {
        return $this->ticketService->deleteTicket($id);
    }
}
