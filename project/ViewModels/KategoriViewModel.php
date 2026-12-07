<?php

/*
 * KategoriViewModel.php
 * Fungsi file: Mengatur alur tampilan dan proses CRUD kategori, serta mengikat data ke template HTML.
 */

/**
 * Class KategoriViewModel: ViewModel yang mengelola tampilan, input, validasi, dan CRUD kategori.
 */
class KategoriViewModel extends BaseViewModel
{
    private $model;

    /**
     * Menerima Model kategori yang digunakan untuk mengelola data.
     */
    public function __construct($model)
    {
        parent::__construct();
        $this->model = $model;
    }

    /**
     * Memilih proses yang sesuai dengan action request: form baru, form ubah, simpan, hapus, atau daftar.
     */
    public function handle($action, $id, $post)
    {
        if ($action === 'new') {
            return $this->tampilkanForm(null);
        }
        if ($action === 'edit') {
            return $this->tampilkanForm($this->getValidId($id));
        }
        if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->simpan($post);
        }
        if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->hapus($post);
        }
        return $this->tampilkanDaftar();
    }

    /**
     * Mengambil data kategori, menyusun baris tabel, dan mengikatnya ke template daftar.
     */
    private function tampilkanDaftar()
    {
        $rows = '';
        // ViewModel mengambil data melalui Model sebelum mengikatnya ke template.
        $data = $this->model->getAll();
        $number = 1;

        foreach ($data as $item) {
            $rows .= $this->bindTemplate('kategori_row.html', [
                'NO' => $number,
                'ID' => $item['id_kategori'],
                'NAMA' => $this->escape($item['nama_kategori']),
                'DESKRIPSI' => $this->escape($item['deskripsi']),
                'TOTAL_KEGIATAN' => $item['total_kegiatan']
            ]);
            $number++;
        }

        if ($rows === '') {
            $rows = '<tr><td colspan="5" class="empty-state">Belum ada kategori. Tambahkan kategori pertama.</td></tr>';
        }

        $content = $this->bindTemplate('kategori_list.html', [
            'TOTAL_DATA' => count($data),
            'TABLE_ROWS' => $rows
        ]);

        return $this->renderPage($content, 'Kategori Kegiatan', 'Kelola pengelompokan kegiatan kampus.', 'kategori');
    }

    /**
     * Mengambil data lama atau nilai awal lalu mengikatnya ke template form kategori.
     */
    private function tampilkanForm($id, $values = null, $notice = null)
    {
        $record = null;
        if ($id > 0) {
            $record = $this->model->getById($id);
            if (!$record) {
                $this->redirect('kategori', 'Data kategori tidak ditemukan.', 'error');
            }
        }

        if ($values === null) {
            $values = $record ? $record : [
                'nama_kategori' => '',
                'deskripsi' => ''
            ];
        }

        $content = $this->bindTemplate('kategori_form.html', [
            'FORM_TITLE' => $id > 0 ? 'Ubah Kategori' : 'Tambah Kategori',
            'FORM_DESCRIPTION' => $id > 0 ? 'Perbarui informasi kategori kegiatan.' : 'Tambahkan kategori baru untuk kegiatan kampus.',
            'FORM_ID' => $id > 0 ? $id : '',
            'NAMA_KATEGORI' => $this->escape($values['nama_kategori'] ?? ''),
            'DESKRIPSI' => $this->escape($values['deskripsi'] ?? ''),
            'BUTTON_LABEL' => $id > 0 ? 'Simpan Perubahan' : 'Simpan Kategori'
        ]);

        return $this->renderPage($content, $id > 0 ? 'Ubah Kategori' : 'Tambah Kategori', 'Form data kategori.', 'kategori', $notice);
    }

    /**
     * Memvalidasi input kategori, lalu menjalankan proses tambah atau ubah melalui Model.
     */
    private function simpan($post)
    {
        $id = $this->getValidId($post['id'] ?? 0);
        $data = [
            'nama_kategori' => trim($post['nama_kategori'] ?? ''),
            'deskripsi' => trim($post['deskripsi'] ?? '')
        ];

        // Memastikan nama kategori wajib diisi sebelum data disimpan.
        if ($data['nama_kategori'] === '') {
            return $this->tampilkanForm($id, $data, [
                'type' => 'error',
                'message' => 'Nama kategori wajib diisi.'
            ]);
        }

        try {
            if ($id > 0) {
                $this->model->update($id, $data);
                $this->redirect('kategori', 'Kategori berhasil diperbarui.');
            }
            $this->model->create($data);
            $this->redirect('kategori', 'Kategori berhasil ditambahkan.');
        } catch (PDOException $error) {
            return $this->tampilkanForm($id, $data, [
                'type' => 'error',
                'message' => 'Data gagal disimpan. Pastikan nama kategori belum digunakan.'
            ]);
        }
    }

    /**
     * Memvalidasi ID lalu menghapus kategori dan menangani kemungkinan relasi masih digunakan.
     */
    private function hapus($post)
    {
        $id = $this->getValidId($post['id'] ?? 0);
        if ($id === 0) {
            $this->redirect('kategori', 'ID kategori tidak valid.', 'error');
        }

        try {
            $this->model->delete($id);
            $this->redirect('kategori', 'Kategori berhasil dihapus.');
        } catch (PDOException $error) {
            $this->redirect('kategori', 'Kategori tidak dapat dihapus karena masih digunakan oleh data kegiatan.', 'error');
        }
    }
}
