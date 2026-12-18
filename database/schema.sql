CREATE DATABASE IF NOT EXISTS `Gestion d’une école de langue` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `Gestion d’une école de langue`;
CREATE TABLE IF NOT EXISTS Etudiant (
    idEtudiant INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL, cin VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(254) NOT NULL UNIQUE, tel VARCHAR(30) NOT NULL,
    login VARCHAR(100) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL
);
CREATE TABLE IF NOT EXISTS admin (
    idAdmin INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(100) NOT NULL UNIQUE, email VARCHAR(254) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
CREATE TABLE IF NOT EXISTS Cours (
    idCours INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    langue VARCHAR(100) NOT NULL, niveau VARCHAR(30) NOT NULL,
    prix DECIMAL(10, 2) NOT NULL, dateDebut DATE NOT NULL, dateFin DATE NOT NULL,
    places_total INT UNSIGNED NOT NULL, places_restantes INT UNSIGNED NOT NULL
);
CREATE TABLE IF NOT EXISTS Inscription (
    idInscription INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idEtudiant INT UNSIGNED NOT NULL, idCours INT UNSIGNED NOT NULL,
    dateInscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('en attente', 'confirmé', 'annulé') NOT NULL DEFAULT 'en attente',
    paiement ENUM('non payé', 'payé') NOT NULL DEFAULT 'non payé',
    UNIQUE (idEtudiant, idCours),
    FOREIGN KEY (idEtudiant) REFERENCES Etudiant(idEtudiant),
    FOREIGN KEY (idCours) REFERENCES Cours(idCours)
);
