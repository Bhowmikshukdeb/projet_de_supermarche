<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supermarché 2.0</title>
    <link rel="stylesheet" href="../public/style.css?v=3">
</head>
<body>
    <div class="box admin-box">
        <h1 class="text-success">Bienvenue au supermarché 2.0</h1>
        <h2 class="admin-subtitle">Choix de la famille de produits</h2>

        <select size="5" id="familleSelect" class="form-control" style="margin-bottom: 20px;">
            <?php
            if (!empty($familles)) {
                foreach ($familles as $famille) {
                    echo '<option value="' . $famille['id_famille'] . '">' . htmlspecialchars($famille['nom_famille']) . '</option>';
                }
            } else {
                echo '<option>Aucune famille trouvée</option>';
            }
            ?>
        </select>

        <div class="btn-group">
            <button type="button" class="btn-secondary" onclick="window.location.href='AccueilController.php'">Retour</button>
    
            <button type="button" class="btn-primary btn-success" id="btnValider">Valider</button>
    
            <button type="button" class="btn-danger" onclick="window.location.href='AccueilController.php'">Annuler</button>
        </div>
    </div> <script src="../public/script.js?v=3"></script>
</body>
</html>