<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checklog_model extends CI_Model{

    public function __construct()
    {
        parent::__construct();
    }

    function tampil_data($username){
        $sql = "SELECT id, DATE_FORMAT(tanggal,'%H:%m:%s') tanggal,
        koordinat, status, keterangan, username, berat
        FROM checklog
        WHERE username = '".$username."' and DATE_FORMAT(tanggal,'%D-%M-%Y') = DATE_FORMAT(CURDATE(),'%D-%M-%Y')
        ORDER BY tanggal DESC";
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
        $sql = "SHOW TABLE STATUS LIKE 'pemilik'";
        $query = $this->db->query($sql);
        return $query->result_array();
    }

}
?>
