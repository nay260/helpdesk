<?php

require_once __DIR__ . "/../autoload.php";

use App\Security\Validator;

$data = [
    "title" => "",
    "description" => ""
];

$errors = Validator::validateTicket($data);

if (empty($errors)) {
    echo "Formulaire valide !";
} else {
    var_dump($errors);
}
echo "\nTest htmlspecialchars :\n";

$title = "<script>alert('test')</script>";

echo htmlspecialchars($title, ENT_QUOTES, "UTF-8");
