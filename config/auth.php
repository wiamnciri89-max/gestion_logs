<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'administrateur est connecté
if (!isset($_SESSION['admin_id'])) {
    header("Location: /gestion_logs/login.php");
    exit;
}

?>