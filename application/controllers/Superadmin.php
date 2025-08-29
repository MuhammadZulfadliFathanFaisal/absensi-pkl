<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Superadmin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Hanya superadmin
        if ($this->session->userdata('role') != 'superadmin') {
            redirect('auth/login');
        }
        $this->load->model('Superadmin_model');
        $this->load->library('form_validation');
    }

    // Dashboard utama
    
    public function index() {
        // Instansi superadmin (string) untuk filter daftar admin & absensi yang tampil di bawah
        $instansi = $this->session->userdata('instansi');

        $data['judul']         = "Dashboard Superadmin";
        $data['instansi']      = $instansi;
        $data['admin_list']    = $this->Superadmin_model->get_admin_by_instansi($instansi);
        $data['divisi_list']   = $this->Superadmin_model->get_divisi_by_instansi($instansi);
        $data['absensi_list']  = $this->Superadmin_model->get_absensi_by_instansi($instansi);

        // >>> dipakai untuk dropdown "Pilih Instansi" saat Tambah Admin Baru
        $data['instansi_list'] = $this->Superadmin_model->get_instansi_list();

        $this->load->view('superadmin/dashboard', $data);
    }

    // Tambah admin (sekarang pilih instansi_id & divisi)
    public function tambah_admin() {
        // Validasi termasuk instansi_id
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('instansi_id', 'Instansi', 'required|integer');
        $this->form_validation->set_rules('divisi', 'Divisi', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('superadmin');
            return;
        }

        // Ambil nama instansi dari id (karena tabel users menyimpan NAMA instansi sebagai string)
        $instansi_id = (int)$this->input->post('instansi_id');
        $instansiObj = $this->Superadmin_model->get_instansi_by_id($instansi_id);
        if (!$instansiObj) {
            $this->session->set_flashdata('error', 'Instansi tidak valid.');
            redirect('superadmin');
            return;
        }

        $data = [
            'nama'       => $this->input->post('nama'),
            'email'      => $this->input->post('email'),
            'password'   => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'role'       => 'admin',
            'instansi'   => $instansiObj->nama_instansi, // simpan string nama instansi (kompatibel dengan kode lain)
            'divisi'     => $this->input->post('divisi'),
            'status'     => 'aktif',
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->Superadmin_model->add_admin($data);
        $this->session->set_flashdata('success', 'Admin berhasil ditambahkan');
        redirect('superadmin');
    }

    public function hapus_admin($id) {
        $this->Superadmin_model->delete_admin($id);
        $this->session->set_flashdata('success', 'Admin berhasil dihapus');
        redirect('superadmin');
    }

    public function edit_admin($id) {
        // (biarkan implementasi edit sesuai punyamu)
        $data['admin'] = $this->user_model->get_user_by_id($id);
        if (!$data['admin']) {
            redirect('superadmin');
            return;
        }
        $data['divisi_list'] = $this->divisi_model->get_all_divisi();
        $this->load->view('superadmin/edit_admin', $data);
    }

    /* =========================
       KELOLA INSTANSI & DIVISI
       ========================= */

    // Halaman kelola instansi dan divisi
    public function kelola_instansi() {
        $data['judul']          = "Kelola Instansi & Divisi";
        $data['instansi_list']  = $this->Superadmin_model->get_all_instansi();
        // Ambil semua divisi, nanti di-view akan dikelompokkan berdasarkan id_instansi
        $data['divisi_all']     = $this->Superadmin_model->get_all_divisi();

        $this->load->view('superadmin/kelola_instansi', $data);
    }

    // Simpan instansi baru + batch divisi
    public function tambah_instansi() {
        $this->form_validation->set_rules('nama_instansi', 'Nama Instansi', 'required|is_unique[instansi.nama_instansi]');
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('superadmin/kelola_instansi');
            return;
        }

        $instansi_id = $this->Superadmin_model->add_instansi([
            'nama_instansi' => $this->input->post('nama_instansi', true)
        ]);

        // input divisi sebagai array (opsional)
        $divisi_nama  = $this->input->post('divisi_nama');
        $divisi_masuk = $this->input->post('divisi_jm');   // jam_masuk_terlambat
        $divisi_pulang= $this->input->post('divisi_jp');   // jam_pulang_awal

        if (is_array($divisi_nama)) {
            foreach ($divisi_nama as $i => $nama) {
                $nama = trim($nama);
                if ($nama === '') continue;

                $this->Superadmin_model->add_divisi([
                    'id_instansi'         => $instansi_id,
                    'nama_divisi'         => $nama,
                    'jam_masuk_terlambat' => isset($divisi_masuk[$i]) ? $divisi_masuk[$i] : null,
                    'jam_pulang_awal'     => isset($divisi_pulang[$i]) ? $divisi_pulang[$i] : null,
                ]);
            }
        }

        $this->session->set_flashdata('success', 'Instansi & divisi berhasil ditambahkan.');
        redirect('superadmin/kelola_instansi');
    }

    // Update nama instansi
    public function update_instansi($id) {
        $this->form_validation->set_rules('nama_instansi', 'Nama Instansi', 'required');
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('superadmin/kelola_instansi');
            return;
        }

        $this->Superadmin_model->update_instansi($id, [
            'nama_instansi' => $this->input->post('nama_instansi', true)
        ]);

        $this->session->set_flashdata('success', 'Nama instansi berhasil diperbarui.');
        redirect('superadmin/kelola_instansi');
    }

    // Hapus instansi (otomatis hapus semua divisi terkait)
    public function hapus_instansi($id) {
        $this->Superadmin_model->delete_instansi($id);
        $this->session->set_flashdata('success', 'Instansi (beserta divisinya) dihapus.');
        redirect('superadmin/kelola_instansi');
    }

    // Tambah divisi pada instansi tertentu
    public function tambah_divisi($id_instansi) {
        $this->form_validation->set_rules('nama_divisi', 'Nama Divisi', 'required');
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('superadmin/kelola_instansi');
            return;
        }

        $this->Superadmin_model->add_divisi([
            'id_instansi'         => (int)$id_instansi,
            'nama_divisi'         => $this->input->post('nama_divisi', true),
            'jam_masuk_terlambat' => $this->input->post('jam_masuk_terlambat') ?: null,
            'jam_pulang_awal'     => $this->input->post('jam_pulang_awal') ?: null,
        ]);

        $this->session->set_flashdata('success', 'Divisi berhasil ditambahkan.');
        redirect('superadmin/kelola_instansi');
    }

    // Hapus divisi
    public function hapus_divisi($id) {
        $this->Superadmin_model->delete_divisi((int)$id);
        $this->session->set_flashdata('success', 'Divisi dihapus.');
        redirect('superadmin/kelola_instansi');
    }

    // (AJAX) kembalikan daftar divisi berdasarkan id_instansi
   public function get_divisi_by_instansi_ajax($instansi_id) {
        $items = $this->Superadmin_model->get_divisi_by_instansi_id((int)$instansi_id);
        header('Content-Type: application/json');
        echo json_encode($items);
    }
}
