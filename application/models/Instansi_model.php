<?php
class Instansi_model extends CI_Model {
    public function get_all() {
        return $this->db
            ->select('id AS id_instansi, nama_instansi')
            ->from('instansi')
            ->get()
            ->result();
    }
    public function add_instansi($data){
        $this->db->insert('instansi', $data);
    }
    public function get_divisi_by_instansi($id_instansi){
    return $this->db->get_where('divisi', ['id_instansi' => $id_instansi])->result_array();
    }    
    public function add_divisi($data){
        $this->db->insert('divisi', $data);
    }
    
}