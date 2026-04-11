<?php
// MotDePasseOublieController.php - Gère la réinitialisation du mot de passe
session_start();
require_once '../config/connexion.php';

$erreur = "";
$success = "";

if (isset($_POST['valider'])) {
    $nom = trim($_POST['nom']);
    $mot_magique = trim($_POST['mot_magique']);
    $nouveau_mdp = $_POST['nouveau_mdp'];
    $confirm_mdp = $_POST['confirm_mdp'];

    // 1. Vérifier si les deux mots de passe correspondent
    if ($nouveau_mdp !== $confirm_mdp) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } else {
        // 2. Vérifier la robustesse du mot de passe (Regex)
        $majuscule = preg_match('@[A-Z]@', $nouveau_mdp);
        $minuscule = preg_match('@[a-z]@', $nouveau_mdp);
        $chiffre   = preg_match('@[0-9]@', $nouveau_mdp);
        $special   = preg_match('@[^\w]@', $nouveau_mdp);

        if (!$majuscule || !$minuscule || !$chiffre || !$special || strlen($nouveau_mdp) < 8) {
            $erreur = "Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.";
        } else {
            try {
                $bdd = getBdd();
                // 3. Chercher l'utilisateur et son mot magique dans la BDD
                $sql = "SELECT id_adherent, mot_magique FROM adherent WHERE nom = ?";
                $stmt = $bdd->prepare($sql);
                $stmt->execute([$nom]);
                $client = $stmt->fetch();

                // 4. Si l'utilisateur existe et que le mot magique correspond
                if ($client && $client['mot_magique'] === $mot_magique) {
                    
                    // 5. On hache le nouveau mot de passe et on met à jour
                    $mdp_hash = password_hash($nouveau_mdp, PASSWORD_DEFAULT);
                    $sqlUpdate = "UPDATE adherent SET mot_de_passe = ? WHERE id_adherent = ?";
                    $stmtUpdate = $bdd->prepare($sqlUpdate);
                    $stmtUpdate->execute([$mdp_hash, $client['id_adherent']]);

                    $success = "Votre mot de passe a été réinitialisé avec succès ! Vous pouvez maintenant vous connecter.";
                } else {
                    $erreur = "Nom d'utilisateur ou mot magique incorrect.";
                }
            } catch (Exception $e) {
                $erreur = "Erreur de base de données : " . $e->getMessage();
            }
        }
    }
}

// Charger la vue
require_once '../views/mot_de_passe_oublie_view.php';
?>