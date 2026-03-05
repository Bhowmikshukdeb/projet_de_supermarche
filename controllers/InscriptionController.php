<?php
// 1. Inclure la connexion et le modèle
require_once '../config/connexion.php';
require_once '../models/ClientModel.php';

// 2. Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['valider'])) {
    
    // 3. Vérifier si les mots de passe correspondent
    if ($_POST['mdp'] === $_POST['confirm_mdp']) {
        
        // 4. Préparer uniquement les données qui existent dans la table 'adherent'
        $donnees = [
            'nom' => $_POST['nom'],
            'prenom' => $_POST['prenom'],
            'adresse' => $_POST['adresse'],
            'ville' => $_POST['ville'],
            'mot_de_passe' => $_POST['mdp'], // Mapper 'mdp' vers 'mot_de_passe'
            'date_naissance' => $_POST['date_naissance'],
            'points' => !empty($_POST['points']) ? $_POST['points'] : 0
        ];

        // 5. Sauvegarder dans la base de données
        if (ajouterClient($donnees)) {
            // Rediriger vers l'accueil après l'inscription réussie
            header("Location: AccueilController.php");
            exit;
        }
    } else {
        // Alerte si les mots de passe sont différents
        echo "<script>alert('Les mots de passe ne correspondent pas !');</script>";
    }
}

// 6. Charger la page d'inscription (design)
require_once '../views/inscription_view.php';
