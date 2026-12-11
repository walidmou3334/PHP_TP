CREATE DATABASE IF NOT EXISTS husa_store_crud
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE husa_store_crud;

CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    categorie VARCHAR(100) NOT NULL,
    prix DECIMAL(10,2) NOT NULL CHECK (prix >= 0),
    stock INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO produits (nom, description, categorie, prix, stock)
VALUES
('Maillot domicile HUSA', 'Maillot rouge et blanc', 'Maillots', 299.00, 25),
('Maillot extérieur HUSA', 'Maillot extérieur', 'Maillots', 279.00, 15),
('Écharpe HUSA', 'Écharpe rouge et blanche', 'Accessoires', 89.00, 40),
('Casquette HUSA', 'Casquette pour supporters', 'Casquettes', 119.00, 30),
('Drapeau HUSA', 'Drapeau du Hassania Agadir', 'Accessoires', 69.00, 20);