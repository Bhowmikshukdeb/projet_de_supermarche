
# 🛒 Supermarché AutoDrive 2.0

> **Projet de fin d'études - BTS SIO (Option SLAM) **
> Application e-commerce développée en PHP natif avec une architecture MVC.

![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-003545?style=for-the-badge&logo=mariadb&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

## 📝 Description du projet

**AutoDrive 2.0** est une plateforme de commerce en ligne complète permettant aux clients de faire leurs courses via un système de "Drive". Ce projet a été pensé pour séparer clairement l'interface utilisateur de la logique métier (Modèle-Vue-Contrôleur) afin de garantir un code sécurisé, maintenable et évolutif.

Il intègre un espace client dynamique (avec un système de récupération de mot de passe par "Mot Magique") et un panel d'administration complet gérant différents niveaux de privilèges.

## ✨ Fonctionnalités principales

### 👤 Espace Client (Adhérent)
* **Création de compte** avec système de "Mot magique" pour la sécurité.
* **Authentification sécurisée** (mots de passe hachés via `password_hash`).
* **Gestion du profil (CRUD)** : Consultation, modification des données personnelles et suppression définitive du compte.
* **Parcours d'achat** : Sélection des catégories, choix des produits et quantités.
* **Facturation** : Génération automatique de factures PDF à la fin de la commande.

### ⚙️ Espace Administrateur (Employé)
* **Système de privilèges** : Séparation des rôles (Admin Produits, Admin Prix, Admin Suppression).
* **Gestion du catalogue** : Ajout de nouvelles catégories (Rayons) et de nouveaux produits.
* **Filtrage dynamique** : Recherche de produits par famille via soumission automatique de formulaire (JavaScript).
* **Mise à jour rapide** : Modification des prix en temps réel.

## 🏗️ Architecture Technique (MVC)

Le projet est structuré selon le patron de conception **MVC** pour une séparation stricte des responsabilités :

```text
📁 supermarche/
├── 📁 config/        # Connexion PDO à la base de données (connexion.php)
├── 📁 controllers/   # Logique métier et lien entre Modèles et Vues
├── 📁 models/        # (Optionnel) Requêtes SQL isolées
├── 📁 public/        # Ressources statiques (style.css, script.js, images)
└── 📁 views/         # Interfaces utilisateur (HTML/PHP, formulaires)
```

## 🚀 Installation et Déploiement local

Pour tester le projet sur votre machine locale via un serveur comme **XAMPP**, **WAMP** ou **MAMP** :

1. **Cloner le dépôt** dans le dossier de votre serveur web (ex: `C:/xampp/htdocs/`) :
   ```bash
   git clone [COLLE_ICI_LE_LIEN_DE_TON_REPO_GIT]
   cd supermarche
   ```

2. **Base de données** :
   * Ouvrez phpMyAdmin (ou votre client SQL).
   * Créez une base de données nommée `supermarche`.
   * Importez le fichier SQL fourni à la racine du projet (`bdd_supermarche.sql`).

3. **Lancement** :
   * Ouvrez votre navigateur web.
   * Accédez à l'URL : `http://localhost/supermarche/views/accueil_view.php`

## 🔐 Identifiants de test 

Pour faciliter l'évaluation du projet, voici des comptes pré-configurés :

**Compte Client :**
* Email / Identifiant : `[Ton_Email_De_Test]`
* Mot de passe : `[Ton_Mot_De_Passe_De_Test]`

**Compte Administrateur (Privilèges complets) :**
* Identifiant : `admin`
* Mot de passe : `[Mot_De_Passe_Admin]`

## 📊 Diagrammes et Conception

*(Vous trouverez les schémas complets dans le dossier `/docs` ou l'annexe E6)*
* **MLD (Modèle Logique de Données)** : Architecture relationnelle des 6 tables principales (adherent, produit, famille, facture, concerne, employe).
* **Diagramme de Cas d'Utilisation (UML)** : Cartographie des actions Client vs Employé.

---
👤 **Auteur :** Shukdeb BHOWMIK
🎓 **Cadre :** Épreuve E6 - BTS SIO SLAM (2026)
```

***

**Ce qu'il te reste à faire :**
1. Remplace les parties entre crochets `[...]` (comme ton lien Git, ou tes identifiants de test). C'est très important de donner des identifiants valides pour que le jury n'ait pas à chercher dans ta base de données pour tester ton site.
2. Si tu mets ton schéma UML ou ta base de données dans un dossier, indique-le bien.

C'est un README qui va droit au but, technique, et qui met en valeur tes choix d'architecture. Ça va faire très bonne impression.
