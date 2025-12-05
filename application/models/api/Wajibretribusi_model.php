<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wajibretribusi_model extends CI_Model {
    
    public function get_data()
    {
        $idpemilik = $this->session->userdata('idpemilik');
        
        $query = $this->db
            ->select([
                'wajibretribusi.*',
                'jenis_zona.jenis_zona as namatarif_angkutan',
                '\'-\' as tarif_angkutan',
                'jenis_zona.jenis_zona'
            ])
            ->from('wajibretribusi')
            ->join('jenis_zona', 'wajibretribusi.id_jenis_zona = jenis_zona.id', 'left')
            ->where('wajibretribusi.id', $idpemilik)
            ->get();
            
        return $query->result();
    }
    
    public function get_data_by_idva($idva)
    {
        $query = $this->db
            ->select('*')
            ->from('wajibretribusi')
            ->where('idva', $idva)
            ->get();
            
        return $query->result();
    }
    
    public function get_data_by_id($id)
    {
        $query = $this->db
            ->select('*')
            ->from('wajibretribusi')
            ->where('id', $id)
            ->get();
            
        return $query->result();
    }
    
    public function update_saldo($saldo)
    {
        $idpemilik = $this->session->userdata('idpemilik');
        
        $data = [
            'saldorupiah' => $saldo
        ];
        
        $this->db->where('id', $idpemilik);
        
        return $this->db->update('wajibretribusi', $data);
    }
    
    public function update_saldo_by_idpemilik($saldo, $idpemilik)
    {
        $data = [
            'saldorupiah' => $saldo
        ];
        
        $this->db->where('id', $idpemilik);
        
        return $this->db->update('wajibretribusi', $data);
    }

}
?>