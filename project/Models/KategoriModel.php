<?php

/*
 * KategoriModel.php
 * Fungsi file: Mengelola operasi database untuk data kategori kegiatan (Create, Read, Update, Delete, dan hitung data).
 */

/**
 * Class KategoriModel: Lapisan Model untuk berinteraksi dengan tabel kategori.
 */
class KategoriModel
{
    private $db;

    /**
     * Menyimpan koneksi PDO yang diterima dari entry point.
     */
    public function __construct($connection)
    {
        $this->db = $connection;
    }

    /**
     * Mengambil seluruh kategori dan menghitung jumlah kegiatan pada setiap kategori.
     */
    public function getAll()
    {
        // LEFT JOIN tetap menampilkan kategori meskipun belum memiliki kegiatan.
        $query = "SELECT kategori.*, COUNT(kegiatan.id_kegiatan) AS total_kegiatan
                  FROM kategori
                  LEFT JOIN kegiatan ON kegiatan.id_kategori = kategori.id_kategori
                  GROUP BY kategori.id_kategori
                  ORDER BY kategori.nama_kategori ASC";
        // Prepared statement memisahkan perintah SQL dari nilai parameter.
        $statement = $this->db->prepare($query);
        $statement->execute();
        return $statement->fetchAll();
    }

    /**
     * Mengambil satu kategori berdasarkan primary key.
     */
    public function getById($id)
    {
        $query = "SELECT * FROM kategori WHERE id_kategori = :id";
        $statement = $this->db->prepare($query);
        $statement->execute([':id' => $id]);
        return $statement->fetch();
    }

    /**
     * Menambahkan kategori baru menggunakan prepared statement.
     */
    public function create($data)
    {
        $query = "INSERT INTO kategori (nama_kategori, deskripsi)
                  VALUES (:nama, :deskripsi)";
        $statement = $this->db->prepare($query);
        return $statement->execute([
            ':nama' => $data['nama_kategori'],
            ':deskripsi' => $data['deskripsi']
        ]);
    }

    /**
     * Memperbarui nama dan deskripsi kategori berdasarkan ID.
     */
    public function update($id, $data)
    {
        $query = "UPDATE kategori
                  SET nama_kategori = :nama, deskripsi = :deskripsi
                  WHERE id_kategori = :id";
        $statement = $this->db->prepare($query);
        return $statement->execute([
            ':nama' => $data['nama_kategori'],
            ':deskripsi' => $data['deskripsi'],
            ':id' => $id
        ]);
    }

    /**
     * Menghapus kategori berdasarkan ID.
     */
    public function delete($id)
    {
        $query = "DELETE FROM kategori WHERE id_kategori = :id";
        $statement = $this->db->prepare($query);
        return $statement->execute([':id' => $id]);
    }

    /**
     * Menghitung jumlah seluruh kategori untuk ringkasan dashboard.
     */
    public function countAll()
    {
        $statement = $this->db->prepare("SELECT COUNT(*) AS total FROM kategori");
        $statement->execute();
        $result = $statement->fetch();
        return (int) $result['total'];
    }
}
