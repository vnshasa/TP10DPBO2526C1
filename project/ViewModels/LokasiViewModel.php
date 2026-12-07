<?php

/*
 * LokasiViewModel.php
 * Fungsi file: Mengatur alur tampilan dan proses CRUD lokasi, termasuk validasi kapasitas.
 */

/**
 * Class LokasiViewModel: ViewModel yang mengelola tampilan, input, validasi, dan CRUD lokasi.
 */
class LokasiViewModel extends BaseViewModel
{
    private $model;

    /**
     * Menerima Model lokasi yang digunakan untuk mengelola data.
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
     * Mengambil data lokasi, menyusun baris tabel, dan mengikatnya ke template daftar.
     */
    private function tampilkanDaftar()
    {
        $rows = '';
        // Mengambil data lokasi dari Model untuk ditampilkan pada tabel.
        $data = $this->model->getAll();
        $number = 1;

        foreach ($data as $item) {
            $rows .= $this->bindTemplate('lokasi_row.html', [
                'NO' => $number,
                'ID' => $item['id_lokasi'],
                'NAMA' => $this->escape($item['nama_lokasi']),
                'GEDUNG' => $this->escape($item['gedung']),
                'KAPASITAS' => $this->escape($item['kapasitas']),
                'TOTAL_KEGIATAN' => $item['total_kegiatan']
            ]);
            $number++;
        }

        if ($rows === '') {
            $rows = '<tr><td colspan="6" class="empty-state">Belum ada lokasi. Tambahkan lokasi pertama.</td></tr>';
        }

        $content = $this->bindTemplate('lokasi_list.html', [
            'TOTAL_DATA' => count($data),
            'TABLE_ROWS' => $rows
        ]);

        return $this->renderPage($content, 'Lokasi', 'Kelola ruang dan tempat kegiatan kampus.', 'lokasi');
    }

    /**
     * Mengambil data lokasi lama atau menyiapkan nilai awal untuk form.
     */
    private function tampilkanForm($id, $values = null, $notice = null)
    {
        $record = null;
        if ($id > 0) {
            $record = $this->model->getById($id);
            if (!$record) {
                $this->redirect('lokasi', 'Data lokasi tidak ditemukan.', 'error');
            }
        }

        if ($values === null) {
            $values = $record ? $record : [
                'nama_lokasi' => '',
                'gedung' => '',
                'kapasitas' => ''
            ];
        }

        $content = $this->bindTemplate('lokasi_form.html', [
            'FORM_TITLE' => $id > 0 ? 'Ubah Lokasi' : 'Tambah Lokasi',
            'FORM_DESCRIPTION' => $id > 0 ? 'Perbarui informasi tempat kegiatan.' : 'Tambahkan tempat yang dapat digunakan untuk kegiatan.',
            'FORM_ID' => $id > 0 ? $id : '',
            'NAMA_LOKASI' => $this->escape($values['nama_lokasi'] ?? ''),
            'GEDUNG' => $this->escape($values['gedung'] ?? ''),
            'KAPASITAS' => $this->escape($values['kapasitas'] ?? ''),
            'BUTTON_LABEL' => $id > 0 ? 'Simpan Perubahan' : 'Simpan Lokasi'
        ]);

        return $this->renderPage($content, $id > 0 ? 'Ubah Lokasi' : 'Tambah Lokasi', 'Form data lokasi.', 'lokasi', $notice);
    }

    /**
     * Memvalidasi nama, gedung, dan kapasitas, lalu menjalankan proses tambah atau ubah.
     */
    private function simpan($post)
    {
        $id = $this->getValidId($post['id'] ?? 0);
        // Memastikan kapasitas yang dimasukkan merupakan bilangan bulat.
        $kapasitas = filter_var($post['kapasitas'] ?? '', FILTER_VALIDATE_INT);
        $data = [
            'nama_lokasi' => trim($post['nama_lokasi'] ?? ''),
            'gedung' => trim($post['gedung'] ?? ''),
            'kapasitas' => $kapasitas === false ? 0 : $kapasitas
        ];
        $values = $data;

        if ($data['nama_lokasi'] === '' || $data['gedung'] === '' || $data['kapasitas'] < 1) {
            return $this->tampilkanForm($id, $values, [
                'type' => 'error',
                'message' => 'Nama lokasi, gedung, dan kapasitas lebih dari 0 wajib diisi.'
            ]);
        }

        try {
            if ($id > 0) {
                $this->model->update($id, $data);
                $this->redirect('lokasi', 'Lokasi berhasil diperbarui.');
            }
            $this->model->create($data);
            $this->redirect('lokasi', 'Lokasi berhasil ditambahkan.');
        } catch (PDOException $error) {
            return $this->tampilkanForm($id, $values, [
                'type' => 'error',
                'message' => 'Data lokasi gagal disimpan. Periksa kembali data yang dimasukkan.'
            ]);
        }
    }

    /**
     * Memvalidasi ID lalu menghapus lokasi dan menangani kemungkinan lokasi masih dipakai kegiatan.
     */
    private function hapus($post)
    {
        $id = $this->getValidId($post['id'] ?? 0);
        if ($id === 0) {
            $this->redirect('lokasi', 'ID lokasi tidak valid.', 'error');
        }

        try {
            $this->model->delete($id);
            $this->redirect('lokasi', 'Lokasi berhasil dihapus.');
        } catch (PDOException $error) {
            $this->redirect('lokasi', 'Lokasi tidak dapat dihapus karena masih digunakan oleh data kegiatan.', 'error');
        }
    }
}
