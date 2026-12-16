SET NAMES utf8mb4;

CREATE TABLE clients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  mot_de_passe_hash VARCHAR(255) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  nom VARCHAR(100) NOT NULL,
  telephone VARCHAR(30),
  accepte_pub BOOLEAN NOT NULL DEFAULT FALSE,
  rue_livraison VARCHAR(255),
  code_postal_livraison VARCHAR(10),
  ville_livraison VARCHAR(100),
  date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE commandes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reference VARCHAR(30) NOT NULL UNIQUE,
  id_client INT NULL,
  statut ENUM('payee','en_preparation','expediee','livree','annulee') NOT NULL DEFAULT 'payee',
  total_ht DECIMAL(10,2) NOT NULL,
  total_tva DECIMAL(10,2) NOT NULL,
  total_ttc DECIMAL(10,2) NOT NULL,
  frais_livraison DECIMAL(8,2) NOT NULL DEFAULT 0,
  mode_livraison VARCHAR(50) NOT NULL,
  prenom_livraison VARCHAR(100) NOT NULL,
  nom_livraison VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL,
  telephone VARCHAR(30),
  rue_livraison VARCHAR(255) NOT NULL,
  code_postal_livraison VARCHAR(10) NOT NULL,
  ville_livraison VARCHAR(100) NOT NULL,
  date_commande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_client) REFERENCES clients(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE lignes_commande (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_commande INT NOT NULL,
  id_variante INT NULL,
  nom_produit VARCHAR(255) NOT NULL,
  quantite INT NOT NULL,
  prix_unitaire_ht DECIMAL(8,2) NOT NULL,
  taux_tva DECIMAL(4,2) NOT NULL,
  FOREIGN KEY (id_commande) REFERENCES commandes(id) ON DELETE CASCADE,
  FOREIGN KEY (id_variante) REFERENCES variantes(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE paiements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_commande INT NOT NULL,
  prestataire VARCHAR(50) NOT NULL,
  montant DECIMAL(10,2) NOT NULL,
  devise CHAR(3) NOT NULL DEFAULT 'EUR',
  statut ENUM('accepte','refuse','rembourse') NOT NULL,
  derniers_chiffres CHAR(4),
  reference_prestataire VARCHAR(100),
  date_paiement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_commande) REFERENCES commandes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE expeditions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_commande INT NOT NULL,
  transporteur VARCHAR(100) NOT NULL,
  statut ENUM('en_preparation','expediee','livree') NOT NULL DEFAULT 'en_preparation',
  numero_suivi VARCHAR(100),
  date_expedition DATETIME NULL,
  date_livraison DATETIME NULL,
  FOREIGN KEY (id_commande) REFERENCES commandes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE newsletter (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  actif BOOLEAN NOT NULL DEFAULT TRUE,
  date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE messages_contact (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(150) NOT NULL,
  email VARCHAR(190) NOT NULL,
  sujet VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  date_envoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;