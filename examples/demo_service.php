<?php

require_once __DIR__ . "/../src/Entities/utilisateurs.php";
require_once __DIR__ . "/../src/Entities/Ticket.php";
require_once __DIR__ . "/../src/Repositories/TicketRepositoryInterface.php";
require_once __DIR__ . "/../src/Repositories/InMemoryTicketRepositoriy.php";
require_once __DIR__ . "/../src/Services/TicketService.php";

use App\Entities\Utilisateur;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

// Création du demandeur
$user = new Utilisateur(
    1,
    "Dupont",
    "Jean",
    "jean.dupont@email.com"
);

// Création du repository et du service
$repository = new InMemoryTicketRepository();
$ticketService = new TicketService($repository);

// 1. Créer un ticket
$ticket = $ticketService->createTicket(
    "Ordinateur en panne",
    "Le poste ne démarre plus.",
    $user
);

echo "Ticket créé : " . $ticket->getTitle() . "<br>";

// 2. Vérifier la création
var_dump($ticketService->getTicket($ticket->getId()));

// 3. Tester un titre vide
try {
    $ticketService->createTicket("", "Description", $user);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "<br>";
}

// 4. Fermer le ticket
$ticketService->closeTicket($ticket->getId());

echo "Statut : " . $ticket->getStatus() . "<br>";

// 5. Essayer de fermer une deuxième fois
try {
    $ticketService->closeTicket($ticket->getId());
} catch (RuntimeException $e) {
    echo $e->getMessage() . "<br>";
}

// 6. Consulter un ticket inexistant
try {
    $ticketService->getTicket(99);
} catch (RuntimeException $e) {
    echo $e->getMessage() . "<br>";
}

// 7. Afficher tous les tickets
var_dump($ticketService->getAllTickets());

