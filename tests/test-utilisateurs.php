<?php

require_once __DIR__ . "/../src/Clients.php";
require_once __DIR__ . "/../src/Technicien.php";

$client = new Client(
    1,
    "Dupont",
    "dupont@mail.com"
);

$technicien = new Technicien(
    2,
    "Martin",
    "martin@mail.com",
    "Réseau"
);

echo $client->getName() . "<br>";
echo $client->getRole() . "<br>";

echo $technicien->getName() . "<br>";
echo $technicien->getRole() . "<br>";
echo $technicien->getSpecialite() . "<br>";

var_dump($client instanceof Utilisateur);
var_dump($technicien instanceof Utilisateur);

?>