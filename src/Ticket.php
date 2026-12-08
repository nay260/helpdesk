<?php
class Ticket 
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status

    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = $status;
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
        throw new InvalidArgumentException(
            "Priorité invalide."
        );
    }

    $this->priority = $priority;
}
}
?>