
<?php

require_once __DIR__ . "/../autoload.php";

use App\Repositories\TicketRepository;
use App\Entities\Utilisateur;
use App\Entities\Ticket;

$repository = new TicketRepository();

var_dump($repository->findAll());

var_dump($repository->findById(1));

var_dump($repository->findByUserId(1));

echo "Tests de lecture terminés !";

echo "\nTest de création :";

echo "\nTest de création :";

$user = new Utilisateur(
    1,
    "Jean Dupont",
    "jean.dupont@test.fr"
);

$ticket = new Ticket(
    0,
    "Problème clavier",
    "Mon clavier ne fonctionne plus.",
    "high",
    "open",
    $user
);

$id = $repository->create($ticket);

echo "Ticket créé avec l'ID : " . $id;

$ticket = new Ticket(
    $id,
    "Problème clavier",
    "Mon clavier ne fonctionne plus.",
    "high",
    "open",
    $user
);
echo "\nTest de modification :";

$ticket->changeTitle("Clavier compltement HS");

$result = $repository->update($ticket);

var_dump($result);
var_dump($repository->findById($id));
echo "\nTest de suppression :";

$result = $repository->delete($id);

var_dump($result);

var_dump($repository->findById($id));