<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails et Quantité</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>
    <div class="box">
        <h1>Bienvenue au supermarché 2.0</h1>
        <h2>Choix de la quantité de produit sélectionné</h2>

        <h3 style="text-align: center; margin-bottom: 10px;">
            <?php echo htmlspecialchars($produit['nom_produit']); ?>
        </h3>

        <div class="img-container">
            <?php if (!empty($produit['image'])): ?>
                <img src="../public/img/<?php echo htmlspecialchars($produit['image']); ?>" alt="Photo du produit" class="product-img">
            <?php else: ?>
                <p class="no-img">PHOTO</p>
            <?php endif; ?>
        </div>

        <div class="quantite-container">
            <div class="input-group">
                <label>Prix unitaire (€) :</label>
                <input type="text" value="<?php echo htmlspecialchars($produit['prix']); ?>" readonly>
            </div>
            
            <div class="input-group">
                <label>Quantité souhaitée :</label>
                <input type="number" id="quantiteInput" name="quantite" min="1" value="1">
            </div>
            
            <input type="hidden" id="produitIdHidden" value="<?php echo htmlspecialchars($produit['id_produit']); ?>">
        </div>


        <div class="btn-group">
            <button class="btn-secondary" onclick="window.history.back()" id="btnRetour">Retour</button>
            
            <button class="btn-success" id="btnValiderQuantite">Valider</button>
            
            <button class="btn-danger" id="btnAnnuler" onclick="window.location.href='FamilleController.php'">Annuler</button>
        </div>
    </div>

    <script src="../public/script.js?v=4"></script>
</body>
</html>