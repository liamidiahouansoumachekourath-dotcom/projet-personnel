-- Augmenter la taille de la colonne password pour stocker les hash bcrypt (60+ caractères)
ALTER TABLE user MODIFY COLUMN password VARCHAR(255) NOT NULL;

-- Afficher la structure mise à jour
DESC user;