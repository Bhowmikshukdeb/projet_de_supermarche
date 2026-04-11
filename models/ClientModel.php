<?php
// Modèle pour gérer les clients (adhérents)
// Utilisation de la POO (Programmation Orientée Objet) exigée pour le BTS
require_once '../config/connexion.php';

class ClientModel {
    private $bdd;

    public function __construct() {
        $this->bdd = getBdd();
    }

    // Méthode pour inscrire un nouveau client
    public function inscrireClient($nom, $prenom, $adresse, $ville, $code_postal, $mdp, $date_naissance, $mot_magique) {
        // Requête préparée pour éviter les injections SQL
        // Les points sont à 0 par défaut lors de l'inscription
        $sql = "INSERT INTO adherent (nom, prenom, adresse, ville, code_postal, mot_de_passe, date_naissance, points, mot_magique) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?)";
        
        $stmt = $this->bdd->prepare($sql);
        
        // Exécution avec les données exactes de la table
        return $stmt->execute([$nom, $prenom, $adresse, $ville, $code_postal, $mdp, $date_naissance, $mot_magique]);
    }
    
    // Méthode pour chercher un client par son nom (pour la connexion)
    public function getClientByNom($nom) {
        $sql = "SELECT * FROM adherent WHERE nom = ?";
        $stmt = $this->bdd->prepare($sql);
        $stmt->execute([$nom]);
        
        // Retourne les données du client s'il est trouvé, sinon false
        return $stmt->fetch();
    }
}
?>