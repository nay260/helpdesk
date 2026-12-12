<?php

require_once __DIR__ . "/../autoload.php";

use App\Database\Database;
use App\Repositories\PdoUserRepository;
use App\Services\AuthService;

$pdo = Database::getConnection();

$userRepository = new PdoUserRepository($pdo);

$authService = new AuthService($userRepository);

echo "Test de connexion :\n";

$result = $authService->login(
    "marie.martin@test.fr",
    "Test123!"
);

var_dump($result);

var_dump($_SESSION ?? null);

echo "\nTest terminé !";
