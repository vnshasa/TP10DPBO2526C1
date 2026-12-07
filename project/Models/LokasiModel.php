<?php

/*
 * LokasiModel.php
 * Fungsi file: Mengelola operasi database untuk data lokasi kegiatan (Create, Read, Update, Delete, dan hitung data).
 */

/**
 * Class LokasiModel: Lapisan Model untuk berinteraksi dengan tabel lokasi.
 */
class LokasiModel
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
     * Mengambil seluruh lokasi dan menghitung jumlah kegiatan pada setiap lokasi.
     */
    public function getAll()
    {
        // LEFT JOIN menghitung kegiatan pada lokasi tanpa menghilangkan lokasi yang masih kosong.
        $query = "SELECT lokasi.*, COUNT(kegiatan.id_kegiatan) AS total_kegiatan
                  FROM lokasi
                  LEFT JOIN kegiatan ON kegiatan.id_lokasi = lokasi.id_lokasi
                  GROUP BY lokasi.id_lokasi
                  ORDER BY lokasi.nama_lokasi ASC";
        // Prepared statement digunakan agar query tidak menyisipkan input langsung.
        $statement = $this->db->prepare($query);
        $statement->execute();
        return $statement->fetchAll();
    }

    /**
     * Mengambil satu lokasi berdasarkan primary key.
     */
    public function getById($id)
    {
        $query = "SELECT * FROM lokasi WHERE id_lokasi = :id";
        $statement = $this->db->prepare($query);
        $statement->execute([':id' => $id]);
        return $statement->fetch();
    }

    /**
     * Menambahkan lokasi baru menggunakan prepared statement.
     */
    public function create($data)
    {
        $query = "INSERT INTO lokasi (nama_lokasi, gedung, kapasitas)
                  VALUES (:nama, :gedung, :kapasitas)";
        $statement = $this->db->prepare($query);
        return $statement->execute([
            ':nama' => $data['nama_lokasi'],
            ':gedung' => $data['gedung'],
            ':kapasitas' => $data['kapasitas']
        ]);
    }

    /**
     * Memperbarui nama, gedung, dan kapasitas lokasi berdasarkan ID.
     */
    public function update($id, $data)
    {
        $query = "UPDATE lokasi
                  SET nama_lokasi = :nama, gedung = :gedung, kapasitas = :kapasitas
                  WHERE id_lokasi = :id";
        $statement = $this->db->prepare($query);
        return $statement->execute([
            ':nama' => $data['nama_lokasi'],
            ':gedung' => $data['gedung'],
            ':kapasitas' => $data['kapasitas'],
            ':id' => $id
        ]);
    }

    /**
     * Menghapus lokasi berdasarkan ID.
     */
    public function delete($id)
    {
        $query = "DELETE FROM lokasi WHERE id_lokasi = :id";
        $statement = $this->db->prepare($query);
        return $statement->execute([':id' => $id]);
    }

    /**
     * Menghitung jumlah seluruh lokasi untuk ringkasan dashboard.
     */
    public function countAll()
    {
        $statement = $this->db->prepare("SELECT COUNT(*) AS total FROM lokasi");
        $statement->execute();
        $result = $statement->fetch();
        return (int) $result['total'];
    }
}
