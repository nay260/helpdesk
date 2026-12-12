<?php

require_once __DIR__ . "/../autoload.php";

use App\Security\Csrf;

$token = Csrf::generateToken();

echo "Jeton généré : " . $token . "\n";

var_dump(Csrf::verifyToken($token));

var_dump(Csrf::verifyToken("faux_token"));