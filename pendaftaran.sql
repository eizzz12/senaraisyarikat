
CREATE DATABASE IF NOT EXISTS pendaftaran;
USE pendaftaran;

CREATE TABLE IF NOT EXISTS syarikat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    email VARCHAR(100),
    nama_syarikat VARCHAR(100),
    lesen_ppk VARCHAR(255)
);

INSERT INTO syarikat (email, nama_syarikat, lesen_ppk) VALUES
('agendaindah@gmail.com', 'AGENDA INDAH', 'https://drive.google.com/file/d/abc123/view');
