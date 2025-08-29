<?php
class Admin_model extends CI_Model {

    public function get_by_instansi($id_instansi) {
        return $this->db->get_where('users', ['id_instansi' => $id_instansi, 'role' => 'admin'])->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('users', ['id' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert('users', $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('users', $data);
    }

    public function delete($id) {
        return $this->db->delete('users', ['id' => $id]);
    }
}
