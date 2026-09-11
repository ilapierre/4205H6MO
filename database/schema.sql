-- Bookino
-- Création de la BD

CREATE SCHEMA IF NOT EXISTS bookino
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE bookino;

DROP TABLE IF EXISTS retraits_propositions;
DROP TABLE IF EXISTS commentaires;
DROP TABLE IF EXISTS votes;
DROP TABLE IF EXISTS livres;
DROP TABLE IF EXISTS auteurs;
DROP TABLE IF EXISTS membres;

CREATE TABLE membres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    courriel VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    est_admin BOOLEAN NOT NULL DEFAULT FALSE,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE auteurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    biographie TEXT
);

CREATE TABLE livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    resume TEXT,
    genre VARCHAR(50),
    auteur_id INT NOT NULL,
    statut ENUM('propose', 'vote_en_cours', 'lu') NOT NULL DEFAULT 'propose',
    date_lecture DATE NULL,
    image VARCHAR(255) NULL,
    FOREIGN KEY (auteur_id) REFERENCES auteurs(id)
);

CREATE TABLE votes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    membre_id INT NOT NULL,
    livre_id INT NOT NULL,
    date_vote DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (membre_id) REFERENCES membres(id),
    FOREIGN KEY (livre_id) REFERENCES livres(id),
    UNIQUE (membre_id, livre_id)
);

CREATE TABLE commentaires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    membre_id INT NOT NULL,
    livre_id INT NOT NULL,
    contenu TEXT NOT NULL,
    est_divulgation BOOLEAN NOT NULL DEFAULT FALSE,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (membre_id) REFERENCES membres(id),
    FOREIGN KEY (livre_id) REFERENCES livres(id)
);

CREATE TABLE retraits_propositions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    livre_id INT NOT NULL,
    admin_id INT NOT NULL,
    date_retrait DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    raison VARCHAR(255),
    FOREIGN KEY (livre_id) REFERENCES livres(id),
    FOREIGN KEY (admin_id) REFERENCES membres(id)
);
