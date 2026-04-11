<?php
// AdminConnexionController.php - Gère la connexion du personnel
session_start();

require_once '../models/AdminModel.php';

$erreur = "";

if (isset($_POST['valider'])) {
    $nom = trim($_POST['nom']);
    $mdp = $_POST['mdp'];

    $adminModel = new AdminModel();
    $admin = $adminModel->getAdminByNom($nom);

    // Vérification du mot de passe haché
    if ($admin && password_verify($mdp, $admin['mot_de_passe'])) {
        // Sécurisation de la session avec les infos de l'employé
        $_SESSION['admin_id'] = $admin['id_employe'];
        $_SESSION['admin_nom'] = $admin['nom_utilisateur'];
        $_SESSION['admin_role'] = $admin['role']; // Très important pour les permissions !
        
        // Redirection vers le tableau de bord (qu'on va créer juste après)
        header("Location: AdminDashboardController.php");
        exit;
    } else {
        $erreur = "Nom d'utilisateur ou mot de passe incorrect.";
    }
}

// Charger la vue de connexion
require_once '../views/admin_connexion_view.php';
?>