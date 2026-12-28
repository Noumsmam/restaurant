PRAGMA foreign_keys = ON;

CREATE TABLE role (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);

CREATE TABLE utilisateur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    mot_de_passe TEXT NOT NULL,
    id_role INTEGER NOT NULL,
    FOREIGN KEY (id_role) REFERENCES role(id)
);

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL,
    id_mere INTEGER,
    FOREIGN KEY (id_mere) REFERENCES categorie(id)
);

CREATE TABLE plats (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL,
    description TEXT NOT NULL DEFAULT '',
    id_categorie INTEGER NOT NULL,
    prix REAL NOT NULL,
    delete_at TEXT,
    FOREIGN KEY (id_categorie) REFERENCES categorie(id)
);

CREATE TABLE resto_table (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);

CREATE TABLE status_commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);

INSERT INTO status_commande (libelle) VALUES ('En attente');

CREATE TABLE commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_table INTEGER NOT NULL,
    id_status INTEGER NOT NULL,
    date_commande TEXT NOT NULL,
    delete_at TEXT,
    FOREIGN KEY (id_table) REFERENCES resto_table(id),
    FOREIGN KEY (id_status) REFERENCES status_commande(id)
);

CREATE TABLE ligne_commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_commande INTEGER NOT NULL,
    id_plat INTEGER NOT NULL,
    quantite INTEGER NOT NULL,
    prix_unitaire REAL NOT NULL,
    FOREIGN KEY (id_commande) REFERENCES commande(id),
    FOREIGN KEY (id_plat) REFERENCES plats(id)
);

CREATE TABLE password_reset (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL,
    token TEXT NOT NULL,
    expiration_date TEXT NOT NULL
);

CREATE TABLE ingredient (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL,
    unite TEXT NOT NULL,
    alerte_stock INTEGER NOT NULL
);

CREATE TABLE stock (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_ingredient INTEGER NOT NULL,
    quantite REAL NOT NULL,
    date TEXT NOT NULL,
    montant REAL,
    FOREIGN KEY (id_ingredient) REFERENCES ingredient(id)
);

CREATE TABLE ingredient_plats (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_plat INTEGER NOT NULL,
    id_ingredient INTEGER NOT NULL,
    quantite REAL NOT NULL,
    FOREIGN KEY (id_plat) REFERENCES plats(id),
    FOREIGN KEY (id_ingredient) REFERENCES ingredient(id)
);

INSERT INTO ingredient (libelle, unite, alerte_stock) VALUES
('Jus Le Fruit 1L', 'Bouteille', 10),
('Jus Le Fruit au verre', 'Verre', 10),
('Eau Vive 50cl', 'Bouteille', 10),
('Eau Vive 1,5L', 'Bouteille', 10),
('Cristalline 1L', 'Bouteille', 10),
('Tonic / Cristal 1L', 'Bouteille', 10),
('STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - Canette 33cl', 'Canette', 10),
('STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 30cl', 'Bouteille', 10),
('STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 50cl', 'Bouteille', 10),
('STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 1L', 'Bouteille', 10),
('STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 1,5L', 'Bouteille', 10),
('Fresh 65cl', 'Bouteille', 10),
('THB 65cl', 'Bouteille', 10),
('Gold Blanche Canette', 'Canette', 10),
('Gold Blanche 50cl', 'Bouteille', 10),
('Beaufort Canette', 'Canette', 10),
('Beaufort 50cl', 'Bouteille', 10),
('JW Red 1L', 'Bouteille', 2),
('Sir Pitterson 1L', 'Bouteille', 2),
('John Peter''s Black 70cl', 'Bouteille', 2),
('John Peter''s Jaune 70cl', 'Bouteille', 2),
('Saint James Rouge', 'Bouteille', 2),
('303 Vanille / Coconut / Combava', 'Bouteille', 2),
('Renala', 'Bouteille', 2),
('Matsiatra Blanc / Nectar 75cl', 'Bouteille', 3),
('Matsiatra Rouge 75cl', 'Bouteille', 3),
('Maroparasy Blanc', 'Bouteille', 3),
('Tongasoa Blanc 75cl', 'Bouteille', 3),
('RN7 Rouge 75cl', 'Bouteille', 3),
('Boissons chaudes (Thé noir, Thé vert, Café ou Chocolat chaud)', 'Tasse', 30),
('Œufs', 'Pièce', 30),
('Fromage', 'Kg', 2),
('Tomate', 'Kg', 2),
('Huile', 'Litre', 2),
('Beurre', 'Kg', 2),
('Poulet', 'Kg', 2),
('Chapelure', 'Kg', 2),
('Poisson', 'Kg', 2),
('Feuilles de nem', 'Pièce', 50),
('Porc', 'Kg', 2),
('Légumes', 'Kg', 2),
('Pommes de terre', 'Kg', 2),
('Vantan', 'Pièce', 50),
('Viande de bœuf', 'Kg', 2),
('Calmars', 'Kg', 2),
('Crevettes', 'Kg', 2),
('Tsaisou', 'Kg', 2),
('Croûtons', 'Kg', 2),
('Pâtes (mine)', 'Kg', 2),
('Sucre', 'Kg', 2),
('Oignon', 'Kg', 2),
('Riz', 'Kg', 2),
('Champignons', 'Kg', 2),
('Crème fraîche', 'Litre', 2),
('Thon', 'Kg', 2),
('Lait de coco', 'Litre', 2),
('Glace', 'Boule', 20),
('Farine', 'Kg', 2),
('Lait', 'Litre', 2),
('Confiture', 'Kg', 2),
('Banane', 'Pièce', 15),
('Rhum', 'Litre', 2);

INSERT INTO stock (id_ingredient, quantite, date, montant) VALUES
((SELECT id FROM ingredient WHERE libelle = 'Jus Le Fruit 1L'), 50, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Jus Le Fruit au verre'), 50, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Eau Vive 50cl'), 50, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Eau Vive 1,5L'), 50, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Cristalline 1L'), 50, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Tonic / Cristal 1L'), 50, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - Canette 33cl'), 50, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 30cl'), 50, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 50cl'), 50, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 1L'), 50, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 1,5L'), 50, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Fresh 65cl'), 50, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'THB 65cl'), 50, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Gold Blanche Canette'), 50, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Gold Blanche 50cl'), 50, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Beaufort Canette'), 50, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Beaufort 50cl'), 50, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'JW Red 1L'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Sir Pitterson 1L'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'John Peter''s Black 70cl'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'John Peter''s Jaune 70cl'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Saint James Rouge'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = '303 Vanille / Coconut / Combava'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Renala'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Matsiatra Blanc / Nectar 75cl'), 15, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Matsiatra Rouge 75cl'), 15, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Maroparasy Blanc'), 15, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Tongasoa Blanc 75cl'), 15, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'RN7 Rouge 75cl'), 15, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Boissons chaudes (Thé noir, Thé vert, Café ou Chocolat chaud)'), 150, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Œufs'), 150, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Fromage'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Tomate'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Huile'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Beurre'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Poulet'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Chapelure'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Poisson'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Feuilles de nem'), 250, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Porc'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Légumes'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Pommes de terre'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Vantan'), 250, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Viande de bœuf'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Calmars'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Crevettes'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Tsaisou'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Croûtons'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Pâtes (mine)'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Sucre'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Oignon'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Riz'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Champignons'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Crème fraîche'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Thon'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Lait de coco'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Glace'), 100, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Farine'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Lait'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Confiture'), 10, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Banane'), 75, '2024-01-01', NULL),
((SELECT id FROM ingredient WHERE libelle = 'Rhum'), 10, '2024-01-01', NULL);

INSERT INTO categorie (libelle, id_mere) VALUES
('Boisson',NULL),
('Plats',NULL),
('Jus naturels', 1),
('Eaux minérales et gazeuses', 1),
('Boissons gazeuses', 1),
('Bières', 1),
('Whiskys', 1),
('Vins', 1),
('Petits déjeuners', 2),
('Snacks & encas', 2),
('Soupes & pâtes', 2),
('Plats à la carte', 2),
('Desserts', 2);

INSERT INTO plats (libelle, description, id_categorie, prix) VALUES
('Jus Le Fruit 1L', 'Jus de fruits en bouteille de 1 litre.', (SELECT id FROM categorie WHERE libelle = 'Jus naturels'), 8000),
('Jus Le Fruit au verre', 'Jus de fruits servi au verre.', (SELECT id FROM categorie WHERE libelle = 'Jus naturels'), 3000);

INSERT INTO plats (libelle, description, id_categorie, prix) VALUES
('Eau Vive 50cl', 'Eau en bouteille de 50 cl.', (SELECT id FROM categorie WHERE libelle = 'Eaux minérales et gazeuses'), 2500),
('Eau Vive 1,5L', 'Eau en bouteille de 1,5 litre.', (SELECT id FROM categorie WHERE libelle = 'Eaux minérales et gazeuses'), 6000),
('Cristalline 1L', 'Eau Cristalline en bouteille de 1 litre.', (SELECT id FROM categorie WHERE libelle = 'Eaux minérales et gazeuses'), 5000),
('Tonic / Cristal 1L', 'Tonic ou eau Cristal en bouteille de 1 litre.', (SELECT id FROM categorie WHERE libelle = 'Eaux minérales et gazeuses'), 6000);

INSERT INTO plats (libelle, description, id_categorie, prix) VALUES
('STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - Canette 33cl', 'Boisson gazeuse au choix, servie en canette de 33 cl.', (SELECT id FROM categorie WHERE libelle = 'Boissons gazeuses'), 4500),
('STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 30cl', 'Boisson gazeuse au choix, format 30 cl.', (SELECT id FROM categorie WHERE libelle = 'Boissons gazeuses'), 3000),
('STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 50cl', 'Boisson gazeuse au choix, format 50 cl.', (SELECT id FROM categorie WHERE libelle = 'Boissons gazeuses'), 3500),
('STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 1L', 'Boisson gazeuse au choix, bouteille de 1 litre.', (SELECT id FROM categorie WHERE libelle = 'Boissons gazeuses'), 6000),
('STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 1,5L', 'Boisson gazeuse au choix, bouteille de 1,5 litre.', (SELECT id FROM categorie WHERE libelle = 'Boissons gazeuses'), 8000);

INSERT INTO plats (libelle, description, id_categorie, prix) VALUES
('Fresh 65cl', 'Bière Fresh en bouteille de 65 cl.', (SELECT id FROM categorie WHERE libelle = 'Bières'), 6000),
('THB 65cl', 'Bière THB en bouteille de 65 cl.', (SELECT id FROM categorie WHERE libelle = 'Bières'), 8000),
('Gold Blanche Canette', 'Bière blanche Gold servie en canette.', (SELECT id FROM categorie WHERE libelle = 'Bières'), 7000),
('Gold Blanche 50cl', 'Bière blanche Gold en bouteille de 50 cl.', (SELECT id FROM categorie WHERE libelle = 'Bières'), 6000),
('Beaufort Canette', 'Bière Beaufort servie en canette.', (SELECT id FROM categorie WHERE libelle = 'Bières'), 9000),
('Beaufort 50cl', 'Bière Beaufort en bouteille de 50 cl.', (SELECT id FROM categorie WHERE libelle = 'Bières'), 8500);

INSERT INTO plats (libelle, description, id_categorie, prix) VALUES
('JW Red 1L', 'Whisky JW Red en bouteille de 1 litre.', (SELECT id FROM categorie WHERE libelle = 'Whiskys'), 250000),
('Sir Pitterson 1L', 'Whisky Sir Pitterson en bouteille de 1 litre.', (SELECT id FROM categorie WHERE libelle = 'Whiskys'), 220000),
('John Peter''s Black 70cl', 'Whisky John Peter''s Black en bouteille de 70 cl.', (SELECT id FROM categorie WHERE libelle = 'Whiskys'), 85000),
('John Peter''s Jaune 70cl', 'Whisky John Peter''s Jaune en bouteille de 70 cl.', (SELECT id FROM categorie WHERE libelle = 'Whiskys'), 75000),
('Saint James Rouge', 'Spiritueux Saint James Rouge.', (SELECT id FROM categorie WHERE libelle = 'Whiskys'), 55000),
('303 Vanille / Coconut / Combava', 'Spiritueux 303 aux parfums vanille, coconut ou combava.', (SELECT id FROM categorie WHERE libelle = 'Whiskys'), 55000),
('Renala', 'Spiritueux Renala.', (SELECT id FROM categorie WHERE libelle = 'Whiskys'), 55000);

INSERT INTO plats (libelle, description, id_categorie, prix) VALUES
('Matsiatra Blanc / Nectar 75cl', 'Vin blanc ou Nectar Matsiatra en bouteille de 75 cl.', (SELECT id FROM categorie WHERE libelle = 'Vins'), 40000),
('Matsiatra Rouge 75cl', 'Vin rouge Matsiatra en bouteille de 75 cl.', (SELECT id FROM categorie WHERE libelle = 'Vins'), 35000),
('Maroparasy Blanc', 'Vin blanc Maroparasy.', (SELECT id FROM categorie WHERE libelle = 'Vins'), 40000),
('Tongasoa Blanc 75cl', 'Vin blanc Tongasoa en bouteille de 75 cl.', (SELECT id FROM categorie WHERE libelle = 'Vins'), 25000),
('RN7 Rouge 75cl', 'Vin rouge RN7 en bouteille de 75 cl.', (SELECT id FROM categorie WHERE libelle = 'Vins'), 20000);

INSERT INTO plats (libelle, description, id_categorie, prix) VALUES
('Omelette au fromage ou tomates', 'Omelette préparée au fromage ou aux tomates.', (SELECT id FROM categorie WHERE libelle = 'Petits déjeuners'), 6000),
('Œufs brouillés', 'Œufs battus et cuits à la poêle.', (SELECT id FROM categorie WHERE libelle = 'Petits déjeuners'), 5000),
('Œufs sur plat', 'Œufs cuits au plat.', (SELECT id FROM categorie WHERE libelle = 'Petits déjeuners'), 4000),
('Boissons chaudes (Thé noir, Thé vert, Café ou Chocolat chaud)', 'Thé noir, thé vert, café ou chocolat chaud.', (SELECT id FROM categorie WHERE libelle = 'Petits déjeuners'), 3000);

INSERT INTO plats (libelle, description, id_categorie, prix) VALUES
('Nuggets de poulet', 'Morceaux de poulet panés et croustillants.', (SELECT id FROM categorie WHERE libelle = 'Snacks & encas'), 9000),
('Nuggets de poisson', 'Morceaux de poisson panés et croustillants.', (SELECT id FROM categorie WHERE libelle = 'Snacks & encas'), 9000),
('Nems croustillants', 'Nems frits servis croustillants.', (SELECT id FROM categorie WHERE libelle = 'Snacks & encas'), 7000),
('Panier de frites maison', 'Frites préparées maison.', (SELECT id FROM categorie WHERE libelle = 'Snacks & encas'), 5000);

INSERT INTO plats (libelle, description, id_categorie, prix) VALUES
('Soupe Spéciale DÉTOUR (Vantan, boulettes de viande, calmars, crevettes, émincé d’œufs, tsatsion)', 'Soupe avec vantan, boulettes de viande, calmars, crevettes, œufs émincés et tsatsion.', (SELECT id FROM categorie WHERE libelle = 'Soupes & pâtes'), 20000),
('Tsock Gourmand (Boulettes de poisson et viande, crevettes, calmars, tsaisou, croûtons, jaune d’œuf)', 'Soupe garnie de boulettes de poisson et de viande, crevettes, calmars, tsaisou, croûtons et jaune d’œuf.', (SELECT id FROM categorie WHERE libelle = 'Soupes & pâtes'), 20000),
('Mine Sao Spécial Gourmande', 'Mine Sao dans une version spéciale et gourmande.', (SELECT id FROM categorie WHERE libelle = 'Soupes & pâtes'), 20000),
('Mine Sao Classique', 'Mine Sao dans sa version classique.', (SELECT id FROM categorie WHERE libelle = 'Soupes & pâtes'), 12000);

INSERT INTO plats (libelle, description, id_categorie, prix) VALUES
('Porc caramélisé', 'Porc cuisiné avec une sauce caramélisée.', (SELECT id FROM categorie WHERE libelle = 'Plats à la carte'), 20000),
('Bol renversé mixte', 'Bol renversé préparé avec une garniture mixte.', (SELECT id FROM categorie WHERE libelle = 'Plats à la carte'), 20000),
('Poulet crémeux aux champignons', 'Poulet accompagné d’une sauce crémeuse aux champignons.', (SELECT id FROM categorie WHERE libelle = 'Plats à la carte'), 15000),
('Pavé de thon à la crème de coco', 'Pavé de thon servi avec une crème de coco.', (SELECT id FROM categorie WHERE libelle = 'Plats à la carte'), 12000);

INSERT INTO plats (libelle, description, id_categorie, prix) VALUES
('Glace (2 boules)', 'Deux boules de glace.', (SELECT id FROM categorie WHERE libelle = 'Desserts'), 10000),
('Crêpes aux confitures', 'Crêpes servies avec des confitures.', (SELECT id FROM categorie WHERE libelle = 'Desserts'), 6000),
('Banane flambée', 'Banane préparée flambée.', (SELECT id FROM categorie WHERE libelle = 'Desserts'), 6000);

INSERT INTO resto_table (libelle) VALUES
('Table 1'),
('Table 2'),
('Table 3'),
('Table 4');

INSERT INTO ingredient_plats (id_plat, id_ingredient, quantite) VALUES
((SELECT id FROM plats WHERE libelle = 'Jus Le Fruit 1L'), (SELECT id FROM ingredient WHERE libelle = 'Jus Le Fruit 1L'), 1),
((SELECT id FROM plats WHERE libelle = 'Jus Le Fruit au verre'), (SELECT id FROM ingredient WHERE libelle = 'Jus Le Fruit au verre'), 1),
((SELECT id FROM plats WHERE libelle = 'Eau Vive 50cl'), (SELECT id FROM ingredient WHERE libelle = 'Eau Vive 50cl'), 1),
((SELECT id FROM plats WHERE libelle = 'Eau Vive 1,5L'), (SELECT id FROM ingredient WHERE libelle = 'Eau Vive 1,5L'), 1),
((SELECT id FROM plats WHERE libelle = 'Cristalline 1L'), (SELECT id FROM ingredient WHERE libelle = 'Cristalline 1L'), 1),
((SELECT id FROM plats WHERE libelle = 'Tonic / Cristal 1L'), (SELECT id FROM ingredient WHERE libelle = 'Tonic / Cristal 1L'), 1),
((SELECT id FROM plats WHERE libelle = 'STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - Canette 33cl'), (SELECT id FROM ingredient WHERE libelle = 'STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - Canette 33cl'), 1),
((SELECT id FROM plats WHERE libelle = 'STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 30cl'), (SELECT id FROM ingredient WHERE libelle = 'STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 30cl'), 1),
((SELECT id FROM plats WHERE libelle = 'STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 50cl'), (SELECT id FROM ingredient WHERE libelle = 'STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 50cl'), 1),
((SELECT id FROM plats WHERE libelle = 'STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 1L'), (SELECT id FROM ingredient WHERE libelle = 'STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 1L'), 1),
((SELECT id FROM plats WHERE libelle = 'STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 1,5L'), (SELECT id FROM ingredient WHERE libelle = 'STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 1,5L'), 1),
((SELECT id FROM plats WHERE libelle = 'Fresh 65cl'), (SELECT id FROM ingredient WHERE libelle = 'Fresh 65cl'), 1),
((SELECT id FROM plats WHERE libelle = 'THB 65cl'), (SELECT id FROM ingredient WHERE libelle = 'THB 65cl'), 1),
((SELECT id FROM plats WHERE libelle = 'Gold Blanche Canette'), (SELECT id FROM ingredient WHERE libelle = 'Gold Blanche Canette'), 1),
((SELECT id FROM plats WHERE libelle = 'Gold Blanche 50cl'), (SELECT id FROM ingredient WHERE libelle = 'Gold Blanche 50cl'), 1),
((SELECT id FROM plats WHERE libelle = 'Beaufort Canette'), (SELECT id FROM ingredient WHERE libelle = 'Beaufort Canette'), 1),
((SELECT id FROM plats WHERE libelle = 'Beaufort 50cl'), (SELECT id FROM ingredient WHERE libelle = 'Beaufort 50cl'), 1),
((SELECT id FROM plats WHERE libelle = 'JW Red 1L'), (SELECT id FROM ingredient WHERE libelle = 'JW Red 1L'), 1),
((SELECT id FROM plats WHERE libelle = 'Sir Pitterson 1L'), (SELECT id FROM ingredient WHERE libelle = 'Sir Pitterson 1L'), 1),
((SELECT id FROM plats WHERE libelle = 'John Peter''s Black 70cl'), (SELECT id FROM ingredient WHERE libelle = 'John Peter''s Black 70cl'), 1),
((SELECT id FROM plats WHERE libelle = 'John Peter''s Jaune 70cl'), (SELECT id FROM ingredient WHERE libelle = 'John Peter''s Jaune 70cl'), 1),
((SELECT id FROM plats WHERE libelle = 'Saint James Rouge'), (SELECT id FROM ingredient WHERE libelle = 'Saint James Rouge'), 1),
((SELECT id FROM plats WHERE libelle = '303 Vanille / Coconut / Combava'), (SELECT id FROM ingredient WHERE libelle = '303 Vanille / Coconut / Combava'), 1),
((SELECT id FROM plats WHERE libelle = 'Renala'), (SELECT id FROM ingredient WHERE libelle = 'Renala'), 1),
((SELECT id FROM plats WHERE libelle = 'Matsiatra Blanc / Nectar 75cl'), (SELECT id FROM ingredient WHERE libelle = 'Matsiatra Blanc / Nectar 75cl'), 1),
((SELECT id FROM plats WHERE libelle = 'Matsiatra Rouge 75cl'), (SELECT id FROM ingredient WHERE libelle = 'Matsiatra Rouge 75cl'), 1),
((SELECT id FROM plats WHERE libelle = 'Maroparasy Blanc'), (SELECT id FROM ingredient WHERE libelle = 'Maroparasy Blanc'), 1),
((SELECT id FROM plats WHERE libelle = 'Tongasoa Blanc 75cl'), (SELECT id FROM ingredient WHERE libelle = 'Tongasoa Blanc 75cl'), 1),
((SELECT id FROM plats WHERE libelle = 'RN7 Rouge 75cl'), (SELECT id FROM ingredient WHERE libelle = 'RN7 Rouge 75cl'), 1),
((SELECT id FROM plats WHERE libelle = 'Boissons chaudes (Thé noir, Thé vert, Café ou Chocolat chaud)'), (SELECT id FROM ingredient WHERE libelle = 'Boissons chaudes (Thé noir, Thé vert, Café ou Chocolat chaud)'), 1),
((SELECT id FROM plats WHERE libelle = 'Omelette au fromage ou tomates'), (SELECT id FROM ingredient WHERE libelle = 'Œufs'), 3),
((SELECT id FROM plats WHERE libelle = 'Omelette au fromage ou tomates'), (SELECT id FROM ingredient WHERE libelle = 'Fromage'), 0.03),
((SELECT id FROM plats WHERE libelle = 'Omelette au fromage ou tomates'), (SELECT id FROM ingredient WHERE libelle = 'Tomate'), 0.05),
((SELECT id FROM plats WHERE libelle = 'Omelette au fromage ou tomates'), (SELECT id FROM ingredient WHERE libelle = 'Huile'), 0.01),
((SELECT id FROM plats WHERE libelle = 'Œufs brouillés'), (SELECT id FROM ingredient WHERE libelle = 'Œufs'), 3),
((SELECT id FROM plats WHERE libelle = 'Œufs brouillés'), (SELECT id FROM ingredient WHERE libelle = 'Beurre'), 0.01),
((SELECT id FROM plats WHERE libelle = 'Œufs sur plat'), (SELECT id FROM ingredient WHERE libelle = 'Œufs'), 2),
((SELECT id FROM plats WHERE libelle = 'Œufs sur plat'), (SELECT id FROM ingredient WHERE libelle = 'Huile'), 0.01),
((SELECT id FROM plats WHERE libelle = 'Nuggets de poulet'), (SELECT id FROM ingredient WHERE libelle = 'Poulet'), 0.15),
((SELECT id FROM plats WHERE libelle = 'Nuggets de poulet'), (SELECT id FROM ingredient WHERE libelle = 'Chapelure'), 0.04),
((SELECT id FROM plats WHERE libelle = 'Nuggets de poulet'), (SELECT id FROM ingredient WHERE libelle = 'Œufs'), 1),
((SELECT id FROM plats WHERE libelle = 'Nuggets de poulet'), (SELECT id FROM ingredient WHERE libelle = 'Huile'), 0.05),
((SELECT id FROM plats WHERE libelle = 'Nuggets de poisson'), (SELECT id FROM ingredient WHERE libelle = 'Poisson'), 0.15),
((SELECT id FROM plats WHERE libelle = 'Nuggets de poisson'), (SELECT id FROM ingredient WHERE libelle = 'Chapelure'), 0.04),
((SELECT id FROM plats WHERE libelle = 'Nuggets de poisson'), (SELECT id FROM ingredient WHERE libelle = 'Œufs'), 1),
((SELECT id FROM plats WHERE libelle = 'Nuggets de poisson'), (SELECT id FROM ingredient WHERE libelle = 'Huile'), 0.05),
((SELECT id FROM plats WHERE libelle = 'Nems croustillants'), (SELECT id FROM ingredient WHERE libelle = 'Feuilles de nem'), 4),
((SELECT id FROM plats WHERE libelle = 'Nems croustillants'), (SELECT id FROM ingredient WHERE libelle = 'Porc'), 0.1),
((SELECT id FROM plats WHERE libelle = 'Nems croustillants'), (SELECT id FROM ingredient WHERE libelle = 'Légumes'), 0.05),
((SELECT id FROM plats WHERE libelle = 'Nems croustillants'), (SELECT id FROM ingredient WHERE libelle = 'Huile'), 0.05),
((SELECT id FROM plats WHERE libelle = 'Panier de frites maison'), (SELECT id FROM ingredient WHERE libelle = 'Pommes de terre'), 0.3),
((SELECT id FROM plats WHERE libelle = 'Panier de frites maison'), (SELECT id FROM ingredient WHERE libelle = 'Huile'), 0.06),
((SELECT id FROM plats WHERE libelle = 'Soupe Spéciale DÉTOUR (Vantan, boulettes de viande, calmars, crevettes, émincé d’œufs, tsatsion)'), (SELECT id FROM ingredient WHERE libelle = 'Vantan'), 4),
((SELECT id FROM plats WHERE libelle = 'Soupe Spéciale DÉTOUR (Vantan, boulettes de viande, calmars, crevettes, émincé d’œufs, tsatsion)'), (SELECT id FROM ingredient WHERE libelle = 'Viande de bœuf'), 0.06),
((SELECT id FROM plats WHERE libelle = 'Soupe Spéciale DÉTOUR (Vantan, boulettes de viande, calmars, crevettes, émincé d’œufs, tsatsion)'), (SELECT id FROM ingredient WHERE libelle = 'Calmars'), 0.04),
((SELECT id FROM plats WHERE libelle = 'Soupe Spéciale DÉTOUR (Vantan, boulettes de viande, calmars, crevettes, émincé d’œufs, tsatsion)'), (SELECT id FROM ingredient WHERE libelle = 'Crevettes'), 0.04),
((SELECT id FROM plats WHERE libelle = 'Soupe Spéciale DÉTOUR (Vantan, boulettes de viande, calmars, crevettes, émincé d’œufs, tsatsion)'), (SELECT id FROM ingredient WHERE libelle = 'Œufs'), 1),
((SELECT id FROM plats WHERE libelle = 'Soupe Spéciale DÉTOUR (Vantan, boulettes de viande, calmars, crevettes, émincé d’œufs, tsatsion)'), (SELECT id FROM ingredient WHERE libelle = 'Tsaisou'), 0.05),
((SELECT id FROM plats WHERE libelle = 'Tsock Gourmand (Boulettes de poisson et viande, crevettes, calmars, tsaisou, croûtons, jaune d’œuf)'), (SELECT id FROM ingredient WHERE libelle = 'Poisson'), 0.05),
((SELECT id FROM plats WHERE libelle = 'Tsock Gourmand (Boulettes de poisson et viande, crevettes, calmars, tsaisou, croûtons, jaune d’œuf)'), (SELECT id FROM ingredient WHERE libelle = 'Viande de bœuf'), 0.05),
((SELECT id FROM plats WHERE libelle = 'Tsock Gourmand (Boulettes de poisson et viande, crevettes, calmars, tsaisou, croûtons, jaune d’œuf)'), (SELECT id FROM ingredient WHERE libelle = 'Crevettes'), 0.04),
((SELECT id FROM plats WHERE libelle = 'Tsock Gourmand (Boulettes de poisson et viande, crevettes, calmars, tsaisou, croûtons, jaune d’œuf)'), (SELECT id FROM ingredient WHERE libelle = 'Calmars'), 0.04),
((SELECT id FROM plats WHERE libelle = 'Tsock Gourmand (Boulettes de poisson et viande, crevettes, calmars, tsaisou, croûtons, jaune d’œuf)'), (SELECT id FROM ingredient WHERE libelle = 'Tsaisou'), 0.05),
((SELECT id FROM plats WHERE libelle = 'Tsock Gourmand (Boulettes de poisson et viande, crevettes, calmars, tsaisou, croûtons, jaune d’œuf)'), (SELECT id FROM ingredient WHERE libelle = 'Croûtons'), 0.02),
((SELECT id FROM plats WHERE libelle = 'Tsock Gourmand (Boulettes de poisson et viande, crevettes, calmars, tsaisou, croûtons, jaune d’œuf)'), (SELECT id FROM ingredient WHERE libelle = 'Œufs'), 1),
((SELECT id FROM plats WHERE libelle = 'Mine Sao Spécial Gourmande'), (SELECT id FROM ingredient WHERE libelle = 'Pâtes (mine)'), 0.15),
((SELECT id FROM plats WHERE libelle = 'Mine Sao Spécial Gourmande'), (SELECT id FROM ingredient WHERE libelle = 'Poulet'), 0.08),
((SELECT id FROM plats WHERE libelle = 'Mine Sao Spécial Gourmande'), (SELECT id FROM ingredient WHERE libelle = 'Crevettes'), 0.05),
((SELECT id FROM plats WHERE libelle = 'Mine Sao Spécial Gourmande'), (SELECT id FROM ingredient WHERE libelle = 'Œufs'), 1),
((SELECT id FROM plats WHERE libelle = 'Mine Sao Spécial Gourmande'), (SELECT id FROM ingredient WHERE libelle = 'Légumes'), 0.08),
((SELECT id FROM plats WHERE libelle = 'Mine Sao Spécial Gourmande'), (SELECT id FROM ingredient WHERE libelle = 'Huile'), 0.02),
((SELECT id FROM plats WHERE libelle = 'Mine Sao Classique'), (SELECT id FROM ingredient WHERE libelle = 'Pâtes (mine)'), 0.15),
((SELECT id FROM plats WHERE libelle = 'Mine Sao Classique'), (SELECT id FROM ingredient WHERE libelle = 'Poulet'), 0.06),
((SELECT id FROM plats WHERE libelle = 'Mine Sao Classique'), (SELECT id FROM ingredient WHERE libelle = 'Légumes'), 0.06),
((SELECT id FROM plats WHERE libelle = 'Mine Sao Classique'), (SELECT id FROM ingredient WHERE libelle = 'Huile'), 0.02),
((SELECT id FROM plats WHERE libelle = 'Porc caramélisé'), (SELECT id FROM ingredient WHERE libelle = 'Porc'), 0.2),
((SELECT id FROM plats WHERE libelle = 'Porc caramélisé'), (SELECT id FROM ingredient WHERE libelle = 'Sucre'), 0.02),
((SELECT id FROM plats WHERE libelle = 'Porc caramélisé'), (SELECT id FROM ingredient WHERE libelle = 'Oignon'), 0.03),
((SELECT id FROM plats WHERE libelle = 'Porc caramélisé'), (SELECT id FROM ingredient WHERE libelle = 'Riz'), 0.15),
((SELECT id FROM plats WHERE libelle = 'Bol renversé mixte'), (SELECT id FROM ingredient WHERE libelle = 'Riz'), 0.15),
((SELECT id FROM plats WHERE libelle = 'Bol renversé mixte'), (SELECT id FROM ingredient WHERE libelle = 'Poulet'), 0.06),
((SELECT id FROM plats WHERE libelle = 'Bol renversé mixte'), (SELECT id FROM ingredient WHERE libelle = 'Porc'), 0.06),
((SELECT id FROM plats WHERE libelle = 'Bol renversé mixte'), (SELECT id FROM ingredient WHERE libelle = 'Crevettes'), 0.03),
((SELECT id FROM plats WHERE libelle = 'Bol renversé mixte'), (SELECT id FROM ingredient WHERE libelle = 'Œufs'), 1),
((SELECT id FROM plats WHERE libelle = 'Bol renversé mixte'), (SELECT id FROM ingredient WHERE libelle = 'Légumes'), 0.06),
((SELECT id FROM plats WHERE libelle = 'Poulet crémeux aux champignons'), (SELECT id FROM ingredient WHERE libelle = 'Poulet'), 0.2),
((SELECT id FROM plats WHERE libelle = 'Poulet crémeux aux champignons'), (SELECT id FROM ingredient WHERE libelle = 'Champignons'), 0.06),
((SELECT id FROM plats WHERE libelle = 'Poulet crémeux aux champignons'), (SELECT id FROM ingredient WHERE libelle = 'Crème fraîche'), 0.08),
((SELECT id FROM plats WHERE libelle = 'Poulet crémeux aux champignons'), (SELECT id FROM ingredient WHERE libelle = 'Riz'), 0.15),
((SELECT id FROM plats WHERE libelle = 'Pavé de thon à la crème de coco'), (SELECT id FROM ingredient WHERE libelle = 'Thon'), 0.18),
((SELECT id FROM plats WHERE libelle = 'Pavé de thon à la crème de coco'), (SELECT id FROM ingredient WHERE libelle = 'Lait de coco'), 0.1),
((SELECT id FROM plats WHERE libelle = 'Pavé de thon à la crème de coco'), (SELECT id FROM ingredient WHERE libelle = 'Riz'), 0.15),
((SELECT id FROM plats WHERE libelle = 'Glace (2 boules)'), (SELECT id FROM ingredient WHERE libelle = 'Glace'), 2),
((SELECT id FROM plats WHERE libelle = 'Crêpes aux confitures'), (SELECT id FROM ingredient WHERE libelle = 'Farine'), 0.08),
((SELECT id FROM plats WHERE libelle = 'Crêpes aux confitures'), (SELECT id FROM ingredient WHERE libelle = 'Œufs'), 1),
((SELECT id FROM plats WHERE libelle = 'Crêpes aux confitures'), (SELECT id FROM ingredient WHERE libelle = 'Lait'), 0.15),
((SELECT id FROM plats WHERE libelle = 'Crêpes aux confitures'), (SELECT id FROM ingredient WHERE libelle = 'Beurre'), 0.01),
((SELECT id FROM plats WHERE libelle = 'Crêpes aux confitures'), (SELECT id FROM ingredient WHERE libelle = 'Sucre'), 0.01),
((SELECT id FROM plats WHERE libelle = 'Crêpes aux confitures'), (SELECT id FROM ingredient WHERE libelle = 'Confiture'), 0.04),
((SELECT id FROM plats WHERE libelle = 'Banane flambée'), (SELECT id FROM ingredient WHERE libelle = 'Banane'), 1),
((SELECT id FROM plats WHERE libelle = 'Banane flambée'), (SELECT id FROM ingredient WHERE libelle = 'Sucre'), 0.02),
((SELECT id FROM plats WHERE libelle = 'Banane flambée'), (SELECT id FROM ingredient WHERE libelle = 'Beurre'), 0.015),
((SELECT id FROM plats WHERE libelle = 'Banane flambée'), (SELECT id FROM ingredient WHERE libelle = 'Rhum'), 0.03);


INSERT INTO role (libelle) VALUES ('Admin');
INSERT INTO role (libelle) VALUES ('Employé');

--le mot de passe est "password"
INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, id_role) VALUES ('Admin', 'User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

CREATE TABLE histo_changement_commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_commande INTEGER NOT NULL,
    id_user INTEGER NOT NULL,
    id_status INTEGER NOT NULL,
    date_changement TEXT NOT NULL,
    FOREIGN KEY (id_commande) REFERENCES commande(id),
    FOREIGN KEY (id_user) REFERENCES utilisateur(id),
    FOREIGN KEY (id_status) REFERENCES status_commande(id)
);

CREATE TABLE type_action (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);

INSERT INTO type_action (libelle) VALUES
('SUPPRESSION'),
('CONNEXION');

CREATE TABLE action_sensible (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_user INTEGER NOT NULL,
    date_action TEXT NOT NULL,
    id_type INTEGER,
    FOREIGN KEY (id_type) REFERENCES type_action(id),
    FOREIGN KEY (id_user) REFERENCES utilisateur(id)
);