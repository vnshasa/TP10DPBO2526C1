<?php

/*
 * KegiatanModel.php
 * Fungsi file: Mengelola operasi database untuk data kegiatan, termasuk pengambilan nama kategori, organisasi, dan lokasi melalui relasi.
 */

/**
 * Class KegiatanModel: Lapisan Model untuk berinteraksi dengan tabel kegiatan dan tabel master yang berelasi.
 */
class KegiatanModel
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
     * Mengambil daftar kegiatan beserta nama kategori, organisasi, dan lokasi yang berelasi.
     */
    public function getAll()
    {
        // JOIN digunakan agar daftar kegiatan turut menampilkan nama dari tabel master yang berelasi.
        $query = "SELECT kegiatan.*,
                         kategori.nama_kategori,
                         organisasi.nama_organisasi,
                         lokasi.nama_lokasi,
                         lokasi.gedung
                  FROM kegiatan
                  INNER JOIN kategori ON kegiatan.id_kategori = kategori.id_kategori
                  INNER JOIN organisasi ON kegiatan.id_organisasi = organisasi.id_organisasi
                  INNER JOIN lokasi ON kegiatan.id_lokasi = lokasi.id_lokasi
                  ORDER BY kegiatan.tanggal DESC, kegiatan.jam_mulai DESC";
        // Menyiapkan query sebelum dijalankan dengan parameter terpisah.
        $statement = $this->db->prepare($query);
        $statement->execute();
        return $statement->fetchAll();
    }

    /**
     * Mengambil satu kegiatan berdasarkan primary key.
     */
    public function getById($id)
    {
        $query = "SELECT * FROM kegiatan WHERE id_kegiatan = :id";
        $statement = $this->db->prepare($query);
        $statement->execute([':id' => $id]);
        return $statement->fetch();
    }

    /**
     * Menambahkan kegiatan baru beserta ID relasi dan detail kegiatannya.
     */
    public function create($data)
    {
        $query = "INSERT INTO kegiatan
                  (id_kategori, id_organisasi, id_lokasi, nama_kegiatan,
                   tanggal, jam_mulai, jam_selesai, status, deskripsi)
                  VALUES
                  (:id_kategori, :id_organisasi, :id_lokasi, :nama_kegiatan,
                   :tanggal, :jam_mulai, :jam_selesai, :status, :deskripsi)";
        $statement = $this->db->prepare($query);
        return $statement->execute([
            ':id_kategori' => $data['id_kategori'],
            ':id_organisasi' => $data['id_organisasi'],
            ':id_lokasi' => $data['id_lokasi'],
            ':nama_kegiatan' => $data['nama_kegiatan'],
            ':tanggal' => $data['tanggal'],
            ':jam_mulai' => $data['jam_mulai'],
            ':jam_selesai' => $data['jam_selesai'],
            ':status' => $data['status'],
            ':deskripsi' => $data['deskripsi']
        ]);
    }

    /**
     * Memperbarui data kegiatan dan pilihan relasinya berdasarkan ID.
     */
    public function update($id, $data)
    {
        $query = "UPDATE kegiatan
                  SET id_kategori = :id_kategori,
                      id_organisasi = :id_organisasi,
                      id_lokasi = :id_lokasi,
                      nama_kegiatan = :nama_kegiatan,
                      tanggal = :tanggal,
                      jam_mulai = :jam_mulai,
                      jam_selesai = :jam_selesai,
                      status = :status,
                      deskripsi = :deskripsi
                  WHERE id_kegiatan = :id";
        $statement = $this->db->prepare($query);
        return $statement->execute([
            ':id_kategori' => $data['id_kategori'],
            ':id_organisasi' => $data['id_organisasi'],
            ':id_lokasi' => $data['id_lokasi'],
            ':nama_kegiatan' => $data['nama_kegiatan'],
            ':tanggal' => $data['tanggal'],
            ':jam_mulai' => $data['jam_mulai'],
            ':jam_selesai' => $data['jam_selesai'],
            ':status' => $data['status'],
            ':deskripsi' => $data['deskripsi'],
            ':id' => $id
        ]);
    }

    /**
     * Menghapus kegiatan berdasarkan ID.
     */
    public function delete($id)
    {
        $query = "DELETE FROM kegiatan WHERE id_kegiatan = :id";
        $statement = $this->db->prepare($query);
        return $statement->execute([':id' => $id]);
    }

    /**
     * Menghitung jumlah seluruh kegiatan untuk ringkasan dashboard.
     */
    public function countAll()
    {
        $statement = $this->db->prepare("SELECT COUNT(*) AS total FROM kegiatan");
        $statement->execute();
        $result = $statement->fetch();
        return (int) $result['total'];
    }
}
