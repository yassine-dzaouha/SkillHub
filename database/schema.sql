
USE skillhub_db

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE formateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    formateur_id INT UNSIGNED NOT NULL,
    level ENUM('Débutant', 'Intermédiaire', 'Avancé') NOT NULL,
    duration INT UNSIGNED NOT NULL CHECK (duration > 0),
    price DECIMAL(10,2) NOT NULL CHECK (price >= 0),
    start_date DATE NOT NULL,
    places INT UNSIGNED NOT NULL CHECK (places > 0),
    image_url VARCHAR(2048) NOT NULL,
    status ENUM('Disponible', 'Complet', 'Annulé') NOT NULL DEFAULT 'Disponible',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE RESTRICT,
    FOREIGN KEY (formateur_id) REFERENCES formateurs (id) ON DELETE RESTRICT
);