<?php
function getBdd() {
    $host = 'localhost';
    $dbname = 'supermarche';
    $user = 'root';
    $pass = 'Mypassword';
    $port = 5222;

    try {
        $bdd = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $pass);
        $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $bdd;
    } catch (Exception $e) {
        die('Error: ' . $e->getMessage());
    }
}