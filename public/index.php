<?php

require_once __DIR__ . "/../autoload.php";

echo "Autoloader chargé correctement !";


require_once __DIR__ . "/../autoload.php";

use App\Entities\Utilisateur;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

// Création du demandeur
$user = new Utilisateur(
    1,
    "Dupont",
    "jean.dupont@email.com"
);

// Création du repository
$repository = new InMemoryTicketRepository();

// Création du service
$service = new TicketService($repository);

// Création du contrôleur
$controller = new TicketController($service);
// Création des deux tickets
$ticket1 = $controller->create(
    "Écran noir au démarrage",
    "Mon ordinateur affiche un écran noir.",
    $user
);

$ticket2 = $controller->create(
    "Problème de messagerie",
    "Je n'arrive plus à envoyer des emails.",
    $user
);

echo "Deux tickets ont été créés !<br>";

// Afficher tous les tickets
echo "<h2>Liste des tickets</h2>";

$tickets = $controller->index();

foreach ($tickets as $ticket) {
    $ticket->display();
    echo "<br><br>";
}

// Afficher le premier ticket
echo "<h2>Détails du premier ticket</h2>";

$ticket = $controller->show(1);
$ticket->display();

echo "<br><br>";
// Fermer le premier ticket
echo "<h2>Fermeture du premier ticket</h2>";

$controller->close(1);

echo "Le ticket numéro 1 a été fermé !<br>";
// Réafficher la liste des tickets
echo "<h2>Liste après fermeture</h2>";

$tickets = $controller->index();

foreach ($tickets as $ticket) {
    $ticket->display();
    echo "<br><br>";
}
// Vérifier le statut du premier ticket
echo "<h2>Vérification du statut</h2>";

$ticket = $controller->show(1);

echo "Statut du ticket 1 : " . $ticket->getStatus() . "<br>";
// Essayer de fermer une deuxième fois
echo "<h2>Deuxième tentative de fermeture</h2>";

try {
    $controller->close(1);
} catch (RuntimeException $e) {
    echo "Erreur : " . $e->getMessage();
}
