<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    public function get_user_by_id($id)
    {
        return $this->db->get_where('users', ['id' => $id])->row();
    }

    public function get_by_email($email){
        return $this->db->get_where('users', ['email' => $email])->row_array();
    }

    public function register($data){
        return $this->db->insert('users', $data);
    }

    public function get_peserta_by_divisi($divisi)
    {
        $this->db->where('divisi', $divisi);
        $this->db->where('role', 'user');
        return $this->db->get('users')->result();
    }
}
