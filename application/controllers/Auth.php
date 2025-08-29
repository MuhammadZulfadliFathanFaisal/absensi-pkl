<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class auth extends CI_Controller{

    public function __construct(){
        parent::__construct();
        $this->load->model('user_model');
        $this->load->library('session');
        $this->load->helper(['url','form']);
        $this->load->database();
    }
    public function index(){
        $this->load->view('auth/login');
    }
   public function login() {
  $email = $this->input->post('email');
  $password = $this->input->post('password');

  $user = $this->user_model->get_by_email($email);

  if ($user) {
    if (!password_verify($password, $user['password'])) {
      $this->session->set_flashdata('error', 'Password salah.');
      redirect('auth');
    }

    if ($user['status'] !== 'aktif') {
      $this->session->set_flashdata('error', 'Akun Anda belum aktif.');
      redirect('auth');
    }

    // Set session
    $this->session->set_userdata([
      'user_id' => $user['id'],
      'nama' => $user['nama'],
      'email' => $user['email'],
      'role' => $user['role'],
      'instansi' => $user['instansi'],
      'divisi' => $user['divisi'],
      'logged_in' => TRUE
    ]);

    // Redirect berdasarkan role
    switch ($user['role']) {
      case 'superadmin':
        redirect('superadmin');
        break;
      case 'admin':
        redirect('admin/dashboard');
        break;
      case 'user':
        redirect('user/dashboard');
        break;
      default:
        $this->session->set_flashdata('error', 'Role tidak dikenali.');
        redirect('auth');
    }

  } else {
    $this->session->set_flashdata('error', 'Email tidak ditemukan.');
    redirect('auth');
  }
}

   public function register()
{
    $this->load->model('Instansi_model');

    // Ambil semua instansi dari database
    $data['instansi'] = $this->Instansi_model->get_all();

    // Pastikan $instansi selalu array, walaupun kosong
    if (!$data['instansi']) {
        $data['instansi'] = [];
    }

    $this->load->view('auth/register', $data);
}
    public function save_register(){
    $instansi_id = $this->input->post('instansi');
    $divisi = $this->input->post('divisi');

    // Ambil nama instansi dari ID
    $instansi_data = $this->db->get_where('instansi', ['id' => $instansi_id])->row_array();
    $nama_instansi = $instansi_data ? $instansi_data['nama_instansi'] : null;

    $data = [
        'nama' => $this->input->post('nama'),
        'email' => $this->input->post('email'),
        'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
        'role' => 'user',
        'status' => 'aktif',
        'instansi' => $nama_instansi,
        'divisi' => $divisi
    ];

    $this->user_model->register($data);
    $this->session->set_flashdata('success', 'Registrasi berhasil, silakan login.');
    redirect('auth');
    }
    public function get_divisi() {
    $id_instansi = $this->input->post('id_instansi');

    if (!$id_instansi) {
        echo json_encode([]);
        return;
    }

    $this->load->model('Divisi_model');
    $divisi = $this->Divisi_model->get_by_instansi($id_instansi);

    echo json_encode($divisi);
}
    public function logout(){
        $this->session->sess_destroy();
        redirect('auth');
    }
    public function get_divisi_by_instansi() {
    // Ambil id_instansi dari POST request, bukan dari parameter URL
    $id_instansi = $this->input->post('id_instansi');

    // Cek apakah id_instansi ada
    if (!$id_instansi) {
        // Jika tidak ada, kembalikan array kosong
        echo json_encode([]);
        return;
    }

    $this->load->model('Divisi_model');
    $divisi = $this->Divisi_model->get_by_instansi($id_instansi);

    // Pastikan output JSON valid
    header('Content-Type: application/json');
    echo json_encode($divisi);
}
}