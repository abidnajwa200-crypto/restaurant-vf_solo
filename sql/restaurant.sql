-- Base de données du projet Violet Restaurant
-- Import : phpMyAdmin > Importer, ou : mysql -u root < sql/restaurant.sql

CREATE DATABASE IF NOT EXISTS restaurant
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurant;

DROP TABLE IF EXISTS plats;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS admins;

CREATE TABLE plats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    categorie VARCHAR(50) NOT NULL,
    prix DECIMAL(8,2) NOT NULL,
    description VARCHAR(255) NOT NULL DEFAULT '',
    image VARCHAR(255) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT INTO plats (nom, categorie, prix, description, image) VALUES
('Burger Royal', 'Burgers', 75, 'Steak, fromage, salade et sauce maison.', 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=900&q=85'),
('Pizza Margherita', 'Pizzas', 65, 'Tomate, mozzarella et basilic frais.', 'https://images.unsplash.com/photo-1579751626657-72bc17010498?w=900&q=85'),
('Pasta Alfredo', 'Pâtes', 70, 'Pâtes crémeuses au parmesan.', 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?w=900&q=85'),
('Poulet grillé', 'Plats', 85, 'Poulet tendre accompagné de légumes.', 'https://images.unsplash.com/photo-1532550907401-a500c9a57435?w=900&q=85'),
('Cheesecake', 'Desserts', 42, 'Cheesecake doux avec coulis de fruits.', 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?w=900&q=85'),
('Jus frais', 'Boissons', 25, 'Jus naturel préparé à la commande.', 'https://images.unsplash.com/photo-1600271886742-f049cd451bba?w=900&q=85');

-- Compte admin par défaut : admin / admin123  (à changer !)
INSERT INTO admins (username, password_hash) VALUES
('admin', '$2b$10$YYH6VTEyma2785GuqtpGyePUaQ1qX1A8J.2ZG3pQOy4NbM/8HFX3C');
