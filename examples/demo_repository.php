<?php

require_once __DIR__ . "/../src/Entities/clients.php";
require_once __DIR__ . "/../src/Entities/Ticket.php";
require_once __DIR__ . "/../src/Repositories/INMemoryTicketRepositoriy.php";

use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\InMemoryTicketRepository;

$client = new Client(1, "Dupont", "dupont@mail.com");
$tikets1 = new Ticket(
    1,
    "ordinateur est pourri",
    "en gros il demarre plus",
    "haute",
    "ouvert",
    $client
);
$ticket2 = new Ticket(
    2,
    "Écran cassé",
    "Mon écran ne fonctionne plus",
    "normale",
    "ouvert",
    $client
);

$ticket3 = new Ticket(
    3,
    "Problème de connexion",
    "Je n'arrive plus à me connecter",
    "basse",
    "en_cours",
    $client
);

$repository = new InMemoryTicketRepository();

$repository->save($tikets1);
$repository->save($ticket2);
$repository->save($ticket3);


if ($repository->findById(1) !== null) {
    echo "Ticket trouvé !";
} else {
    echo "Ticket introuvable.";
}

echo "Nombre de tickets : " . count($repository->findAll());

if ($repository->findById(2) === null) {
    echo "pas trouver frere.";
}
$repository->delete(2);
if ($repository->findById(2) === null) {
    echo "Ticket supprimé !";
}
if ($repository->delete(9) === false) {
    echo "Impossible de supprimer : ticket inexistant.";
}
