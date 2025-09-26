<?php
// logout.php - Déconnexion

session_start();

// Supprimer toutes les variables de session
$_SESSION = [];

// Détruire la session
session_destroy();

// Rediriger vers l'accueil
header("Location: index.php");
exit();
