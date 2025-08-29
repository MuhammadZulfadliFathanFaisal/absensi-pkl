<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Absensi extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('absensi_model');
        $this->load->helper(['form', 'url']);
        $this->load->library(['session']);
    }

    public function form_masuk() {
        $this->load->view('user/form_masuk');
    }

    public function simpan_masuk() {
        $user_id = $this->session->userdata('user_id');
        $tanggal = date('Y-m-d');
        $jam = date('H:i:s');

        // Cek apakah user sudah absen masuk hari ini
        $cek = $this->db->get_where('absensi', [
            'user_id' => $user_id,
            'tanggal' => $tanggal
        ])->row();

        if ($cek) {
            $this->session->set_flashdata('error', 'Anda sudah melakukan absensi masuk hari ini!');
            redirect('absensi/form_masuk');
            return;
        }

        // Pastikan folder upload ada
        if (!is_dir('./uploads/absensi')) {
            mkdir('./uploads/absensi', 0777, true);
        }

        // Upload foto masuk
        $config['upload_path']   = './uploads/absensi/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 2048; // 2MB
        $config['file_name']     = 'masuk_' . time();

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('foto')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('absensi/form_masuk');
        }

        $foto = $this->upload->data('file_name');

        // Simpan ke DB
        $data = [
            'user_id'    => $user_id,
            'tanggal'    => $tanggal,
            'jam_masuk'  => $jam,
            'foto_masuk' => $foto,
            'status'     => 'masuk'
        ];

        $this->absensi_model->insert($data);
        $this->session->set_flashdata('success', 'Absensi masuk berhasil!');
        redirect('absensi/form_masuk');
    }

    public function form_keluar() {
        $this->load->view('user/form_keluar');
    }

    public function simpan_keluar() {
    $user_id = $this->session->userdata('user_id');
    $tanggal = date('Y-m-d');
    $jam = date('H:i:s');

    //Cek apakah user sudah absen masuk hari ini dan belum keluar
    $this->db->where('user_id', $user_id);
    $this->db->where('tanggal', $tanggal);
    $this->db->where('jam_keluar IS NULL', null, false);
    $cek = $this->db->get('absensi')->row();

    if (!$cek) {
        $this->session->set_flashdata('error', 'Anda belum melakukan absensi masuk atau sudah absen keluar hari ini!');
        redirect('absensi/form_keluar');
        return;
    }

    // Upload foto keluar
    if (!is_dir('./uploads/absensi')) {
        mkdir('./uploads/absensi', 0777, true);
    }

    $config['upload_path']   = './uploads/absensi/';
    $config['allowed_types'] = 'jpg|jpeg|png';
    $config['max_size']      = 2048; // 2MB
    $config['file_name']     = 'keluar_' . time();

    $this->load->library('upload', $config);

    if (!$this->upload->do_upload('foto')) {
        $this->session->set_flashdata('error', $this->upload->display_errors());
        redirect('absensi/form_keluar');
        return;
    }

    $foto = $this->upload->data('file_name');

    // Update jam keluar
    $this->db->where('id', $cek->id);
    $this->db->update('absensi', [
        'jam_keluar'  => $jam,
        'foto_keluar' => $foto,
        'status'      => 'keluar'
    ]);

    $this->session->set_flashdata('success', 'Absensi keluar berhasil!');
    redirect('absensi/form_keluar');
}

}
