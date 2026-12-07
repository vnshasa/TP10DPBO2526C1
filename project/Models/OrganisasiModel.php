<?php

/*
 * OrganisasiModel.php
 * Fungsi file: Mengelola operasi database untuk data organisasi penyelenggara kegiatan (Create, Read, Update, Delete, dan hitung data).
 */

/**
 * Class OrganisasiModel: Lapisan Model untuk berinteraksi dengan tabel organisasi.
 */
class OrganisasiModel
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
     * Mengambil seluruh organisasi dan menghitung jumlah kegiatan yang diselenggarakan.
     */
    public function getAll()
    {
        // LEFT JOIN menghitung jumlah kegiatan yang diselenggarakan tiap organisasi.
        $query = "SELECT organisasi.*, COUNT(kegiatan.id_kegiatan) AS total_kegiatan
                  FROM organisasi
                  LEFT JOIN kegiatan ON kegiatan.id_organisasi = organisasi.id_organisasi
                  GROUP BY organisasi.id_organisasi
                  ORDER BY organisasi.nama_organisasi ASC";
        // Menyiapkan query sebelum menjalankannya dengan parameter terikat.
        $statement = $this->db->prepare($query);
        $statement->execute();
        return $statement->fetchAll();
    }

    /**
     * Mengambil satu organisasi berdasarkan primary key.
     */
    public function getById($id)
    {
        $query = "SELECT * FROM organisasi WHERE id_organisasi = :id";
        $statement = $this->db->prepare($query);
        $statement->execute([':id' => $id]);
        return $statement->fetch();
    }

    /**
     * Menambahkan organisasi baru menggunakan prepared statement.
     */
    public function create($data)
    {
        $query = "INSERT INTO organisasi (nama_organisasi, penanggung_jawab, email, kontak)
                  VALUES (:nama, :penanggung_jawab, :email, :kontak)";
        $statement = $this->db->prepare($query);
        return $statement->execute([
            ':nama' => $data['nama_organisasi'],
            ':penanggung_jawab' => $data['penanggung_jawab'],
            ':email' => $data['email'],
            ':kontak' => $data['kontak']
        ]);
    }

    /**
     * Memperbarui informasi organisasi berdasarkan ID.
     */
    public function update($id, $data)
    {
        $query = "UPDATE organisasi
                  SET nama_organisasi = :nama,
                      penanggung_jawab = :penanggung_jawab,
                      email = :email,
                      kontak = :kontak
                  WHERE id_organisasi = :id";
        $statement = $this->db->prepare($query);
        return $statement->execute([
            ':nama' => $data['nama_organisasi'],
            ':penanggung_jawab' => $data['penanggung_jawab'],
            ':email' => $data['email'],
            ':kontak' => $data['kontak'],
            ':id' => $id
        ]);
    }

    /**
     * Menghapus organisasi berdasarkan ID.
     */
    public function delete($id)
    {
        $query = "DELETE FROM organisasi WHERE id_organisasi = :id";
        $statement = $this->db->prepare($query);
        return $statement->execute([':id' => $id]);
    }

    /**
     * Menghitung jumlah seluruh organisasi untuk ringkasan dashboard.
     */
    public function countAll()
    {
        $statement = $this->db->prepare("SELECT COUNT(*) AS total FROM organisasi");
        $statement->execute();
        $result = $statement->fetch();
        return (int) $result['total'];
    }
}
