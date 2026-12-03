
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/error_handler.php';

// Récupérer l'identifiant du log
$id = $_GET['id'] ?? null;

// Vérifier que l'identifiant est valide
if (!$id || !ctype_digit($id)) {
    die("Identifiant invalide.");
}

// Récupérer le log
$sql = "SELECT * FROM logs WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':id' => $id
]);

$log = $stmt->fetch(PDO::FETCH_ASSOC);

// Vérifier si le log existe
if (!$log) {
    die("Log introuvable.");
}

// Déterminer la couleur du niveau
$couleur = 'secondary';

if ($log['niveau'] == 'ERROR') {
    $couleur = 'danger';
} elseif ($log['niveau'] == 'WARNING') {
    $couleur = 'warning';
} elseif ($log['niveau'] == 'CRITICAL') {
    $couleur = 'dark';
} elseif ($log['niveau'] == 'INFO') {
    $couleur = 'success';
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Détails du log</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Détails du log</h1>

            <a href="logs.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
                Retour aux logs
            </a>
        </div>

        <div class="card shadow-sm">

            <div class="card-header bg-dark text-white">
                <i class="bi bi-exclamation-circle"></i>
                Informations sur l'erreur
            </div>

            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Identifiant</div>
                    <div class="col-md-9">
                        #<?= htmlspecialchars($log['id']) ?>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Date et heure</div>
                    <div class="col-md-9">
                        <?= htmlspecialchars($log['date_heure']) ?>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Niveau</div>
                    <div class="col-md-9">
                        <span class="badge bg-<?= $couleur ?>">
                            <?= htmlspecialchars($log['niveau']) ?>
                        </span>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Composant</div>
                    <div class="col-md-9">
                        <?= htmlspecialchars($log['composant'] ?? '') ?>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Message</div>
                    <div class="col-md-9">
                        <?= nl2br(htmlspecialchars($log['message'])) ?>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Détails techniques</div>
                    <div class="col-md-9">
                        <pre class="bg-light border rounded p-3 text-wrap"><?= htmlspecialchars($log['details'] ?? 'Aucun détail disponible') ?></pre>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Code erreur</div>
                    <div class="col-md-9">
                        <code><?= htmlspecialchars($log['code_erreur'] ?? 'Aucun code') ?></code>
                    </div>
                </div>

            </div>

        </div>

    </div>

</body>
</html>
