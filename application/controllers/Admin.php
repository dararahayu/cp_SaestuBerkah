<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');

        // Cek Login
        if($this->session->userdata('status') != 'login'){
            redirect('auth/login');
        }
    }

    public function dashboard()
    {
        $data['title'] = 'Dashboard - Konveksi Saestu Berkah';
        $data['nama_admin'] = $this->session->userdata('nama');
        date_default_timezone_set('Asia/Jakarta');
        $data['tanggal'] = date('l, d F Y');
        $this->load->view('admin/v_dashboard', $data);
    }

    public function riwayat()
    {
        $data['title'] = 'Riwayat Aktivitas - Konveksi Saestu Berkah';
        $data['nama_admin'] = $this->session->userdata('nama');
        date_default_timezone_set('Asia/Jakarta');
        $data['tanggal'] = date('l, d/m/Y');
        
        $data['logs'] = [
            ['tgl' => 'Selasa, 09 Desember 2025', 'jam' => '13.32', 'status' => 'Visi dan Misi berhasil diperbarui', 'oleh' => 'Admin Utama'],
            ['tgl' => 'Selasa, 09 Desember 2025', 'jam' => '13.32', 'status' => 'produk "kaos polos" berhasil diperbarui', 'oleh' => 'Admin Utama'],
        ];

        $this->load->view('admin/v_riwayat', $data);
    }

    // --- FUNGSI PRODUK (LOGIKA KATEGORI + 45 DATA) ---
    public function produk($kategori = 'kaos')
    {
        $data['title'] = 'Kelola Produk - Konveksi Saestu Berkah';
        $data['nama_admin'] = $this->session->userdata('nama');
        
        date_default_timezone_set('Asia/Jakarta');
        $data['tanggal'] = date('l, d/m/Y');

        // Kirim info kategori aktif ke View
        $data['kategori_aktif'] = $kategori;
        
        // Judul Kategori Dinamis
        $judul = str_replace('_', ' ', $kategori);
        if($kategori == 'pdh') $judul = 'Seragam PDH';
        elseif($kategori == 'galeri') $judul = 'Galeri Pelanggan';
        $data['judul_kategori'] = ucwords($judul);

        // 1. TENTUKAN DATA BASE BERDASARKAN KATEGORI
        $base_products = [];

        if($kategori == 'kemeja'){
            $base_products = [
                ['gambar' => 'kemeja/1.png', 'nama' => 'Kemeja Persib'],
                ['gambar' => 'kemeja/2.png', 'nama' => 'Kemeja Lapangan'],
            ];
        } elseif($kategori == 'kaos_polo'){
            $base_products = [
                ['gambar' => 'kaos/2.png', 'nama' => 'Polo Shirt Navy'], 
                ['gambar' => 'kaos/3.png', 'nama' => 'Polo Shirt Hitam'],
            ];
        } elseif($kategori == 'kaos_polos'){
            $base_products = [
                ['gambar' => 'kaos_oversize/1.png', 'nama' => 'Kaos Polos Brown'],
                ['gambar' => 'kaos_oversize/2.png', 'nama' => 'Kaos Polos Detail'],
            ];
        } elseif($kategori == 'pdh'){
            $base_products = [
                ['gambar' => 'kemeja/1.png', 'nama' => 'PDH Kantor'],
            ];
        } elseif($kategori == 'galeri'){
            $base_products = [
                ['gambar' => 'kaos/1.png', 'nama' => 'Testimoni 1'],
            ];
        } else { // Default: Kaos
            $base_products = [
                ['gambar' => 'kaos/1.png', 'nama' => 'Kaos Navy Friends'],
                ['gambar' => 'kaos/2.png', 'nama' => 'Kaos Hitam 1933'],
                ['gambar' => 'kaos/3.png', 'nama' => 'Kaos Hitam Persib'],
                ['gambar' => 'kaos_oversize/1.png', 'nama' => 'Kaos Oversize'],
            ];
        }

        // 2. GENERATE 45 ITEM (LOOPING)
        $data['products'] = [];
        if(!empty($base_products)){
            for ($i = 0; $i < 45; $i++) {
                $index = $i % count($base_products); 
                $item = $base_products[$index];
                $item['nama'] = $item['nama'] . ' #' . ($i + 1); 
                $data['products'][] = $item;
            }
        }

        $this->load->view('admin/v_produk', $data);
    }

    // --- FUNGSI KELOLA HALAMAN ---
    public function halaman()
    {
        $data['title'] = 'Kelola Halaman - Konveksi Saestu Berkah';
        $data['nama_admin'] = $this->session->userdata('nama');
        
        date_default_timezone_set('Asia/Jakarta');
        $data['tanggal'] = date('l, d/m/Y');

        // Data Dummy untuk Konten Halaman
        $data['sections'] = [
            'welcome' => [
                'judul_kecil' => 'Selamat Datang',
                'judul_besar' => 'Wujudkan Visi Tim dengan Rancangan seragam impressive anda',
                'deskripsi'   => 'Pakaian kustom premium solusi terpadu untuk kebutuhan branding Anda. Dirancang khusus untuk memperkuat identitas visual tim dan bisnis Anda, mulai dari konsep desain hingga hasil akhir yang memukau.',
                'gambar'      => 'welcome_bg.png' 
            ],
            'about' => [
                'judul'       => 'Tentang kami',
                'deskripsi'   => 'Paragraf naratif yang menceritakan bagaimana usaha Anda dimulai, inspirasi di baliknya, dan bagaimana Anda memberdayakan ibu-ibu rumah tangga. Fokus pada perjalanan yang autentik dan perjuangan kecil yang berhasil.',
                'gambar'      => 'about_us.png'
            ],
            'visi_misi' => [
                'visi' => 'Menjadi Guaranteed Uniform Solution Provider (Penyedia Solusi Seragam Terjamin) terdepan di DIY dan Jawa Tengah, yang dikenal atas komitmen tak tertandingi terhadap ketepatan waktu dan standar kualitas produk.',
                'misi' => [
                    'Menguatkan Jaminan Waktu',
                    'Mencapai Standar Konsistensi',
                    'Meningkatkan Nilai Klien'
                ]
            ]
        ];

        $this->load->view('admin/v_halaman', $data);
    }

    // ==========================================
    //  FUNGSI BARU: PENGATURAN LAYANAN & KONTAK
    // ==========================================
    
    public function layanan()
    {
        $data['title'] = 'Pengaturan Layanan & Kontak';
        $data['nama_admin'] = $this->session->userdata('nama');
        
        date_default_timezone_set('Asia/Jakarta');
        $data['tanggal'] = date('l, d/m/Y');

        // --- DATA DUMMY UPDATE (Sesuai Request) ---
        $dummy = new stdClass();
        
        // 1. WhatsApp Dipecah Jadi Dua
        $dummy->no_wa_1     = '6281234567890'; // Admin Utama (Untuk Tombol Chat)
        $dummy->no_wa_2     = '6285712217397'; // Admin Cadangan (Untuk Footer)
        
        $dummy->email       = 'saestuberkah@gmail.com';
        $dummy->alamat      = 'Jl. Wirokraman, Wirokraman, Sidokarto, Kec. Godean, Kabupaten Sleman, DIY 55264';
        $dummy->jam_buka    = 'Senin - Sabtu (08.00 - 17.00 WIB)';
        
        // 2. Sosial Media (Tambah Mbizmarket)
        $dummy->instagram   = 'https://www.instagram.com/berkah.konveksiku/';
        $dummy->facebook    = 'https://www.facebook.com/berkah.konveksiku';
        $dummy->tiktok      = 'https://www.tiktok.com/@berkah.konveksiku';
        $dummy->youtube     = 'https://www.youtube.com/@berkah.konveksiku';
        $dummy->mbizmarket  = 'https://www.mbizmarket.co.id/'; // Link Mbizmarket
        
        $data['konfig'] = $dummy; 
        
        $this->load->view('admin/v_layanan', $data);
    }
}