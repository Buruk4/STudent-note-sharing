-- ============================================================
-- Student Note Sharing System — Database Schema
-- ============================================================

CREATE DATABASE IF NOT EXISTS student_notes
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE student_notes;

-- ------------------------------------------------------------
-- 1. users
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('student','admin') NOT NULL DEFAULT 'student',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 2. departments
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS departments (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 3. notes
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS notes (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT NOT NULL,
    department_id   INT NOT NULL,
    title           VARCHAR(255) NOT NULL,
    description     TEXT,
    file_path       VARCHAR(500) NOT NULL,
    download_count  INT DEFAULT 0,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)       REFERENCES users(id)       ON DELETE CASCADE,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,

    INDEX idx_title (title),
    INDEX idx_department (department_id),
    INDEX idx_created (created_at)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 4. comments
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS comments (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    note_id     INT NOT NULL,
    comment     TEXT NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id)  ON DELETE CASCADE,
    FOREIGN KEY (note_id) REFERENCES notes(id)  ON DELETE CASCADE,

    INDEX idx_note (note_id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 5. bookmarks
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS bookmarks (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    user_id  INT NOT NULL,
    note_id  INT NOT NULL,

    FOREIGN KEY (user_id) REFERENCES users(id)  ON DELETE CASCADE,
    FOREIGN KEY (note_id) REFERENCES notes(id)  ON DELETE CASCADE,

    UNIQUE KEY uq_user_note (user_id, note_id)
) ENGINE=InnoDB;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Default admin  (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@university.edu', '$2y$12$Q1/BxX2zgUM6Do1Vyq5DHOM4HUoC4ibRo2MONOxH9fnLPhqH9i1Va', 'admin');

-- Sample student (password: student123)
INSERT INTO users (name, email, password, role) VALUES
('Abebe Kebede', 'abebe@university.edu', '$2y$12$t0UM0lseh.hBPRzpR1RS7.8Eofu2kKwAtzqR97P72CXX9YbT9A3Gy', 'student');

-- Departments
INSERT INTO departments (department_name) VALUES
('Computer Science'),
('Mathematics'),
('Physics'),
('Chemistry'),
('Biology'),
('Electrical Engineering'),
('Mechanical Engineering'),
('Business Administration');
