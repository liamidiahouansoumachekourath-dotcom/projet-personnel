-- Création des tables pour le système de commandes
CREATE TABLE IF NOT EXISTS commande (
    id_comm INT AUTO_INCREMENT PRIMARY KEY,
    date DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_client INT NOT NULL,
    montant DECIMAL(10, 2) NOT NULL,
    status ENUM('en attente', 'confirmée', 'expédiée', 'livrée') DEFAULT 'en attente',
    FOREIGN KEY (id_client) REFERENCES client(id_client)
);

CREATE TABLE IF NOT EXISTS contenir (
    id_contenir INT AUTO_INCREMENT PRIMARY KEY,
    id_comm INT NOT NULL,
    code_article VARCHAR(50) NOT NULL,
    qte_comm INT NOT NULL,
    prix_unitaire DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (id_comm) REFERENCES commande(id_comm),
    FOREIGN KEY (code_article) REFERENCES article(code_article)
);

-- Index pour améliorer les performances
CREATE INDEX idx_commande_client ON commande(id_client);
CREATE INDEX idx_contenir_comm ON contenir(id_comm);
CREATE INDEX idx_contenir_article ON contenir(code_article);
