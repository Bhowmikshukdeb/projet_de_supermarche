<?php
// Inclure la connexion à la base de données
require_once '../config/connexion.php';

// Fonction pour ajouter un nouvel adhérent dans la base de données
function ajouterClient($donnees) {
    $bdd = getBdd();
    
    // Préparer la requête SQL avec les colonnes exactes de la table 'adherent'
    $sql = "INSERT INTO adherent (nom, prenom, adresse, ville, mot_de_passe, date_naissance, points) 
            VALUES (:nom, :prenom, :adresse, :ville, :mot_de_passe, :date_naissance, :points)";
            
    $requete = $bdd->prepare($sql);
    
    // Exécuter la requête
    return $requete->execute($donnees);
}
