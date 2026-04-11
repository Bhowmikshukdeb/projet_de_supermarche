<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un rayon - Admin</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>
    <div class="box facture-box" style="max-width: 500px;">
        <h1 class="text-primary">Ajouter une catégorie</h1>
        <h3 class="admin-subtitle">Gestion des rayons</h3>

        <?php if (!empty($message_success)): ?>
            <div style="padding: 10px; background-color: #d4edda; border: 1px solid #28a745; border-radius: 5px; color: #155724; margin-bottom: 15px; text-align: center;">
                <?php echo $message_success; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($message_erreur)): ?>
            <div style="padding: 10px; background-color: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px; color: #721c24; margin-bottom: 15px; text-align: center;">
                <?php echo $message_erreur; ?>
            </div>
        <?php endif; ?>

        <form action="../controllers/AdminAddFamilleController.php" method="POST" class="align-form">
            
            <p style="text-align: center; font-size: 14px; color: #555; margin-bottom: 20px;">
                Créez un nouveau rayon (ex: Surgelés, Électronique, Vêtements) pour pouvoir y ajouter de nouveaux produits.
            </p>

            <div class="input-group">
                <label>Nom de la catégorie</label>
                <input type="text" name="nom_famille" placeholder="Ex: Produits Laitiers" required>
            </div>

            <div class="btn-group" style="text-align: center; margin-top: 25px;">
                <button type="button" class="btn-secondary" onclick="window.location.href='AdminDashboardController.php'">Retour</button>
                <button type="submit" name="ajouter_famille" class="btn-primary">➕ Créer le rayon</button>
            </div>
        </form>
    </div>
</body>
</html>