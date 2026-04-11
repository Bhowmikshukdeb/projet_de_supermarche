<?php
session_start(); // Indispensable pour utiliser $_SESSION

require_once '../models/ProduitModel.php';

// 1. Logique intelligente pour trouver l'ID de la famille
if (isset($_GET['id_famille']) && !empty($_GET['id_famille'])) {
    // L'utilisateur arrive depuis la page Famille : on sauvegarde l'ID en session
    $id_famille = $_GET['id_famille'];
    $_SESSION['id_famille'] = $id_famille; 

} elseif (isset($_SESSION['id_famille'])) {
    // L'utilisateur revient de la facture : on récupère l'ID sauvegardé en session
    $id_famille = $_SESSION['id_famille'];

} else {
    // Si on ne trouve l'ID nulle part
    die("<h1 style='color:red; text-align:center;'>Erreur : Aucune famille sélectionnée.</h1>");
}

// 2. On récupère les produits avec l'ID trouvé et on charge la vue
$produits = getProduitsByFamille($id_famille);
require_once '../views/produit_view.php';
?>