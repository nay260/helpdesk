<?php
namespace App\Entities;

require_once "Utilisateur.php";



class Client extends Utilisateur
{
    public function getRole(): string
    {
        return "Client";
    }
}