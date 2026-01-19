# Boutique Fruits et Legumes - Architecture MVC

Site e-commerce pour vendre des fruits et legumes avec architecture MVC

## Installation

### 1. Base de donnees

- Ouvrir phpMyAdmin
- Importer le fichier `database.sql`
- Ca va creer la base `boutique_fruits` avec les tables

### 2. Configuration

- Verifier `config/database.php` pour la connexion BDD
- Par defaut :
  - host: localhost
  - user: root
  - password: (vide)
  - database: boutique_fruits

### 3. Lancer le projet

- Mettre tout dans le dossier www (XAMPP/WAMP)
- Demarrer Apache et MySQL
- Aller sur http://localhost/ProjetTazio

## Compte test

Email: test@test.com
Mot de passe: password

## Fonctionalités

- Liste produits
- Detail produit
- Inscription
- Connexion
- Panier (ajouter, modifier, supprimer)
- Validation commande

## Architecture MVC

```
/
├── config/
│   └── database.php          (connexion BDD)
├── models/
│   ├── Produit.php           (modele produits)
│   ├── Utilisateur.php       (modele users)
│   ├── Panier.php            (modele panier)
│   └── Commande.php          (modele commandes)
├── controllers/
│   ├── ProduitController.php
│   ├── UtilisateurController.php
│   ├── PanierController.php
│   └── CommandeController.php
├── views/
│   ├── layouts/
│   │   ├── header.php
│   │   └── footer.php
│   ├── produits/
│   ├── utilisateurs/
│   ├── panier/
│   └── commande/
├── public/
│   └── css/
│       └── style.css
├── index.php                 (routeur principal)
├── database.sql
└── README.md
```

## Comment ca marche

- **index.php** : routeur qui gere les URL avec parametres GET (?page=xxx)
- **Models** : gestion des donnees (requetes SQL)
- **Controllers** : logique metier
- **Views** : affichage HTML

## Technologies

- PHP 7+
- MySQL
- Architecture MVC
- PDO pour la base de donnees
