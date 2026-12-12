
<?php

require_once __DIR__ . "/../autoload.php";

use App\Repositories\TicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

$repository = new TicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

try {
    $tickets = $controller->index();
} catch (Exception $e) {
    $tickets = [];
    $error = "Impossible de charger les tickets.";
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Helpdesk - Accueil</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Helpdesk</a>
        <span class="navbar-text">Gestion des tickets</span>
    </div>
</nav>

<main class="container py-5">

    <h1 class="mb-2">Bienvenue sur Helpdesk</h1>
    <p class="text-muted mb-4">Consultez les demandes d'assistance informatique.</p>

    <h2 class="h4 mb-3">Liste des tickets</h2>

    <?php if (isset($error)): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
        </div>

    <?php elseif (empty($tickets)): ?>

        <div class="alert alert-info">
            Aucun ticket pour le moment.
        </div>

    <?php else: ?>

        <div class="row g-3">

            <?php foreach ($tickets as $ticket): ?>

                <?php
                $priorityColors = [
                    "low" => "success",
                    "normal" => "primary",
                    "high" => "warning",
                    "urgent" => "danger"
                ];

                $statusColors = [
                    "open" => "primary",
                    "in_progress" => "warning",
                    "waiting" => "info",
                    "closed" => "secondary"
                ];

                $priorityColor = $priorityColors[$ticket["priority"]] ?? "secondary";
                $statusColor = $statusColors[$ticket["status"]] ?? "secondary";
                ?>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <h3 class="card-title h5">
                                <?= htmlspecialchars($ticket["title"], ENT_QUOTES, "UTF-8") ?>
                            </h3>

                            <p class="card-text">
                                <?= htmlspecialchars($ticket["description"], ENT_QUOTES, "UTF-8") ?>
                            </p>

                            <p>
                                Priorité :
                                <span class="badge bg-<?= $priorityColor ?>">
                                    <?= htmlspecialchars($ticket["priority"], ENT_QUOTES, "UTF-8") ?>
                                </span>
                            </p>

                            <p>
                                Statut :
                                <span class="badge bg-<?= $statusColor ?>">
                                    <?= htmlspecialchars($ticket["status"], ENT_QUOTES, "UTF-8") ?>
                                </span>
                            </p>

                            <p class="text-muted mb-0">
                                Utilisateur : <?= (int) $ticket["user_id"] ?>
                            </p>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>

</body>
</html>
