

DROP TABLE IF EXISTS `prestasi`;
DROP TABLE IF EXISTS `proyek`;
DROP TABLE IF EXISTS `mahasiswa`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `nama`       VARCHAR(120)  NOT NULL,
  `email`      VARCHAR(150)  NOT NULL UNIQUE,
  `password`   VARCHAR(255)  NOT NULL,
  `role`       ENUM('admin','mahasiswa','dosen') NOT NULL DEFAULT 'mahasiswa',
  `nim_nip`    VARCHAR(40)   DEFAULT NULL,
  `prodi`      VARCHAR(80)   DEFAULT 'Pendidikan Teknologi Informasi',
  `created_at` DATETIME      DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `mahasiswa` (
  `id_mahasiswa` INT AUTO_INCREMENT PRIMARY KEY,
  `nim`          VARCHAR(20) DEFAULT NULL UNIQUE,
  `nama`         VARCHAR(120) NOT NULL,
  `angkatan`     YEAR NOT NULL,
  `prodi`        VARCHAR(80) DEFAULT 'Pendidikan Teknologi Informasi',
  `foto`         VARCHAR(255) DEFAULT NULL,
  `created_at`   DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `prestasi` (
  `id_prestasi`   INT AUTO_INCREMENT PRIMARY KEY,
  `id_mahasiswa`  INT NOT NULL,
  `nama_kegiatan` VARCHAR(255) NOT NULL,
  `tingkat`       ENUM('Universitas','Provinsi','Nasional','Internasional') NOT NULL,
  `tahun`         YEAR NOT NULL,
  `foto`          VARCHAR(255) DEFAULT NULL,
  `deskripsi`     TEXT DEFAULT NULL,
  `sertifikat`    VARCHAR(255) DEFAULT NULL,
  `status`        ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `catatan_admin` VARCHAR(255) DEFAULT NULL,
  `created_at`    DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_prestasi_mhs`
    FOREIGN KEY (`id_mahasiswa`) REFERENCES `mahasiswa`(`id_mahasiswa`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `proyek` (
  `id_proyek`    INT AUTO_INCREMENT PRIMARY KEY,
  `id_mahasiswa` INT NOT NULL,
  `anggota`      TEXT NULL,
  `judul`        VARCHAR(200) NOT NULL,
  `kategori`     ENUM('Tugas','Penelitian','Tugas Akhir','Lainnya') NOT NULL DEFAULT 'Tugas',
  `tahun`        YEAR NOT NULL,
  `deskripsi`    TEXT,
  `file_proyek`  VARCHAR(255) DEFAULT NULL,
  `status`       ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `catatan_admin` VARCHAR(255) DEFAULT NULL,
  `created_at`   DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_proyek_mhs`
    FOREIGN KEY (`id_mahasiswa`) REFERENCES `mahasiswa`(`id_mahasiswa`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =====================================================================
-- SEED USERS  (admin / mahasiswa / dosen)
--   admin     -> admin@pti.ac.id   / admin123
--   mahasiswa -> fida@pti.ac.id    / mhs12345
--   dosen     -> dosen@pti.ac.id   / dosen123
-- =====================================================================
INSERT INTO `users`(`nama`,`email`,`password`,`role`,`nim_nip`) VALUES
('Admin SIPRESMA',       'admin@pti.ac.id', '$2y$10$CAVszt4cH8W8NP.D4pKx.OUPOOmAwXMpuFc6T0TP7.lFt0LnY2SUa','admin','ADM001'),
('Fida Enjellia A. Ayu', 'fida@pti.ac.id',  '$2y$10$pSv5fG90YsjrKcBzQgzzT.oQumWrWi6UBBDPOkbTUF7QjUR8v6bbW','mahasiswa','2413031001'),
('Dosen PTI',            'dosen@pti.ac.id', '$2y$10$rpLuAODA78eCJA3zAHE.ZuRIqIFBfzjW.EKhpPNLxiQL6gRt4VIfW','dosen','198501012010011001');

-- =====================================================================
-- SEED MAHASISWA -- semua nama diambil dari PDF Prestasi
-- =====================================================================
INSERT INTO `mahasiswa`(`id_mahasiswa`,`nim`,`nama`,`angkatan`,`foto`) VALUES
(1,  '2413031001','Fida Enjellia Anggoroning Ayu', 2024, 'assets/img/galeri/fida.png'),
(2,  '2513031001','Nia Ramadhani',                 2025, 'assets/img/galeri/nia.png'),
(3,  '2413031002','Mutiara Salsabilla',            2024, 'assets/img/galeri/muti.png'),
(4,  '2313031001','M. Husnu Al Hafidz',            2023, 'assets/img/galeri/husnu.png'),
(5,  '2513031002','Nofa Ariko Aldiyansyah',        2025, 'assets/img/galeri/nova_ima.png'),
(6,  '2413031003','Nad Rotul Imaniyah',            2024, 'assets/img/galeri/ima_kmu.png'),
(7,  '2413031004','Muhammad Khoirul Ramadhan',     2024, 'assets/img/galeri/khoirul.png'),
(8,  '2413031005','Devwan Hidayawan',              2024, 'assets/img/galeri/devwan.png'),
(9,  '2413031006','Siti Nur Aida',                 2024, 'assets/img/galeri/aida_ipsi.png'),
(10, '2413031007','M. Fadhill Hafizh Al Qori',     2024, 'assets/img/galeri/hafiz_kesenian.png'),
(11, '2413031008','Dewi Yulianti',                 2024, 'assets/img/galeri/dewi_emas.png'),
(12, '2413031009','Nelen Anggreaini',              2024, 'assets/img/galeri/nelen.png'),
(13, '2413031010','M. Jerfri Akbar',               2024, 'assets/img/galeri/nia_jefri.png'),
(14, '2413031011','Khoirunnisa Stiani',            2024, 'assets/img/galeri/khoirunnisa.png'),
(15, '2413031012','Santi Alya Safitri',            2024, 'assets/img/galeri/santi.png'),
(16, '2413031013','Zapriyan Hadari',               2024, 'assets/img/galeri/zapriyan.png'),
(17, '2413031014','Puspo Wardoyo',                 2024, 'assets/img/galeri/puspo.png'),
(18, '2413031015','Sysy Permatasari',              2024, 'assets/img/galeri/sysy.png');

-- =====================================================================
-- SEED PRESTASI -- 1 baris = 1 prestasi pada PDF, foto match dengan PDF
-- =====================================================================
INSERT INTO `prestasi`(`id_mahasiswa`,`nama_kegiatan`,`tingkat`,`tahun`,`foto`,`deskripsi`,`status`) VALUES
(1,  'Juara 1 Lomba Essay Nasional - PT Cahaya Generasi Prestasi Indonesia',
     'Nasional',     2025, 'assets/img/galeri/fida.png',
     'Fida Enjellia Anggoroning Ayu (PTI 24) meraih Juara 1 Lomba Essay tingkat Nasional yang diselenggarakan oleh PT Cahaya Generasi Prestasi Indonesia.',
     'approved'),
(2,  'Juara 3 Solo Song - Gamud 2025 Himasakta FKIP Unila',
     'Universitas',  2025, 'assets/img/galeri/nia.png',
     'Nia Ramadhani (PTI 25) meraih Juara 3 Lomba Solo Song pada Gelaran Karya Eksakta Muda (Gamud) 2025 yang diselenggarakan Himasakta FKIP Universitas Lampung.',
     'approved'),
(3,  'Juara 1 Solo Song - Gamud 2025 Himasakta FKIP Unila',
     'Universitas',  2025, 'assets/img/galeri/muti.png',
     'Mutiara Salsabilla (PTI 24) meraih Juara 1 Lomba Solo Song pada Gelaran Karya Eksakta Muda (Gamud) 2025 yang diselenggarakan Himasakta FKIP Universitas Lampung.',
     'approved'),
(4,  'Juara 1 Desain Poster - Gamud 2025 Himasakta FKIP Unila',
     'Universitas',  2025, 'assets/img/galeri/husnu.png',
     'M. Husnu Al Hafidz (PTI 23) meraih Juara 1 Lomba Desain Poster pada Gelaran Karya Eksakta Muda (Gamud) 2025 yang diselenggarakan Himasakta FKIP Universitas Lampung.',
     'approved'),
(5,  'Lolos Magang HUMAS Universitas Lampung Batch 4 - Divisi Video Editor',
     'Universitas',  2025, 'assets/img/galeri/nova_ima.png',
     'Nofa Ariko Aldiyansyah (PTI 25) lolos seleksi akhir Magang HUMAS Universitas Lampung Batch 4 sebagai Divisi Video Editor.',
     'approved'),
(6,  'Lolos Magang HUMAS Universitas Lampung Batch 4 - Divisi Ilustrator',
     'Universitas',  2025, 'assets/img/galeri/nova_ima.png',
     'Nad Rotul Imaniyah (PTI 24) lolos seleksi akhir Magang HUMAS Universitas Lampung Batch 4 sebagai Divisi Ilustrator.',
     'approved'),
(7,  'Pemenang Challenge Photography - UPT Perpustakaan Universitas Lampung',
     'Universitas',  2024, 'assets/img/galeri/khoirul.png',
     'Muhammad Khoirul Ramadhan (PTI 24) terpilih sebagai Pemenang Challenge Photography yang diselenggarakan oleh Komunitas Baca UPT Perpustakaan Universitas Lampung.',
     'approved'),
(8,  'Juara 3 Fotografi HIMECO 2025 (Himasakta Media Competition)',
     'Universitas',  2025, 'assets/img/galeri/devwan.png',
     'Devwan Hidayawan (PTI 24) meraih Juara 3 Lomba Fotografi HIMECO (Himasakta Media Competition) 2025 yang diselenggarakan Himasakta FKIP Universitas Lampung.',
     'approved'),
(9,  'Juara 3 Bersama Pencak Silat - Lampung Begawi 2025',
     'Provinsi',     2025, 'assets/img/galeri/aida_begawi.png',
     'Siti Nur Aida (PTI 24) meraih Juara 3 Bersama Lomba Kejuaraan Pencak Silat tingkat Provinsi yang diselenggarakan Lampung Begawi 2025.',
     'approved'),
(9,  'Peraih Medali Emas IPSI - Lampung Open 2',
     'Provinsi',     2026, 'assets/img/galeri/aida_ipsi.png',
     'Siti Nur Aida (PTI 24) Peraih Medali Emas di pertandingan Kejuaraan Nasional Se-Indonesia IPSI Lampung Open 2.',
     'approved'),
(9,  'Peraih Medali Emas Pencak Silat - Kejuaraan Daerah',
     'Provinsi',     2025, 'assets/img/galeri/aida_emas.png',
     'Siti Nur Aida (PTI 24) Peraih Medali Emas pada cabang Pencak Silat di kejuaraan daerah tingkat Provinsi Lampung.',
     'approved'),
(10, 'Juara 1 Lomba Kesenian tingkat Nasional',
     'Nasional',     2025, 'assets/img/galeri/hafiz_kesenian.png',
     'M. Fadhill Hafizh Al Qori (PTI 24) meraih Juara 1 Lomba Kesenian tingkat Nasional.',
     'approved'),
(10, 'Juara 1 Menggambar & Juara 1 Poster - Golden Islamic Competition Indonesia',
     'Nasional',     2025, 'assets/img/galeri/hafiz_golden.png',
     'M. Fadhill Hafizh Al Qori (PTI 24) meraih Juara 1 Lomba Menggambar dan Juara 1 Lomba Poster pada Golden Islamic Competition Indonesia tingkat Mahasiswa Nasional.',
     'approved'),
(10, 'Juara Harapan 1 Kaligrafi & Harapan 2 Poster Mahasiswa Nasional',
     'Nasional',     2025, 'assets/img/galeri/hafiz_harapan.png',
     'M. Fadhill Hafizh Al Qori (PTI 24) meraih Juara Harapan 1 Lomba Kaligrafi dan Juara Harapan 2 Lomba Poster Mahasiswa tingkat Nasional.',
     'approved'),
(6,  'Juara 1 Lomba Menggambar & Juara 1 Lomba Poster Mahasiswa Nasional',
     'Nasional',     2025, 'assets/img/galeri/ima_menggambar.png',
     'Nad Rotul Imaniyah (PTI 24) meraih Juara 1 Lomba Menggambar dan Juara 1 Lomba Poster tingkat Mahasiswa Nasional.',
     'approved'),
(6,  'Juara 1 Lomba Poster KMU Unila',
     'Universitas',  2025, 'assets/img/galeri/ima_kmu.png',
     'Nad Rotul Imaniyah (PTI 24) meraih Juara 1 Lomba Poster pada ajang KMU Universitas Lampung.',
     'approved'),
(11, 'Peraih Medali Emas Karate Kata Perorangan - Lampung Open Karate Champions Piala Gubernur',
     'Provinsi',     2026, 'assets/img/galeri/dewi_emas.png',
     'Dewi Yulianti (PTI 24) Peraih Medali Emas cabang Karate Kata Perorangan Senior Putri pada ajang Lampung Open Karate Champions Piala Gubernur.',
     'approved'),
(11, 'Juara 2 Kata Perorangan Senior Putri - Kejuaraan Karate INTAR Piala Rektor Unila',
     'Provinsi',     2026, 'assets/img/galeri/dewi_kata.png',
     'Dewi Yulianti (PTI 24) meraih Juara 2 Kelas KATA Perorangan Senior Putri pada Kejuaraan Karate INTAR Piala Rektor Universitas Lampung.',
     'approved'),
(11, 'Juara 2 Lomba Poster - APOMSI HMJ PBS Universitas Lampung',
     'Provinsi',     2025, 'assets/img/galeri/dewi_poster.png',
     'Dewi Yulianti (PTI 24) meraih Juara 2 Lomba Poster tingkat Provinsi pada ajang APOMSI HMJ PBS Universitas Lampung.',
     'approved'),
(11, 'Juara 3 Kumite Senior Putri - Kejuaraan Karate',
     'Provinsi',     2026, 'assets/img/galeri/dewi_kumite.png',
     'Dewi Yulianti (PTI 24) meraih Juara 3 cabang KUMITE Senior Putri pada Kejuaraan Karate.',
     'approved'),
(11, 'Juara 3 Kumite -55kg Senior Putri - INTAR Piala Rektor Unila',
     'Provinsi',     2026, 'assets/img/galeri/dewi_kumite55.png',
     'Dewi Yulianti (PTI 24) meraih Juara 3 Kelas KUMITE -55 Senior Putri pada Kejuaraan Karate INTAR Piala Rektor Universitas Lampung.',
     'approved'),
(12, 'Penerima Hibah PMW (Program Mahasiswa Wirausaha)',
     'Universitas',  2025, 'assets/img/galeri/nelen.png',
     'Nelen Anggreaini (PTI 24) terpilih sebagai penerima hibah Program Mahasiswa Wirausaha (PMW) Universitas Lampung.',
     'approved'),
(2,  'Juara Badminton Ganda - Eksakta Sport 2025',
     'Universitas',  2025, 'assets/img/galeri/nia_jefri.png',
     'Nia Ramadhani & M. Jerfri Akbar (PTI) meraih Juara Lomba Badminton Ganda pada ajang Eksakta Sport 2025.',
     'approved'),
(13, 'Juara Badminton Ganda - Eksakta Sport 2025',
     'Universitas',  2025, 'assets/img/galeri/nia_jefri.png',
     'M. Jerfri Akbar bersama Nia Ramadhani meraih Juara Lomba Badminton Ganda pada Eksakta Sport 2025.',
     'approved'),
(1,  'Juara 2 Futsal Putri - TEAM2ONE',
     'Universitas',  2025, 'assets/img/galeri/tim2one.png',
     'TEAM2ONE (tim futsal mahasiswi PTI) meraih Juara 2 Lomba Futsal pada ajang internal FKIP Universitas Lampung.',
     'approved'),
(8,  'Juara 1 Futsal - TEAM INTECGYON',
     'Universitas',  2025, 'assets/img/galeri/tim_intecgyon.png',
     'TEAM INTECGYON (tim futsal mahasiswa PTI) meraih Juara 1 Lomba Futsal pada ajang internal FKIP Universitas Lampung.',
     'approved'),
(7,  'Juara 1 Mobile Legend - TEAM RESBOB TABRAK',
     'Universitas',  2025, 'assets/img/galeri/tim_mlbb.png',
     'TEAM RESBOB TABRAK (tim e-sport mahasiswa PTI) meraih Juara 1 turnamen Mobile Legend antar mahasiswa.',
     'approved'),
(8,  'Tim Produksi Konten Dokumentasi PTI',
     'Universitas',  2025, 'assets/img/galeri/devwan_dkk.png',
     'Devwan Hidayawan bersama tim mahasiswa PTI memenangkan tantangan produksi konten dokumentasi kegiatan kampus.',
     'approved'),
(14, 'Juara Lomba Catur - Eksakta Sport 2026',
     'Universitas',  2026, 'assets/img/galeri/khoirunnisa.png',
     'Khoirunnisa Stiani (PTI 24) meraih Juara Lomba Catur pada ajang Eksakta Sport 2026.',
     'approved'),
(15, 'Juara Lomba Tilawah Mahasiswa',
     'Universitas',  2025, 'assets/img/galeri/santi.png',
     'Santi Alya Safitri (PTI 24) meraih Juara Lomba Tilawah Mahasiswa tingkat Universitas.',
     'approved'),
(16, 'Juara Lomba Karya Tulis Ilmiah Mahasiswa',
     'Universitas',  2025, 'assets/img/galeri/zapriyan.png',
     'Zapriyan Hadari (PTI 24) meraih Juara Lomba Karya Tulis Ilmiah Mahasiswa tingkat Universitas.',
     'approved'),
(17, 'Juara Lomba Desain UI/UX Mahasiswa',
     'Universitas',  2025, 'assets/img/galeri/puspo.png',
     'Puspo Wardoyo (PTI 24) meraih Juara Lomba Desain UI/UX Mahasiswa tingkat Universitas.',
     'approved'),
(18, 'Juara Lomba Vokal Solo - Gamud 2025 PMIPA',
     'Universitas',  2025, 'assets/img/galeri/sysy.png',
     'Sysy Permatasari (PTI 24) meraih Juara Lomba Vokal Solo pada Gamud 2025 tingkat Jurusan PMIPA.',
     'approved');

-- =====================================================================
-- SEED PROYEK
-- =====================================================================
INSERT INTO `proyek`(`id_mahasiswa`,`judul`,`kategori`,`tahun`,`deskripsi`,`status`) VALUES
(1, 'SIPRESMA-PTI: Sistem Informasi Prestasi & Repository Mahasiswa', 'Tugas Akhir', 2025, 'Platform terpusat untuk mendokumentasikan prestasi & proyek mahasiswa Pendidikan Teknologi Informasi FKIP Universitas Lampung berbasis web.', 'approved'),
(5, 'Video Profile HUMAS Universitas Lampung Batch 4',                'Tugas',       2025, 'Video profil yang diproduksi sebagai bagian dari program magang HUMAS Unila Divisi Video Editor.', 'approved'),
(6, 'Ilustrasi Kampanye Literasi Digital Mahasiswa PTI',              'Tugas',       2025, 'Seri ilustrasi edukatif untuk kampanye literasi digital di lingkungan FKIP Unila.', 'approved'),
(7, 'Photo Story: Komunitas Baca Perpustakaan Universitas Lampung',   'Tugas',       2024, 'Cerita foto pemenang Challenge Photography UPT Perpustakaan Universitas Lampung.', 'approved'),
(10,'Poster Edukasi Islami untuk Pelajar',                            'Tugas',       2025, 'Karya poster pemenang Golden Islamic Competition Indonesia tingkat Mahasiswa Nasional.', 'approved'),
(2, 'Aplikasi E-Learning Adaptif untuk Mata Kuliah Pemrograman Dasar','Penelitian',  2025, 'Penerapan adaptive learning untuk meningkatkan pemahaman mahasiswa baru PTI pada pemrograman dasar.', 'pending');
