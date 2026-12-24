
DROP TABLE formations;
DROP TABLE categories;
DROP TABLE formateurs;


CREATE TABLE formateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom_complet VARCHAR(50) NOT NULL,
    email VARCHAR(75) NOT NULL UNIQUE,
    specialite VARCHAR(50) NOT NULL,
    telephone VARCHAR (20)
);

CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR (50) NOT NULL UNIQUE
);

CREATE TABLE formations (
    id INT  AUTO_INCREMENT PRIMARY KEY,
    intitule  VARCHAR(50) NOT NULL,
    descri_ption TEXT NOT NULL,
    categorie_id INT NOT NULL,
    formateur_id INT  NOT NULL,
    niveau ENUM ('Debutant','Intermediaire','Avance') NOT NULL,
    duree INT NOT NULL CHECK (duree >=0),
    prix DECIMAL(10,2) NOT NULL CHECK(prix >=0),
    date_debut DATE NOT NULL,
    places INT NOT NULL CHECK(places >=0),
    imagee VARCHAR(255) NOT NULL,
    statut ENUM('Disponible','Complet','Annule') NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories (id),
    FOREIGN KEY (formateur_id) REFERENCES formateurs (id)

);
