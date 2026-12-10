<?php

namespace App\Controllers;

use App\Services\TicketService;
use App\Entities\Ticket;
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
    public function show(int $id): Ticket
{
    return $this->ticketService->getTicket($id);
}
public function create(
    string $title,
    string $description,
    Utilisateur $creator
): Ticket {
    return $this->ticketService->createTicket(
        $title,
        $description,
        $creator
    );
}
public function close(int $id): Ticket
{
    return $this->ticketService->closeTicket($id);
}
}