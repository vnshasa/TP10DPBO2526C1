# TP10DPBO2526C1 — EventHub Kampus

**Mata kuliah:** Desain dan Pemrograman Berorientasi Objek (DPBO)  
**Tugas:** Tugas Praktikum 10 — Modul 11 (Model-View-ViewModel / MVVM)  
**Nama:** Vanisha Septiani Auliaputri  
**NIM:** 2510735  
**Kelas:** Ilmu Komputer C1  
**Tema aplikasi:** Pengelolaan kegiatan kampus  
**Teknologi:** PHP Native, MySQL/MariaDB, PDO, HTML, dan CSS

## JANJI

Saya *Vanisha Septiani Auliaputri* dengan *NIM 2510735* mengerjakan Tugas Praktikum 10 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

---

## 1. Deskripsi Program

**EventHub Kampus** adalah aplikasi web sederhana untuk mengelola kegiatan yang diselenggarakan di lingkungan kampus. Aplikasi ini mengelola data kategori kegiatan, organisasi penyelenggara, lokasi kegiatan, dan agenda kegiatan dalam satu sistem.

Aplikasi dibuat menggunakan PHP Native dan menerapkan arsitektur **Model-View-ViewModel (MVVM)**. Antarmuka menggunakan template HTML murni yang dihubungkan dengan data dari ViewModel melalui placeholder.

Tampilan menggunakan tema gelap dengan kombinasi warna biru dan ungu.

## 2. Fitur Aplikasi

### 2.1 Dashboard

- Menampilkan ringkasan jumlah kegiatan, kategori, organisasi, dan lokasi.
- Menampilkan daftar kegiatan mendatang.
- Menyediakan navigasi ke pengelolaan setiap data.

### 2.2 Kategori

- **Create:** menambahkan kategori kegiatan.
- **Read:** menampilkan daftar kategori dan jumlah kegiatan pada setiap kategori.
- **Update:** mengubah nama dan deskripsi kategori.
- **Delete:** menghapus kategori yang belum digunakan oleh kegiatan.

### 2.3 Organisasi

- **Create:** menambahkan organisasi penyelenggara.
- **Read:** menampilkan daftar organisasi dan jumlah kegiatan yang diselenggarakan.
- **Update:** mengubah informasi organisasi.
- **Delete:** menghapus organisasi yang belum digunakan oleh kegiatan.

### 2.4 Lokasi

- **Create:** menambahkan lokasi kegiatan.
- **Read:** menampilkan daftar lokasi, gedung/area, kapasitas, dan jumlah kegiatan.
- **Update:** mengubah informasi lokasi.
- **Delete:** menghapus lokasi yang belum digunakan oleh kegiatan.

### 2.5 Kegiatan

- **Create:** menambahkan kegiatan dengan memilih kategori, organisasi, dan lokasi.
- **Read:** menampilkan kegiatan beserta nama kategori, penyelenggara, dan lokasi.
- **Update:** mengubah informasi kegiatan dan relasi yang digunakan.
- **Delete:** menghapus kegiatan.
- Validasi memeriksa kolom wajib, pilihan relasi, status kegiatan, serta urutan jam mulai dan jam selesai.

Status kegiatan yang tersedia adalah **Draft**, **Dibuka**, **Selesai**, dan **Dibatalkan**.

## 3. Desain Database

Database yang digunakan bernama `eventhub_kampus` dan terdiri dari empat tabel.

### 3.1 Tabel `kategori`

| Kolom | Keterangan |
|---|---|
| `id_kategori` | Primary key, auto increment. |
| `nama_kategori` | Nama kategori, wajib dan unik. |
| `deskripsi` | Penjelasan kategori. |

### 3.2 Tabel `organisasi`

| Kolom | Keterangan |
|---|---|
| `id_organisasi` | Primary key, auto increment. |
| `nama_organisasi` | Nama organisasi, wajib dan unik. |
| `penanggung_jawab` | Nama penanggung jawab. |
| `email` | Email organisasi. |
| `kontak` | Nomor kontak organisasi. |

### 3.3 Tabel `lokasi`

| Kolom | Keterangan |
|---|---|
| `id_lokasi` | Primary key, auto increment. |
| `nama_lokasi` | Nama ruang atau area. |
| `gedung` | Nama gedung atau area kampus. |
| `kapasitas` | Kapasitas orang. |

### 3.4 Tabel `kegiatan`

| Kolom | Keterangan |
|---|---|
| `id_kegiatan` | Primary key, auto increment. |
| `id_kategori` | Foreign key ke `kategori.id_kategori`. |
| `id_organisasi` | Foreign key ke `organisasi.id_organisasi`. |
| `id_lokasi` | Foreign key ke `lokasi.id_lokasi`. |
| `nama_kegiatan` | Nama kegiatan. |
| `tanggal` | Tanggal pelaksanaan. |
| `jam_mulai` | Waktu mulai. |
| `jam_selesai` | Waktu selesai. |
| `status` | Status kegiatan. |
| `deskripsi` | Keterangan kegiatan. |

### 3.5 Relasi Antartabel

```text
kategori   (1) ───────────< (N) kegiatan
organisasi (1) ───────────< (N) kegiatan
lokasi     (1) ───────────< (N) kegiatan
```

Satu kategori, organisasi, atau lokasi dapat digunakan oleh banyak kegiatan. Setiap kegiatan memilih satu kategori, satu organisasi, dan satu lokasi.

Ketiga foreign key menggunakan `ON UPDATE CASCADE` dan `ON DELETE RESTRICT`. Karena itu, data kategori, organisasi, atau lokasi yang masih digunakan oleh kegiatan tidak dapat dihapus sebelum relasi kegiatannya diubah atau dihapus.

### 3.6 Data Awal

| Tabel | Jumlah data |
|---|---:|
| Kategori | 10 |
| Organisasi | 10 |
| Lokasi | 12 |
| Kegiatan | 16 |

## 4. Penerapan Arsitektur MVVM

Project memisahkan tanggung jawab menjadi Model, View, dan ViewModel.

### 4.1 Model

Folder `Models/` berisi class yang menangani pengambilan dan pengelolaan data pada database:

- `KategoriModel.php`
- `OrganisasiModel.php`
- `LokasiModel.php`
- `KegiatanModel.php`

Setiap Model menyediakan operasi `getAll()`, `getById()`, `create()`, `update()`, dan `delete()`. Query database dijalankan menggunakan PDO dan prepared statement. Model tidak mengatur tampilan HTML.

### 4.2 View

Folder `Views/` berisi template berekstensi `.html` yang hanya memuat struktur tampilan dan placeholder `{{...}}`. Template tidak berisi tag PHP dan tidak menjalankan query database.

Beberapa template yang digunakan antara lain `layout.html`, `dashboard.html`, `kategori_list.html`, `organisasi_list.html`, `lokasi_list.html`, dan `kegiatan_list.html`, beserta template form dan baris tabelnya.

### 4.3 ViewModel

Folder `ViewModels/` berisi class yang menjadi penghubung Model dengan View:

- `BaseViewModel.php` menyediakan fungsi dasar untuk membaca template, melakukan data binding, sanitasi data, notifikasi, dan redirect.
- `DashboardViewModel.php` menyiapkan data ringkasan dashboard.
- `KategoriViewModel.php` menangani alur pengelolaan kategori.
- `OrganisasiViewModel.php` menangani alur pengelolaan organisasi.
- `LokasiViewModel.php` menangani alur pengelolaan lokasi.
- `KegiatanViewModel.php` menangani alur pengelolaan kegiatan dan pilihan relasinya.

ViewModel menerima action dari router, memproses input dan validasi, meminta Model mengambil atau mengubah data, lalu menyiapkan nilai yang akan ditampilkan oleh View.

### 4.4 Data Binding Pure HTML View

Data binding diterapkan sesuai ketentuan Modul 11:

1. ViewModel membaca template `.html` menggunakan `file_get_contents()`.
2. ViewModel mengganti placeholder `{{...}}` menggunakan `str_replace()`.
3. Nilai dinamis yang dimasukkan ke HTML diamankan menggunakan `htmlspecialchars()`.
4. Hasil render dikirim sebagai HTML untuk ditampilkan oleh browser.

Dengan demikian, file di dalam `Views/` tetap berupa HTML murni tanpa tag PHP.

### 4.5 Entry Point dan Router

`project/index.php` menjadi entry point aplikasi. File ini menginisialisasi koneksi database dan Model, membaca parameter `entity` serta `action`, kemudian meneruskan request kepada ViewModel yang sesuai.

Contoh parameter halaman:

- `index.php` — Dashboard.
- `index.php?entity=kategori` — Daftar kategori.
- `index.php?entity=organisasi` — Daftar organisasi.
- `index.php?entity=lokasi` — Daftar lokasi.
- `index.php?entity=kegiatan` — Daftar kegiatan.

### 4.6 Komentar pada Source Code

Setiap file PHP dilengkapi komentar penjelasan mengenai fungsi file, tanggung jawab class, dan tujuan setiap method. Pada bagian penting seperti koneksi database, prepared statement, validasi input, relasi data, dan data binding juga terdapat komentar agar alur program lebih mudah dipahami.

File `assets/style.css` dilengkapi komentar per bagian untuk menjelaskan pengaturan warna, layout, tabel, form, notifikasi, responsivitas, serta override tema dark blue dan ungu.

Komentar hanya berfungsi sebagai penjelasan kode dan tidak mengubah proses atau hasil program.

## 5. Alur Data MVVM

```text
Pengguna / Browser
        |
        | membuka halaman atau mengirim form
        v
project/index.php
(Entry Point dan Router)
        |
        v
ViewModel
(memproses action, input, validasi, dan data tampilan)
        |                         ^
        | meminta atau mengubah    | hasil query
        | data                    |
        v                         |
Model ---------------------------+
        |
        | PDO + Prepared Statement
        v
Database MySQL / MariaDB

ViewModel
        |
        | file_get_contents()
        | str_replace()
        | htmlspecialchars()
        v
Views/*.html
(Pure HTML + placeholder {{...}})
        |
        v
Browser menampilkan halaman
```

Contoh alur ketika pengguna menambahkan kegiatan:

1. Pengguna membuka form kegiatan dan mengisi data.
2. Form mengirimkan request ke `index.php` dengan action yang sesuai.
3. Router meneruskan request kepada `KegiatanViewModel`.
4. ViewModel memeriksa kolom wajib, status, urutan waktu, dan keberadaan kategori, organisasi, serta lokasi yang dipilih.
5. Jika data valid, ViewModel memanggil method `create()` pada `KegiatanModel`.
6. Model menjalankan perintah `INSERT` menggunakan prepared statement.
7. Browser diarahkan kembali ke daftar kegiatan dan menampilkan notifikasi hasil proses.

## 6. Struktur Folder Repository

```text
TP10DPBO2526C1/
├── README.md
├── dokumentasi/
│   └── screenrecord.mp4
└── project/
    ├── index.php
    ├── config/
    │   ├── DatabaseConnection.php
    │   └── database.php
    ├── database/
    │   └── eventhub_kampus.sql
    ├── Models/
    │   ├── KategoriModel.php
    │   ├── OrganisasiModel.php
    │   ├── LokasiModel.php
    │   └── KegiatanModel.php
    ├── ViewModels/
    │   ├── BaseViewModel.php
    │   ├── DashboardViewModel.php
    │   ├── KategoriViewModel.php
    │   ├── OrganisasiViewModel.php
    │   ├── LokasiViewModel.php
    │   └── KegiatanViewModel.php
    ├── Views/
    │   └── *.html
    └── assets/
        └── style.css
```

## 7. Dokumentasi

