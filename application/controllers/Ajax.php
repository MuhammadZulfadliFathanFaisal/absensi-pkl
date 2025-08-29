<?php
defined('BASEPATH') OR exit('No direct script access allowed');
    class Ajax extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Instansi_model');
    }

    public function get_divisi()
    {
        $id_instansi = $this->input->post('id_instansi');
        $divisi = $this->Instansi_model->get_divisi_by_instansi($id_instansi);
        echo json_encode($divisi);
    }
    
}