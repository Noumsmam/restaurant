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

INSERT INTO ingredient (libelle, unite, alerte_stock) VALUES
('Jus de fruits', 'Litre', 10),
('Eau minérale', 'Litre', 20),
('Boisson gazeuse', 'Litre', 15),
('Bière', 'Litre', 5),
('Whisky', 'Litre', 2),
('Vin', 'Litre', 3),
('Œufs', 'Pièce', 30),
('Farine', 'Kg', 10),
('Sucre', 'Kg', 10),
('Beurre', 'Kg', 5);

INSERT INTO stock (id_ingredient, quantite, date, montant) VALUES
((SELECT id FROM ingredient WHERE libelle = 'Jus de fruits'), 50, '2024-01-01', 100000),
((SELECT id FROM ingredient WHERE libelle = 'Eau minérale'), 100, '2024-01-01', 50000),
((SELECT id FROM ingredient WHERE libelle = 'Boisson gazeuse'), 80, '2024-01-01', 80000),
((SELECT id FROM ingredient WHERE libelle = 'Bière'), 30, '2024-01-01', 60000),
((SELECT id FROM ingredient WHERE libelle = 'Whisky'), 10, '2024-01-01', 200000),
((SELECT id FROM ingredient WHERE libelle = 'Vin'), 15, '2024-01-01', 150000),
((SELECT id FROM ingredient WHERE libelle = 'Œufs'), 200, '2024-01-01', 40000),
((SELECT id FROM ingredient WHERE libelle = 'Farine'), 20, '2024-01-01', 30000),
((SELECT id FROM ingredient WHERE libelle = 'Sucre'), 25, '2024-01-01', 25000),
((SELECT id FROM ingredient WHERE libelle = 'Beurre'), 10, '2024-01-01', 50000);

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