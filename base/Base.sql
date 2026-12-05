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
    id_categorie INTEGER NOT NULL,
    prix REAL NOT NULL,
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

INSERT INTO plats (libelle, id_categorie, prix) VALUES
('Jus Le Fruit 1L', (SELECT id FROM categorie WHERE libelle = 'Jus naturels'), 8000),
('Jus Le Fruit au verre', (SELECT id FROM categorie WHERE libelle = 'Jus naturels'), 3000);

INSERT INTO plats (libelle, id_categorie, prix) VALUES
('Eau Vive 50cl', (SELECT id FROM categorie WHERE libelle = 'Eaux minérales et gazeuses'), 2500),
('Eau Vive 1,5L', (SELECT id FROM categorie WHERE libelle = 'Eaux minérales et gazeuses'), 6000),
('Cristalline 1L', (SELECT id FROM categorie WHERE libelle = 'Eaux minérales et gazeuses'), 5000),
('Tonic / Cristal 1L', (SELECT id FROM categorie WHERE libelle = 'Eaux minérales et gazeuses'), 6000);

INSERT INTO plats (libelle, id_categorie, prix) VALUES
('STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - Canette 33cl', (SELECT id FROM categorie WHERE libelle = 'Boissons gazeuses'), 4500),
('STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 30cl', (SELECT id FROM categorie WHERE libelle = 'Boissons gazeuses'), 3000),
('STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 50cl', (SELECT id FROM categorie WHERE libelle = 'Boissons gazeuses'), 3500),
('STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 1L', (SELECT id FROM categorie WHERE libelle = 'Boissons gazeuses'), 6000),
('STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 1,5L', (SELECT id FROM categorie WHERE libelle = 'Boissons gazeuses'), 8000);

INSERT INTO plats (libelle, id_categorie, prix) VALUES
('Fresh 65cl', (SELECT id FROM categorie WHERE libelle = 'Bières'), 6000),
('THB 65cl', (SELECT id FROM categorie WHERE libelle = 'Bières'), 8000),
('Gold Blanche Canette', (SELECT id FROM categorie WHERE libelle = 'Bières'), 7000),
('Gold Blanche 50cl', (SELECT id FROM categorie WHERE libelle = 'Bières'), 6000),
('Beaufort Canette', (SELECT id FROM categorie WHERE libelle = 'Bières'), 9000),
('Beaufort 50cl', (SELECT id FROM categorie WHERE libelle = 'Bières'), 8500);

INSERT INTO plats (libelle, id_categorie, prix) VALUES
('JW Red 1L', (SELECT id FROM categorie WHERE libelle = 'Whiskys'), 250000),
('Sir Pitterson 1L', (SELECT id FROM categorie WHERE libelle = 'Whiskys'), 220000),
('John Peter''s Black 70cl', (SELECT id FROM categorie WHERE libelle = 'Whiskys'), 85000),
('John Peter''s Jaune 70cl', (SELECT id FROM categorie WHERE libelle = 'Whiskys'), 75000),
('Saint James Rouge', (SELECT id FROM categorie WHERE libelle = 'Whiskys'), 55000),
('303 Vanille / Coconut / Combava', (SELECT id FROM categorie WHERE libelle = 'Whiskys'), 55000),
('Renala', (SELECT id FROM categorie WHERE libelle = 'Whiskys'), 55000);

INSERT INTO plats (libelle, id_categorie, prix) VALUES
('Matsiatra Blanc / Nectar 75cl', (SELECT id FROM categorie WHERE libelle = 'Vins'), 40000),
('Matsiatra Rouge 75cl', (SELECT id FROM categorie WHERE libelle = 'Vins'), 35000),
('Maroparasy Blanc', (SELECT id FROM categorie WHERE libelle = 'Vins'), 40000),
('Tongasoa Blanc 75cl', (SELECT id FROM categorie WHERE libelle = 'Vins'), 25000),
('RN7 Rouge 75cl', (SELECT id FROM categorie WHERE libelle = 'Vins'), 20000);

INSERT INTO plats (libelle, id_categorie, prix) VALUES
('Omelette au fromage ou tomates', (SELECT id FROM categorie WHERE libelle = 'Petits déjeuners'), 6000),
('Œufs brouillés', (SELECT id FROM categorie WHERE libelle = 'Petits déjeuners'), 5000),
('Œufs sur plat', (SELECT id FROM categorie WHERE libelle = 'Petits déjeuners'), 4000),
('Boissons chaudes (Thé noir, Thé vert, Café ou Chocolat chaud)', (SELECT id FROM categorie WHERE libelle = 'Petits déjeuners'), 3000);

INSERT INTO plats (libelle, id_categorie, prix) VALUES
('Nuggets de poulet', (SELECT id FROM categorie WHERE libelle = 'Snacks & encas'), 9000),
('Nuggets de poisson', (SELECT id FROM categorie WHERE libelle = 'Snacks & encas'), 9000),
('Nems croustillants', (SELECT id FROM categorie WHERE libelle = 'Snacks & encas'), 7000),
('Panier de frites maison', (SELECT id FROM categorie WHERE libelle = 'Snacks & encas'), 5000);

INSERT INTO plats (libelle, id_categorie, prix) VALUES
('Soupe Spéciale DÉTOUR (Vantan, boulettes de viande, calmars, crevettes, émincé d’œufs, tsatsion)', (SELECT id FROM categorie WHERE libelle = 'Soupes & pâtes'), 20000),
('Tsock Gourmand (Boulettes de poisson et viande, crevettes, calmars, tsaisou, croûtons, jaune d’œuf)', (SELECT id FROM categorie WHERE libelle = 'Soupes & pâtes'), 20000),
('Mine Sao Spécial Gourmande', (SELECT id FROM categorie WHERE libelle = 'Soupes & pâtes'), 20000),
('Mine Sao Classique', (SELECT id FROM categorie WHERE libelle = 'Soupes & pâtes'), 12000);

INSERT INTO plats (libelle, id_categorie, prix) VALUES
('Porc caramélisé', (SELECT id FROM categorie WHERE libelle = 'Plats à la carte'), 20000),
('Bol renversé mixte', (SELECT id FROM categorie WHERE libelle = 'Plats à la carte'), 20000),
('Poulet crémeux aux champignons', (SELECT id FROM categorie WHERE libelle = 'Plats à la carte'), 15000),
('Pavé de thon à la crème de coco', (SELECT id FROM categorie WHERE libelle = 'Plats à la carte'), 12000);

INSERT INTO plats (libelle, id_categorie, prix) VALUES
('Glace (2 boules)', (SELECT id FROM categorie WHERE libelle = 'Desserts'), 10000),
('Crêpes aux confitures', (SELECT id FROM categorie WHERE libelle = 'Desserts'), 6000),
('Banane flambée', (SELECT id FROM categorie WHERE libelle = 'Desserts'), 6000);

INSERT INTO resto_table (libelle) VALUES
('Table 1'),
('Table 2'),
('Table 3'),
('Table 4');

INSERT INTO role (libelle) VALUES ('Admin');
INSERT INTO role (libelle) VALUES ('Client');

--mot de passe pour l'utilisateur admin est "admin" (haché avec bcrypt)
INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, id_role) VALUES ('Admin', 'User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);
