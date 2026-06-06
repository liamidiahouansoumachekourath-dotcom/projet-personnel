-- ============================================
-- Script de création de la base de données
-- ============================================

-- Créer la base de données
CREATE DATABASE IF NOT EXISTS articles_db;

-- Utiliser la base de données
USE articles_db;

-- ============================================
-- Créer la table articles
-- ============================================
CREATE TABLE IF NOT EXISTS articles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_article VARCHAR(50) UNIQUE NOT NULL,
    design VARCHAR(255) NOT NULL,
    categorie VARCHAR(100) NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_id_article (id_article),
    INDEX idx_categorie (categorie)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Insérer quelques données d'exemple (optionnel)
-- ============================================
-- INSERT INTO articles (id_article, design, categorie, prix) VALUES 
-- ('ART001', 'Design moderne', 'electronique', 25000),
-- ('ART002', 'Design classique', 'vetement', 15000);
