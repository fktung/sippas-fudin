<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penimbangan_model extends CI_Model{

    public function __construct()
    {
        parent::__construct();
    } 

    function tampil_data($tanggal){
        return $this->db->query("SELECT *
                FROM penimbangan 
                where DATE_FORMAT(tanggalmasuk,'%Y-%m-%d')='".$tanggal."' 
				ORDER BY id DESC");
    }
}
?>