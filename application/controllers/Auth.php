<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property CI_Loader $load
 */
class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // HANYA LOAD SESSION & VALIDASI (Gak usah load Model/Database)
        $this->load->library('session');
        $this->load->library('form_validation');
    }

    public function login()
    {
        // 1. Cek Session: Kalau sudah login, langsung lempar ke dashboard
        if($this->session->userdata('status') == 'login'){
            redirect('admin/dashboard');
        }

        // 2. Aturan Validasi Form
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            // Tampilkan Halaman Login lagi kalau form kosong
            $data['title'] = 'Login Admin - Konveksi Saestu Berkah';
            $this->load->view('admin/v_login', $data);
        } else {
            // 3. PROSES LOGIN "TEMBAK" (HARDCODED)
            // Ini cuma buat Frontend, tanpa Database.
            
            $input_user = $this->input->post('username');
            $input_pass = $this->input->post('password');

            // Username & Password kita tentukan manual di sini
            $user_benar = 'admin';
            $pass_benar = 'admin'; 

            // Cek apakah inputan sama dengan kunci rahasia di atas?
            if($input_user == $user_benar && $input_pass == $pass_benar){
                
                // Kalau BENAR, buat tiket masuk (Session)
                $data_session = array(
                    'nama' => 'NAMA (Admin)', // Nama hardcoded
                    'status' => 'login'
                );
                $this->session->set_userdata($data_session);
                
                // Masuk ke Dashboard
                redirect('admin/dashboard');

            } else {
                // Kalau SALAH, kasih pesan error
                $this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Username atau Password salah! (Coba: admin/admin)</div>');
                redirect('auth/login');
            }
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}