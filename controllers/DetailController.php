<?php
// Inclure le modèle pour accéder aux données
require_once '../models/DetailModel.php';

// Vérifier si l'identifiant du produit est présent dans l'URL
if (isset($_GET['id_produit']) && !empty($_GET['id_produit'])) {
    $id_produit = $_GET['id_produit'];
    
    // Appeler le modèle pour récupérer les infos du produit
    $produit = getDetailProduit($id_produit);
    
    if ($produit) {
        // Si le produit existe, charger la vue des détails
        require_once '../views/detail_view.php';
    } else {
        // Message d'erreur si le produit n'existe pas
        echo "Désolé, ce produit n'existe pas dans notre base.";
    }
} else {
    // Message d'erreur si l'ID est manquant
    echo "Erreur : Identifiant du produit manquant.";
}
