<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../src/Repositories/PdoUserRepository.php";

use App\Repositories\PdoUserRepository;

$repository = new PdoUserRepository($pdo);


var_dump($repository->findById(1));
var_dump($repository->findByEmail("jean.dupont@test.fr"));
var_dump($repository->findAll());


$repository->create([
    "firstname" => "Marie",
    "lastname" => "Martin",
    "email" => "marie.martin@test.fr",
    "password" => password_hash("Test123!", PASSWORD_DEFAULT),
    "role" => "user"
]);

echo "Utilisateur créé avec succès !";