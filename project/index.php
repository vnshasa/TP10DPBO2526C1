<?php

/*
 * index.php
 * Fungsi file: Entry point sekaligus router sederhana yang menerima request, menyiapkan Model, dan memilih ViewModel sesuai menu.
 */

// Memuat class Model dan ViewModel agar dapat digunakan oleh router.
require_once __DIR__ . '/Models/KategoriModel.php';
require_once __DIR__ . '/Models/OrganisasiModel.php';
require_once __DIR__ . '/Models/LokasiModel.php';
require_once __DIR__ . '/Models/KegiatanModel.php';
require_once __DIR__ . '/ViewModels/BaseViewModel.php';
require_once __DIR__ . '/ViewModels/DashboardViewModel.php';
require_once __DIR__ . '/ViewModels/KategoriViewModel.php';
require_once __DIR__ . '/ViewModels/OrganisasiViewModel.php';
require_once __DIR__ . '/ViewModels/LokasiViewModel.php';
require_once __DIR__ . '/ViewModels/KegiatanViewModel.php';

// Koneksi database dibuat satu kali sebelum Model diinisialisasi.
try {
    $connection = require __DIR__ . '/config/database.php';
} catch (PDOException $error) {
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Koneksi Database</title><link rel="stylesheet" href="assets/style.css"></head><body><main style="max-width:680px;margin:12vh auto;padding:30px;background:#fff;border:1px solid #e8edf5;border-radius:14px"><p style="color:#5368e8;font-weight:800;letter-spacing:1px">EVENTHUB KAMPUS</p><h1>Database belum terhubung</h1><p>Pastikan MySQL sudah aktif, database <strong>eventhub_kampus</strong> sudah diimpor, dan pengaturan koneksi pada <strong>config/DatabaseConnection.php</strong> sudah sesuai.</p><p style="color:#78849a;font-size:12px">Detail: ' . htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8') . '</p></main></body></html>';
    exit();
}

// Koneksi PDO yang sama diberikan ke setiap Model.
$kategoriModel = new KategoriModel($connection);
$organisasiModel = new OrganisasiModel($connection);
$lokasiModel = new LokasiModel($connection);
$kegiatanModel = new KegiatanModel($connection);

// Mengambil menu, action, ID, dan data POST dari request browser.
$entity = isset($_GET['entity']) ? $_GET['entity'] : 'dashboard';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$post = $_POST;

// Memilih ViewModel berdasarkan menu yang diminta pengguna.
if ($entity === 'kategori') {
    $viewModel = new KategoriViewModel($kategoriModel);
    echo $viewModel->handle($action, $id, $post);
} elseif ($entity === 'organisasi') {
    $viewModel = new OrganisasiViewModel($organisasiModel);
    echo $viewModel->handle($action, $id, $post);
} elseif ($entity === 'lokasi') {
    $viewModel = new LokasiViewModel($lokasiModel);
    echo $viewModel->handle($action, $id, $post);
} elseif ($entity === 'kegiatan') {
    $viewModel = new KegiatanViewModel(
        $kegiatanModel,
        $kategoriModel,
        $organisasiModel,
        $lokasiModel
    );
    echo $viewModel->handle($action, $id, $post);
} else {
    $viewModel = new DashboardViewModel(
        $kategoriModel,
        $organisasiModel,
        $lokasiModel,
        $kegiatanModel
    );
    echo $viewModel->tampilkan();
}
