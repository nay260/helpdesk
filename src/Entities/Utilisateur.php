<?php
namespace App\Entities;

 class Utilisateur
{
    protected int $id;
    protected string $nom;
    protected string $email;

    public function __construct(
        int $id,
        string $nom,
        string $email
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->nom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getDisplayName(): string
    {
        return $this->nom;
    }
}
?>