<?php

require_once __DIR__ . "/../src/Entities/utilisateurs.php";
require_once __DIR__ . "/../src/Entities/Ticket.php";
require_once __DIR__ . "/../src/Repositories/TicketRepositoryInterface.php";
require_once __DIR__ . "/../src/Repositories/InMemoryTicketRepositoriy.php";
require_once __DIR__ . "/../src/Services/TicketService.php";

use App\Entities\Utilisateur;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;


$user = new Utilisateur(
    1,
    "Dupont",
    "Jean",
    "jean.dupont@email.com"
);


$repository = new InMemoryTicketRepository();
$ticketService = new TicketService($repository);


$ticket = $ticketService->createTicket(
    "Ordinateur en panne",
    "Le poste ne démarre plus.",
    $user
);

echo "Ticket créé : " . $ticket->getTitle() . "<br>";


var_dump($ticketService->getTicket($ticket->getId()));


try {
    $ticketService->createTicket("", "Description", $user);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "<br>";
}


$ticketService->closeTicket($ticket->getId());

echo "Statut : " . $ticket->getStatus() . "<br>";


try {
    $ticketService->closeTicket($ticket->getId());
} catch (RuntimeException $e) {
    echo $e->getMessage() . "<br>";
}


try {
    $ticketService->getTicket(99);
} catch (RuntimeException $e) {
    echo $e->getMessage() . "<br>";
}


var_dump($ticketService->getAllTickets());

