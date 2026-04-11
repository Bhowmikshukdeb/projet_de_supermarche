# 🛒 Supermarché AutoDrive 2.0

> **Projet de fin d'études - BTS SIO (Option SLAM) - Épreuve E6**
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