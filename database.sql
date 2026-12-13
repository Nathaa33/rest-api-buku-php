CREATE DATABASE IF NOT EXISTS db_perpustakaan;
USE db_perpustakaan;

CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    tahun INT(4) NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS api_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    token VARCHAR(64) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    expired_at DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 5 data awal tabel buku (Latihan GET)
INSERT INTO buku (judul, penulis, tahun) VALUES
('Laskar Pelangi', 'Andrea Hirata', 2005),
('Bumi Manusia', 'Pramoedya Ananta Toer', 1980),
('Negeri 5 Menara', 'Ahmad Fuadi', 2009),
('Clean Code', 'Robert C. Martin', 2008),
('Belajar PHP dan MySQL', 'Budi Raharjo', 2021);

-- 1 akun default untuk login (username: admin, password: password)
INSERT INTO users (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
