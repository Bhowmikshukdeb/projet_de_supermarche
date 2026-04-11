<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié</title>
    <link rel="stylesheet" href="../public/style.css?v=7">
</head>
<body>
    <div class="box">
        <h1 class="text-primary">Réinitialiser le mot de passe</h1>
        
        <?php if (!empty($success)): ?>
            <div style="padding: 15px; background-color: #d4edda; border: 2px solid #28a745; border-radius: 5px; text-align: center; margin-bottom: 20px;">
                <h3 style="color: #155724;"><?php echo $success; ?></h3>
                <br>
                <button class="btn-success" onclick="window.location.href='ConnexionController.php'">Aller à la connexion</button>
            </div>
        <?php else: ?>
            
            <?php if (!empty($erreur)): ?>
                <p style="color: red; font-weight: bold; text-align: center; background: #f8d7da; padding: 10px; border-radius: 5px; border: 1px solid #f5c6cb;"><?php echo $erreur; ?></p>
            <?php endif; ?>

            <p style="font-size: 14px; margin-bottom: 25px; text-align: center; color: #555;">
                Veuillez entrer votre nom d'utilisateur et votre mot magique pour créer un nouveau mot de passe.
            </p>

            <form action="../controllers/MotDePasseOublieController.php" method="POST" class="align-form">
                
                <div class="input-group">
                    <label>Nom d'utilisateur</label>
                    <input type="text" name="nom" required>
                </div>
                
                <div class="input-group">
                    <label>Mot Magique</label>
                    <input type="text" name="mot_magique" placeholder="Votre mot secret" required>
                </div>

                <div class="input-group">
                    <label>Nouveau mot de passe</label>
                    <input type="password" name="nouveau_mdp" required 
                           pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W]).{8,}" 
                           title="Au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.">
                </div>

                <div class="input-group">
                    <label>Confirmer le mot de passe</label>
                    <input type="password" name="confirm_mdp" required>
                </div>

                <div class="btn-group" style="margin-top: 25px; text-align: center;">
                    <button type="button" class="btn-secondary" onclick="window.location.href='ConnexionController.php'">Annuler</button>
                    <button type="submit" class="btn-primary" name="valider">Réinitialiser</button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>