<?php

/*
 * DatabaseConnection.php
 * Fungsi file: Membuat dan menyimpan koneksi PDO ke database MySQL eventhub_kampus.
 */

/**
 * Class Database: Mengelola pembuatan koneksi PDO ke database MySQL.
 */
class Database
{
    private $connection;

    /**
     * Menentukan konfigurasi database, menyiapkan opsi PDO, lalu membuat koneksi ke MySQL.
     */
    public function __construct()
    {
        // Konfigurasi koneksi lokal; sesuaikan jika server MySQL menggunakan host lain.
        $host = 'localhost';
        $database = 'eventhub_kampus';
        $username = 'root';
        $password = '';

        // DSN menentukan host, database tujuan, dan karakter UTF-8.
        $dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";
        // Opsi PDO mengaktifkan exception, hasil associative array, dan prepared statement native.
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];

        // Membuat koneksi PDO dan menyimpannya pada atribut class.
        $this->connection = new PDO($dsn, $username, $password, $options);
    }

    /**
     * Mengembalikan koneksi PDO agar dapat digunakan oleh seluruh Model.
     */
    public function getConnection()
    {
        return $this->connection;
    }
}
