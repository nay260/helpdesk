<?php

require_once __DIR__ . "/../src/NotifiableInterface.php";
require_once __DIR__ . "/../src/Client.php";
require_once __DIR__ . "/../src/Technicien.php";
require_once __DIR__ . "/../src/Comment.php";
require_once __DIR__ . "/../src/Ticket.php";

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