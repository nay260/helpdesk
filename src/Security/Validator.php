<?php

namespace App\Security;

class Validator
{
    public static function validateTicket(array $data): array
    {
        $errors = [];

        if (empty(trim($data["title"] ?? ""))) {
            $errors[] = "Le titre est obligatoire.";
        }

        if (strlen(trim($data["description"] ?? "")) < 10) {
            $errors[] = "La description doit contenir au moins 10 caractères.";
        }

        return $errors;
    }
}