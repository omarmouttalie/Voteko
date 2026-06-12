-- Voteko database schema
-- Import this file in phpMyAdmin or run it with MySQL before opening the app.


-- creating database
CREATE DATABASE IF NOT EXISTS voteko
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- initialzing database
USE voteko;

DROP TABLE IF EXISTS recruiter_scores;
DROP TABLE IF EXISTS committee_scores;
DROP TABLE IF EXISTS teams;
DROP TABLE IF EXISTS users;


-- create table users

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'committee', 'recruiter') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- create table teams

CREATE TABLE teams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    team_name VARCHAR(120) NOT NULL,
    project_name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255),
    demo_link VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- create table committee_scores

CREATE TABLE committee_scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    team_id INT NOT NULL,
    evaluator_id INT NOT NULL,
    innovation DECIMAL(5,2) NOT NULL,
    functionalities DECIMAL(5,2) NOT NULL,
    technical_quality DECIMAL(5,2) NOT NULL,
    ux_ui DECIMAL(5,2) NOT NULL,
    question_responses DECIMAL(5,2) NOT NULL,
    teamwork DECIMAL(5,2) NOT NULL,
    documentation DECIMAL(5,2) NOT NULL,
    total_score DECIMAL(5,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_committee_evaluation (team_id, evaluator_id),
    CONSTRAINT fk_committee_team FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE,
    CONSTRAINT fk_committee_user FOREIGN KEY (evaluator_id) REFERENCES users(id) ON DELETE CASCADE
);

-- create table recruiter_scores

CREATE TABLE recruiter_scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    team_id INT NOT NULL,
    evaluator_id INT NOT NULL,
    innovation DECIMAL(5,2) NOT NULL,
    functionalities DECIMAL(5,2) NOT NULL,
    technical_quality DECIMAL(5,2) NOT NULL,
    ux_ui DECIMAL(5,2) NOT NULL,
    presentation_quality DECIMAL(5,2) NOT NULL,
    presentation_duration DECIMAL(5,2) NOT NULL,
    documentation DECIMAL(5,2) NOT NULL,
    total_score DECIMAL(5,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_recruiter_evaluation (team_id, evaluator_id),
    CONSTRAINT fk_recruiter_team FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE,
    CONSTRAINT fk_recruiter_user FOREIGN KEY (evaluator_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Demo password for all seed users: password123
INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@voteko.local', '$2y$10$AP5fDyTxaBIdDxMbQRoJpucEc9C8mi3p4fkHQvxvMhvHPb1SREhf2', 'admin'),
('Committee Judge', 'committee@voteko.local', '$2y$10$AP5fDyTxaBIdDxMbQRoJpucEc9C8mi3p4fkHQvxvMhvHPb1SREhf2', 'committee'),
('Recruiter Judge', 'recruiter@voteko.local', '$2y$10$AP5fDyTxaBIdDxMbQRoJpucEc9C8mi3p4fkHQvxvMhvHPb1SREhf2', 'recruiter');

-- inserting sample data
INSERT INTO teams (team_name, project_name, description, image, demo_link) VALUES
('CyberPunks 2026', 'Lumina Analytics', 'Real-time analytics dashboard that helps hackathon organizers monitor energy usage and operational signals.', '', 'https://example.com/lumina'),
('HealthTech Innovators', 'NeuralScribe', 'AI-assisted medical note summarizer designed to reduce manual documentation time for clinicians.', '', 'https://example.com/neural-scribe'),
('Green Logistics Co.', 'EcoRoute API', 'Route optimization service that lowers delivery emissions through smarter scheduling and load balancing.', '', 'https://example.com/ecoroute');

INSERT INTO committee_scores
(team_id, evaluator_id, innovation, functionalities, technical_quality, ux_ui, question_responses, teamwork, documentation, total_score)
VALUES
(1, 2, 9, 8, 4, 5, 4, 5, 4, 40),
(2, 2, 8, 8, 4, 4, 4, 4, 5, 37),
(3, 2, 9, 9, 5, 4, 5, 5, 5, 43);

INSERT INTO recruiter_scores
(team_id, evaluator_id, innovation, functionalities, technical_quality, ux_ui, presentation_quality, presentation_duration, documentation, total_score)
VALUES
(1, 3, 9, 8, 9, 9, 8, 3, 2, 48),
(2, 3, 8, 9, 8, 8, 9, 2, 2, 46),
(3, 3, 10, 9, 9, 8, 9, 3, 2, 51);
