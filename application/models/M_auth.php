<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_data extends CI_Model {

    // 1. CEK LOGIN
    public function cek_login($table, $where) {
        return $this->db->get_where($table, $where);
    }

    // 2. AMBIL DATA (General)
    public function get_data($table) {
        return $this->db->get($table);
    }

    // 3. AMBIL DATA DENGAN KONDISI (Misal: Produk kategori kaos)
    public function get_where($table, $where) {
        return $this->db->get_where($table, $where);
    }

    // 4. INSERT DATA (Tambah)
    public function insert_data($table, $data) {
        $this->db->insert($table, $data);
    }

    // 5. UPDATE DATA (Edit)
    public function update_data($table, $data, $where) {
        $this->db->where($where);
        $this->db->update($table, $data);
    }

    // 6. DELETE DATA (Hapus)
    public function delete_data($table, $where) {
        $this->db->where($where);
        $this->db->delete($table);
    }
    
    // 7. KHUSUS KONFIGURASI (Ambil data baris pertama)
    public function get_konfig() {
        return $this->db->get_where('tbl_konfigurasi', ['id_konfigurasi' => 1])->row();
    }
}