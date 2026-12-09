<?php

require_once __DIR__ . "/../src/utilisateurs.php";
require_once __DIR__ . "/../src/Comment.php";
require_once __DIR__ . "/../src/Ticket.php";


$utilisateur = new Utilisateur(
    1,
    "Dupont",
    "dupont@mail.com"
);


$technicien = new Utilisateur(
    2,
    "Martin",
    "martin@mail.com"
);


$ticket = new Ticket(
    1,
    "Ordinateur en panne",
    "Mon ordinateur ne démarre plus",
    "haute",
    "en_cours",
    $utilisateur
);


$ticket->assignTo($technicien);


$commentaire1 = new Comment(1, "Je prends en charge le problème.");
$commentaire2 = new Comment(2, "Le problème est en cours de résolution.");


$ticket->addComment($commentaire1);
$ticket->addComment($commentaire2);


echo "Créateur : " . $ticket->getCreator()->getName() . "<br>";

echo "Technicien : " . $ticket->getAssignedTechnician()->getName() . "<br>";

echo "Commentaires : <br>";

foreach ($ticket->getComments() as $commentaire) {
    echo $commentaire->getMessage() . "<br>";
}

?>