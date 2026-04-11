<?php
// AdminDashboardController.php - Contrôleur du tableau de bord d'administration
session_start();

// SÉCURITÉ : On vérifie si l'administrateur est bien connecté
if (!isset($_SESSION['admin_id'])) {
    // S'il n'est pas connecté, on le renvoie vers la page de connexion
    header("Location: AdminConnexionController.php");
    exit;
}

// On récupère les infos de la session
$nom_admin = $_SESSION['admin_nom'];
$role_admin = $_SESSION['admin_role'];

// On charge la vue du tableau de bord
require_once '../views/admin_dashboard_view.php';
?>