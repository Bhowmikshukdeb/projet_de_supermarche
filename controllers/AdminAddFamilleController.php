<?php
// AdminAddFamilleController.php - Permet d'ajouter une nouvelle catégorie de produits
session_start();
require_once '../config/connexion.php';

$bdd = getBdd();
$message_success = "";
$message_erreur = "";

// 1. Logique d'ajout de la famille
if (isset($_POST['ajouter_famille'])) {
    // Nettoyer les espaces avant et après
    $nom_famille = trim($_POST['nom_famille']);

    if (!empty($nom_famille)) {
        try {
            // Insérer la nouvelle catégorie dans la base de données
            $sql = "INSERT INTO famille (nom_famille) VALUES (?)";
            $stmt = $bdd->prepare($sql);
            $stmt->execute([$nom_famille]);

            // Message de succès
            $message_success = "Le rayon <strong>" . htmlspecialchars($nom_famille) . "</strong> a été créé avec succès !";
        } catch (Exception $e) {
            $message_erreur = "Erreur lors de la création : " . $e->getMessage();
        }
    } else {
        $message_erreur = "Veuillez entrer un nom pour la catégorie.";
    }
}

// 2. Charger la vue
require_once '../views/admin_add_famille_view.php';
?>