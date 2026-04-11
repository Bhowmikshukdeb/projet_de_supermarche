<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Espace Client</title>
    <link rel="stylesheet" href="../public/style.css?v=9">
</head>
<body>
    <div class="box">
        <h1 class="text-primary">Espace Client</h1>
        
        <?php if (!empty($message_success)): ?>
            <div style="padding: 10px; background-color: #d4edda; border: 1px solid #28a745; border-radius: 5px; color: #155724; margin-bottom: 15px;">
                <?php echo $message_success; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($message_erreur)): ?>
            <div style="padding: 10px; background-color: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px; color: #721c24; margin-bottom: 15px;">
                <?php echo $message_erreur; ?>
            </div>
        <?php endif; ?>

        <?php 
        // Vérifier si l'utilisateur a cliqué sur le bouton "Modifier"
        $mode_edition = isset($_GET['edit']) && $_GET['edit'] == 1; 
        ?>

        <?php if ($mode_edition): ?>
            <h2>Modifier mes informations</h2>
            <form action="../controllers/MonCompteController.php" method="POST" class="align-form">
                <div class="input-group">
                    <label>Votre Nom</label>
                    <input type="text" name="nom" value="<?php echo htmlspecialchars($client['nom']); ?>" required>
                </div>
                <div class="input-group">
                    <label>Votre adresse</label>
                    <input type="text" name="adresse" value="<?php echo htmlspecialchars($client['adresse']); ?>" required>
                </div>
                <div class="input-group">
                    <label>Votre ville</label>
                    <input type="text" name="ville" value="<?php echo htmlspecialchars($client['ville']); ?>" required>
                </div>
                <div class="input-group">
                    <label>Code postal</label>
                    <input type="text" name="code_postal" value="<?php echo htmlspecialchars($client['code_postal']); ?>" required>
                </div>
                <div class="input-group">
                    <label>Mot magique</label>
                    <input type="text" name="mot_magique" value="<?php echo htmlspecialchars($client['mot_magique']); ?>" required>
                </div>

                <div class="btn-group" style="text-align: center; margin-top: 20px;">
                    <button type="button" class="btn-secondary" onclick="window.location.href='MonCompteController.php'">Annuler</button>
                    <button type="submit" class="btn-primary" name="modifier_compte">Enregistrer</button>
                </div>
            </form>

        <?php else: ?>
            <h2>Mes Informations Personnelles</h2>
            <div class="align-form" style="margin-top: 20px;">
                <div class="input-group">
                    <label>Votre Nom :</label>
                    <div style="width: 55%; font-weight: 500; font-size: 16px;"><?php echo htmlspecialchars($client['nom']); ?></div>
                </div>
                <div class="input-group">
                    <label>Votre adresse :</label>
                    <div style="width: 55%; font-weight: 500; font-size: 16px;"><?php echo htmlspecialchars($client['adresse']); ?></div>
                </div>
                <div class="input-group">
                    <label>Votre ville :</label>
                    <div style="width: 55%; font-weight: 500; font-size: 16px;"><?php echo htmlspecialchars($client['ville']); ?></div>
                </div>
                <div class="input-group">
                    <label>Code postal :</label>
                    <div style="width: 55%; font-weight: 500; font-size: 16px;"><?php echo htmlspecialchars($client['code_postal']); ?></div>
                </div>
                <div class="input-group">
                    <label>Date de Naissance :</label>
                    <div style="width: 55%; font-weight: 500; font-size: 16px;"><?php echo htmlspecialchars($client['date_naissance']); ?></div>
                </div>
                <div class="input-group">
                    <label>Mot magique :</label>
                    <div style="width: 55%; font-weight: 500; font-size: 16px; color: #d9534f;">****** (Caché)</div>
                </div>
            </div>

            <div class="btn-group" style="text-align: center; margin-top: 25px;">
                <button type="button" class="btn-secondary" onclick="window.location.href='DeconnexionController.php'">🚪 Se déconnecter</button>
                
                <button type="button" class="btn-primary" onclick="window.location.href='MonCompteController.php?edit=1'">✏️ Modifier</button>
                <button type="button" class="btn-success" onclick="window.location.href='FamilleController.php'">🛒 Faire mes courses</button>
            </div>

            <hr style="margin: 30px 0; border: 1px solid #ddd;">

            <h3 style="color: #dc3545;">Zone de danger</h3>
            <p style="font-size: 13px; color: #555;">Attention, la suppression de votre compte est définitive. Vous perdrez tout votre historique.</p>
            
            <form action="../controllers/MonCompteController.php" method="POST" onsubmit="return confirm('Êtes-vous absolument sûr de vouloir supprimer votre compte ? Cette action est irréversible.');">
                <button type="submit" style="background-color: #dc3545; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; font-weight: bold;" name="supprimer_compte">🗑️ Supprimer mon compte</button>
            </form>
        <?php endif; ?>

    </div>
</body>
</html>