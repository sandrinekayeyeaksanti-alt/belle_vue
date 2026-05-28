-- Script de création de la base de données et des tables pour l'école Belle Vue

-- 1. Création de la base de données
CREATE DATABASE IF NOT EXISTS bellevue_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bellevue_db;

-- 2. Création de la table des classes
CREATE TABLE IF NOT EXISTS classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    niveau VARCHAR(50) NOT NULL,
    option_nom VARCHAR(100) DEFAULT 'Générale'
);

-- 3. Création de la table des élèves
CREATE TABLE IF NOT EXISTS eleves (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    post_nom_prenom VARCHAR(150) NOT NULL,
    lieu_date_naissance VARCHAR(150) NOT NULL,
    sexe ENUM('M', 'F') NOT NULL,
    classe_id INT DEFAULT NULL,
    ecole_provenance VARCHAR(150) DEFAULT NULL,
    tuteur_nom VARCHAR(150) NOT NULL,
    tuteur_tel VARCHAR(50) NOT NULL,
    tuteur_email VARCHAR(150) DEFAULT NULL,
    tuteur_adresse VARCHAR(255) NOT NULL,
    code_pin VARCHAR(255) NOT NULL,
    statut_paiement VARCHAR(50) DEFAULT 'En attente',
    statut_inscription ENUM('En attente', 'Validé', 'Refusé') DEFAULT 'En attente',
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (classe_id) REFERENCES classes(id) ON DELETE SET NULL
);

-- 4. Création de la table des administrateurs et personnel
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('prefet', 'secretariat', 'enseignant', 'admin') DEFAULT 'admin',
    nom_complet VARCHAR(150) DEFAULT NULL,
    classe_id INT DEFAULT NULL, -- Pour les enseignants
    FOREIGN KEY (classe_id) REFERENCES classes(id) ON DELETE SET NULL
);

-- 5. Création de la table des cours
CREATE TABLE IF NOT EXISTS cours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    classe_id INT NOT NULL,
    enseignant_id INT DEFAULT NULL,
    FOREIGN KEY (classe_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (enseignant_id) REFERENCES admins(id) ON DELETE SET NULL
);

-- 6. Création de la table des bulletins
CREATE TABLE IF NOT EXISTS bulletins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    eleve_id INT NOT NULL,
    periode VARCHAR(100) NOT NULL,
    points_obtenus INT NOT NULL,
    points_max INT NOT NULL,
    pourcentage DECIMAL(5, 2) NOT NULL,
    statut VARCHAR(50) NOT NULL,
    FOREIGN KEY (eleve_id) REFERENCES eleves(id) ON DELETE CASCADE
);

-- 7. Création de la table des présences
CREATE TABLE IF NOT EXISTS presences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    eleve_id INT NOT NULL,
    date_presence DATE NOT NULL,
    statut ENUM('Présent', 'Absent', 'Justifié') NOT NULL,
    commentaire TEXT,
    FOREIGN KEY (eleve_id) REFERENCES eleves(id) ON DELETE CASCADE
);

-- Insertion des classes par défaut (Noms simplifiés sans accents pour éviter les erreurs d'encodage)
INSERT IGNORE INTO classes (nom, niveau, option_nom) VALUES 
-- Maternelle
('1ere Maternelle', 'Maternelle', 'Generale'),
('2eme Maternelle', 'Maternelle', 'Generale'),
('3eme Maternelle', 'Maternelle', 'Generale'),

-- Primaire
('1ere Primaire', 'Primaire', 'Generale'),
('2eme Primaire', 'Primaire', 'Generale'),
('3eme Primaire', 'Primaire', 'Generale'),
('4eme Primaire', 'Primaire', 'Generale'),
('5eme Primaire', 'Primaire', 'Generale'),
('6eme Primaire', 'Primaire', 'Generale'),

-- Secondaire (Education de Base)
('7eme', 'Secondaire', 'Generale'),
('8eme', 'Secondaire', 'Generale'),

-- Humanités / Secondaire avec Options
('1ere Humanites', 'Secondaire', 'Literaire'),
('2eme Humanites', 'Secondaire', 'Literaire'),
('3eme Humanites', 'Secondaire', 'Literaire'),
('4eme Humanites', 'Secondaire', 'Literaire'),

('1ere Humanites', 'Secondaire', 'HP'),
('2eme Humanites', 'Secondaire', 'HP'),
('3eme Humanites', 'Secondaire', 'HP'),
('4eme Humanites', 'Secondaire', 'HP'),

('1ere Humanites', 'Secondaire', 'Scientifique'),
('2eme Humanites', 'Secondaire', 'Scientifique'),
('3eme Humanites', 'Secondaire', 'Scientifique'),
('4eme Humanites', 'Secondaire', 'Scientifique'),

('1ere Humanites', 'Secondaire', 'Biologie Chimie'),
('2eme Humanites', 'Secondaire', 'Biologie Chimie'),
('3eme Humanites', 'Secondaire', 'Biologie Chimie'),
('4eme Humanites', 'Secondaire', 'Biologie Chimie'),

('1ere Humanites', 'Secondaire', 'Commercial et Gestion'),
('2eme Humanites', 'Secondaire', 'Commercial et Gestion'),
('3eme Humanites', 'Secondaire', 'Commercial et Gestion'),
('4eme Humanites', 'Secondaire', 'Commercial et Gestion'),

('1ere Humanites', 'Secondaire', 'Technique'),
('2eme Humanites', 'Secondaire', 'Technique'),
('3eme Humanites', 'Secondaire', 'Technique'),
('4eme Humanites', 'Secondaire', 'Technique'),

('1ere Humanites', 'Secondaire', 'Hotellerie'),
('2eme Humanites', 'Secondaire', 'Hotellerie'),
('3eme Humanites', 'Secondaire', 'Hotellerie'),
('4eme Humanites', 'Secondaire', 'Hotellerie');

-- (Optionnel) Insertion d'un élève de test
-- Note: classe_id 1 correspond à '1ère Secondaire A'
-- code_pin par défaut: 1234 (hashé: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi)
INSERT INTO eleves (nom, post_nom_prenom, lieu_date_naissance, sexe, classe_id, tuteur_nom, tuteur_tel, tuteur_adresse, statut_paiement, code_pin) 
VALUES ('Mutombo', 'Kanda Emmanuel', 'Lubumbashi, 12/05/2012', 'M', 1, 'Jean Mutombo', '+243990000000', 'Q/Makutano', 'Payé', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); 

-- Insertion d'un bulletin de test
INSERT INTO bulletins (eleve_id, periode, points_obtenus, points_max, pourcentage, statut)
VALUES (1, '1er Semestre', 1080, 1500, 72.00, 'Admis en classe sup.');
