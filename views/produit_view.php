<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Produits - Supermarché 2.0</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>
    <div class="box">
        <h1>Bienvenue au supermarché 2.0</h1>
        <h2>Choix du produit</h2>

        <select size="5" id="produitSelect">
            <?php
            // Vérifier s'il y a des produits
            if (!empty($produits)) {
                foreach ($produits as $produit) {
                    // Afficher le nom et le prix du produit
                    echo '<option value="' . $produit['id_produit'] . '">' . htmlspecialchars($produit['nom_produit']) . ' - ' . htmlspecialchars($produit['prix']) . ' €</option>';
                }
            } else {
                echo '<option>Aucun produit trouvé dans cette famille</option>';
            }
            ?>
        </select>

        <div class="btn-group">
            <button type="button" id="btnRetour" class="btn-secondary" onclick="window.location.href='FamilleController.php'">Retour</button>
            
            <button type="button" id="btnValider" class="btn-success">Valider</button>
        </div>
    </div>
    <script src="../public/script.js?v=3"></script>
</body>
</html>