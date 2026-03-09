-- Database: ukk_peminjaman_alat

CREATE DATABASE IF NOT EXISTS ukk_peminjaman_alat;
USE ukk_peminjaman_alat;

-- 1. Tabel Roles
CREATE TABLE IF NOT EXISTS roles (
    id_role INT PRIMARY KEY AUTO_INCREMENT,
    nama_role VARCHAR(50) NOT NULL
);

-- 2. Tabel Kategori
CREATE TABLE IF NOT EXISTS kategori (
    id_kategori INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL
);

-- 3. Tabel User
CREATE TABLE IF NOT EXISTS user (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL, -- MD5 Hash
    nama_lengkap VARCHAR(100) NOT NULL,
    id_role INT,
    FOREIGN KEY (id_role) REFERENCES roles(id_role) ON DELETE SET NULL
);

-- 3. Tabel Alat
CREATE TABLE IF NOT EXISTS alat (
    id_alat INT PRIMARY KEY AUTO_INCREMENT,
    nama_alat VARCHAR(100) NOT NULL,
    id_kategori INT,
    stok INT DEFAULT 0,
    merk VARCHAR(50),
    status ENUM('tersedia', 'habis') DEFAULT 'tersedia',
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE SET NULL
);

-- 4. Tabel Peminjaman
CREATE TABLE IF NOT EXISTS peminjaman (
    id_peminjaman INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT,
    id_alat INT,
    tgl_pinjam DATE NOT NULL,
    tgl_kembali DATE NOT NULL,
    status ENUM('pending', 'disetujui', 'ditolak', 'dikembalikan') DEFAULT 'pending',
    FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_alat) REFERENCES alat(id_alat) ON DELETE CASCADE
);

-- 5. Tabel Pengembalian
CREATE TABLE IF NOT EXISTS pengembalian (
    id_pengembalian INT PRIMARY KEY AUTO_INCREMENT,
    id_peminjaman INT UNIQUE,
    tgl_dikembalikan DATE NOT NULL,
    denda DECIMAL(10,2) DEFAULT 0,
    FOREIGN KEY (id_peminjaman) REFERENCES peminjaman(id_peminjaman) ON DELETE CASCADE
);

-- 6. Tabel Log Aktivitas
CREATE TABLE IF NOT EXISTS log_aktivitas (
    id_log INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT,
    aktivitas TEXT NOT NULL,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE SET NULL
);

-- ==========================================================
-- FUNCTION: Hitung Denda
-- Per hari keterlambatan dikenakan 5000
-- ==========================================================
DROP FUNCTION IF EXISTS hitung_denda;
DELIMITER //
CREATE FUNCTION hitung_denda(tgl_harus_kembali DATE, tgl_actual_kembali DATE) 
RETURNS DECIMAL(10,2)
DETERMINISTIC
BEGIN
    DECLARE selisih INT;
    DECLARE denda_per_hari DECIMAL(10,2) DEFAULT 5000.00;
    SET selisih = DATEDIFF(tgl_actual_kembali, tgl_harus_kembali);
    IF selisih > 0 THEN
        RETURN selisih * denda_per_hari;
    ELSE
        RETURN 0;
    END IF;
END //
DELIMITER ;

-- ==========================================================
-- TRIGGER: Update Stok Alat saat Peminjaman Disetujui
-- ==========================================================
DROP TRIGGER IF EXISTS tr_peminjaman_disetujui;
DELIMITER //
CREATE TRIGGER tr_peminjaman_disetujui
AFTER UPDATE ON peminjaman
FOR EACH ROW
BEGIN
    IF NEW.status = 'disetujui' AND OLD.status = 'pending' THEN
        UPDATE alat SET stok = stok - 1 WHERE id_alat = NEW.id_alat;
        -- Update status jika stok habis
        UPDATE alat SET status = 'habis' WHERE id_alat = NEW.id_alat AND stok <= 0;
    END IF;
END //
DELIMITER ;

-- ==========================================================
-- TRIGGER: Update Stok Alat saat Pengembalian
-- ==========================================================
DROP TRIGGER IF EXISTS tr_pengembalian_alat;
DELIMITER //
CREATE TRIGGER tr_pengembalian_alat
AFTER INSERT ON pengembalian
FOR EACH ROW
BEGIN
    DECLARE v_id_alat INT;
    SELECT id_alat INTO v_id_alat FROM peminjaman WHERE id_peminjaman = NEW.id_peminjaman;
    
    UPDATE alat SET stok = stok + 1 WHERE id_alat = v_id_alat;
    UPDATE alat SET status = 'tersedia' WHERE id_alat = v_id_alat AND stok > 0;
    
    -- Update status peminjaman jadi dikembalikan
    UPDATE peminjaman SET status = 'dikembalikan' WHERE id_peminjaman = NEW.id_peminjaman;
END //
DELIMITER ;

-- ==========================================================
-- STORED PROCEDURE: Login User
-- (Sekaligus mencatat log aktivitas)
-- ==========================================================
DROP PROCEDURE IF EXISTS sp_user_login;
DELIMITER //
CREATE PROCEDURE sp_user_login(IN p_username VARCHAR(50), IN p_password VARCHAR(255))
BEGIN
    DECLARE v_uid INT;
    SELECT id_user INTO v_uid FROM user WHERE username = p_username AND password = p_password;
    
    IF v_uid IS NOT NULL THEN
        INSERT INTO log_aktivitas (id_user, aktivitas) VALUES (v_uid, 'User login ke sistem');
        SELECT * FROM user WHERE id_user = v_uid;
    ELSE
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Username atau Password salah';
    END IF;
END //
DELIMITER ;

-- ==========================================================
-- INITIAL DATA: Akun Default (Password: admin123, petugas123, peminjam123)
-- MD5 Hash used as requested
-- ==========================================================
INSERT IGNORE INTO roles (id_role, nama_role) VALUES 
(1, 'admin'),
(2, 'petugas'),
(3, 'peminjam');

INSERT IGNORE INTO user (username, password, nama_lengkap, id_role) VALUES 
('admin', MD5('admin123'), 'Administrator Utama', 1),
('petugas', MD5('petugas123'), 'Petugas Sarpras', 2),
('peminjam', MD5('peminjam123'), 'Restu Siswa', 3);

INSERT IGNORE INTO kategori (id_kategori, nama_kategori) VALUES 
(1, 'Elektronik'), 
(2, 'Olahraga'), 
(3, 'Pertukangan');

INSERT IGNORE INTO alat (nama_alat, id_kategori, stok, merk, status) VALUES 
('Proyektor Epson', 1, 5, 'Epson', 'tersedia'),
('Bola Basket', 2, 10, 'Spalding', 'tersedia'),
('Tang Kombinasi', 3, 3, 'Tekiro', 'tersedia');
