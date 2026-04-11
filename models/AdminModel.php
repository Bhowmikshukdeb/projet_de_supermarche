<?php
// AdminModel.php - Gère les données des employés/administrateurs
require_once '../config/connexion.php';

class AdminModel {
    private $bdd;

    public function __construct() {
        $this->bdd = getBdd();
    }

    // Cherche un employé par son nom d'utilisateur
    public function getAdminByNom($nom) {
        $sql = "SELECT * FROM employe WHERE nom_utilisateur = ?";
        $stmt = $this->bdd->prepare($sql);
        $stmt->execute([$nom]);
        
        return $stmt->fetch();
    }
}
?>