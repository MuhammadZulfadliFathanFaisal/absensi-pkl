<?php
class Absensi_model extends CI_Model {

    public function insert($data) {
        return $this->db->insert('absensi', $data);
    }

    public function update_keluar($user_id, $tanggal, $data)
{
    $this->db->where('user_id', $user_id);
    $this->db->where('tanggal', $tanggal);
    return $this->db->update('absensi', $data);
}


    public function get_by_user($user_id) {
        return $this->db->where('user_id', $user_id)
                        ->order_by('tanggal', 'DESC')
                        ->get('absensi')->result();
    }
    public function get_last_absensi_by_user($user_id, $limit = 5)
{
    $this->db->select('absensi.*, users.nama, users.instansi, users.divisi');
    $this->db->from('absensi');
    $this->db->join('users', 'users.id = absensi.user_id', 'left');
    $this->db->where('absensi.user_id', $user_id);
    $this->db->order_by('absensi.tanggal', 'DESC');
    $this->db->order_by('absensi.jam_masuk', 'DESC');
    $this->db->limit($limit);
    return $this->db->get()->result();
}
public function get_all_absensi($divisi = null, $tanggal = null, $nama = null)
{
    $this->db->select('absensi.*, users.nama, users.divisi, users.instansi');
    $this->db->from('absensi');
    $this->db->join('users', 'users.id = absensi.user_id', 'left');

    if ($divisi) {
        $this->db->where('users.divisi', $divisi);
    }
    if ($tanggal) {
        $this->db->where('DATE(absensi.tanggal)', $tanggal);
    }
    if ($nama) {
        $this->db->like('users.nama', $nama);
    }

    $this->db->order_by('absensi.tanggal', 'DESC');
    return $this->db->get()->result();
}
// Absensi_model.php
public function get_absensi_by_divisi($divisi, $tanggal = null, $nama = null)
{
    $this->db->select('absensi.*, users.nama, users.instansi, users.divisi');
    $this->db->from('absensi');
    $this->db->join('users', 'users.id = absensi.user_id');

    // Filter divisi
    $this->db->where('users.divisi', $divisi);

    // Filter tanggal (jika dipilih)
    if (!empty($tanggal)) {
        $this->db->where('absensi.tanggal', $tanggal);
    }

    // Filter nama (jika dipilih)
    if (!empty($nama)) {
        $this->db->where('users.nama', $nama);
    }

    $this->db->order_by('absensi.tanggal', 'DESC');
    return $this->db->get()->result();
}

public function get_all()
{
    return $this->db->select('absensi.*, users.nama, users.instansi, users.divisi')
        ->from('absensi')
        ->join('users', 'users.id = absensi.user_id', 'left')
        ->order_by('absensi.tanggal', 'DESC')
        ->get()
        ->result();
}
public function get_riwayat_user($user_id, $limit = 5) {
    $this->db->select('absensi.*');
    $this->db->from('absensi');
    $this->db->join('users', 'users.id = absensi.user_id');
    $this->db->where('users.id', $user_id);
    $this->db->order_by('tanggal', 'DESC');
    $this->db->order_by('jam_masuk', 'DESC');
    $this->db->limit($limit);
    return $this->db->get()->result();
}


}
