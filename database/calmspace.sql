CREATE DATABASE IF NOT EXISTS calmspace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE calmspace;

CREATE TABLE IF NOT EXISTS focus_sessions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  session_type ENUM('focus','break','breathing') NOT NULL DEFAULT 'focus',
  duration_minutes INT NOT NULL DEFAULT 0,
  completed TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS mood_entries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  mood VARCHAR(30) NOT NULL,
  stress_level TINYINT UNSIGNED NOT NULL,
  note TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS selfcare_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  activity VARCHAR(120) NOT NULL,
  description TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS eye_breaks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  duration_seconds INT NOT NULL DEFAULT 20,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO selfcare_logs (activity, description) VALUES
('Minum air putih', 'Berhenti sejenak dan cukupi kebutuhan cairan.'),
('Peregangan ringan', 'Lakukan peregangan ringan setelah duduk cukup lama.'),
('Jeda dari layar', 'Alihkan pandangan dari layar dan istirahat sejenak.');
