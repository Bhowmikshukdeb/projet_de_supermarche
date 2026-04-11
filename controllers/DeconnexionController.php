<?php
// DeconnexionController.php - Gère la déconnexion de l'utilisateur
session_start();

// Détruire toutes les variables de session
session_unset();

// Détruire la session
session_destroy();

// Rediriger vers la page d'accueil
header('Location: AccueilController.php');
exit();
?>