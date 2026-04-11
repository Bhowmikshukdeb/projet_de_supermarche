<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>
    <div class="box facture-box">
        <h1>Bienvenue au supermarché 2.0</h1>
        <h2>Facture :</h2>

        <div class="facture-header">
            <div class="facture-info">
                <p>Numéro facture : 1001</p>
                <p>Numéro client : 001</p>
                <p>Point client : 50</p>
                <p>Date facture : <?php echo date('d/m/Y'); ?></p>
            </div>
            <div class="store-info">
                <p><strong>Supermarché TrouveTout</strong></p>
                <p>15 place Jean Renoir</p>
                <p>93140 BONDY</p>
            </div>
        </div>

        <table class="facture-table">
            <thead>
                <tr>
                    <th>Nom du produit</th>
                    <th>Quantité</th>
                    <th>Prix HT</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($_SESSION['panier'])): ?>
                    <?php foreach ($_SESSION['panier'] as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['nom_produit']); ?></td>
                            <td class="center-text"><?php echo htmlspecialchars($item['quantite']); ?></td>
                            <td class="right-text"><?php echo htmlspecialchars($item['prix']); ?> €</td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="center-text">Votre panier est vide.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="facture-totals">
            <p>Total Hors taxes : <span><?php echo number_format($totalHT, 2); ?> €</span></p>
            <p>T V A (20%) : <span><?php echo number_format($tva, 2); ?> €</span></p>
            <p><strong>Total TTC : <span><?php echo number_format($totalTTC, 2); ?> €</span></strong></p>
        </div>

        <p class="merci-msg">Le supermarché Trouvetout vous remercie et vous souhaite bonne journée</p>

        <div class="btn-group facture-btns">
            <button type="button" class="btn-secondary" onclick="window.location.href='ProduitController.php?id_famille=<?php echo isset($_SESSION['id_famille']) ? $_SESSION['id_famille'] : ''; ?>'">Autre Produit</button>
            
            <button type="button" class="btn-secondary" onclick="window.location.href='FamilleController.php'">Autre Famille</button>
            <button type="button" class="btn-danger" onclick="window.location.href='FactureController.php?action=vider'">Annuler la commande</button>
            <button type="button" class="btn-primary" onclick="window.print()">Valider Imprimer</button>
        </div>
    </div>

    <script src="../public/script.js"></script>
</body>
</html>