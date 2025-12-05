<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Topup_model extends CI_Model{

    public function __construct()
    {
        parent::__construct();
    }

    function tampil_data(){
        return $this->db->query('SELECT *
                FROM topup 
				ORDER BY tanggal DESC');
    }

    function get_data($email){
        $sql = "SELECT t.id, DATE_FORMAT(t.tanggal,'%d-%m-%Y %H:%m:%s') tanggal, 
                p.namapemilik, t.jumlahbayar, t.tonase
                FROM topup t, pemilik p
                WHERE t.idpemilik = p.id AND 
                      p.email    = '".$email."' 
                ";
        return $this->db->query($sql);
    }

    function input_data($data,$table){
        //$this->output->enable_profiler(TRUE);
        return $this->db->insert($table,$data);
    }
    function update_data($data,$table,$where){
        $this->db->where('email',$where);
        $this->db->update($table,$data);
        return true;
    }
	function inactive_data($data,$table,$where){
        $this->db->where('email',$where);
        $this->db->update($table,$data);
        return true;
    }
    function get_auto_increment_id()
    {
        $sql = "SHOW TABLE STATUS LIKE 'userlogin'";
        $query = $this->db->query($sql);
        return $query->result_array();
    }

}
?>
