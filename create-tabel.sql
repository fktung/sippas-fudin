CREATE TABLE `golongan` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `kode` VARCHAR(255) NOT NULL,
    `nama` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE (`kode`)
) ENGINE = InnoDB;

CREATE TABLE `tarif_lps` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `nama` VARCHAR(255) NOT NULL,
    `id_jenis_zona` INT NULL,
    `golongan` INT NOT NULL,
    `tarif_perkg` INT NOT NULL,
    `tarif_perbln` INT NOT NULL,
    PRIMARY KEY (`id`),
    KEY `id_jenis_zona` (`id_jenis_zona`),
    KEY `golongan` (`golongan`),
    CONSTRAINT `tarif_lps_ibfk_1` FOREIGN KEY (`id_jenis_zona`) REFERENCES `jenis_zona` (`id`),
    CONSTRAINT `tarif_lps_ibfk_2` FOREIGN KEY (`golongan`) REFERENCES `golongan` (`id`)
) ENGINE = InnoDB;

INSERT INTO golongan (kode, nama) VALUES
    ('R-1', 'Rumah Tangga Miskin'),
    ('R-2', 'Rumah Tangga Kelas Bawah'),
    ('R-3', 'Rumah Tangga Kelas Menengah'),
    ('R-4', 'Rumah Tangga Kelas Atas'),
    ('R-5', 'Rumah Kos 1 s.d 10 kamar'),
    ('R-6', 'Rumah Kos 11 s.d 20 kamar'),
    ('R-7', 'Rumah Kos 21 s.d 30 kamar'),
    ('R-8', 'Rumah Kos di atas 30 kamar'),
    ('B-1', 'Bisnis Kecil'),
    ('B-2', 'Bisnis Sedang'),
    ('B-3', 'Lapak Pada Pasar Desa'),
    ('B-4', 'Kios Pada Pasar Desa'),
    ('F-1', 'Fasilitas Umum Kelas-1'),
    ('F-2', 'Fasilitas Umum Kelas-2'),
    ('I-1', 'Industri Kecil / Rumah Tangga');

INSERT INTO `menu_sub` 
	(`sub_id`, `menu_header_id`, `title`, `url`, `icon`, `is_active`) 
	VALUES 
	(NULL, '3', 'Tarif LPS', 'tariflps', 'fas fa-fw fa-money-bill', '1');