-- Création de la base de données (si elle n'existe pas)
CREATE DATABASE IF NOT EXISTS location_voitures;
USE location_voitures;

-- Table des Véhicules
CREATE TABLE vehicules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marque VARCHAR(50) NOT NULL,
    modele VARCHAR(50) NOT NULL,
    immatriculation VARCHAR(20) UNIQUE NOT NULL,
    prix_jour DECIMAL(10, 2) NOT NULL,
    description TEXT,
    image_url VARCHAR(255),
    statut ENUM('disponible', 'maintenance', 'retiré') DEFAULT 'disponible'
);

-- Table des Clients (Ajout du téléphone pour WhatsApp)
CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telephone VARCHAR(20) -- Format international (Ex: 336XXXXXXXX)
);

-- Table des Réservations
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    vehicule_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    prix_total DECIMAL(10, 2) NOT NULL,
    statut ENUM('en attente', 'confirmée', 'annulée') DEFAULT 'en attente',
    date_reservation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (client_id) REFERENCES clients(id),
    FOREIGN KEY (vehicule_id) REFERENCES vehicules(id)
);

-- Données d'Exemple
INSERT INTO vehicules (marque, modele, immatriculation, prix_jour, description, image_url, statut) VALUES
('Renault', 'Clio 5', 'AB-123-CD', 35.00, 'Petite citadine, idéale pour la ville.', 'clio.jpg', 'disponible'),
('Peugeot', '3008', 'EF-456-GH', 60.00, 'SUV confortable, parfait pour les longs trajets.', '3008.jpg', 'disponible'),
('BMW', 'Série 3', 'IJ-789-KL', 90.00, 'Berline haut de gamme, expérience de conduite premium.', 'bmw3.jpg', 'disponible');