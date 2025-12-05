<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mutasi_model extends CI_Model {

    public $idpemilik;
    public $berita;
    public $ref_id;
    public $amount_in;
    public $amount_out;
    public $created_at;
    
    public function list_entry()
    {
        $idpemilik = $this->session->userdata('idpemilik');
        
        $query = $this->db
            ->select('*')
            ->from('mutasi')
            ->where('idpemilik', $idpemilik)
            ->get();
            
        return $query->result();
    }
    
    public function insert_entry($tipe, $berita, $amount, $ref_id, $idpemilik)
    {
        if ($tipe == 'IN') {
            $this->amount_in  = $amount;
            $this->amount_out  = 0;
        }
        
        if ($tipe == 'OUT') {
            $this->amount_in  = 0;
            $this->amount_out  = $amount;
        }
        
        $created_by = $idpemilik;
        if (!empty($this->session->userdata('username'))) {
            $created_by = $this->session->userdata('username');
        }
        
        $this->idpemilik = $idpemilik;
        $this->berita  = $berita;
        $this->ref_id  = $ref_id;
        $this->created_by = $created_by;
        $this->created_at  = date('Y-m-d H:i:s');

        return $this->db->insert('mutasi', $this);
    }
    
    public function get_saldo()
    {
        $idpemilik = $this->session->userdata('idpemilik');
        $sql = "SELECT SUM(amount_in) - SUM(amount_out) as saldo from mutasi where idpemilik=?";
        
        $results = $this->db->query($sql, [$idpemilik])->result();
        
        return (double) $results[0]->saldo;
    }
    
    public function get_saldo_by_idpemilik($idpemilik)
    {
        $sql = "SELECT SUM(amount_in) - SUM(amount_out) as saldo from mutasi where idpemilik=?";
        
        $results = $this->db->query($sql, [$idpemilik])->result();
        
        return (double) $results[0]->saldo;
    }
}
?>