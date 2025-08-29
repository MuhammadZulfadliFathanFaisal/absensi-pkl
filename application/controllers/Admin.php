<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
     public function __construct()
    {
        parent::__construct();
        $this->load->model('Absensi_model');
        $this->load->model('User_model');

        // Pastikan yang login itu admin
        if ($this->session->userdata('role') !== 'admin') {
            redirect('auth/login');
        }
    }

    private function _check_login(){
        $role = $this->session->userdata('role');
        if (!$this->session->userdata('logged_in') || !in_array($role, ['admin','superadmin'])){
            redirect('auth');
        }
    }

    public function dashboard()
    {
        // Ambil data divisi dari session admin yang login
        $divisi_admin = $this->session->userdata('divisi');

        // Ambil filter dari form GET
        $tanggal = $this->input->get('tanggal');
        $nama    = $this->input->get('nama');

        // Ambil list peserta PKL sesuai divisi admin
        $peserta_list = $this->User_model->get_peserta_by_divisi($divisi_admin);

        // Ambil data absensi sesuai divisi admin + filter
        $absensi = $this->Absensi_model->get_absensi_by_divisi($divisi_admin, $tanggal, $nama);

        $data = [
            'peserta_list' => $peserta_list,
            'absensi'      => $absensi,
            'tanggal'      => $tanggal,
            'nama'         => $nama
        ];

        $this->load->view('admin/dashboard', $data);
    }
    public function atur_jam()
    {
        $id_divisi = $this->session->userdata('divisi_id');
        $divisi = $this->Divisi_model->get_divisi_by_id($id_divisi);

        if ($this->input->post()) {
            $data = [
                'jam_masuk_terlambat' => $this->input->post('jam_masuk_terlambat'),
                'jam_pulang_cepat' => $this->input->post('jam_pulang_cepat')
            ];
            $this->Divisi_model->update_jam_aturan($id_divisi, $data);
            $this->session->set_flashdata('success', 'Aturan jam berhasil diperbarui');
            redirect('admin/atur_jam');
        }

        $this->load->view('admin/atur_jam', ['divisi' => $divisi]);
    }

    public function get_absensi_terbaru()
    {
        $data = $this->Absensi_model->get_all();
        echo json_encode($data);
    }
}
