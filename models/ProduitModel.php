<?php
require_once '../config/connexion.php';

// Fonction pour récupérer les produits
function getProduitsByFamille($id_famille) {
    $bdd = getBdd();
    
    // Préparer la requête sécurisée
    $sql = 'SELECT * FROM produit WHERE id_famille = :id';
    $requete = $bdd->prepare($sql);
    
    // Exécuter la requête avec l'ID reçu
    $requete->execute(['id' => $id_famille]);
    
    return $requete->fetchAll();
}


function getProduitById($id_produit) {
    $bdd = getBdd();
    $sql = 'SELECT * FROM produit WHERE id_produit = :id';
    $requete = $bdd->prepare($sql);
    $requete->execute(['id' => $id_produit]);
    return $requete->fetch();
}