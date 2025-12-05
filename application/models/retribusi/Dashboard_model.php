<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model{

    public function __construct()
    {
        parent::__construct();
    }

    function tampil_data(){
        return $this->db->query('SELECT *
                FROM userlogin 
				ORDER BY username DESC');
    }

    function get_data_user($username){
        $sql = "SELECT u.username, u.level_id levelid, u.email, 
                       p.namapemilik, p.jenispemilik, 
                       FORMAT(p.saldorupiah,0) saldorupiah, p.saldotonase, 
                       'TRUE' status, 'Login Successfull' message
                FROM userlogin u, wajibretribusi p
                WHERE u.idpemilik = p.idva AND 
                      u.username    = '".$username."' 
                ";
        return $this->db->query($sql);
    }

    function get_data_timbangan($username){
        $sql = "SELECT p.nolambung, p.rfid, p.idpemilik, p.idtruck, p.rupiah,
        p.netto, 
        DATE_FORMAT(p.tanggalmasuk,'%d/%m %H:%i') tanggalmasuk, 
        DATE_FORMAT(p.tanggalkeluar,'%d/%m %H:%i') tanggalkeluar, t.nopol, t.sopir
        FROM penimbangan p, wajibretribusi u, truck t, userlogin l
        WHERE p.idpemilik = u.id and t.idtruck = p.idtruck AND l.idpemilik = u.idva and l.username = '".$username."' 
                ";
        return $this->db->query($sql);
    }

    function get_data_tagihan($username){
        $sql = "SELECT t.idwajibretribusi, t.periode, t.nova, 
        FORMAT(t.jumlahtagihan,0) jumlahtagihan, if(t.status='BELUM','BELUM LUNAS','LUNAS') status, t.tanggalbayar, t.channelbank
        FROM tagihan t, wajibretribusi w, userlogin u
        where t.idwajibretribusi = w.idva and u.idpemilik = w.idva and u.username = '".$username."' 
                ";
        return $this->db->query($sql);
    }

    function get_data_slider(){
        $sql = "SELECT *
        FROM slider 
        where status='ACTIVE' ";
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
