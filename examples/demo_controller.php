<?php

require_once __DIR__ . "/../src/Entities/utilisateurs.php";
require_once __DIR__ . "/../src/Entities/Ticket.php";
require_once __DIR__ . "/../src/Repositories/TicketRepositoryInterface.php";
require_once __DIR__ . "/../src/Repositories/InMemoryTicketRepositoriy.php";
require_once __DIR__ . "/../src/Services/TicketService.php";
require_once __DIR__ . "/../src/Controllers/TicketController.php";

use App\Entities\Utilisateur;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

// Création des objets
$user = new Utilisateur(1, "Dupont", "Jean", "jean.dupont@email.com");

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

// Création d'un ticket
$ticket = $controller->create(
    "Problème ordinateur",
    "Mon ordinateur ne démarre plus.",
    $user
);

echo "Ticket créé : " . $ticket->getTitle() . "<br>";

// Afficher la liste
echo "Liste des tickets :<br>";
var_dump($controller->index());

// Afficher le détail
echo "Détail du ticket :<br>";
var_dump($controller->show($ticket->getId()));

// Fermer le ticket
$controller->close($ticket->getId());

echo "Nouveau statut : " . $ticket->getStatus() . "<br>";

// Tester un ticket inexistant
try {
    $controller->show(99);
} catch (RuntimeException $e) {
    echo "Erreur : " . $e->getMessage() . "<br>";
}