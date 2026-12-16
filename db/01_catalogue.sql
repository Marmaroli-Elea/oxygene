SET NAMES utf8mb4;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE sous_categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_categorie INT NOT NULL,
  nom VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  FOREIGN KEY (id_categorie) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE produits (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_sous_categorie INT NOT NULL,
  nom VARCHAR(150) NOT NULL,
  slug VARCHAR(150) NOT NULL UNIQUE,
  description TEXT,
  statut ENUM('brouillon','en_ligne','archive') NOT NULL DEFAULT 'en_ligne',
  est_nouveau BOOLEAN NOT NULL DEFAULT FALSE,
  caracteristiques_techniques TEXT,
  guide_tailles TEXT,
  date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_sous_categorie) REFERENCES sous_categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE variantes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_produit INT NOT NULL,
  reference VARCHAR(50) NOT NULL UNIQUE,
  couleur VARCHAR(50) NOT NULL,
  taille VARCHAR(20) NOT NULL,
  prix_ht DECIMAL(8,2) NOT NULL,
  taux_tva DECIMAL(4,2) NOT NULL DEFAULT 20.00,
  quantite_stock INT NOT NULL DEFAULT 0,
  poids INT COMMENT 'en grammes',
  FOREIGN KEY (id_produit) REFERENCES produits(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE images_produits (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_variante INT NOT NULL,
  emplacement VARCHAR(255) NOT NULL,
  texte_alt VARCHAR(255) NOT NULL,
  ordre INT NOT NULL DEFAULT 0,
  FOREIGN KEY (id_variante) REFERENCES variantes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- =========================
-- DONNÉES DE TEST
-- Prix de test : prix_ht calculé pour tomber sur un prix TTC rond (TVA 20 %)
-- =========================

INSERT INTO categories (nom, slug) VALUES
('Vêtements', 'vetements'),
('Chaussures', 'chaussures'),
('Accessoires', 'accessoires');

INSERT INTO sous_categories (id_categorie, nom, slug) VALUES
(1, 'Vestes', 'vestes'),
(1, 'Pantalons', 'pantalons'),
(1, 'Tee-shirts', 'tee-shirts'),
(1, 'Chaussettes', 'chaussettes'),
(2, 'Chaussures de marche', 'chaussures-de-marche'),
(2, 'Baskets', 'baskets'),
(2, 'Bottes', 'bottes'),
(3, 'Gants', 'gants'),
(3, 'Gourdes', 'gourdes'),
(3, 'Bâtons de marche', 'batons-de-marche'),
(3, 'Sacs', 'sacs');

INSERT INTO produits (id_sous_categorie, nom, slug, description, est_nouveau, caracteristiques_techniques, guide_tailles) VALUES
(1, 'Veste imperméable Belledonne', 'veste-belledonne',
 'Veste de pluie légère pour la randonnée à la journée. Capuche réglable compatible casquette, aérations sous les bras et deux poches zippées accessibles sac sur le dos.',
 TRUE, 'Membrane imperméable et respirante 2,5 couches\nCoutures étanchées\nPoids : 320 g en taille M', 'Coupe régulière, prévoir une polaire en dessous'),

(1, 'Polaire Aubrac', 'polaire-aubrac',
 'Polaire chaude à col montant, à porter seule par temps sec ou en couche intermédiaire. Maille brossée à l''intérieur, poches pour se réchauffer les mains.',
 FALSE, 'Polaire 100 % polyester recyclé, 280 g/m²\nZip demi-longueur', 'Taille normalement'),

(2, 'Pantalon de randonnée Queyras', 'pantalon-queyras',
 'Pantalon souple qui suit les mouvements en montée. Tissu déperlant, genoux préformés et bas de jambe ajustable par pression.',
 FALSE, 'Tissu stretch 4 directions\nTraitement déperlant sans PFC\n5 poches dont une poche cuisse zippée', 'Longueur d''entrejambe : 81 cm en taille M'),

(3, 'Tee-shirt mérinos Vercors', 'tee-shirt-vercors',
 'Tee-shirt en laine mérinos qui régule la température et limite les odeurs, même après plusieurs jours de marche.',
 FALSE, '100 % laine mérinos 150 g/m²\nCoutures plates anti-frottement', 'Coupe ajustée, prendre une taille au-dessus pour plus d''aisance'),

(4, 'Chaussettes de randonnée Margeride', 'chaussettes-margeride',
 'Chaussettes mi-hautes renforcées au talon et à la pointe, pour les longues journées en chaussures de marche. Vendues par lot de deux paires.',
 FALSE, '60 % laine mérinos, 38 % polyamide, 2 % élasthanne\nZone de compression sur le cou-de-pied', NULL),

(5, 'Chaussures de randonnée Écrins Mid', 'chaussures-ecrins-mid',
 'Chaussure montante pour les sentiers caillouteux et les terrains humides. Bon maintien de la cheville et semelle crantée qui accroche sur la roche mouillée.',
 TRUE, 'Tige cuir nubuck et textile\nMembrane imperméable\nSemelle caoutchouc, crampons de 5 mm\nPoids : 590 g la chaussure en 42', 'Chausse normalement'),

(6, 'Baskets Cévennes', 'baskets-cevennes',
 'Basket polyvalente pour les balades faciles et la ville. Semelle amortissante et tige respirante.',
 FALSE, 'Tige mesh et suédine\nSemelle en caoutchouc recyclé à 30 %', 'Chausse normalement'),

(8, 'Gants coupe-vent Bauges', 'gants-bauges',
 'Gants fins pour les matins frais et les sorties en mi-saison. Le pouce et l''index fonctionnent sur écran tactile.',
 FALSE, 'Softshell coupe-vent\nPaume avec renfort antidérapant', 'S : 7 · M : 8 · L : 9 (tour de main en pouces)'),

(9, 'Gourde isotherme Lozère 750 ml', 'gourde-lozere',
 'Gourde double paroi en inox qui garde l''eau fraîche toute la journée. Bouchon avec anse pour l''accrocher au sac.',
 FALSE, 'Inox 18/8 sans BPA\nGarde au froid 24 h, au chaud 12 h\nPoids : 390 g', NULL),

(11, 'Sac à dos Chartreuse 28 L', 'sac-chartreuse-28',
 'Sac de randonnée à la journée avec dos ventilé. Compartiment poche à eau, housse de pluie intégrée et ceinture avec poches.',
 TRUE, 'Volume : 28 litres\nDos filet ventilé\nHousse de pluie dans la poche du bas\nPoids : 1,1 kg', 'Taille unique, longueur de dos réglable');

INSERT INTO variantes (id_produit, reference, couleur, taille, prix_ht, taux_tva, quantite_stock, poids) VALUES
-- Veste Belledonne (149 € TTC)
(1, 'BEL-KAK-S', 'Kaki', 'S', 124.17, 20.00, 8, 310),
(1, 'BEL-KAK-M', 'Kaki', 'M', 124.17, 20.00, 12, 320),
(1, 'BEL-KAK-L', 'Kaki', 'L', 124.17, 20.00, 6, 335),
(1, 'BEL-TER-M', 'Terre', 'M', 124.17, 20.00, 5, 320),
-- Polaire Aubrac (79 € TTC)
(2, 'AUB-SAB-S', 'Sable', 'S', 65.83, 20.00, 10, 380),
(2, 'AUB-SAB-M', 'Sable', 'M', 65.83, 20.00, 14, 400),
(2, 'AUB-BRU-L', 'Bleu brume', 'L', 65.83, 20.00, 7, 420),
-- Pantalon Queyras (89 € TTC)
(3, 'QUE-KAK-38', 'Kaki', '38', 74.17, 20.00, 9, 360),
(3, 'QUE-KAK-40', 'Kaki', '40', 74.17, 20.00, 11, 370),
(3, 'QUE-ANT-42', 'Anthracite', '42', 74.17, 20.00, 6, 380),
-- Tee-shirt Vercors (49 € TTC)
(4, 'VER-TER-S', 'Terre', 'S', 40.83, 20.00, 15, 140),
(4, 'VER-TER-M', 'Terre', 'M', 40.83, 20.00, 18, 150),
(4, 'VER-BRU-L', 'Bleu brume', 'L', 40.83, 20.00, 10, 160),
-- Chaussettes Margeride (16 € TTC)
(5, 'MAR-ANT-3538', 'Anthracite', '35-38', 13.33, 20.00, 30, 90),
(5, 'MAR-ANT-3942', 'Anthracite', '39-42', 13.33, 20.00, 40, 95),
(5, 'MAR-ANT-4346', 'Anthracite', '43-46', 13.33, 20.00, 25, 100),
-- Chaussures Écrins Mid (139 € TTC)
(6, 'ECR-BRN-39', 'Brun', '39', 115.83, 20.00, 4, 560),
(6, 'ECR-BRN-41', 'Brun', '41', 115.83, 20.00, 7, 580),
(6, 'ECR-BRN-43', 'Brun', '43', 115.83, 20.00, 5, 600),
-- Baskets Cévennes (95 € TTC)
(7, 'CEV-SAB-38', 'Sable', '38', 79.17, 20.00, 6, 340),
(7, 'CEV-SAB-40', 'Sable', '40', 79.17, 20.00, 8, 350),
(7, 'CEV-KAK-42', 'Kaki', '42', 79.17, 20.00, 5, 360),
-- Gants Bauges (35 € TTC)
(8, 'BAU-NOI-S', 'Noir', 'S', 29.17, 20.00, 12, 60),
(8, 'BAU-NOI-M', 'Noir', 'M', 29.17, 20.00, 15, 65),
(8, 'BAU-NOI-L', 'Noir', 'L', 29.17, 20.00, 10, 70),
-- Gourde Lozère (29 € TTC)
(9, 'LOZ-KAK-750', 'Kaki', 'Unique', 24.17, 20.00, 25, 390),
(9, 'LOZ-SAB-750', 'Sable', 'Unique', 24.17, 20.00, 20, 390),
-- Sac Chartreuse (99 € TTC)
(10, 'CHA-KAK-28', 'Kaki', 'Unique', 82.50, 20.00, 9, 1100),
(10, 'CHA-ANT-28', 'Anthracite', 'Unique', 82.50, 20.00, 6, 1100);