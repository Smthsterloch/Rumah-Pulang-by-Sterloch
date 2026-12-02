CREATE DATABASE IF NOT EXISTS adopsi CHARACTER SET utf8mb4;
USE adopsi;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,username VARCHAR(50) UNIQUE NOT NULL,password_hash VARCHAR(255) NOT NULL);
CREATE TABLE pets(id INT AUTO_INCREMENT PRIMARY KEY,nama VARCHAR(80) NOT NULL,jenis ENUM('kucing','anjing') NOT NULL,ras VARCHAR(80),umur_bulan INT DEFAULT 0,kelamin ENUM('jantan','betina') NOT NULL,ukuran ENUM('kecil','sedang','besar') DEFAULT 'sedang',steril TINYINT(1) DEFAULT 0,vaksin TINYINT(1) DEFAULT 0,kota VARCHAR(80),deskripsi TEXT,foto VARCHAR(255),status ENUM('tersedia','diproses','teradopsi') DEFAULT 'tersedia',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE adoption_requests(id INT AUTO_INCREMENT PRIMARY KEY,pet_id INT NOT NULL,nama VARCHAR(100),kontak VARCHAR(100),alasan TEXT,status ENUM('baru','dihubungi','selesai') DEFAULT 'baru',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(pet_id) REFERENCES pets(id) ON DELETE CASCADE);
CREATE TABLE login_attempts(id INT AUTO_INCREMENT PRIMARY KEY,ip VARCHAR(45),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT INTO pets(nama,jenis,ras,umur_bulan,kelamin,ukuran,steril,vaksin,kota,deskripsi) VALUES
('Mochi','kucing','Domestik',8,'betina','kecil',1,1,'Semarang','Manja, suka dipangku, aman untuk anak-anak.'),
('Bruno','anjing','Kampung',24,'jantan','sedang',1,1,'Purwokerto','Aktif dan penurut. Butuh halaman untuk berlari.'),
('Oyen','kucing','Oren',36,'jantan','sedang',1,0,'Yogyakarta','Tenang, cocok untuk apartemen.');
