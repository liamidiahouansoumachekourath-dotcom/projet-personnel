-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 04 juin 2026 à 14:50
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `essaiebdd`
--

-- --------------------------------------------------------

--
-- Structure de la table `article`
--

CREATE TABLE `article` (
  `code_article` int(11) NOT NULL,
  `design` varchar(14) NOT NULL,
  `prix` decimal(10,0) NOT NULL,
  `catégorie` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `article`
--

INSERT INTO `article` (`code_article`, `design`, `prix`, `catégorie`) VALUES
(1, 'Canon EOS ', 329, 'autre'),
(2, 'Portable Dell', 1715, 'autre'),
(3, 'Fil électrique', 15000, 'electronique'),
(4, 'Nikon F80', 4790, 'autre'),
(5, 'Poisson', 15000, 'autre'),
(6, 'Robe', 25000, 'vetement');

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

CREATE TABLE `clients` (
  `id_client` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `age` int(11) NOT NULL DEFAULT 0,
  `adresse` varchar(255) NOT NULL DEFAULT '',
  `ville` varchar(100) NOT NULL DEFAULT '',
  `mail` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id_client`),
  UNIQUE KEY `mail_unique` (`mail`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `clients`
--

-- Aucune donnée client d'exemple incluse pour éviter les doublons d'emails et garantir le nouveau schéma sécurisé.

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

CREATE TABLE `commande` (
  `id_comm` int(11) NOT NULL,
  `date` date NOT NULL,
  `id_client` int(11) NOT NULL,
  `montant` decimal(20,0) NOT NULL,
  `status` enum('en cours','livré') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `contenir`
--

CREATE TABLE `contenir` (
  `id_comm` int(11) NOT NULL,
  `code_article` int(11) NOT NULL,
  `qte_comm` int(11) NOT NULL,
  `prix_unitaire` int(11) NOT NULL,
  `id_contenir` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `paiement`
--

CREATE TABLE `paiement` (
  `id_paiement` bigint(11) NOT NULL,
  `montant` decimal(20,0) NOT NULL,
  `status` enum('en attente','payé') NOT NULL,
  `reference` int(15) NOT NULL,
  `methode` enum('MTN','Moov','Celtics') NOT NULL,
  `id_comm` int(11) NOT NULL,
  `date_creation` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `nom_user` varchar(11) NOT NULL,
  `prenom_user` varchar(25) NOT NULL,
  `contact` int(11) NOT NULL,
  `login` varchar(10) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id_user`, `nom_user`, `prenom_user`, `contact`, `login`, `password`) VALUES
(7, 'EDORH', 'Fulgence', 68910396, 'EDORH', '$2y$10$fuzFhK4/uqJ'),
(8, 'EDORH', 'Fulgence', 168910396, 'EDORH', '$2y$10$3Ql.dg/GkJ5'),
(9, 'D', 'A', 2345678, 'miganissa3', '$2y$10$.Jrfomwo0Zj'),
(10, 'EDORH', 'Fulgence', 168910396, 'Edorh', '$2y$10$irqyz74j1OD'),
(11, 'COMLAN', 'Benie', 168910390, 'Spera', '$2y$10$oXwPCuDZ3QN1xVW8mknzEupYppnZmLjsCLFzw/GiOLjTPq8NGEtFS'),
(12, 'AZE', 'Mia', 99788776, 'stely', '$2y$10$BsZNjvqTYWZhkc7LPesMxeu5TmcJVZSuIJo2cNC.aKnuMh2pXNT9i'),
(13, 'LIAMIDI', 'Mayane', 168910347, 'Yane', '$2y$10$2f2PCzSoT75lJsxVstYQV.KBB2ngQlsajYfb4Mxjr0L84LxZx6ANu'),
(14, 'jbtcho@gmai', 'jb', 2147483647, 'jb', '$argon2id$v=19$m=65536,t=4,p=1$dklGNXlFeGFGVDRxOE53UA$xhGrG5APvrVcpnKcg2mAR5CjDvjniFN+YBxkdo+4WmQ'),
(15, 'GODSON', 'Jean', 2147483647, 'JBLG', '$argon2id$v=19$m=65536,t=4,p=1$VjBxY3BvcWVieTYxOVlwWA$tcf0IBdH9uhDzSWfsvcmHBf8IP6deRNGghKBbFTt7lM');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `article`
--
ALTER TABLE `article`
  ADD PRIMARY KEY (`code_article`);

--
-- Index pour la table `clients`
--
-- La clé primaire est déjà définie dans la déclaration CREATE TABLE.

--
-- Index pour la table `commande`
--
ALTER TABLE `commande`
  ADD PRIMARY KEY (`id_comm`),
  ADD KEY `id_client` (`id_client`);

--
-- Index pour la table `contenir`
--
ALTER TABLE `contenir`
  ADD PRIMARY KEY (`id_contenir`),
  ADD UNIQUE KEY `id_comm` (`id_comm`),
  ADD KEY `id_article` (`code_article`);

--
-- Index pour la table `paiement`
--
ALTER TABLE `paiement`
  ADD PRIMARY KEY (`id_paiement`),
  ADD UNIQUE KEY `momo` (`reference`),
  ADD KEY `id_comm` (`id_comm`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `article`
--
ALTER TABLE `article`
  MODIFY `code_article` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `clients`
--
ALTER TABLE `clients`
  MODIFY `id_client` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `commande`
--
ALTER TABLE `commande`
  MODIFY `id_comm` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `contenir`
--
ALTER TABLE `contenir`
  MODIFY `id_contenir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT pour la table `paiement`
--
ALTER TABLE `paiement`
  MODIFY `id_paiement` bigint(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commande`
--
ALTER TABLE `commande`
  ADD CONSTRAINT `commande_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id_client`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `contenir`
--
ALTER TABLE `contenir`
  ADD CONSTRAINT `contenir_ibfk_1` FOREIGN KEY (`code_article`) REFERENCES `article` (`code_article`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `paiement`
--
ALTER TABLE `paiement`
  ADD CONSTRAINT `paiement_ibfk_1` FOREIGN KEY (`id_comm`) REFERENCES `commande` (`id_comm`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
