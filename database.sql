CREATE DATABASE comparateur_db;

USE comparateur_db;

-- Table des vendeurs
CREATE TABLE vendeurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    ville VARCHAR(50)
);

-- Table des produits
CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    categorie VARCHAR(50)
);

-- Table des prix
CREATE TABLE prix (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT,
    vendeur_id INT,
    prix INT,
    FOREIGN KEY (produit_id) REFERENCES produits(id),
    FOREIGN KEY (vendeur_id) REFERENCES vendeurs(id)
);
