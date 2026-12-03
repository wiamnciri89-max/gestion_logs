
<?php

require_once __DIR__ . '/../config/database.php';

function enregistrerLog($niveau, $message, $composant, $details = null, $code_erreur = null)
{
    global $pdo;

    $sql = "INSERT INTO logs
            (niveau, message, composant, details, code_erreur)
            VALUES (:niveau, :message, :composant, :details, :code_erreur)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':niveau' => $niveau,
        ':message' => $message,
        ':composant' => $composant,
        ':details' => $details,
        ':code_erreur' => $code_erreur
    ]);
}

?>
