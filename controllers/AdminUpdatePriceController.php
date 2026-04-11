<?php
// AdminUpdatePriceController.php
session_start();
require_once '../config/connexion.php';

$bdd = getBdd();
$message_success = "";
$message_erreur = "";

// 1. Récupérer toutes les familles
$queryFamilles = $bdd->query("SELECT * FROM famille");
$familles = $queryFamilles->fetchAll();

// 2. Si une famille est sélectionnée, on récupère uniquement ses produits
$id_famille_selectionnee = isset($_POST['id_famille']) ? $_POST['id_famille'] : null;
$produits = [];
if ($id_famille_selectionnee) {
    $stmtProd = $bdd->prepare("SELECT * FROM produit WHERE id_famille = ?");
    $stmtProd->execute([$id_famille_selectionnee]);
    $produits = $stmtProd->fetchAll();
}

// 3. Logique de mise à jour du prix
if (isset($_POST['valider_prix'])) {
    $id_produit = $_POST['id_produit'];
    $nouveau_prix = $_POST['nouveau_prix'];
    
    // Conserver l'ID de la famille pour garder la sélection active après le rechargement
    $id_famille_selectionnee = $_POST['id_famille']; 

    try {
        // Récupérer le nom exact du produit (nom_produit) pour le message de succès
        $stmtName = $bdd->prepare("SELECT nom_produit FROM produit WHERE id_produit = ?");
        $stmtName->execute([$id_produit]);
        $produitInfo = $stmtName->fetch();
        $nom_produit = $produitInfo['nom_produit']; 

        // Mettre à jour le prix dans la base de données
        $sql = "UPDATE produit SET prix = ? WHERE id_produit = ?";
        $stmt = $bdd->prepare($sql);
        $stmt->execute([$nouveau_prix, $id_produit]);

        // Message de succès personnalisé avec le nom dynamique du produit
        $message_success = "Le prix de <strong>" . htmlspecialchars($nom_produit) . "</strong> a été mis à jour avec succès !";
    } catch (Exception $e) {
        $message_erreur = "Erreur : " . $e->getMessage();
    }
}

// 4. Charger la vue
require_once '../views/admin_update_price_view.php';
?>