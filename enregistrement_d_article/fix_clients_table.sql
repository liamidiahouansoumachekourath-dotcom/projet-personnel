-- Fixe le schéma de la table clients pour ajouter un mot de passe sécurisé et une contrainte d'unicité sur l'email.
ALTER TABLE `clients`
  MODIFY `id_client` int(11) NOT NULL AUTO_INCREMENT,
  ADD COLUMN `password` varchar(255) NOT NULL AFTER `mail`;

ALTER TABLE `clients`
  ADD UNIQUE KEY `mail_unique` (`mail`);

-- Si nécessaire, corrigez la longueur des colonnes pour accepter des emails et adresses plus réalistes.
ALTER TABLE `clients`
  MODIFY `nom` varchar(50) NOT NULL,
  MODIFY `prenom` varchar(50) NOT NULL,
  MODIFY `adresse` varchar(255) NOT NULL DEFAULT '',
  MODIFY `ville` varchar(100) NOT NULL DEFAULT '';
