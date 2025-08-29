<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller{
    public function __construct(){
        parent::__construct();
        $this->load->library('session');
        $this->load->model('User_model');
        $this->load->model('Absensi_model');
        $this->_check_login();
    }

    private function _check_login(){
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'user'){
            redirect('auth');
        }
    }

    public function dashboard(){
        $user_id = $this->session->userdata('id');

        // Ambil data user
        $data['user'] = $this->User_model->get_user_by_id($user_id);

        // Ambil 5 absensi terakhir user
        $data['absensi_terakhir'] = $this->Absensi_model->get_last_absensi_by_user($user_id, 5);

        $this->load->view('user/dashboard', $data);
    }
    public function index() {
    $user_id = $this->session->userdata('user_id'); // pastikan ini ID dari tabel users

    $data['riwayat'] = $this->absensi_model->get_riwayat_user($user_id, 5);

    $this->load->view('templates/header');
    $this->load->view('user/dashboard', $data);
    $this->load->view('templates/footer');
}


}
