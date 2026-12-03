<?php

require_once __DIR__ . '/../config/database.php';

$recherche = $_GET['recherche'] ?? '';

$sql = "SELECT * FROM logs
        WHERE message LIKE :message
        OR composant LIKE :composant
        OR niveau LIKE :niveau
        OR code_erreur LIKE :code
        OR date_heure LIKE :date
        ORDER BY date_heure DESC";

$stmt = $pdo->prepare($sql);

$valeur = '%' . $recherche . '%';

$stmt->execute([
    ':message' => $valeur,
    ':composant' => $valeur,
    ':niveau' => $valeur,
    ':code' => $valeur,
    ':date' => $valeur
]);

$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Historique des logs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>


<body class="bg-light">

    <div class="container mt-5">

        <h1 class="mb-4">Gestion des logs</h1>

        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                Historique des erreurs
            </div>

            <div class="card-body">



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

            <table class="table table-striped table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Niveau</th>
                        <th>Message</th>
                        <th>Composant</th>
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

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="text-center text-danger py-4">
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
