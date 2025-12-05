<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification_model extends CI_Model{

    public function __construct()
    {
        parent::__construct();
    }

    function tampil_data(){
        return $this->db->query('SELECT *
                FROM notification ');
    }

    function get_data_notification(){
        $sql = "SELECT n.*, p.productname, m.firstname, m.token
                FROM notification n, product p, member m
                WHERE n.idproduct=p.id AND n.idmember=m.id AND n.sent = 0 
                ";
        return $this->db->query($sql)->result();
    }

    function input_data($data,$table){
        //$this->output->enable_profiler(TRUE);
        return $this->db->insert($table,$data);
    }
    function update_data($data,$table,$where){
        $this->db->where('id',$where);
        $this->db->update($table,$data);
        return true;
    }
	function inactive_data($data,$table,$where){
        $this->db->where('id',$where);
        $this->db->update($table,$data);
        return true;
    }
}
?>
