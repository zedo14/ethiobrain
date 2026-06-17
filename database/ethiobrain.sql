CREATE DATABASE IF NOT EXISTS ethiobrain CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ethiobrain;

DROP TABLE IF EXISTS investments;
DROP TABLE IF EXISTS mentor_requests;
DROP TABLE IF EXISTS competition_applications;
DROP TABLE IF EXISTS competitions;
DROP TABLE IF EXISTS research_papers;
DROP TABLE IF EXISTS startups;
DROP TABLE IF EXISTS innovations;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','innovator','startup','investor','mentor','researcher') NOT NULL DEFAULT 'innovator',
    bio TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE innovations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    category VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('draft','submitted','approved','rejected') NOT NULL DEFAULT 'submitted',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE startups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(180) NOT NULL,
    sector VARCHAR(120) NOT NULL,
    stage VARCHAR(80) NOT NULL,
    funding_needed DECIMAL(12,2) DEFAULT 0,
    pitch TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE research_papers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    category VARCHAR(120) NOT NULL,
    abstract TEXT NOT NULL,
    file_path VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE competitions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    type VARCHAR(80) NOT NULL,
    deadline DATE NOT NULL,
    prize VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE competition_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    competition_id INT NOT NULL,
    user_id INT NOT NULL,
    proposal TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (competition_id) REFERENCES competitions(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE mentor_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mentor_id INT NOT NULL,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    status ENUM('pending','accepted','declined') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (mentor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE investments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    investor_id INT NOT NULL,
    startup_id INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    status ENUM('interested','negotiating','funded','declined') NOT NULL DEFAULT 'interested',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (investor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (startup_id) REFERENCES startups(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (name, email, password_hash, role, bio) VALUES
('System Admin', 'admin@ethiobrain.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'admin', 'Platform administrator'),
('Aster Innovator', 'innovator@ethiobrain.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'innovator', 'Prototype builder'),
('Dawit Startup', 'startup@ethiobrain.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'startup', 'Founder'),
('Hana Investor', 'investor@ethiobrain.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'investor', 'Angel investor'),
('Bekele Mentor', 'mentor@ethiobrain.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'mentor', 'Business mentor');

INSERT INTO innovations (user_id, title, category, description, status) VALUES
(2, 'Solar Irrigation Controller', 'Agritech', 'A low-cost smart irrigation controller for small farms.', 'approved'),
(2, 'Amharic Learning Assistant', 'Edtech', 'A local language learning assistant for primary schools.', 'submitted');

INSERT INTO startups (user_id, name, sector, stage, funding_needed, pitch) VALUES
(3, 'Blue Nile Biofertilizer', 'Agriculture', 'Seed', 750000, 'Organic fertilizer production using local waste streams.'),
(3, 'Addis MedLink', 'Health', 'Prototype', 1200000, 'Appointment and telehealth platform for clinics.');

INSERT INTO research_papers (user_id, title, category, abstract) VALUES
(2, 'AI for Teff Disease Detection', 'Agriculture', 'A study on image-based crop disease detection for teff farms.'),
(2, 'Affordable IoT in Rural Schools', 'Education', 'Research on low-cost classroom sensor networks.');

INSERT INTO competitions (title, type, deadline, prize, description) VALUES
('National Innovation Challenge', 'Competition', DATE_ADD(CURDATE(), INTERVAL 45 DAY), 'ETB 500,000', 'A challenge for applied technology solutions.'),
('HealthTech Hackathon', 'Hackathon', DATE_ADD(CURDATE(), INTERVAL 25 DAY), 'Mentorship and seed grant', 'Weekend hackathon for healthcare access ideas.');
