<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Supermarché</title>
    <link rel="stylesheet" href="../public/style.css?v=6"> 
</head>
<body>
    <div class="box">
        <h1 class="text-primary">Bienvenue au supermarché 2.0</h1>
        <h2>Identification</h2>

        <?php if (!empty($erreur)): ?>
            <p style="color: red; font-weight: bold; text-align: center; background: #f8d7da; padding: 10px; border-radius: 5px;"><?php echo $erreur; ?></p>
        <?php endif; ?>

        <form action="../controllers/ConnexionController.php" method="POST" class="align-form">
            
            <div class="input-group">
                <label>Votre nom d'utilisateur</label>
                <input type="text" name="nom" required>
            </div>
            
            <div class="input-group">
                <label>Votre mot de passe</label>
                <input type="password" name="mdp" required>
            </div>

            <div style="text-align: right; margin-top: -5px; margin-bottom: 20px;">
                <a href="../controllers/MotDePasseOublieController.php" style="color: #007bff; font-size: 14px; text-decoration: none;">Mot de passe oublié ?</a>
            </div>

            <div class="btn-group" style="text-align: center;">
                <button type="button" class="btn-secondary" onclick="window.location.href='AccueilController.php'">Annuler</button>
                <button type="submit" class="btn-success" name="valider">Valider</button>
            </div>
        </form>
    </div>
</body>
</html>