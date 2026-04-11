<?php
// AdminAddProductController.php - Gère l'ajout avec image
session_start();

require_once '../config/connexion.php';
require_once '../models/FamilleModel.php'; 

// Vérification de sécurité
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] !== 'ajouter_produit') {
    die("<h2 style='color:red; text-align:center;'>Accès refusé.</h2>");
}

$message_success = "";
$message_erreur = "";
$bdd = getBdd();

if (isset($_POST['valider'])) {
    $nom_produit = trim($_POST['nom_produit']);
    $prix = floatval($_POST['prix']);
    $id_famille = intval($_POST['id_famille']);
    
    $nom_image = NULL; // Par défaut, pas d'image

    // GESTION DE L'IMAGE UPLOADÉE
    if (isset($_FILES['image_produit']) && $_FILES['image_produit']['error'] === UPLOAD_ERR_OK) {
        $fichier_tmp = $_FILES['image_produit']['tmp_name'];
        $nom_fichier_original = basename($_FILES['image_produit']['name']);
        
        // Nettoyer le nom du fichier (remplacer les espaces par des underscores)
        $nom_image = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $nom_fichier_original);
        
        // Dossier de destination (assure-toi que ce dossier existe)
        $dossier_destination = '../public/img/' . $nom_image;

        // Déplacer le fichier téléchargé vers le dossier des images
        if (!move_uploaded_file($fichier_tmp, $dossier_destination)) {
            $message_erreur = "Erreur lors du téléchargement de l'image.";
        }
    }

    // Si aucune erreur avec l'image, on insère dans la BDD
    if (empty($message_erreur) && !empty($nom_produit) && $prix > 0 && $id_famille > 0) {
        try {
            // Requête modifiée pour inclure la colonne 'image'
            $sql = "INSERT INTO produit (nom_produit, prix, id_famille, image) VALUES (?, ?, ?, ?)";
            $stmt = $bdd->prepare($sql);
            $stmt->execute([$nom_produit, $prix, $id_famille, $nom_image]);
            
            $message_success = "Le produit '$nom_produit' a été ajouté avec succès !";
        } catch (Exception $e) {
            $message_erreur = "Erreur lors de l'ajout en base de données : " . $e->getMessage();
        }
    } elseif (empty($message_erreur)) {
        $message_erreur = "Veuillez remplir tous les champs obligatoires.";
    }
}

$familles = getFamilles();
require_once '../views/admin_add_product_view.php';
?>