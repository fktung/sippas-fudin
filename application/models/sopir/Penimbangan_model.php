<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penimbangan_model extends CI_Model{

    public function __construct()
    {
        parent::__construct();
    } 

    function update_data($data,$table,$idpemilik,$tanggal){
        $this->db->where('idpemilik',$idpemilik);
        $this->db->where("DATE_FORMAT(tanggalmasuk,'%Y-%m-%d')",$tanggal);
        $this->db->update($table,$data);
        return true;
    }
}
?>