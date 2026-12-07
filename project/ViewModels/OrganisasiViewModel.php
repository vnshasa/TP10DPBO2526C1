<?php

/*
 * OrganisasiViewModel.php
 * Fungsi file: Mengatur alur tampilan dan proses CRUD organisasi, termasuk validasi alamat email.
 */

/**
 * Class OrganisasiViewModel: ViewModel yang mengelola tampilan, input, validasi, dan CRUD organisasi.
 */
class OrganisasiViewModel extends BaseViewModel
{
    private $model;

    /**
     * Menerima Model organisasi yang digunakan untuk mengelola data.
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
     * Mengambil data organisasi, menyusun baris tabel, dan mengikatnya ke template daftar.
     */
    private function tampilkanDaftar()
    {
        $rows = '';
        // Mengambil data organisasi dari Model untuk ditampilkan pada tabel.
        $data = $this->model->getAll();
        $number = 1;

        foreach ($data as $item) {
            $rows .= $this->bindTemplate('organisasi_row.html', [
                'NO' => $number,
                'ID' => $item['id_organisasi'],
                'NAMA' => $this->escape($item['nama_organisasi']),
                'PENANGGUNG_JAWAB' => $this->escape($item['penanggung_jawab']),
                'EMAIL' => $this->escape($item['email']),
                'KONTAK' => $this->escape($item['kontak']),
                'TOTAL_KEGIATAN' => $item['total_kegiatan']
            ]);
            $number++;
        }

        if ($rows === '') {
            $rows = '<tr><td colspan="7" class="empty-state">Belum ada organisasi. Tambahkan organisasi pertama.</td></tr>';
        }

        $content = $this->bindTemplate('organisasi_list.html', [
            'TOTAL_DATA' => count($data),
            'TABLE_ROWS' => $rows
        ]);

        return $this->renderPage($content, 'Organisasi', 'Kelola organisasi dan unit penyelenggara kegiatan.', 'organisasi');
    }

    /**
     * Mengambil data organisasi lama atau menyiapkan nilai awal untuk form.
     */
    private function tampilkanForm($id, $values = null, $notice = null)
    {
        $record = null;
        if ($id > 0) {
            $record = $this->model->getById($id);
            if (!$record) {
                $this->redirect('organisasi', 'Data organisasi tidak ditemukan.', 'error');
            }
        }

        if ($values === null) {
            $values = $record ? $record : [
                'nama_organisasi' => '',
                'penanggung_jawab' => '',
                'email' => '',
                'kontak' => ''
            ];
        }

        $content = $this->bindTemplate('organisasi_form.html', [
            'FORM_TITLE' => $id > 0 ? 'Ubah Organisasi' : 'Tambah Organisasi',
            'FORM_DESCRIPTION' => $id > 0 ? 'Perbarui informasi organisasi penyelenggara.' : 'Tambahkan organisasi yang akan menyelenggarakan kegiatan.',
            'FORM_ID' => $id > 0 ? $id : '',
            'NAMA_ORGANISASI' => $this->escape($values['nama_organisasi'] ?? ''),
            'PENANGGUNG_JAWAB' => $this->escape($values['penanggung_jawab'] ?? ''),
            'EMAIL' => $this->escape($values['email'] ?? ''),
            'KONTAK' => $this->escape($values['kontak'] ?? ''),
            'BUTTON_LABEL' => $id > 0 ? 'Simpan Perubahan' : 'Simpan Organisasi'
        ]);

        return $this->renderPage($content, $id > 0 ? 'Ubah Organisasi' : 'Tambah Organisasi', 'Form data organisasi.', 'organisasi', $notice);
    }

    /**
     * Memvalidasi nama, penanggung jawab, dan format email sebelum tambah atau ubah data.
     */
    private function simpan($post)
    {
        $id = $this->getValidId($post['id'] ?? 0);
        $data = [
            'nama_organisasi' => trim($post['nama_organisasi'] ?? ''),
            'penanggung_jawab' => trim($post['penanggung_jawab'] ?? ''),
            'email' => trim($post['email'] ?? ''),
            'kontak' => trim($post['kontak'] ?? '')
        ];

        if ($data['nama_organisasi'] === '' || $data['penanggung_jawab'] === '') {
            return $this->tampilkanForm($id, $data, [
                'type' => 'error',
                'message' => 'Nama organisasi dan penanggung jawab wajib diisi.'
            ]);
        }

        // Memvalidasi format email apabila kolom email diisi.
        if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return $this->tampilkanForm($id, $data, [
                'type' => 'error',
                'message' => 'Format email belum benar.'
            ]);
        }

        try {
            if ($id > 0) {
                $this->model->update($id, $data);
                $this->redirect('organisasi', 'Organisasi berhasil diperbarui.');
            }
            $this->model->create($data);
            $this->redirect('organisasi', 'Organisasi berhasil ditambahkan.');
        } catch (PDOException $error) {
            return $this->tampilkanForm($id, $data, [
                'type' => 'error',
                'message' => 'Data organisasi gagal disimpan. Periksa kembali data yang dimasukkan.'
            ]);
        }
    }

    /**
     * Memvalidasi ID lalu menghapus organisasi dan menangani kemungkinan masih memiliki kegiatan.
     */
    private function hapus($post)
    {
        $id = $this->getValidId($post['id'] ?? 0);
        if ($id === 0) {
            $this->redirect('organisasi', 'ID organisasi tidak valid.', 'error');
        }

        try {
            $this->model->delete($id);
            $this->redirect('organisasi', 'Organisasi berhasil dihapus.');
        } catch (PDOException $error) {
            $this->redirect('organisasi', 'Organisasi tidak dapat dihapus karena masih memiliki kegiatan.', 'error');
        }
    }
}
