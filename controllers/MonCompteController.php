<?php
// MonCompteController.php - Gère l'espace client (Lecture, Modification, Suppression)
session_start();
require_once '../config/connexion.php';

// 1. Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['adherent_id'])) {
    header('Location: AccueilController.php');
    exit();
}

$id_adherent = $_SESSION['adherent_id'];
$bdd = getBdd();
$message_success = "";
$message_erreur = "";

// 2. Logique de suppression du compte
if (isset($_POST['supprimer_compte'])) {
    try {
        $sql = "DELETE FROM adherent WHERE id_adherent = ?";
        $stmt = $bdd->prepare($sql);
        $stmt->execute([$id_adherent]);
        
        // Détruire la session après la suppression du compte
        session_destroy(); 
        header('Location: AccueilController.php');
        exit();
    } catch (Exception $e) {
        $message_erreur = "Erreur lors de la suppression : " . $e->getMessage();
    }
}

// 3. Logique de mise à jour des informations
if (isset($_POST['modifier_compte'])) {
    $nom = trim($_POST['nom']);
    $adresse = trim($_POST['adresse']);
    $ville = trim($_POST['ville']);
    $code_postal = trim($_POST['code_postal']);
    $mot_magique = trim($_POST['mot_magique']);

    try {
        // Mise à jour des informations dans la base de données
        $sql = "UPDATE adherent SET nom = ?, adresse = ?, ville = ?, code_postal = ?, mot_magique = ? WHERE id_adherent = ?";
        $stmt = $bdd->prepare($sql);
        $stmt->execute([$nom, $adresse, $ville, $code_postal, $mot_magique, $id_adherent]);
        
        // Mettre à jour le nom dans la session si modifié
        $_SESSION['client_nom'] = $nom;
        $message_success = "Vos informations ont été mises à jour avec succès !";
    } catch (Exception $e) {
        $message_erreur = "Erreur lors de la mise à jour : " . $e->getMessage();
    }
}

// 4. Récupérer les informations actuelles de l'utilisateur (pour pré-remplir le formulaire)
try {
    $sql = "SELECT nom, adresse, ville, code_postal, date_naissance, mot_magique FROM adherent WHERE id_adherent = ?";
    $stmt = $bdd->prepare($sql);
    $stmt->execute([$id_adherent]);
    $client = $stmt->fetch();
} catch (Exception $e) {
    die("Erreur de base de données : " . $e->getMessage());
}

// 5. Charger la vue
require_once '../views/mon_compte_view.php';
?>