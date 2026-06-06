-- Ajouter les colonnes de paiement à la table commande
ALTER TABLE commande ADD COLUMN IF NOT EXISTS methode_paiement VARCHAR(50) DEFAULT 'non spécifié';
ALTER TABLE commande ADD COLUMN IF NOT EXISTS status_paiement ENUM('en attente', 'payée', 'annulée') DEFAULT 'en attente';
ALTER TABLE commande ADD COLUMN IF NOT EXISTS date_paiement DATETIME NULL;
ALTER TABLE commande ADD COLUMN IF NOT EXISTS reference_paiement VARCHAR(100) NULL;

-- Créer table pour l'historique des paiements
CREATE TABLE IF NOT EXISTS paiement (
    id_paiement INT AUTO_INCREMENT PRIMARY KEY,
    id_comm INT NOT NULL,
    montant DECIMAL(10, 2) NOT NULL,
    methode ENUM('carte_bancaire', 'mobile_money', 'virement') NOT NULL,
    status ENUM('en attente', 'confirmé', 'échoué') DEFAULT 'en attente',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_confirmation DATETIME NULL,
    reference VARCHAR(100) UNIQUE,
    details_payment JSON,
    FOREIGN KEY (id_comm) REFERENCES commande(id_comm)
);

CREATE INDEX idx_paiement_comm ON paiement(id_comm);
