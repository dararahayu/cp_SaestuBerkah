<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller {

    public function index($kategori = 'kaos') 
    {
        // 1. Daftar Judul Kategori
        // Kunci array (kaos, polo, dll) HARUS SAMA dengan nama folder kamu
        $judul = [
            'kaos'      => 'Seragam Kaos',
            'polo'      => 'Seragam Polo',
            'jaket'     => 'Seragam Jaket',
            'kemeja'    => 'Seragam Kemeja & PDH',
            'rompi'     => 'Seragam Rompi',
            'pelanggan' => 'Galeri Pelanggan'
        ];
        
        // Validasi Kategori
        if (!array_key_exists($kategori, $judul)) {
            $kategori = 'kaos';
        }

        $data['title']          = $judul[$kategori] . ' - Konveksi Saestu Berkah';
        $data['kategori_aktif'] = $kategori;
        $data['judul_halaman']  = $judul[$kategori];

        // 2. GENERATE DATA DARI FOLDER LOKAL
        $data['produk_list'] = [];
        
        // Kita looping 1 sampai 45 sesuai jumlah foto yang kamu siapkan
        for ($i = 1; $i <= 45; $i++) {
            
            // Rumus Path: assets/images/produk/[nama_kategori]/[nomor].png
            // Contoh: assets/images/produk/kaos/1.png
            $path_gambar = 'assets/images/produk/' . $kategori . '/' . $i . '.png';

            // Cek apakah file fotonya BENAR-BENAR ADA di folder? 
            if (file_exists(FCPATH . $path_gambar)) {
               // Tambahkan '?v=' diikuti waktu sekarang agar URL selalu unik dan tidak dicache
               $url_gambar = base_url($path_gambar) . '?v=' . time();
            } else {
                // Kalau foto nomor itu belum ada/lupa dimasukkan, pakai Placeholder biar ga error
                $url_gambar = 'https://placehold.co/600x600/EBF3FA/2005a2?text=Foto+' . $i . '+Belum+Ada';
            }

            $data['produk_list'][] = [
                'id'     => $i,
                'nama'   => $judul[$kategori] . ' - Model ' . $i,
                'gambar' => $url_gambar
            ];
        }

        // Load View (Tidak perlu diubah, view tetap pakai yang Grid L tadi)
        $this->load->view('v_produk', $data);
    }
}