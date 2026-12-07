<?php

/*
 * database.php
 * Fungsi file: Memuat class koneksi database, membuat object Database, lalu mengembalikan koneksi PDO untuk dipakai oleh Model.
 */

// Memuat definisi class Database sebelum object koneksi dibuat.
require_once __DIR__ . '/DatabaseConnection.php';

// Membuat object koneksi dan mengembalikan koneksi PDO untuk Model.
$database = new Database();
return $database->getConnection();
