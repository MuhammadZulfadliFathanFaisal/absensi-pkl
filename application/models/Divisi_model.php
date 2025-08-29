<?php
class Divisi_model extends CI_Model {

     public function get_by_instansi($id_instansi) {
        return $this->db->get_where('divisi', ['id_instansi' => $id_instansi])->result_array();
    }
    public function insert($data) {
        return $this->db->insert('divisi', $data);
    }

    public function delete($id) {
        return $this->db->delete('divisi', ['id' => $id]);
    }
     public function get_all_divisi()
    {
        return $this->db->get('divisi')->result();
    }

    public function get_divisi_by_id($id)
    {
        return $this->db->where('id', $id)->get('divisi')->row();
    }

    public function update_jam_aturan($id, $data)
    {
        return $this->db->where('id', $id)->update('divisi', $data);
    }
    public function get_divisi_by_nama($nama_divisi)
{
    return $this->db->get_where('divisi', ['nama_divisi' => $nama_divisi])->row();
}
}
