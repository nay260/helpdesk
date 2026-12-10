<?php
namespace App\Entities;
use App\Contracts\NotifiableInterface;
require_once __DIR__ . "/utilisateurs.php";



class Technicien extends Utilisateur
{
    private string $specialite;

    public function __construct(
        int $id,
        string $nom,
        string $email,
        string $specialite
    ) {
        parent::__construct($id, $nom, $email);
        $this->specialite = $specialite;
    }

    public function getSpecialite(): string
    {
        return $this->specialite;
    }

    public function getRole(): string
    {
        return "Technicien";
    }
}