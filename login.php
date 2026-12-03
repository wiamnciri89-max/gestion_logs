<?php

session_start();

require_once __DIR__ . '/config/database.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom_utilisateur'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    $sql = "SELECT * FROM administrateurs
            WHERE nom_utilisateur = :nom";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':nom' => $nom]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($mot_de_passe, $admin['mot_de_passe'])) {

        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nom'] = $admin['nom_utilisateur'];

        header("Location: index.php");
        exit;

    } else {
        $erreur = "Identifiant ou mot de passe incorrect.";
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Connexion administrateur</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="row justify-content-center">

            <div class="col-md-5">

                <div class="card shadow">

                    <div class="card-header bg-dark text-white text-center">
                        <h4>Connexion administrateur</h4>
                    </div>

                    <div class="card-body">

                        <?php if (!empty($erreur)): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($erreur) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST">

                            <div class="mb-3">
                                <label class="form-label">Nom d'utilisateur</label>

                                <input
                                    type="text"
                                    name="nom_utilisateur"
                                    class="form-control"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Mot de passe</label>

                                <input
                                    type="password"
                                    name="mot_de_passe"
                                    class="form-control"
                                    required
                                >
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Se connecter
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>
</html>