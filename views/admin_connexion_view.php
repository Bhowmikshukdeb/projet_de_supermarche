<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Admin - Supermarché</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>
    <div class="box">
        <h1 style="color: #dc3545;">Espace Administration</h1>
        <h2>Identification du personnel</h2>

        <?php if (!empty($erreur)): ?>
            <div class="alert alert-danger">
                <strong><?php echo $erreur; ?></strong>
            </div>
        <?php endif; ?>

        <form action="../controllers/AdminConnexionController.php" method="POST">
            <div class="input-group">
                <label>Votre nom d'utilisateur</label>
                <input type="text" name="nom" required>
            </div>
            
            <div class="input-group">
                <label>Votre mot de passe</label>
                <input type="password" name="mdp" required>
            </div>

            <div class="btn-group" style="margin-top: 25px;">
                <button type="button" class="btn-secondary" onclick="window.location.href='AccueilController.php'">Annuler</button>
                <button type="submit" class="btn-primary" name="valider">Valider</button>
            </div>
        </form>
    </div>
</body>
</html>