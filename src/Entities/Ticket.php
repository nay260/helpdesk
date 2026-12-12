<?php
namespace App\Entities;
use App\Contracts\NotifiableInterface;
require_once __DIR__ . "/../Contracts/NotifiableInterface.php";
require_once __DIR__ . "/Utilisateur.php";
require_once __DIR__ . "/Comment.php";

class Ticket implements NotifiableInterface
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    private Utilisateur $creator;
    private ?Utilisateur $assignedTechnician = null;
    private array $comments = [];

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        Utilisateur $creator
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = $status;
        $this->creator = $creator;
    }

    public function display(): void
    {
        echo "ID : " . $this->id;
        echo "Titre : " . $this->title;
        echo "Description : " . $this->description;
        echo "Priorité : " . $this->priority;
        echo "Statut : " . $this->status;
    }

    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === "") {
            throw new InvalidArgumentException(
                "Le titre ne peut pas être vide."
            );
        }

        $this->title = $newTitle;
    }

    public function close(): void
    {
        $this->status = "ferme";
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }
    
    public function getDescription(): string
    {
    return $this->description;
    }

    public function getUserId(): int
    {
    return $this->creator->getId();
    }

    

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function changePriority(string $priority): void
    {
        $allowedPriorities = [
            "basse", 
            "normale", 
            "haute", 
            "critique"
            ];

        if (!in_array($priority, $allowedPriorities, true)) {
            throw new InvalidArgumentException("Priorité invalide.");
        }

        $this->priority = $priority;
    }

    public function getCreator(): Utilisateur
    {
        return $this->creator;
    }

    public function assignTo(Utilisateur $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?Utilisateur
    {
        return $this->assignedTechnician;
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }

    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;
    }

    public function getComments(): array
    {
        return $this->comments;
    }
    public function getNotificationMessage(): string
{
    return "Ticket #" . $this->id . " : " . $this->title . " - Statut : " . $this->status;
}
}
?>