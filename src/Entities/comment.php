<?php
namespace App\Entities;
use App\Contracts\NotifiableInterface;
require_once __DIR__ . "/../Contracts/NotifiableInterface.php";



class comment implements NotifiableInterface
{
    private int $id;
    private string $message;

    public function __construct(
        int $id,
        string $message
    ) {
        $this->id = $id;
        $this->message = $message;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getMessage(): string
    {
        return $this->message;
    }
    public function getNotificationMessage(): string
{
    return "Nouveau commentaire : " . $this->message;
}
}
?>