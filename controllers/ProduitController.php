<?php
require_once '../models/ProduitModel.php';


if (isset($_GET['id_famille']) && !empty($_GET['id_famille'])) {
    $id_famille = $_GET['id_famille'];
    
    $produits = getProduitsByFamille($id_famille);
    
    require_once '../views/produit_view.php';
} else {
    echo "<h1>Erreur : Aucune famille sélectionnée.</h1>";
}
?>