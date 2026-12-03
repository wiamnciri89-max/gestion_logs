
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

// Vérifier que la requête est envoyée en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: logs.php");
    exit;
}

// Récupérer l'identifiant
$id = $_POST['id'] ?? null;

// Vérifier que l'identifiant est valide
if (!$id || !ctype_digit($id)) {
    die("Identifiant invalide.");
}

// Supprimer le log
$sql = "DELETE FROM logs WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':id' => $id
]);

// Retourner à la liste des logs
header("Location: logs.php");
exit;

?>
