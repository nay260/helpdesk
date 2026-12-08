<?php
require_once __DIR__ . "/src/Ticket.php";

$ticket1 = new Ticket(
    1,
    "ordinateur ne s'allume plus",
    "ordinateur est ko",
    "haute",
    "ouvert",
);


$ticket2 = new Ticket(
    2,
    "Problème de connexion Wi-Fi",
    "le wifi fonctionne pas",
    "normale",
    "ouvert",
);


$ticket3 = new Ticket(
    3,
    "Accès à la messagerie impossible",
    "je peux pas ùes ùot de passe fonctionne plus",
    "critique",
    "ouvert",
);

echo "TICKETS AVANT MODIFICATION";
$ticket1->display();
$ticket2->display();
$ticket3->display();

$ticket1->changePriority("critique");

$ticket2->changeTitle("Connexion Wi-Fi rétablie");

$ticket3->close();

echo "TICKETS APRES MODIFICATION";
$ticket1->display();
$ticket2->display();
$ticket3->display();

?>




