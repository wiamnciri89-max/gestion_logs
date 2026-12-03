<?php

require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/error_handler.php';

// Nombre total de logs
$total = $pdo->query("SELECT COUNT(*) FROM logs")->fetchColumn();

// Nombre de logs ERROR
$erreurs = $pdo->query(
    "SELECT COUNT(*) FROM logs WHERE niveau = 'ERROR'"
)->fetchColumn();

// Nombre de logs WARNING
$avertissements = $pdo->query(
    "SELECT COUNT(*) FROM logs WHERE niveau = 'WARNING'"
)->fetchColumn();

// Nombre de logs CRITICAL
$critiques = $pdo->query(
    "SELECT COUNT(*) FROM logs WHERE niveau = 'CRITICAL'"
)->fetchColumn();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - Gestion des logs</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

    <div class="container mt-5">

     <div class="d-flex align-items-center w-100 mb-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Tableau de bord</h1>

        <a href="logout.php" class="btn btn-danger">
            <i class="bi bi-box-arrow-right"></i>
            Déconnexion
        </a>
</div>

</div>

        <div class="row g-4">

            <!-- Total des logs -->
            <div class="col-md-3">
                <div class="card shadow-sm border-primary">
                    <div class="card-body">
                        <h5>Total des logs</h5>
                        <h2><?= $total ?></h2>
                    </div>
                </div>
            </div>

            <!-- Erreurs -->
            <div class="col-md-3">
                <div class="card shadow-sm border-danger">
                    <div class="card-body">
                        <h5>Erreurs</h5>
                        <h2 class="text-danger"><?= $erreurs ?></h2>
                    </div>
                </div>
            </div>

            <!-- Avertissements -->
            <div class="col-md-3">
                <div class="card shadow-sm border-warning">
                    <div class="card-body">
                        <h5>Avertissements</h5>
                        <h2 class="text-warning"><?= $avertissements ?></h2>
                    </div>
                </div>
            </div>

            <!-- Erreurs critiques -->
            <div class="col-md-3">
                <div class="card shadow-sm border-dark">
                    <div class="card-body">
                        <h5>Erreurs critiques</h5>
                        <h2 class="text-danger"><?= $critiques ?></h2>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-4">
            <a href="pages/logs.php" class="btn btn-primary">
                Consulter les logs
            </a>
        </div>

    </div>

</body>
</html>