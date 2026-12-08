<?php
class Utilisateur
{
    private int $id;
    private string $nom;
    private string $prenom;
    private string $email;

    public function __construct(
        int $id,
        string $nom,
        string $prenom,
        string $email
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
    }

    public function display(): void
    {
        echo "ID : " . $this->id;
        echo "Nom : " . $this->nom;
        echo "Prénom : " . $this->prenom;
        echo "Email : " . $this->email;
    }

    public function changeEmail(string $newEmail): void
    {
        $this->email = $newEmail;
    }
}
?>