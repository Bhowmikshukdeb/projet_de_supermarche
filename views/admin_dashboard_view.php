<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - Administration</title>
    <link rel="stylesheet" href="../public/style.css?v=2">
</head>
<body>
    <div class="box admin-box">
        <h1 class="text-danger">Espace Administration</h1>
        
        <div class="alert alert-success admin-welcome">
            <h2 class="welcome-title">Bonjour, <?php echo htmlspecialchars($nom_admin); ?> !</h2>
            <p class="welcome-text">Vous êtes connecté avec le rôle : <strong><?php echo htmlspecialchars($role_admin); ?></strong></p>
        </div>

        <div class="admin-panel">
            
            <?php if ($role_admin === 'editer_prix'): ?>
                <h3 class="text-primary">Mettre à jour les prix</h3>
                <p>Bienvenue Madame Justepris. Ici, vous pouvez modifier le prix des produits existants.</p>
                <button class="btn-primary" onclick="window.location.href='AdminUpdatePriceController.php'">Accéder à la mise à jour</button>
            <?php elseif ($role_admin === 'ajouter_produit'): ?>
                <h3 class="text-success">Enregistrer un nouveau produit</h3>
                <p>Bienvenue Monsieur Newprod. Ici, vous pouvez ajouter de nouveaux articles dans le supermarché.</p>
                <button class="btn-primary btn-success" onclick="window.location.href='AdminAddProductController.php'">Ajouter un produit</button>

            <?php elseif ($role_admin === 'supprimer_produit'): ?>
                <h3 class="text-danger">Supprimer un produit</h3>
                <p>Bienvenue Monsieur Suppression. Ici, vous pouvez retirer des articles de la base de données.</p>
                <button class="btn-primary btn-danger" onclick="window.location.href='AdminDeleteProductController.php'">Supprimer un produit</button>

            <?php endif; ?>

        </div>

        <div class="logout-section">
            <button class="btn-secondary" onclick="window.location.href='AdminLogoutController.php'">Se déconnecter</button>
        </div>
    </div>
</body>
</html>