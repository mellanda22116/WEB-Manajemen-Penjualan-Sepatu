-- Database: toko_mellanda
-- Buat database terlebih dahulu
CREATE DATABASE IF NOT EXISTS toko_mellandaaa;
USE toko_mellanda;

-- Tabel Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Barang (Produk)
CREATE TABLE IF NOT EXISTS barang (
    id_barang VARCHAR(20) PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL,
    harga DECIMAL(15,2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Pembeli
CREATE TABLE IF NOT EXISTS pembeli (
    id_pembeli VARCHAR(20) PRIMARY KEY,
    nama_pembeli VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Transaksi
CREATE TABLE IF NOT EXISTS transaksi (
    id_transaksi VARCHAR(20) PRIMARY KEY,
    id_barang VARCHAR(20) NOT NULL,
    id_pembeli VARCHAR(20) NOT NULL,
    jumlah INT NOT NULL,
    total_harga DECIMAL(15,2) NOT NULL,
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_barang) REFERENCES barang(id_barang) ON DELETE CASCADE,
    FOREIGN KEY (id_pembeli) REFERENCES pembeli(id_pembeli) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin user (password: admin123)
INSERT INTO users (nama, username, password) VALUES 
('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample data untuk testing
INSERT INTO barang (id_barang, nama_barang, harga, stok) VALUES
('BRG001', 'NIKE AIR MAX 270', 1500000, 15),
('BRG002', 'ADIDAS ULTRABOOST', 1800000, 12),
('BRG003', 'PUMA SUEDE CLASSIC', 950000, 20);

INSERT INTO pembeli (id_pembeli, nama_pembeli, alamat) VALUES
('PBL001', 'BUDI SANTOSO', 'Jl. Merdeka No. 123, Jakarta'),
('PBL002', 'SITI NURHALIZA', 'Jl. Sudirman No. 45, Bandung');

INSERT INTO transaksi (id_transaksi, id_barang, id_pembeli, jumlah, total_harga, tanggal) VALUES
('TRX001', 'BRG001', 'PBL001', 2, 3000000, CURDATE()),
('TRX002', 'BRG002', 'PBL002', 1, 1800000, CURDATE());
