<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - Supermarché</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>
    <div class="box inscription-box">
        <h1>Bienvenue au supermarché 2.0</h1>
        <h2>Inscription</h2>

        <?php if (!empty($message_erreur)): ?>
            <div class="alert alert-danger">
                <strong><?php echo $message_erreur; ?></strong>
                <br><br>
                <button class="btn-secondary" onclick="window.history.back()">Retour</button>
            </div>
        <?php endif; ?>

        <?php if (!empty($message_success)): ?>
            <div class="alert alert-success">
                <h2 class="success-title">Félicitations !</h2>
                <p class="success-text"><?php echo $message_success; ?></p>
                <p>Vous pouvez maintenant vous connecter à votre compte.</p>
                <br>
                <button class="btn-primary" onclick="window.location.href='AccueilController.php'">Aller à l'accueil</button>
            </div>
        
        <?php elseif (empty($message_erreur)): ?>
            <p class="inscription-subtitle">Veuillez saisir les informations vous concernant</p>

            <form action="../controllers/InscriptionController.php" method="POST">
                <div class="input-group">
                    <label>Votre Nom</label>
                    <input type="text" name="nom" required>
                </div>
                <div class="input-group">
                    <label>Votre prénom</label>
                    <input type="text" name="prenom" required>
                </div>
                <div class="input-group">
                    <label>Votre adresse</label>
                    <input type="text" name="adresse" required>
                </div>
                <div class="input-group">
                    <label>Votre ville</label>
                    <input type="text" name="ville" required>
                </div>
                <div class="input-group">
                    <label>Votre code postal</label>
                    <input type="text" name="code_postal" required>
                </div>
                <div class="input-group">
                    <label>Votre mot de passe</label>
                    <input type="password" name="mdp" required>
                </div>
                <div class="input-group">
                    <label>Confirmer MDP</label>
                    <input type="password" name="confirm_mdp" required 
                           pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W]).{8,}" 
                           title="Veuillez confirmer avec le même mot de passe.">
                </div>
                <div class="input-group">
                    <label>Votre Date de Naissance</label>
                    <input type="date" name="date_naissance" required>
                </div>
                <div class="input-group">
                    <label>Votre mot magique</label>
                    <input type="text" name="mot_magique" required>
                </div>

                <div class="btn-group inscription-btns">
                    <button type="button" class="btn-secondary" onclick="window.location.href='AccueilController.php'">Annuler</button>
                    <button type="submit" class="btn-primary" name="valider">Valider</button>
                </div>
            </form>
        <?php endif; ?>

    </div>

    <script src="../public/script.js"></script>
</body>
</html>