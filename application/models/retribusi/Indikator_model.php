<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Indikator_model extends CI_Model{

    public function __construct()
    {
        parent::__construct();
    }
    function update_data($data,$table,$where){
        $this->db->where('idtimbangan',$where);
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
