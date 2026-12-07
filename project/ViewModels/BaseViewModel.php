<?php

/*
 * BaseViewModel.php
 * Fungsi file: Menyediakan fungsi umum MVVM: membaca template HTML, melakukan data binding, sanitasi output, menyusun layout, validasi ID, dan redirect.
 */

/**
 * Class BaseViewModel: Class dasar berisi helper yang digunakan bersama oleh seluruh ViewModel.
 */
class BaseViewModel
{
    protected $viewPath;

    /**
     * Menentukan lokasi folder yang menyimpan template HTML murni.
     */
    public function __construct()
    {
        $this->viewPath = __DIR__ . '/../Views/';
    }

    /**
     * Mengamankan nilai sebelum dimasukkan ke HTML agar karakter khusus tidak dianggap sebagai markup atau script.
     */
    protected function escape($value)
    {
        // Sanitasi output mencegah teks pengguna dibaca browser sebagai HTML atau script.
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Membaca template HTML murni lalu mengganti placeholder {{...}} dengan nilai yang disiapkan ViewModel.
     */
    protected function bindTemplate($fileName, $bindings)
    {
        $filePath = $this->viewPath . $fileName;
        // Membaca file .html murni sebagai template tampilan.
        $template = file_get_contents($filePath);

        if ($template === false) {
            throw new RuntimeException('Template tidak dapat dibaca: ' . $fileName);
        }

        $search = [];
        $replace = [];
        // Menyusun daftar placeholder dan nilai penggantinya dari data ViewModel.
        foreach ($bindings as $key => $value) {
            $search[] = '{{' . $key . '}}';
            $replace[] = (string) $value;
        }

        // Data binding mengganti placeholder {{NAMA}} dengan nilai yang telah disiapkan.
        return str_replace($search, $replace, $template);
    }

    /**
     * Menggabungkan konten halaman, notifikasi, judul, subtitle, dan status menu ke template layout utama.
     */
    protected function renderPage($content, $title, $subtitle, $activeMenu, $notice = null)
    {
        if ($notice === null) {
            $notice = $this->getNoticeFromUrl();
        }

        $noticeHtml = '';
        if ($notice !== '') {
            $noticeHtml = $this->bindTemplate('notice.html', [
                'NOTICE_TYPE' => $notice['type'],
                'NOTICE_SYMBOL' => $notice['type'] === 'error' ? '!' : '✓',
                'NOTICE_MESSAGE' => $this->escape($notice['message'])
            ]);
        }

        return $this->bindTemplate('layout.html', [
            'PAGE_TITLE' => $this->escape($title),
            'PAGE_SUBTITLE' => $this->escape($subtitle),
            'CONTENT' => $content,
            'NOTICE' => $noticeHtml,
            'ACTIVE_DASHBOARD' => $activeMenu === 'dashboard' ? 'active' : '',
            'ACTIVE_KEGIATAN' => $activeMenu === 'kegiatan' ? 'active' : '',
            'ACTIVE_KATEGORI' => $activeMenu === 'kategori' ? 'active' : '',
            'ACTIVE_ORGANISASI' => $activeMenu === 'organisasi' ? 'active' : '',
            'ACTIVE_LOKASI' => $activeMenu === 'lokasi' ? 'active' : ''
        ]);
    }

    /**
     * Membaca pesan notifikasi dari parameter URL setelah proses tambah, ubah, atau hapus.
     */
    protected function getNoticeFromUrl()
    {
        if (!isset($_GET['message']) || $_GET['message'] === '') {
            return '';
        }

        $type = isset($_GET['type']) && $_GET['type'] === 'error' ? 'error' : 'success';
        return [
            'type' => $type,
            'message' => (string) $_GET['message']
        ];
    }

    /**
     * Mengalihkan browser ke halaman yang dituju sambil membawa pesan status proses.
     */
    protected function redirect($entity, $message, $type = 'success')
    {
        $url = 'index.php?entity=' . urlencode($entity)
             . '&message=' . urlencode($message)
             . '&type=' . urlencode($type);
        header('Location: ' . $url);
        exit();
    }

    /**
     * Memastikan nilai ID merupakan bilangan bulat positif sebelum dipakai untuk mengambil atau mengubah data.
     */
    protected function getValidId($value)
    {
        $id = filter_var($value, FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            return 0;
        }
        return (int) $id;
    }

    /**
     * Membuat satu elemen option untuk dropdown dan menandai pilihan yang sedang aktif.
     */
    protected function buildOption($value, $label, $selectedValue)
    {
        $selected = (string) $value === (string) $selectedValue ? ' selected' : '';
        return '<option value="' . $this->escape($value) . '"' . $selected . '>'
             . $this->escape($label) . '</option>';
    }
}
