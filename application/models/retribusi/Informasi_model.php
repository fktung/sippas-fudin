<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Informasi_model extends CI_Model{

    public function __construct()
    {
        parent::__construct();
    }

    function tampil_data(){
        return $this->db->query("SELECT *
                FROM informasi
                WHERE status = 'AKTIF' 
				ORDER BY tanggal DESC");
    }

}
?>
