<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model{

    public function __construct()
    {
        parent::__construct();
    }

    function tampil_data(){
        return $this->db->query('SELECT *
                FROM userlogin 
				ORDER BY username DESC');
    }

    function get_data_user($username,$password){
        $sql = "SELECT u.username, u.level_id levelid, u.email, 
                       p.namapemilik, p.jenispemilik, 
                       p.saldorupiah, p.saldotonase, u.hp,
                       'TRUE' status, 'Login Successfull' message
                FROM userlogin u
                left join wajibretribusi p on u.idpemilik = p.idva 
                WHERE u.level_id = '8' AND
                      u.username    = '".$username."' AND 
                      u.passwd = md5('".$password."') 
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