<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

$recherche = $_GET['recherche'] ?? '';
$niveau = $_GET['niveau'] ?? '';

$sql = "SELECT * FROM logs
        WHERE (
            message LIKE :message
            OR composant LIKE :composant
            OR niveau LIKE :niveau_recherche
            OR code_erreur LIKE :code
            OR date_heure LIKE :date
        )";

if (!empty($niveau)) {
    $sql .= " AND niveau = :niveau_filtre";
}

$sql .= " ORDER BY date_heure DESC";

$stmt = $pdo->prepare($sql);

$valeur = '%' . $recherche . '%';

$params = [
    ':message' => $valeur,
    ':composant' => $valeur,
    ':niveau_recherche' => $valeur,
    ':code' => $valeur,
    ':date' => $valeur
];

if (!empty($niveau)) {
    $params[':niveau_filtre'] = $niveau;
}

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

    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h1 class="mb-0">Tableau de bord</h1>

            <a href="logout.php" class="btn btn-danger">
                <i class="bi bi-box-arrow-right"></i>
                Déconnexion
            </a>

        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                Historique des erreurs
            </div>

            <div class="card-body">



                <!-- Formulaire de recherche -->
                <form method="GET" class="mb-3">

                    <div class="input-group">

                        <input
                            type="text"
                            name="recherche"
                            class="form-control"
                            placeholder="Rechercher une erreur..."
                            value="<?= htmlspecialchars($recherche) ?>"
                        >

                        <button class="btn btn-primary" type="submit">
                            Rechercher
                        </button>

                        <a href="logs.php" class="btn btn-secondary">
                            Réinitialiser
                        </a>

                    </div>

                </form>

                <!-- Formulaire de filtre par niveau -->
                <form method="GET" class="mb-3">

                    <label class="form-label">Filtrer par niveau :</label>

                    <select name="niveau" class="form-select">

                        <option value="">Tous les niveaux</option>
                        <option value="ERROR">ERROR</option>
                        <option value="WARNING">WARNING</option>
                        <option value="CRITICAL">CRITICAL</option>
                        <option value="INFO">INFO</option>

                    </select>

                    <button type="submit" class="btn btn-primary mt-2">
                        Filtrer
                    </button>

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

                                <td><?= htmlspecialchars($log['niveau']) ?></td>

                                <td><?= htmlspecialchars($log['message']) ?></td>

                                <td><?= htmlspecialchars($log['composant'] ?? '') ?></td>
                                <td>
                                <a href="details.php?id=<?= $log['id'] ?>"
                                class="btn btn-sm btn-info">
                                    Voir détails
                                </a>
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
