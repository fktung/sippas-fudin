<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Slider_model extends CI_Model{

    public function __construct()
    {
        parent::__construct();
    }

    function tampil_data(){
        return $this->db->query("SELECT *
                FROM slider 
                WHERE status = 'ACTIVE'
				ORDER BY nourut DESC");
    }

    function input_data($data,$table){
        //$this->output->enable_profiler(TRUE);
        return $this->db->insert($table,$data);
    }
    function update_data($data,$table,$where){
        $this->db->where('idslider',$where);
        $this->db->update($table,$data);
        return true;
    }
	function inactive_data($data,$table,$where){
        $this->db->where('idslider',$where);
        $this->db->update($table,$data);
        return true;
    }
}
?>
