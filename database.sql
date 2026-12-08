CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE desain (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  jenis ENUM('pernikahan','khitanan') NOT NULL,
  harga INT NOT NULL,
  gambar VARCHAR(255),
  folder_template VARCHAR(100) NOT NULL
);

CREATE TABLE pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  desain_id INT NOT NULL,
  nama_pemesan VARCHAR(100) NOT NULL,
  no_wa VARCHAR(20) NOT NULL,
  status ENUM('menunggu','lunas','diisi','terbit') DEFAULT 'menunggu',
  token_form VARCHAR(64) UNIQUE,
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (desain_id) REFERENCES desain(id)
);

CREATE TABLE undangan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pesanan_id INT NOT NULL UNIQUE,
  slug VARCHAR(100) UNIQUE,
  nama_putra VARCHAR(100),
  nama_putri VARCHAR(100),
  nama_anak VARCHAR(100),
  nama_orang_tua TEXT,
  tanggal_akad DATETIME,
  tanggal_acara DATETIME,
  alamat TEXT,
  latitude DECIMAL(10,7),
  longitude DECIMAL(10,7),
  hormat_kami TEXT,
  musik VARCHAR(255),
  FOREIGN KEY (pesanan_id) REFERENCES pesanan(id)
);
