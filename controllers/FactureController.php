<?php
session_start();

require_once '../config/connexion.php';
require_once '../models/ProduitModel.php'; 

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// 4. Ajouter un produit au panier
if (isset($_GET['action']) && $_GET['action'] == 'add') {
    $id_produit = isset($_GET['id_produit']) ? intval($_GET['id_produit']) : 0;
    $quantite = isset($_GET['quantite']) ? intval($_GET['quantite']) : 1;

    if ($id_produit > 0 && $quantite > 0) {
        $details = getProduitById($id_produit);

        if ($details) {
            $produit_existe = false;
            
            
            foreach ($_SESSION['panier'] as &$item) {
                if ($item['id_produit'] == $id_produit) {
                    $item['quantite'] += $quantite; 
                    $produit_existe = true;
                    break;
                }
            }

            
            if (!$produit_existe) {
                $_SESSION['panier'][] = [
                    'id_produit' => $details['id_produit'],
                    'nom_produit' => $details['nom_produit'],
                    'prix' => $details['prix'],
                    'quantite' => $quantite
                ];
            }
        }
    }
    
    header("Location: FactureController.php");
    exit;
}

$totalHT = 0;
foreach ($_SESSION['panier'] as $item) {
    $totalHT += ($item['prix'] * $item['quantite']);
}
$tva = $totalHT * 0.20; 
$totalTTC = $totalHT + $tva;

require_once '../views/facture_view.php';


// --- Vider le panier (Annuler la commande) ---
if (isset($_GET['action']) && $_GET['action'] == 'vider') {
    $_SESSION['panier'] = []; 
    header("Location: FamilleController.php"); 
    exit;
}