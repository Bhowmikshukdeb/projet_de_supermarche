<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supermarché 2.0</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>
    <div class="box">
        <h1>Bienvenue au supermarché 2.0</h1>
        <h2>Choix de la famille de produits</h2>

        <select size="5" id="familleSelect">
            <?php
            // Vérifier s'il y a des données dans la variable $familles
            if (!empty($familles)) {
                // Boucle pour afficher chaque famille de la base de données
                foreach ($familles as $famille) {
                    echo '<option value="' . $famille['id_famille'] . '">' . htmlspecialchars($famille['nom_famille']) . '</option>';
                }
            } else {
                echo '<option>Aucune famille trouvée</option>';
            }
            ?>
        </select>

        <div class="btn-group">
            <button id="btnRetour" onclick="window.location.href='AccueilController.php'">Retour</button>
    
            <button id="btnValider">Valider</button>
    
            <button id="btnAnnuler" onclick="window.location.href='AccueilController.php'">Annuler</button>
        </div>

    <script src="../public/script.js?v=2"></script>
</body>
</html>