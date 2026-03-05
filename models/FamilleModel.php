<?php
// ajouter de connexion basse de donné
require_once '../config/connexion.php';


function getFamilles(){
    //commancer de db
    $bdd = getBdd();

    $sql = 'SELECT *FROM famille';
    $requete = $bdd->query($sql);

    $familles = $requete->fetchAll();

    return $familles;

}