<?php
class Superadmin_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->model('Divisi_model');
        $this->load->model('Absensi_model');
    }

     public function get_instansi_by_nama($nama_instansi) {
        return $this->db->get_where('instansi', ['nama_instansi' => $nama_instansi])->row();
    }

    public function get_admin_by_instansi($nama_instansi) {
        return $this->db->where('role', 'admin')
                        ->where('instansi', $nama_instansi)
                        ->get('users')->result();
    }

     public function add_admin($data) {
        return $this->db->insert('users', $data);
    }

    public function delete_admin($id) {
        return $this->db->delete('users', ['id' => $id, 'role' => 'admin']);
    }

    public function update_admin($id, $data) {
        return $this->db->where('id', $id)->where('role', 'admin')->update('users', $data);
    }

    public function get_divisi_by_instansi($nama_instansi) {
        return $this->db->where('id_instansi IN (SELECT id FROM instansi WHERE nama_instansi = '. $this->db->escape($nama_instansi) .')', null, false)
                        ->get('divisi')->result();
    }

    public function get_absensi_by_instansi($instansi)
    {
        $this->db->select('absensi.*, users.nama, users.divisi, users.instansi');
        $this->db->from('absensi');
        $this->db->join('users', 'users.id = absensi.user_id', 'left');
        $this->db->where('users.instansi', $instansi);
        $this->db->order_by('absensi.tanggal', 'DESC');
        return $this->db->get()->result();
    }

    public function get_all_instansi() {
        return $this->db->order_by('nama_instansi', 'ASC')->get('instansi')->result();
    }
    public function get_instansi_list() {
        return $this->db->order_by('nama_instansi','ASC')->get('instansi')->result();
    }
    public function get_instansi_by_id($id) {
        return $this->db->get_where('instansi', ['id' => (int)$id])->row();
    }

    public function add_instansi($data) {
        $this->db->insert('instansi', $data);
        return $this->db->insert_id();
    }

    public function update_instansi($id, $data) {
        return $this->db->where('id', (int)$id)->update('instansi', $data);
    }

    public function delete_instansi($id) {
        $this->db->delete('divisi', ['id_instansi' => (int)$id]);
        return $this->db->delete('instansi', ['id' => (int)$id]);
    }

    public function get_all_divisi() {
        return $this->db->order_by('nama_divisi', 'ASC')->get('divisi')->result();
    }

    public function get_divisi_by_instansi_id($instansi_id) {
        return $this->db->where('id_instansi', (int)$instansi_id)
                        ->order_by('nama_divisi','ASC')
                        ->get('divisi')->result();
    }

    public function add_divisi($data) {
        return $this->db->insert('divisi', $data);
    }

    public function update_divisi($id, $data) {
        return $this->db->where('id', (int)$id)->update('divisi', $data);
    }

    public function delete_divisi($id) {
        return $this->db->delete('divisi', ['id' => (int)$id]);
    }
    
}
