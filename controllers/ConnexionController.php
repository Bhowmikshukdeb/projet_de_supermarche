<?php
// ConnexionController.php - Gère la connexion des clients
session_start();

require_once '../config/connexion.php';
require_once '../models/ClientModel.php';

$erreur = ""; // Variable pour les messages d'erreur

if (isset($_POST['valider'])) {
    $nom = trim($_POST['nom']);
    $mdp = $_POST['mdp'];

    $clientModel = new ClientModel();
    $client = $clientModel->getClientByNom($nom);

    // Vérification : est-ce que le client existe ET est-ce que le mot de passe correspond au hash ?
    if ($client && password_verify($mdp, $client['mot_de_passe'])) {
        // Connexion réussie ! On sauvegarde les infos en session
        // J'utilise 'adherent_id' pour correspondre avec MonCompteController
        $_SESSION['adherent_id'] = $client['id_adherent'];
        $_SESSION['client_nom'] = $client['nom'];
        
        // REDIRECTION DIRECTE VERS L'ESPACE CLIENT
        header('Location: MonCompteController.php');
        exit();
    } else {
        $erreur = "Nom d'utilisateur ou mot de passe incorrect.";
    }
}

// Charger la vue
require_once '../views/connexion_view.php';
?>