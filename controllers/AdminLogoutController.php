<?php
// AdminLogoutController.php - Gère la déconnexion du personnel
session_start();

// On détruit toutes les variables de session
session_unset();
session_destroy();

// On redirige vers la page d'accueil principale
header("Location: AccueilController.php");
exit;
?>