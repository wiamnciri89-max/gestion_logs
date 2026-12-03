<?php

session_start();

// Vider les données de la session
$_SESSION = [];

// Détruire la session
session_destroy();

// Rediriger vers la page de connexion
header("Location: login.php");
exit;

?>