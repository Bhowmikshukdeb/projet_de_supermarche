<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supermarché AutoDrive 2.0</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>
    <div class="box" style="max-width: 800px;">
        <h1>Accueil: Bienvenue dans notre supermarché AutoDrive 2.0</h1>
        <h2>Page d'accueil</h2>

        <div class="btn-group-vertical">
            <button onclick="window.location.href='FamilleController.php'">Passer une commande</button>
            <button onclick="window.location.href='ConnexionController.php'">Accéder à votre compte</button>
            <button onclick="window.location.href='InscriptionController.php'">Inscrivez vous et découvrez les avantages de la carte fidélité</button>
            <button onclick="window.location.href='AdminConnexionController.php'">Gestion de la base de données</button>
        </div>
    </div>
    <script src="../public/script.js"></script>
</body>
</html>