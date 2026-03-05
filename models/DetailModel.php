<?php
// Inclure la connexion à la base de données
require_once '../config/connexion.php';

/**
 * Fonction pour récupérer les détails d'un produit spécifique
 * On utilise nom_famille au lieu de lib_famille
 */
function getDetailProduit($id_produit) {
    $bdd = getBdd();
    
    // Jointure entre produit et famille pour obtenir le nom de la catégorie
    $sql = 'SELECT p.*, f.nom_famille 
            FROM produit p 
            JOIN famille f ON p.id_famille = f.id_famille 
            WHERE p.id_produit = :id';
            
    $requete = $bdd->prepare($sql);
    $requete->execute(['id' => $id_produit]);
    
    // Retourne le produit avec les infos de sa famille
    return $requete->fetch();
}
