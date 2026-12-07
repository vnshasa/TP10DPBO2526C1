<?php

/*
 * KegiatanViewModel.php
 * Fungsi file: Mengatur alur tampilan dan proses CRUD kegiatan, termasuk validasi serta pilihan relasi kategori, organisasi, dan lokasi.
 */

/**
 * Class KegiatanViewModel: ViewModel yang mengelola tampilan, input, validasi, dan CRUD kegiatan.
 */
class KegiatanViewModel extends BaseViewModel
{
    private $model;
    private $kategoriModel;
    private $organisasiModel;
    private $lokasiModel;

    /**
     * Menerima Model kegiatan dan tiga Model master untuk mengelola relasi kegiatan.
     */
    public function __construct($model, $kategoriModel, $organisasiModel, $lokasiModel)
    {
        parent::__construct();
        $this->model = $model;
        $this->kategoriModel = $kategoriModel;
        $this->organisasiModel = $organisasiModel;
        $this->lokasiModel = $lokasiModel;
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
     * Mengambil data kegiatan, menyusun baris tabel dengan nama data relasi, dan mengikatnya ke template.
     */
    private function tampilkanDaftar()
    {
        // Mengambil data kegiatan dan nama dari seluruh tabel yang berelasi.
        $data = $this->model->getAll();
        $rows = '';
        $number = 1;

        foreach ($data as $item) {
            $rows .= $this->bindTemplate('kegiatan_row.html', [
                'NO' => $number,
                'ID' => $item['id_kegiatan'],
                'NAMA' => $this->escape($item['nama_kegiatan']),
                'KATEGORI' => $this->escape($item['nama_kategori']),
                'ORGANISASI' => $this->escape($item['nama_organisasi']),
                'LOKASI' => $this->escape($item['nama_lokasi']),
                'TANGGAL' => $this->escape(date('d M Y', strtotime($item['tanggal']))),
                'JAM' => $this->escape(substr($item['jam_mulai'], 0, 5) . ' - ' . substr($item['jam_selesai'], 0, 5)),
                'STATUS' => $this->escape($item['status']),
                'STATUS_CLASS' => $this->getStatusClass($item['status'])
            ]);
            $number++;
        }

        if ($rows === '') {
            $rows = '<tr><td colspan="8" class="empty-state">Belum ada kegiatan. Tambahkan kegiatan pertama.</td></tr>';
        }

        $content = $this->bindTemplate('kegiatan_list.html', [
            'TOTAL_DATA' => count($data),
            'TABLE_ROWS' => $rows
        ]);

        return $this->renderPage($content, 'Kegiatan', 'Kelola seluruh kegiatan yang diselenggarakan di kampus.', 'kegiatan');
    }

    /**
     * Menyiapkan nilai form dan pilihan dropdown kategori, organisasi, lokasi, serta status kegiatan.
     */
    private function tampilkanForm($id, $values = null, $notice = null)
    {
        $record = null;
        if ($id > 0) {
            $record = $this->model->getById($id);
            if (!$record) {
                $this->redirect('kegiatan', 'Data kegiatan tidak ditemukan.', 'error');
            }
        }

        if ($values === null) {
            $values = $record ? $record : [
                'nama_kegiatan' => '',
                'id_kategori' => '',
                'id_organisasi' => '',
                'id_lokasi' => '',
                'tanggal' => '',
                'jam_mulai' => '',
                'jam_selesai' => '',
                'status' => 'Draft',
                'deskripsi' => ''
            ];
        }

        // Menyiapkan isi dropdown berdasarkan data kategori, organisasi, dan lokasi.
        $kategoriOptions = '';
        foreach ($this->kategoriModel->getAll() as $item) {
            $kategoriOptions .= $this->buildOption(
                $item['id_kategori'],
                $item['nama_kategori'],
                $values['id_kategori'] ?? ''
            );
        }

        $organisasiOptions = '';
        foreach ($this->organisasiModel->getAll() as $item) {
            $organisasiOptions .= $this->buildOption(
                $item['id_organisasi'],
                $item['nama_organisasi'],
                $values['id_organisasi'] ?? ''
            );
        }

        $lokasiOptions = '';
        foreach ($this->lokasiModel->getAll() as $item) {
            $lokasiOptions .= $this->buildOption(
                $item['id_lokasi'],
                $item['nama_lokasi'] . ' — ' . $item['gedung'],
                $values['id_lokasi'] ?? ''
            );
        }

        $statusOptions = '';
        $statuses = ['Draft', 'Dibuka', 'Selesai', 'Dibatalkan'];
        foreach ($statuses as $status) {
            $statusOptions .= $this->buildOption($status, $status, $values['status'] ?? 'Draft');
        }

        $content = $this->bindTemplate('kegiatan_form.html', [
            'FORM_TITLE' => $id > 0 ? 'Ubah Kegiatan' : 'Tambah Kegiatan',
            'FORM_DESCRIPTION' => $id > 0 ? 'Perbarui detail kegiatan kampus.' : 'Lengkapi detail kegiatan yang akan diselenggarakan.',
            'FORM_ID' => $id > 0 ? $id : '',
            'NAMA_KEGIATAN' => $this->escape($values['nama_kegiatan'] ?? ''),
            'KATEGORI_OPTIONS' => $kategoriOptions,
            'ORGANISASI_OPTIONS' => $organisasiOptions,
            'LOKASI_OPTIONS' => $lokasiOptions,
            'TANGGAL' => $this->escape($values['tanggal'] ?? ''),
            'JAM_MULAI' => $this->escape(substr($values['jam_mulai'] ?? '', 0, 5)),
            'JAM_SELESAI' => $this->escape(substr($values['jam_selesai'] ?? '', 0, 5)),
            'STATUS_OPTIONS' => $statusOptions,
            'DESKRIPSI' => $this->escape($values['deskripsi'] ?? ''),
            'BUTTON_LABEL' => $id > 0 ? 'Simpan Perubahan' : 'Simpan Kegiatan'
        ]);

        return $this->renderPage($content, $id > 0 ? 'Ubah Kegiatan' : 'Tambah Kegiatan', 'Form data kegiatan.', 'kegiatan', $notice);
    }

    /**
     * Memvalidasi input dan relasi kegiatan, lalu menjalankan proses tambah atau ubah melalui Model.
     */
    private function simpan($post)
    {
        $id = $this->getValidId($post['id'] ?? 0);
        $data = [
            'nama_kegiatan' => trim($post['nama_kegiatan'] ?? ''),
            'id_kategori' => $this->getValidId($post['id_kategori'] ?? 0),
            'id_organisasi' => $this->getValidId($post['id_organisasi'] ?? 0),
            'id_lokasi' => $this->getValidId($post['id_lokasi'] ?? 0),
            'tanggal' => trim($post['tanggal'] ?? ''),
            'jam_mulai' => trim($post['jam_mulai'] ?? ''),
            'jam_selesai' => trim($post['jam_selesai'] ?? ''),
            'status' => trim($post['status'] ?? 'Draft'),
            'deskripsi' => trim($post['deskripsi'] ?? '')
        ];

        if ($data['nama_kegiatan'] === '' || $data['id_kategori'] === 0 ||
            $data['id_organisasi'] === 0 || $data['id_lokasi'] === 0 ||
            $data['tanggal'] === '' || $data['jam_mulai'] === '' || $data['jam_selesai'] === '') {
            return $this->tampilkanForm($id, $data, [
                'type' => 'error',
                'message' => 'Lengkapi nama, kategori, organisasi, lokasi, tanggal, dan jam kegiatan.'
            ]);
        }

        if ($data['jam_selesai'] <= $data['jam_mulai']) {
            return $this->tampilkanForm($id, $data, [
                'type' => 'error',
                'message' => 'Jam selesai harus lebih akhir daripada jam mulai.'
            ]);
        }

        if (!in_array($data['status'], ['Draft', 'Dibuka', 'Selesai', 'Dibatalkan'], true)) {
            return $this->tampilkanForm($id, $data, [
                'type' => 'error',
                'message' => 'Status kegiatan tidak valid.'
            ]);
        }

        // Memastikan ID relasi masih tersedia sebelum data kegiatan disimpan.
        if (!$this->kategoriModel->getById($data['id_kategori']) ||
            !$this->organisasiModel->getById($data['id_organisasi']) ||
            !$this->lokasiModel->getById($data['id_lokasi'])) {
            return $this->tampilkanForm($id, $data, [
                'type' => 'error',
                'message' => 'Kategori, organisasi, atau lokasi yang dipilih tidak ditemukan.'
            ]);
        }

        try {
            if ($id > 0) {
                $this->model->update($id, $data);
                $this->redirect('kegiatan', 'Kegiatan berhasil diperbarui.');
            }
            $this->model->create($data);
            $this->redirect('kegiatan', 'Kegiatan berhasil ditambahkan.');
        } catch (PDOException $error) {
            return $this->tampilkanForm($id, $data, [
                'type' => 'error',
                'message' => 'Kegiatan gagal disimpan. Periksa kembali data dan relasi yang dipilih.'
            ]);
        }
    }

    /**
     * Memvalidasi ID lalu menghapus kegiatan melalui Model.
     */
    private function hapus($post)
    {
        $id = $this->getValidId($post['id'] ?? 0);
        if ($id === 0) {
            $this->redirect('kegiatan', 'ID kegiatan tidak valid.', 'error');
        }

        try {
            $this->model->delete($id);
            $this->redirect('kegiatan', 'Kegiatan berhasil dihapus.');
        } catch (PDOException $error) {
            $this->redirect('kegiatan', 'Kegiatan gagal dihapus.', 'error');
        }
    }

    /**
     * Mengubah status kegiatan menjadi class CSS untuk membedakan tampilan setiap status.
     */
    private function getStatusClass($status)
    {
        if ($status === 'Dibuka') {
            return 'status-open';
        }
        if ($status === 'Selesai') {
            return 'status-done';
        }
        if ($status === 'Dibatalkan') {
            return 'status-cancelled';
        }
        return 'status-draft';
    }
}
