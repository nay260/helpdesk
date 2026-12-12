
<?php

require_once __DIR__ . "/../autoload.php";

use App\Repositories\TicketRepository;
use App\Services\TicketService;
use App\Entities\Utilisateur;

$repository = new TicketRepository();

$service = new TicketService($repository);

$user = new Utilisateur(
    1,
    "Jean Dupont",
    "jean.dupont@test.fr"
);

echo "Test de création :\n";

$id = $service->createTicket(
    "Problème écran",
    "Mon écran affiche un écran noir.",
    $user
);

echo "Ticket créé avec l'ID : " . $id;

echo "\n\nTest de recherche :\n";

var_dump($service->getTicket($id));

echo "\n\nTest de fermeture :\n";

var_dump($service->closeTicket($id));

var_dump($service->getTicket($id));
