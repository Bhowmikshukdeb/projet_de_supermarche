// Sélection des éléments du DOM
const btnValider = document.getElementById('btnValider');
const familleSelect = document.getElementById('familleSelect');
const produitSelect = document.getElementById('produitSelect');

// Vérifier si le bouton Valider existe sur la page
if (btnValider) {
    btnValider.addEventListener('click', function() {
        
        // 1. Logique pour la page des Familles (Catégories)
        if (familleSelect) {
            const idFamille = familleSelect.value;
            if (idFamille !== "") {
                // Redirection vers la liste des produits
                window.location.href = 'ProduitController.php?id_famille=' + idFamille;
            } else {
                alert('Veuillez choisir une famille de produits.');
            }
        }
        
        // 2. Logique pour la page des Produits
        else if (produitSelect) {
            const idProduit = produitSelect.value;
            if (idProduit !== "") {
                // Redirection vers les détails du produit
                window.location.href = 'DetailController.php?id_produit=' + idProduit;
            } else {
                alert('Veuillez choisir un produit.');
            }
        }
    });
}

// Logique pour le bouton Annuler (si présent)
const btnAnnuler = document.getElementById('btnAnnuler');
if (btnAnnuler) {
    btnAnnuler.addEventListener('click', function() {
        // Retour au début (page des familles)
        window.location.href = 'FamilleController.php';
    });
}

document.addEventListener("DOMContentLoaded", function() {
    const btnValider = document.getElementById("btnValiderQuantite");
    
    // Si le bouton existe sur la page
    if (btnValider) {
        btnValider.addEventListener("click", function() {
            // Récupérer l'ID du produit et la quantité tapée par le client
            const idProduit = document.getElementById("produitIdHidden").value;
            const quantite = document.getElementById("quantiteInput").value;
            
            // Envoyer ces informations vers la page Facture
            const url = "FactureController.php?action=add&id_produit=" + idProduit + "&quantite=" + quantite;
            window.location.href = url;
        });
    }
});