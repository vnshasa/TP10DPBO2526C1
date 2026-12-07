<?php

/*
 * DashboardViewModel.php
 * Fungsi file: Mengambil ringkasan data dari seluruh Model dan menyiapkan isi Dashboard melalui template HTML.
 */

/**
 * Class DashboardViewModel: ViewModel yang mengelola state dan data yang ditampilkan pada dashboard.
 */
class DashboardViewModel extends BaseViewModel
{
    private $kategoriModel;
    private $organisasiModel;
    private $lokasiModel;
    private $kegiatanModel;

    /**
     * Menerima seluruh Model yang dibutuhkan untuk mengambil ringkasan dashboard.
     */
    public function __construct($kategoriModel, $organisasiModel, $lokasiModel, $kegiatanModel)
    {
        parent::__construct();
        $this->kategoriModel = $kategoriModel;
        $this->organisasiModel = $organisasiModel;
        $this->lokasiModel = $lokasiModel;
        $this->kegiatanModel = $kegiatanModel;
    }

    /**
     * Menyiapkan jumlah data dan daftar kegiatan mendatang untuk ditampilkan pada dashboard.
     */
    public function tampilkan()
    {
        // Dashboard meminta data melalui Model, bukan menjalankan query sendiri.
        $kegiatan = $this->kegiatanModel->getAll();
        $rows = '';
        $today = date('Y-m-d');
        $number = 1;

        // Menyaring kegiatan hari ini dan mendatang, maksimal lima baris.
        foreach ($kegiatan as $item) {
            if ($item['tanggal'] >= $today && $number <= 5) {
                $rows .= $this->bindTemplate('dashboard_row.html', [
                    'NO' => $number,
                    'NAMA_KEGIATAN' => $this->escape($item['nama_kegiatan']),
                    'TANGGAL' => $this->escape(date('d M Y', strtotime($item['tanggal']))),
                    'ORGANISASI' => $this->escape($item['nama_organisasi']),
                    'LOKASI' => $this->escape($item['nama_lokasi']),
                    'STATUS' => $this->escape($item['status']),
                    'STATUS_CLASS' => $this->getStatusClass($item['status'])
                ]);
                $number++;
            }
        }

        if ($rows === '') {
            $rows = '<tr><td colspan="6" class="empty-state">Belum ada kegiatan mendatang.</td></tr>';
        }

        $content = $this->bindTemplate('dashboard.html', [
            'TOTAL_KEGIATAN' => $this->kegiatanModel->countAll(),
            'TOTAL_KATEGORI' => $this->kategoriModel->countAll(),
            'TOTAL_ORGANISASI' => $this->organisasiModel->countAll(),
            'TOTAL_LOKASI' => $this->lokasiModel->countAll(),
            'UPCOMING_ROWS' => $rows
        ]);

        return $this->renderPage(
            $content,
            'Dashboard',
            'Ringkasan pengelolaan kegiatan dan aktivitas kampus.',
            'dashboard'
        );
    }

    /**
     * Mengubah nilai status kegiatan menjadi nama class CSS yang sesuai untuk badge status.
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
