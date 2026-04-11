<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un produit - Administration</title>
    <link rel="stylesheet" href="../public/style.css?v=2">
</head>
<body>
    <div class="box admin-box">
        <h1 class="text-success">Enregistrer un nouveau produit</h1>
        <h2 class="admin-subtitle">Espace Monsieur Newprod</h2>

        <?php if (!empty($message_success)): ?>
            <div class="alert alert-success"><?php echo $message_success; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($message_erreur)): ?>
            <div class="alert alert-danger"><?php echo $message_erreur; ?></div>
        <?php endif; ?>

        <form action="../controllers/AdminAddProductController.php" method="POST" enctype="multipart/form-data">
            
            <div class="form-group">
                <label>Famille de produit</label>
                <select name="id_famille" required class="form-control">
                    <option value="">-- Sélectionnez une famille --</option>
                    <?php foreach ($familles as $famille): ?>
                        <option value="<?php echo $famille['id_famille']; ?>">
                            <?php echo htmlspecialchars($famille['nom_famille']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Nom du produit</label>
                <input type="text" name="nom_produit" required class="form-control">
            </div>

            <div class="form-group">
                <label>Prix (en €)</label>
                <input type="number" step="0.01" name="prix" required class="form-control">
            </div>

            <div class="form-group">
                <label>Image du produit (Optionnel)</label>
                <input type="file" name="image_produit" accept="image/png, image/jpeg, image/jpg" class="form-control">
            </div>

            <div class="form-actions">
                <button class="btn-primary" onclick="window.location.href='AdminAddFamilleController.php'"> Ajouter une catégorie</button>
                <button type="button" class="btn-secondary" onclick="window.location.href='AdminDashboardController.php'">Retour au tableau de bord</button>
                <button type="submit" class="btn-success" name="valider">Ajouter le produit</button>
            </div>
        </form>
    </div>
</body>
</html>