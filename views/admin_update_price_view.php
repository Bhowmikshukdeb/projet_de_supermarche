<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mise à jour des prix - Admin</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>
    <div class="box facture-box">
        <h1 class="text-primary">Mettre à jour les prix</h1>
        <h3 class="admin-subtitle">Espace Madame Justepris</h3>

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

        <form action="../controllers/AdminUpdatePriceController.php" method="POST" class="align-form" style="margin-bottom: 25px; padding-bottom: 20px; border-bottom: 2px solid #eee;">
            <div class="input-group">
                <label>1. Choisir la catégorie</label>
                <select name="id_famille" onchange="this.form.submit()">
                    <option value="">-- Sélectionnez une famille --</option>
                    <?php foreach ($familles as $f): ?>
                        <option value="<?php echo $f['id_famille']; ?>" <?php echo ($id_famille_selectionnee == $f['id_famille']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($f['nom_famille']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>

        <?php if ($id_famille_selectionnee): ?>
            <form action="../controllers/AdminUpdatePriceController.php" method="POST" class="align-form">
                <input type="hidden" name="id_famille" value="<?php echo htmlspecialchars($id_famille_selectionnee); ?>">

                <div class="input-group">
                    <label>2. Sélectionner le produit</label>
                    <select name="id_produit" required>
                        <option value="">-- Quel produit modifier ? --</option>
                        <?php foreach ($produits as $p): ?>
                            <option value="<?php echo $p['id_produit']; ?>">
                                <?php echo htmlspecialchars($p['nom_produit']); ?> (Actuel : <?php echo number_format($p['prix'], 2); ?> €)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="input-group">
                    <label>3. Nouveau prix (€)</label>
                    <input type="number" step="0.01" name="nouveau_prix" placeholder="Ex: 5.99" required>
                </div>

                <div class="btn-group" style="text-align: center; margin-top: 20px;">
                    <button type="button" class="btn-secondary" onclick="window.location.href='AdminDashboardController.php'">Retour</button>
                    <button type="submit" name="valider_prix" class="btn-primary">Mettre à jour le prix</button>
                </div>
            </form>
        <?php else: ?>
            <p style="text-align: center; font-style: italic; color: #777;">Veuillez d'abord choisir une catégorie pour voir les produits.</p>
        <?php endif; ?>
    </div>
</body>
</html>