<?php
// AdminDeleteProductController.php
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

// 3. Logique de suppression du produit
if (isset($_POST['valider_suppression'])) {
    $id_produit = $_POST['id_produit'];
    $id_famille_selectionnee = $_POST['id_famille'];

    try {
        // A. Récupérer le nom exact du produit AVANT de le supprimer (pour le message de succès)
        $stmtName = $bdd->prepare("SELECT nom_produit FROM produit WHERE id_produit = ?");
        $stmtName->execute([$id_produit]);
        $produitInfo = $stmtName->fetch();
        $nom_produit = $produitInfo['nom_produit']; 

        // B. Supprimer le produit de la base de données
        $sql = "DELETE FROM produit WHERE id_produit = ?";
        $stmt = $bdd->prepare($sql);
        $stmt->execute([$id_produit]);

        // C. Message de succès personnalisé avec le nom du produit
        $message_success = "Le produit <strong>" . htmlspecialchars($nom_produit) . "</strong> a été supprimé avec succès !";
        
        // D. Mettre à jour la liste des produits après la suppression pour que le produit disparaisse du menu
        $stmtProd = $bdd->prepare("SELECT * FROM produit WHERE id_famille = ?");
        $stmtProd->execute([$id_famille_selectionnee]);
        $produits = $stmtProd->fetchAll();

    } catch (Exception $e) {
        // Si le produit est déjà dans une facture, la base de données bloquera la suppression (sécurité)
        $message_erreur = "Erreur lors de la suppression. Ce produit est peut-être lié à une facture existante. Détail : " . $e->getMessage();
    }
}

// 4. Charger la vue
require_once '../views/admin_delete_product_view.php';
?>