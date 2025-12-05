<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Simulator_model extends CI_Model{

    public function __construct()
    {
        parent::__construct();
    }

    function seqno_data(){
        return $this->db->query("SELECT seqno
                FROM simulatorseq ");
    }

    function tampil_data($seqno){
        return $this->db->query("SELECT seqno, berat, indikator
                FROM simulatordata
                WHERE seqno = '".$seqno."' ");
    }

    function input_data($data,$table){
        //$this->output->enable_profiler(TRUE);
        return $this->db->insert($table,$data);
    }
    function update_data_indicator($data,$table,$where){
        $this->db->where('idtimbangan',$where);
        $this->db->update($table,$data);
        return true;
    }
    function update_data_seqno($data,$table,$where){
        //$this->db->where('seqno',$where);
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
