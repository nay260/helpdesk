<?php
namespace App\Entities;

require_once "utilisateurs.php";



class Client extends Utilisateur
{
    public function getRole(): string
    {
        return "Client";
    }
}