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
    libelle TEXT NOT NULL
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

INSERT INTO categorie (libelle) VALUES ('Entrées');
INSERT INTO categorie (libelle) VALUES ('Plats principaux');
INSERT INTO categorie (libelle) VALUES ('Desserts');

INSERT INTO role (libelle) VALUES ('Admin');
INSERT INTO role (libelle) VALUES ('Client');

--mot de passe pour l'utilisateur admin est "admin" (haché avec bcrypt)
INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, id_role) VALUES ('Admin', 'User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);