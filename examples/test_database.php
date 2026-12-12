<?php

require_once __DIR__ . "/../autoload.php";

use App\Database\Database;

$pdo = Database::getConnection();

echo "Connexion à la base de données réussie !";