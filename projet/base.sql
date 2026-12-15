USE classe;

CREATE TABLE IF NOT EXISTS projet_ateliers (
    id INT PRIMARY KEY,
    titre VARCHAR(80) NOT NULL,
    capacite INT UNSIGNED NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS projet_reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    atelier_id INT NOT NULL,
    visiteur CHAR(64) NOT NULL,
    prenom VARCHAR(60) NOT NULL,
    UNIQUE (atelier_id, visiteur),
    FOREIGN KEY (atelier_id) REFERENCES projet_ateliers(id)
) ENGINE=InnoDB;

INSERT INTO projet_ateliers (id, titre, capacite)
VALUES (1, 'JavaScript', 3), (2, 'PHP', 2), (3, 'Python', 1)
ON DUPLICATE KEY UPDATE id = projet_ateliers.id;
