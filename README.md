# Projet CRUD PHP/JS

# Description
ce projet est une application web permettant de gérer des utilisateurs (CRUD: Create, Read, Use, Delete) avec authentification.
Le frontend est en HTML/CSS/JavaScript et le backend en PHP avec une base de donnée MySQL.
Le projet intègre également:
- Gestion des sessions pour l'authentification
- Login / Logout sécurisé
- Protection CSRF pour les formulaires
- Hash des mots de passe avec password_hash
- Vérifications côté serveur: mots de passe supérieur ou égal à 6 caractères et emails uniques

# Technologies utilisées
- Frontend: HTML, CSS, JavaScript (Fetch API)
- backend: PHP 8+ vanilla, PDO pour MySQL
- Base de données: MySQL
- Sécurité: Sessions PHP, CSRF token, password_hash

Aucun framework ou librairie externe.

# Installation
1- Cloner le projet dans votre serveur local
2- Créer la base de données avec la table users avec la structure suivante:

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

3- Vérifier les identifiants de connexion à la base de données dans les fichiers PHP.
4- Lancer le serveur local
5- Accéder à la page de login: login.html

# Structure du projet
/projet-crud/
├─ api/
│   ├─ auth.php
│   ├─ logout.php
│   └─ users.php
├─ public/
│     ├─ index.php
│     ├─ login.php
│     ├─ script.js
│     ├─ login.js
│     ├─ style.css
│ 
├─ .htaccess
└─ README.md

# Utilisation
1. Login
- Ouvrir login.php
- Saisir email et mot de passe
- Le CSRF token est automatqiuement envoyé avec le formulaire

2. CRUD utilisateurs
- Après connexion index.php s'ouvre
- Il est possible de:
    - créer un utilisateur
    - modifier un utilisateur
    - supprimer un utilisateur
- Les actions utilisent fetch() pour communiquer avec l'API users.php en POST avec CSRF token

3. Logout
- Cliquer sur le bouton de Déconnexion
- La session est détruite et redirection vers login.html

# Sécurité
- Tous les formulaires POST utilisent CSRF Token
- Les mots de passe sont hachés avant insertion dans la base
- Seuls les utilisateurs connectés peuvent accéder à l'API users.php

# Points à améliorer / futurs ajouts
- Gestion des rôles (admin / user)
- Pagination et recherche pour la liste utilisateurs
- Validation frontend pour les formuliares (JS)

# Notes
Le projet est volontairement très simple

# Captures d'écran de l'application
![presentation](public/assets/login.png)
![presentation](public/assets/panel.png)

