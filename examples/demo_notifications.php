<?php

require_once __DIR__ . "/../src/Contracts/NotifiableInterface.php";

require_once __DIR__ . "/../src/Entities/utilisateurs.php";
require_once __DIR__ . "/../src/Entities/clients.php";
require_once __DIR__ . "/../src/Entities/technicien.php";
require_once __DIR__ . "/../src/Entities/Comment.php";
require_once __DIR__ . "/../src/Entities/Ticket.php";
use App\Contracts\NotifiableInterface;
use App\Entities\Client;
use App\Entities\Comment;
use App\Entities\Ticket;

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . "<br>";
}


$client = new Client(
    1,
    "Dupont",
    "dupont@mail.com"
);


$ticket = new Ticket(
    1,
    "Ordinateur en panne",
    "Mon ordinateur ne démarre plus",
    "haute",
    "en_cours",
    $client
);


$commentaire = new Comment(
    1,
    "Le problème est en cours de résolution."
);


displayNotification($ticket);
displayNotification($commentaire);

?>