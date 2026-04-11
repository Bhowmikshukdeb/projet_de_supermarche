<?php
// InscriptionController.php - Gère l'inscription des nouveaux adhérents
session_start();
require_once '../config/connexion.php';

$message_erreur = "";
$message_success = "";

if (isset($_POST['valider'])) {
    // Récupération et nettoyage des données du formulaire
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $adresse = trim($_POST['adresse']);
    $ville = trim($_POST['ville']);
    $code_postal = trim($_POST['code_postal']);
    $mdp = $_POST['mdp'];
    $confirm_mdp = $_POST['confirm_mdp'];
    $date_naissance = $_POST['date_naissance'];
    $mot_magique = trim($_POST['mot_magique']);

    // 1. Vérifier si les deux mots de passe correspondent
    if ($mdp !== $confirm_mdp) {
        $message_erreur = "Erreur : Les mots de passe ne correspondent pas.";
    } else {
        // 2. BACKEND SECURITY : Vérification des conditions du mot de passe
        $majuscule = preg_match('@[A-Z]@', $mdp);
        $minuscule = preg_match('@[a-z]@', $mdp);
        $chiffre   = preg_match('@[0-9]@', $mdp);
        $special   = preg_match('@[^\w]@', $mdp); // Cherche un caractère spécial

        if (!$majuscule || !$minuscule || !$chiffre || !$special || strlen($mdp) < 8) {
            $message_erreur = "Erreur de sécurité : Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.";
        } else {
            // 3. Si tout est bon, on sécurise (hache) le mot de passe
            $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);

            try {
                $bdd = getBdd();
                
                // 4. Insertion dans la base de données (Table adherent)
                $sql = "INSERT INTO adherent (nom, prenom, adresse, code_postal, ville, mot_de_passe, date_naissance, mot_magique) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $bdd->prepare($sql);
                $stmt->execute([$nom, $prenom, $adresse, $code_postal, $ville, $mdp_hash, $date_naissance, $mot_magique]);

                $message_success = "Votre compte a été créé avec succès !";
            } catch (Exception $e) {
                $message_erreur = "Erreur lors de l'inscription dans la base de données : " . $e->getMessage();
            }
        }
    }
}

// Charger la vue
require_once '../views/inscription_view.php';
?>