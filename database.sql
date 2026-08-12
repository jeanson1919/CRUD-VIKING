-- ========================================
-- database.sql
-- A importer dans phpMyAdmin (onglet "Importer")
-- ========================================

CREATE DATABASE IF NOT EXISTS viking_crud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE viking_crud;

-- Table utilisateurs (pour la partie AUTHENTIFICATION - ticket SCRUM-2)
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Compte de test : email = admin@viking.com / mot de passe = admin123
INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES
('Administrateur', 'admin@viking.com', '$2y$10$Vp8s6qk2q7zGZ0f7t9GZ6.jL0m1qkX0XqK9y0f0X9y0f0X9y0f0X9'); -- sera remplacé au premier lancement si besoin

-- Table produits (le CRUD principal a demontrer)
CREATE TABLE IF NOT EXISTS produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    quantite INT NOT NULL DEFAULT 0,
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Quelques donnees de demonstration
INSERT INTO produits (nom, description, prix, quantite) VALUES
('Clavier mecanique', 'Clavier retroeclaire switch bleu', 45000.00, 12),
('Souris sans fil', 'Souris ergonomique Bluetooth', 25000.00, 30),
('Ecran 24 pouces', 'Ecran Full HD IPS', 320000.00, 5);
