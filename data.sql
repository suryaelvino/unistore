-- Membuat Database
CREATE DATABASE IF NOT EXISTS uni_bookstore;
USE uni_bookstore;

-- Tabel PENERBIT
CREATE TABLE IF NOT EXISTS penerbit (
    id_penerbit VARCHAR(10) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    alamat VARCHAR(200) NOT NULL,
    kota VARCHAR(50) NOT NULL,
    telepon VARCHAR(15) NOT NULL
);

-- Tabel BUKU
CREATE TABLE IF NOT EXISTS buku (
    id_buku VARCHAR(10) PRIMARY KEY,
    kategori VARCHAR(50) NOT NULL,
    nama_buku VARCHAR(200) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL,
    id_penerbit VARCHAR(10) NOT NULL,
    FOREIGN KEY (id_penerbit) REFERENCES penerbit(id_penerbit)
);

-- Insert data PENERBIT
INSERT INTO penerbit (id_penerbit, nama, alamat, kota, telepon) VALUES
('SP01', 'Penerbit Informatika', 'Jl. Buah Batu No. 121', 'Bandung', '0813-2220-1946'),
('SP02', 'Andi Offset', 'Jl. Suryalaya IX No.3', 'Bandung', '0878-3903-0688'),
('SP03', 'Danendra', 'Jl Moch. Toha 44', 'Bandung', '022-5201215');

-- Insert data BUKU
INSERT INTO buku (id_buku, kategori, nama_buku, harga, stok, id_penerbit) VALUES
('K1001', 'Keilmuan', 'Analisis & Perancangan Sistem Informasi', 50000, 60, 'SP01'),
('K1002', 'Keilmuan', 'Artificial Intelligence', 45000, 60, 'SP01'),
('K2003', 'Keilmuan', 'Autocad 3 Dimensi', 40000, 25, 'SP01'),
('B1001', 'Bisnis', 'Bisnis Online', 75000, 9, 'SP01'),
('K3004', 'Keilmuan', 'Cloud Computing Technology', 85000, 15, 'SP01'),
('B1002', 'Bisnis', 'Etika Bisnis dan Tanggung Jawab Sosial', 67500, 20, 'SP01'),
('N1001', 'Novel', 'Cahaya Di Penjuru Hati', 68000, 10, 'SP02'),
('N1002', 'Novel', 'Aku Ingin Cerita', 48000, 12, 'SP03');
