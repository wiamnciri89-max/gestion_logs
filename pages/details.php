<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/error_handler.php';

// Récupérer l'identifiant du log dans l'URL
$id = $_GET['id'] ?? null;

// Vérifier que l'identifiant est valide
if (!$id || !ctype_digit($id)) {
    die("Identifiant invalide.");
}

// Récupérer le log correspondant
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

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Détails du log</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow-sm">

            <div class="card-header bg-dark text-white">
                Détails du log
            </div>

            <div class="card-body">

                <p><strong>ID :</strong>
                    <?= htmlspecialchars($log['id']) ?>
                </p>

                <p><strong>Date :</strong>
                    <?= htmlspecialchars($log['date_heure']) ?>
                </p>

                <p><strong>Niveau :</strong>
                    <?= htmlspecialchars($log['niveau']) ?>
                </p>

                <p><strong>Message :</strong>
                    <?= htmlspecialchars($log['message']) ?>
                </p>

                <p><strong>Composant :</strong>
                    <?= htmlspecialchars($log['composant'] ?? '') ?>
                </p>

                <p><strong>Détails :</strong>
                    <?= nl2br(htmlspecialchars($log['details'] ?? 'Aucun détail disponible')) ?>
                </p>

                <p><strong>Code erreur :</strong>
                    <?= htmlspecialchars($log['code_erreur'] ?? 'Aucun code') ?>
                </p>

                <a href="logs.php" class="btn btn-secondary">
                    Retour aux logs
                </a>

            </div>

        </div>

    </div>

</body>
</html>