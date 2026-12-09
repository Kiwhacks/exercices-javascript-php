CREATE DATABASE IF NOT EXISTS classe CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE classe;
CREATE TABLE IF NOT EXISTS ateliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(80) NOT NULL,
    places INT NOT NULL
);
INSERT INTO ateliers (titre, places) VALUES ('HTML', 2), ('CSS', 0), ('PHP', 1);
