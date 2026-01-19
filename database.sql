CREATE DATABASE IF NOT EXISTS boutique_fruits;

USE boutique_fruits;

CREATE TABLE categories (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nom VARCHAR(100) NOT NULL,
  description TEXT
);

CREATE TABLE utilisateurs (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) UNIQUE NOT NULL,
  mot_de_passe VARCHAR(255) NOT NULL,
  date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE produits (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nom VARCHAR(150) NOT NULL,
  description TEXT,
  prix DECIMAL(10,2) NOT NULL,
  image VARCHAR(255),
  categorie_id INT,
  FOREIGN KEY (categorie_id) REFERENCES categories(id)
);

CREATE TABLE paniers (
  id INT PRIMARY KEY AUTO_INCREMENT,
  utilisateur_id INT NOT NULL,
  produit_id INT NOT NULL,
  quantite INT NOT NULL DEFAULT 1,
  date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id),
  FOREIGN KEY (produit_id) REFERENCES produits(id)
);

CREATE TABLE commandes (
  id INT PRIMARY KEY AUTO_INCREMENT,
  utilisateur_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
  statut VARCHAR(50) DEFAULT 'en attente',
  FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);

INSERT INTO categories (nom, description) VALUES
('Fruits', 'Fruits frais de saison'),
('Legumes', 'Legumes du potager');

INSERT INTO produits (nom, description, prix, categorie_id) VALUES
('Pommes', 'Pommes rouge bien juteuse', 2.50, 1),
('Bananes', 'Bananes bio importé', 1.80, 1),
('Tomates', 'Tomates cerise fraiche', 3.20, 2),
('Carottes', 'Carottes du jardin', 1.50, 2),
('Oranges', 'Oranges pour jus', 2.90, 1),
('Salades', 'Salade verte croquante', 1.20, 2);

INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES
('Jean Dupont', 'test@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
