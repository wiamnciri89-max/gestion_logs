<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/error_handler.php';

// Générer un token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$recherche = $_GET['recherche'] ?? '';
$niveau = $_GET['niveau'] ?? '';
$periode = $_GET['periode'] ?? '';

$sql = "SELECT * FROM logs WHERE (
            message LIKE :message
            OR composant LIKE :composant
            OR niveau LIKE :niveau_recherche
            OR code_erreur LIKE :code
            OR date_heure LIKE :date
        )";

$valeur = '%' . $recherche . '%';

$params = [
    ':message' => $valeur,
    ':composant' => $valeur,
    ':niveau_recherche' => $valeur,
    ':code' => $valeur,
    ':date' => $valeur
];

// Filtre par niveau
if (!empty($niveau)) {
    $sql .= " AND niveau = :niveau_filtre";
    $params[':niveau_filtre'] = $niveau;
}

// Filtre par période
if ($periode === 'today') {
    $sql .= " AND DATE(date_heure) = CURDATE()";
}
elseif ($periode === '7days') {
    $sql .= " AND date_heure >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
}
elseif ($periode === '30days') {
    $sql .= " AND date_heure >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
}

$sql .= " ORDER BY date_heure DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Historique des logs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>


<body class="bg-light">

    <div class="d-flex align-items-center justify-content-between w-100 mb-4">
        <h1 class="mb-0">Tableau de bord</h1>

        <a href="../logout.php" class="btn btn-danger">
            <i class="bi bi-box-arrow-right"></i>
            Déconnexion
        </a>
    </div>
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                Historique des erreurs
            </div>

            <div class="card-body">

                <form method="GET" class="mb-4">

    <div class="row g-3">

        <!-- Recherche -->
        <div class="col-md-4">
            <label class="form-label">Rechercher</label>

            <input
                type="text"
                name="recherche"
                class="form-control"
                placeholder="Rechercher une erreur..."
                value="<?= htmlspecialchars($recherche) ?>"
            >
        </div>

        <!-- Niveau -->
        <div class="col-md-3">
            <label class="form-label">Niveau</label>

            <select name="niveau" class="form-select">
                <option value="">Tous les niveaux</option>

                <option value="ERROR" <?= $niveau === 'ERROR' ? 'selected' : '' ?>>ERROR</option>

                <option value="WARNING" <?= $niveau === 'WARNING' ? 'selected' : '' ?>>WARNING</option>

                <option value="CRITICAL" <?= $niveau === 'CRITICAL' ? 'selected' : '' ?>>CRITICAL</option>

                <option value="INFO" <?= $niveau === 'INFO' ? 'selected' : '' ?>>INFO</option>
            </select>
        </div>

        <!-- Période -->
        <div class="col-md-3">
            <label class="form-label">Période</label>

            <select name="periode" class="form-select">

                <option value="" <?= $periode === '' ? 'selected' : '' ?>>Toutes les dates</option>

                <option value="today" <?= $periode === 'today' ? 'selected' : '' ?>>Aujourd'hui</option>

                <option value="7days" <?= $periode === '7days' ? 'selected' : '' ?>>7 derniers jours</option>

                <option value="30days" <?= $periode === '30days' ? 'selected' : '' ?>>30 derniers jours</option>

            </select>
        </div>

        <!-- Boutons -->
        <div class="col-md-2 d-flex align-items-end">

            <button type="submit" class="btn btn-primary me-2">
                Filtrer
            </button>

            <a href="logs.php" class="btn btn-secondary">
                <i class="bi bi-arrow-clockwise"></i>
            </a>

        </div>

    </div>

</form>

            <table class="table table-striped table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Niveau</th>
                        <th>Message</th>
                        <th>Composant</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                
                <tbody>

                    <?php if (count($logs) > 0): ?>

                        <?php foreach ($logs as $log): ?>

                            <tr class="<?= !empty($recherche) ? 'table-secondary' : '' ?>">

                                <td><?= htmlspecialchars($log['id']) ?></td>

                                <td><?= htmlspecialchars($log['date_heure']) ?></td>

                                <td>
                                    <?php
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

                                    <span class="badge bg-<?= $couleur ?>">
                                        <?= htmlspecialchars($log['niveau']) ?>
                                    </span>
                                </td>

                                <td style="max-width: 350px; overflow-wrap: break-word;">
                                    <?= htmlspecialchars($log['message']) ?>
                                </td>

                                <td><?= htmlspecialchars($log['composant'] ?? '') ?></td>
                                <td>
                                    <a href="details.php?id=<?= $log['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Voir détails
                                    </a>
                                    <form method="POST" action="supprimer_log.php" class="d-inline"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer ce log ?');">

                                        <input type="hidden" name="id" value="<?= htmlspecialchars($log['id']) ?>">

                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Supprimer
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center text-danger py-4">
                                Aucun résultat trouvé pour :
                                <strong><?= htmlspecialchars($recherche) ?></strong>
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>


            </table>

        </div>
    </div>

</div>

</body>

</html>
