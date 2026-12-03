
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

// Enregistrer automatiquement les erreurs PHP
set_error_handler(function ($niveau, $message, $fichier, $ligne) {

    // Ignorer les erreurs masquées avec @
    if (!(error_reporting() & $niveau)) {
        return false;
    }

    enregistrerLog(
        'ERROR',
        $message,
        basename($fichier),
        "Fichier : $fichier | Ligne : $ligne",
        'PHP_ERROR'
    );

    return false;
});


// Enregistrer automatiquement les exceptions non interceptées
set_exception_handler(function ($exception) {

    enregistrerLog(
        'ERROR',
        $exception->getMessage(),
        basename($exception->getFile()),
        "Fichier : " . $exception->getFile()
        . " | Ligne : " . $exception->getLine(),
        'PHP_EXCEPTION'
    );

    error_log($exception->getMessage());
});

?>
