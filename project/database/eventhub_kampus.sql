CREATE DATABASE IF NOT EXISTS eventhub_kampus
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE eventhub_kampus;

CREATE TABLE IF NOT EXISTS kategori (
    id_kategori INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE,
    deskripsi TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS organisasi (
    id_organisasi INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_organisasi VARCHAR(120) NOT NULL UNIQUE,
    penanggung_jawab VARCHAR(100) NOT NULL,
    email VARCHAR(120) NULL,
    kontak VARCHAR(30) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS lokasi (
    id_lokasi INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_lokasi VARCHAR(120) NOT NULL,
    gedung VARCHAR(100) NOT NULL,
    kapasitas INT UNSIGNED NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kegiatan (
    id_kegiatan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT UNSIGNED NOT NULL,
    id_organisasi INT UNSIGNED NOT NULL,
    id_lokasi INT UNSIGNED NOT NULL,
    nama_kegiatan VARCHAR(150) NOT NULL,
    tanggal DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Draft',
    deskripsi TEXT NULL,
    CONSTRAINT fk_kegiatan_kategori
        FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_kegiatan_organisasi
        FOREIGN KEY (id_organisasi) REFERENCES organisasi(id_organisasi)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_kegiatan_lokasi
        FOREIGN KEY (id_lokasi) REFERENCES lokasi(id_lokasi)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =========================================================
-- DATA AWAL + DATA DUMMY EVENTHUB KAMPUS
-- File tunggal untuk instalasi baru: struktur, relasi, dan seluruh data awal.
-- Aman diimpor ulang: data master dan kegiatan tidak digandakan.
-- =========================================================

INSERT IGNORE INTO kategori (nama_kategori, deskripsi) VALUES
('Seminar', 'Kegiatan berbagi pengetahuan dan wawasan.'),
('Workshop', 'Kegiatan praktik untuk mengembangkan keterampilan.'),
('Kompetisi', 'Kegiatan perlombaan atau kompetisi mahasiswa.'),
('Pengabdian', 'Kegiatan sosial dan pengabdian kepada masyarakat.');

INSERT IGNORE INTO organisasi (nama_organisasi, penanggung_jawab, email, kontak) VALUES
('Himpunan Mahasiswa Ilmu Komputer', 'Ketua HIMA Ilkom', 'hima.ilkom@kampus.ac.id', '081234567801'),
('BEM Fakultas', 'Ketua BEM Fakultas', 'bem.fakultas@kampus.ac.id', '081234567802'),
('Komunitas Developer Kampus', 'Koordinator Komunitas', 'devkampus@kampus.ac.id', '081234567803');

INSERT INTO lokasi (nama_lokasi, gedung, kapasitas)
SELECT 'Auditorium', 'Gedung Fakultas A', 250
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM lokasi WHERE nama_lokasi = 'Auditorium' AND gedung = 'Gedung Fakultas A');

INSERT INTO lokasi (nama_lokasi, gedung, kapasitas)
SELECT 'Ruang Seminar', 'Gedung Fakultas B', 100
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM lokasi WHERE nama_lokasi = 'Ruang Seminar' AND gedung = 'Gedung Fakultas B');

INSERT INTO lokasi (nama_lokasi, gedung, kapasitas)
SELECT 'Laboratorium Komputer 1', 'Gedung Ilmu Komputer', 40
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM lokasi WHERE nama_lokasi = 'Laboratorium Komputer 1' AND gedung = 'Gedung Ilmu Komputer');

INSERT INTO lokasi (nama_lokasi, gedung, kapasitas)
SELECT 'Lapangan Utama', 'Area Kampus Tengah', 500
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM lokasi WHERE nama_lokasi = 'Lapangan Utama' AND gedung = 'Area Kampus Tengah');

INSERT INTO kegiatan
(id_kategori, id_organisasi, id_lokasi, nama_kegiatan, tanggal, jam_mulai, jam_selesai, status, deskripsi)
SELECT
    (SELECT id_kategori FROM kategori WHERE nama_kategori = 'Seminar' LIMIT 1),
    (SELECT id_organisasi FROM organisasi WHERE nama_organisasi = 'Himpunan Mahasiswa Ilmu Komputer' LIMIT 1),
    (SELECT id_lokasi FROM lokasi WHERE nama_lokasi = 'Auditorium' AND gedung = 'Gedung Fakultas A' LIMIT 1),
    'Seminar Karier Teknologi', DATE_ADD(CURDATE(), INTERVAL 7 DAY), '09:00:00', '12:00:00', 'Dibuka', 'Diskusi peluang karier dan perkembangan industri teknologi.'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM kegiatan WHERE nama_kegiatan = 'Seminar Karier Teknologi');

INSERT INTO kegiatan
(id_kategori, id_organisasi, id_lokasi, nama_kegiatan, tanggal, jam_mulai, jam_selesai, status, deskripsi)
SELECT
    (SELECT id_kategori FROM kategori WHERE nama_kategori = 'Workshop' LIMIT 1),
    (SELECT id_organisasi FROM organisasi WHERE nama_organisasi = 'Komunitas Developer Kampus' LIMIT 1),
    (SELECT id_lokasi FROM lokasi WHERE nama_lokasi = 'Laboratorium Komputer 1' AND gedung = 'Gedung Ilmu Komputer' LIMIT 1),
    'Workshop Dasar Pengembangan Web', DATE_ADD(CURDATE(), INTERVAL 14 DAY), '13:00:00', '16:00:00', 'Draft', 'Praktik membangun halaman web sederhana.'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM kegiatan WHERE nama_kegiatan = 'Workshop Dasar Pengembangan Web');

INSERT INTO kegiatan
(id_kategori, id_organisasi, id_lokasi, nama_kegiatan, tanggal, jam_mulai, jam_selesai, status, deskripsi)
SELECT
    (SELECT id_kategori FROM kategori WHERE nama_kategori = 'Kompetisi' LIMIT 1),
    (SELECT id_organisasi FROM organisasi WHERE nama_organisasi = 'BEM Fakultas' LIMIT 1),
    (SELECT id_lokasi FROM lokasi WHERE nama_lokasi = 'Lapangan Utama' AND gedung = 'Area Kampus Tengah' LIMIT 1),
    'Campus Innovation Challenge', DATE_ADD(CURDATE(), INTERVAL 21 DAY), '08:00:00', '15:00:00', 'Dibuka', 'Kompetisi ide dan inovasi mahasiswa.'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM kegiatan WHERE nama_kegiatan = 'Campus Innovation Challenge');


-- =========================================================
-- DATA DUMMY TAMBAHAN
-- =========================================================

-- =========================================================
-- 1. DATA KATEGORI TAMBAHAN
-- =========================================================
INSERT IGNORE INTO kategori (nama_kategori, deskripsi) VALUES
('Talkshow', 'Diskusi interaktif bersama pembicara atau praktisi.'),
('Pelatihan', 'Kegiatan pembelajaran terarah untuk meningkatkan kemampuan.'),
('Pameran', 'Kegiatan menampilkan karya, produk, atau inovasi mahasiswa.'),
('Bakti Sosial', 'Kegiatan sosial untuk membantu masyarakat sekitar.'),
('Kuliah Umum', 'Kegiatan akademik dengan narasumber dari bidang tertentu.'),
('Olahraga', 'Kegiatan olahraga dan pertandingan antarmahasiswa.');

-- =========================================================
-- 2. DATA ORGANISASI TAMBAHAN
-- =========================================================
INSERT IGNORE INTO organisasi
(nama_organisasi, penanggung_jawab, email, kontak) VALUES
('BEM Universitas', 'Presiden Mahasiswa', 'bem.universitas@kampus.ac.id', '081234567804'),
('HIMA Informatika', 'Ketua HIMA Informatika', 'hima.informatika@kampus.ac.id', '081234567805'),
('UKM Robotika', 'Ketua UKM Robotika', 'robotika@kampus.ac.id', '081234567806'),
('UKM Seni dan Budaya', 'Ketua UKM Seni dan Budaya', 'senibudaya@kampus.ac.id', '081234567807'),
('Komunitas Data Science', 'Koordinator Data Science', 'datascience@kampus.ac.id', '081234567808'),
('UKM Olahraga', 'Ketua UKM Olahraga', 'olahraga@kampus.ac.id', '081234567809'),
('UKM Kewirausahaan', 'Ketua UKM Kewirausahaan', 'wirausaha@kampus.ac.id', '081234567810');

-- =========================================================
-- 3. DATA LOKASI TAMBAHAN
-- =========================================================
INSERT INTO lokasi (nama_lokasi, gedung, kapasitas)
SELECT 'Auditorium Utama', 'Gedung Rektorat', 350
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM lokasi
    WHERE nama_lokasi = 'Auditorium Utama' AND gedung = 'Gedung Rektorat'
);

INSERT INTO lokasi (nama_lokasi, gedung, kapasitas)
SELECT 'Lab Multimedia', 'Gedung Ilmu Komputer', 35
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM lokasi
    WHERE nama_lokasi = 'Lab Multimedia' AND gedung = 'Gedung Ilmu Komputer'
);

INSERT INTO lokasi (nama_lokasi, gedung, kapasitas)
SELECT 'Ruang Diskusi Kreatif', 'Student Center', 50
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM lokasi
    WHERE nama_lokasi = 'Ruang Diskusi Kreatif' AND gedung = 'Student Center'
);

INSERT INTO lokasi (nama_lokasi, gedung, kapasitas)
SELECT 'Lapangan Basket', 'Area Sport Center', 120
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM lokasi
    WHERE nama_lokasi = 'Lapangan Basket' AND gedung = 'Area Sport Center'
);

INSERT INTO lokasi (nama_lokasi, gedung, kapasitas)
SELECT 'Galeri Mahasiswa', 'Gedung Student Center', 150
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM lokasi
    WHERE nama_lokasi = 'Galeri Mahasiswa' AND gedung = 'Gedung Student Center'
);

INSERT INTO lokasi (nama_lokasi, gedung, kapasitas)
SELECT 'Ruang Kelas C-201', 'Gedung C', 45
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM lokasi
    WHERE nama_lokasi = 'Ruang Kelas C-201' AND gedung = 'Gedung C'
);

INSERT INTO lokasi (nama_lokasi, gedung, kapasitas)
SELECT 'Aula Serbaguna', 'Gedung Kemahasiswaan', 200
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM lokasi
    WHERE nama_lokasi = 'Aula Serbaguna' AND gedung = 'Gedung Kemahasiswaan'
);

INSERT INTO lokasi (nama_lokasi, gedung, kapasitas)
SELECT 'Co-Working Space', 'Gedung Perpustakaan', 60
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM lokasi
    WHERE nama_lokasi = 'Co-Working Space' AND gedung = 'Gedung Perpustakaan'
);

-- =========================================================
-- 4. DATA KEGIATAN TAMBAHAN
-- Tanggal memakai CURDATE agar tetap relevan saat diimpor.
-- =========================================================
INSERT INTO kegiatan
(id_kategori, id_organisasi, id_lokasi, nama_kegiatan, tanggal,
 jam_mulai, jam_selesai, status, deskripsi)
SELECT
    (SELECT id_kategori FROM kategori WHERE nama_kategori = 'Seminar' LIMIT 1),
    (SELECT id_organisasi FROM organisasi WHERE nama_organisasi = 'Komunitas Data Science' LIMIT 1),
    (SELECT id_lokasi FROM lokasi WHERE nama_lokasi = 'Auditorium Utama' AND gedung = 'Gedung Rektorat' LIMIT 1),
    'Seminar Nasional AI dan Etika Teknologi',
    DATE_ADD(CURDATE(), INTERVAL 3 DAY), '09:00:00', '12:00:00', 'Dibuka',
    'Membahas perkembangan kecerdasan buatan, peluang penerapan, dan tanggung jawab etis.'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM kegiatan WHERE nama_kegiatan = 'Seminar Nasional AI dan Etika Teknologi');

INSERT INTO kegiatan
(id_kategori, id_organisasi, id_lokasi, nama_kegiatan, tanggal,
 jam_mulai, jam_selesai, status, deskripsi)
SELECT
    (SELECT id_kategori FROM kategori WHERE nama_kategori = 'Workshop' LIMIT 1),
    (SELECT id_organisasi FROM organisasi WHERE nama_organisasi = 'HIMA Informatika' LIMIT 1),
    (SELECT id_lokasi FROM lokasi WHERE nama_lokasi = 'Lab Multimedia' AND gedung = 'Gedung Ilmu Komputer' LIMIT 1),
    'Workshop UI/UX Design Sprint',
    DATE_ADD(CURDATE(), INTERVAL 5 DAY), '13:00:00', '16:00:00', 'Dibuka',
    'Latihan menyusun ide, wireframe, dan prototype antarmuka aplikasi.'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM kegiatan WHERE nama_kegiatan = 'Workshop UI/UX Design Sprint');

INSERT INTO kegiatan
(id_kategori, id_organisasi, id_lokasi, nama_kegiatan, tanggal,
 jam_mulai, jam_selesai, status, deskripsi)
SELECT
    (SELECT id_kategori FROM kategori WHERE nama_kategori = 'Kompetisi' LIMIT 1),
    (SELECT id_organisasi FROM organisasi WHERE nama_organisasi = 'Komunitas Developer Kampus' LIMIT 1),
    (SELECT id_lokasi FROM lokasi WHERE nama_lokasi = 'Co-Working Space' AND gedung = 'Gedung Perpustakaan' LIMIT 1),
    'Hackathon Solusi Smart Campus',
    DATE_ADD(CURDATE(), INTERVAL 9 DAY), '08:00:00', '20:00:00', 'Dibuka',
    'Kompetisi tim untuk membuat solusi digital bagi kebutuhan lingkungan kampus.'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM kegiatan WHERE nama_kegiatan = 'Hackathon Solusi Smart Campus');

INSERT INTO kegiatan
(id_kategori, id_organisasi, id_lokasi, nama_kegiatan, tanggal,
 jam_mulai, jam_selesai, status, deskripsi)
SELECT
    (SELECT id_kategori FROM kategori WHERE nama_kategori = 'Talkshow' LIMIT 1),
    (SELECT id_organisasi FROM organisasi WHERE nama_organisasi = 'BEM Universitas' LIMIT 1),
    (SELECT id_lokasi FROM lokasi WHERE nama_lokasi = 'Auditorium Utama' AND gedung = 'Gedung Rektorat' LIMIT 1),
    'Talkshow Alumni: Karier di Industri Digital',
    DATE_ADD(CURDATE(), INTERVAL 12 DAY), '10:00:00', '12:00:00', 'Draft',
    'Berbagi pengalaman alumni mengenai persiapan karier dan dunia kerja digital.'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM kegiatan WHERE nama_kegiatan = 'Talkshow Alumni: Karier di Industri Digital');

INSERT INTO kegiatan
(id_kategori, id_organisasi, id_lokasi, nama_kegiatan, tanggal,
 jam_mulai, jam_selesai, status, deskripsi)
SELECT
    (SELECT id_kategori FROM kategori WHERE nama_kategori = 'Pelatihan' LIMIT 1),
    (SELECT id_organisasi FROM organisasi WHERE nama_organisasi = 'Komunitas Data Science' LIMIT 1),
    (SELECT id_lokasi FROM lokasi WHERE nama_lokasi = 'Lab Multimedia' AND gedung = 'Gedung Ilmu Komputer' LIMIT 1),
    'Pelatihan Data Analytics Dasar',
    DATE_ADD(CURDATE(), INTERVAL 15 DAY), '13:00:00', '16:00:00', 'Dibuka',
    'Pengenalan pengolahan data, visualisasi sederhana, dan interpretasi hasil.'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM kegiatan WHERE nama_kegiatan = 'Pelatihan Data Analytics Dasar');

INSERT INTO kegiatan
(id_kategori, id_organisasi, id_lokasi, nama_kegiatan, tanggal,
 jam_mulai, jam_selesai, status, deskripsi)
SELECT
    (SELECT id_kategori FROM kategori WHERE nama_kategori = 'Pameran' LIMIT 1),
    (SELECT id_organisasi FROM organisasi WHERE nama_organisasi = 'UKM Robotika' LIMIT 1),
    (SELECT id_lokasi FROM lokasi WHERE nama_lokasi = 'Galeri Mahasiswa' AND gedung = 'Gedung Student Center' LIMIT 1),
    'Pameran Karya Inovasi Mahasiswa',
    DATE_ADD(CURDATE(), INTERVAL 20 DAY), '09:00:00', '15:00:00', 'Draft',
    'Pameran prototype, karya teknologi, dan proyek kreatif mahasiswa.'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM kegiatan WHERE nama_kegiatan = 'Pameran Karya Inovasi Mahasiswa');

INSERT INTO kegiatan
(id_kategori, id_organisasi, id_lokasi, nama_kegiatan, tanggal,
 jam_mulai, jam_selesai, status, deskripsi)
SELECT
    (SELECT id_kategori FROM kategori WHERE nama_kategori = 'Bakti Sosial' LIMIT 1),
    (SELECT id_organisasi FROM organisasi WHERE nama_organisasi = 'HIMA Informatika' LIMIT 1),
    (SELECT id_lokasi FROM lokasi WHERE nama_lokasi = 'Aula Serbaguna' AND gedung = 'Gedung Kemahasiswaan' LIMIT 1),
    'Bakti Sosial Kampus Peduli',
    DATE_SUB(CURDATE(), INTERVAL 12 DAY), '08:00:00', '13:00:00', 'Selesai',
    'Kegiatan pengumpulan dan penyaluran bantuan untuk warga sekitar kampus.'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM kegiatan WHERE nama_kegiatan = 'Bakti Sosial Kampus Peduli');

INSERT INTO kegiatan
(id_kategori, id_organisasi, id_lokasi, nama_kegiatan, tanggal,
 jam_mulai, jam_selesai, status, deskripsi)
SELECT
    (SELECT id_kategori FROM kategori WHERE nama_kategori = 'Kuliah Umum' LIMIT 1),
    (SELECT id_organisasi FROM organisasi WHERE nama_organisasi = 'BEM Fakultas' LIMIT 1),
    (SELECT id_lokasi FROM lokasi WHERE nama_lokasi = 'Auditorium Utama' AND gedung = 'Gedung Rektorat' LIMIT 1),
    'Kuliah Umum Transformasi Digital',
    DATE_SUB(CURDATE(), INTERVAL 5 DAY), '09:00:00', '11:30:00', 'Selesai',
    'Kuliah umum mengenai dampak transformasi digital dalam pendidikan dan masyarakat.'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM kegiatan WHERE nama_kegiatan = 'Kuliah Umum Transformasi Digital');

INSERT INTO kegiatan
(id_kategori, id_organisasi, id_lokasi, nama_kegiatan, tanggal,
 jam_mulai, jam_selesai, status, deskripsi)
SELECT
    (SELECT id_kategori FROM kategori WHERE nama_kategori = 'Olahraga' LIMIT 1),
    (SELECT id_organisasi FROM organisasi WHERE nama_organisasi = 'UKM Olahraga' LIMIT 1),
    (SELECT id_lokasi FROM lokasi WHERE nama_lokasi = 'Lapangan Basket' AND gedung = 'Area Sport Center' LIMIT 1),
    'Turnamen Basket Antar Himpunan',
    DATE_ADD(CURDATE(), INTERVAL 7 DAY), '08:00:00', '17:00:00', 'Dibuka',
    'Pertandingan persahabatan basket antarkomunitas dan himpunan mahasiswa.'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM kegiatan WHERE nama_kegiatan = 'Turnamen Basket Antar Himpunan');

INSERT INTO kegiatan
(id_kategori, id_organisasi, id_lokasi, nama_kegiatan, tanggal,
 jam_mulai, jam_selesai, status, deskripsi)
SELECT
    (SELECT id_kategori FROM kategori WHERE nama_kategori = 'Pameran' LIMIT 1),
    (SELECT id_organisasi FROM organisasi WHERE nama_organisasi = 'UKM Seni dan Budaya' LIMIT 1),
    (SELECT id_lokasi FROM lokasi WHERE nama_lokasi = 'Galeri Mahasiswa' AND gedung = 'Gedung Student Center' LIMIT 1),
    'Malam Apresiasi Seni Kampus',
    DATE_ADD(CURDATE(), INTERVAL 25 DAY), '18:00:00', '21:00:00', 'Draft',
    'Pertunjukan musik, tari, dan apresiasi karya seni mahasiswa.'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM kegiatan WHERE nama_kegiatan = 'Malam Apresiasi Seni Kampus');

INSERT INTO kegiatan
(id_kategori, id_organisasi, id_lokasi, nama_kegiatan, tanggal,
 jam_mulai, jam_selesai, status, deskripsi)
SELECT
    (SELECT id_kategori FROM kategori WHERE nama_kategori = 'Pelatihan' LIMIT 1),
    (SELECT id_organisasi FROM organisasi WHERE nama_organisasi = 'HIMA Informatika' LIMIT 1),
    (SELECT id_lokasi FROM lokasi WHERE nama_lokasi = 'Ruang Kelas C-201' AND gedung = 'Gedung C' LIMIT 1),
    'Kelas Persiapan Program Kreativitas Mahasiswa',
    DATE_ADD(CURDATE(), INTERVAL 2 DAY), '13:00:00', '15:00:00', 'Dibuka',
    'Pendampingan awal penyusunan ide dan proposal Program Kreativitas Mahasiswa.'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM kegiatan WHERE nama_kegiatan = 'Kelas Persiapan Program Kreativitas Mahasiswa');

INSERT INTO kegiatan
(id_kategori, id_organisasi, id_lokasi, nama_kegiatan, tanggal,
 jam_mulai, jam_selesai, status, deskripsi)
SELECT
    (SELECT id_kategori FROM kategori WHERE nama_kategori = 'Talkshow' LIMIT 1),
    (SELECT id_organisasi FROM organisasi WHERE nama_organisasi = 'UKM Kewirausahaan' LIMIT 1),
    (SELECT id_lokasi FROM lokasi WHERE nama_lokasi = 'Ruang Diskusi Kreatif' AND gedung = 'Student Center' LIMIT 1),
    'Webinar Startup dan Entrepreneurship',
    DATE_ADD(CURDATE(), INTERVAL 18 DAY), '09:00:00', '11:00:00', 'Dibuka',
    'Diskusi membangun ide bisnis, validasi pasar, dan pengembangan startup mahasiswa.'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM kegiatan WHERE nama_kegiatan = 'Webinar Startup dan Entrepreneurship');


INSERT INTO kegiatan
(id_kategori, id_organisasi, id_lokasi, nama_kegiatan, tanggal,
 jam_mulai, jam_selesai, status, deskripsi)
SELECT
    (SELECT id_kategori FROM kategori WHERE nama_kategori = 'Seminar' LIMIT 1),
    (SELECT id_organisasi FROM organisasi WHERE nama_organisasi = 'BEM Universitas' LIMIT 1),
    (SELECT id_lokasi FROM lokasi WHERE nama_lokasi = 'Aula Serbaguna' AND gedung = 'Gedung Kemahasiswaan' LIMIT 1),
    'Simulasi Pameran Teknologi Kampus',
    DATE_ADD(CURDATE(), INTERVAL 28 DAY), '09:00:00', '14:00:00', 'Dibatalkan',
    'Contoh kegiatan dengan status dibatalkan untuk demonstrasi pengelolaan status.'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM kegiatan WHERE nama_kegiatan = 'Simulasi Pameran Teknologi Kampus');

-- Akhir data dummy tambahan.
-- Ringkasan yang diharapkan setelah import pertama:
-- Kategori: 10, Organisasi: 10, Lokasi: 12, Kegiatan: 16
-- (termasuk data awal dari eventhub_kampus.sql).
