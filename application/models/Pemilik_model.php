<?php
date_default_timezone_set('Asia/Jakarta');
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemilik_model extends CI_Model{

    public function __construct()
    {
        parent::__construct();
    }

    function tampil_data(){
        return $this->db->query('SELECT *
                FROM pemilik
				ORDER BY namapemilik DESC');
    }

    
    function get_data_tpst($username){
        $periode = date('m-Y');
        $sql = "SELECT w.idva id, w.namapemilik
                FROM `sumbersampah` s, wajibretribusi w, tagihan t, userlogin u
                where s.idpemilik = w.idva AND t.idwajibretribusi = w.idva 
                and t.periode = '".$periode."' and t.status = 'LUNAS' and s.idtruck = u.idtruck and u.username = '".$username."'
                union all
                select '0' id, 'Pilih Sumber Sampah'";
        return $this->db->query($sql);
    }
    /*
    function get_data_tpst($username){
        return $this->db->query("SELECT w.idva id, w.namapemilik
        FROM `sumbersampah` s, wajibretribusi w
        where s.idpemilik = w.idva 
        union all
        select '0' id, 'Pilih Sumber Sampah'" );
    }*/

    function get_data_pemilik($idpemilik){
        return $this->db->query("SELECT *
                FROM wajibretribusi w
                WHERE idva = '".$idpemilik."'");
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
        $sql = "SHOW TABLE STATUS LIKE 'pemilik'";
        $query = $this->db->query($sql);
        return $query->result_array();
    }

}
?>
