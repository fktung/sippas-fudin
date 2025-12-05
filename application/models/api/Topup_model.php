<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Topup_model extends CI_Model {

    public $idpemilik;
    public $nominal;
    public $berita;
    public $status;
    public $id_ref_jatim;
    public $created_at;
    
    public function list_entry()
    {
        $idpemilik = $this->session->userdata('idpemilik');
        $levelid = $this->session->userdata('levelid');
        
        $query = $this->db
            ->select([
                'topup.*',
                'wajibretribusi.idva',
                'wajibretribusi.namapemilik',
                'wajibretribusi.alamat',
            ])
            ->from('topup')
            ->join('wajibretribusi', 'topup.idpemilik = wajibretribusi.id')
            ->where('topup.no_va !=', '')
            ->order_by('id', 'DESC');
        
        if ($levelid == '7') {
            $query->where('idpemilik', $idpemilik);
        }
            
        return $query->get()->result();
    }
    
    public function list_entry_active_this_month()
    {
        $this_month = date('Ym');
        $idpemilik = $this->session->userdata('idpemilik');
        $levelid = $this->session->userdata('levelid');
        
        $query = $this->db
            ->select([
                'topup.*',
                'wajibretribusi.idva',
                'wajibretribusi.namapemilik',
                'wajibretribusi.alamat',
            ])
            ->from('topup')
            ->join('wajibretribusi', 'topup.idpemilik = wajibretribusi.id')
            ->where("date_format(created_at, '%Y%m') =", $this_month)
            ->where('topup.no_va !=', '')
            ->order_by('id', 'DESC');
        
        if ($levelid == '7') {
            $query->where('idpemilik', $idpemilik);
        }
            
        return $query->get()->result();
    }
    
    public function get_active_entry()
    {
        $idpemilik = $this->session->userdata('idpemilik');
        
        $query = $this->db
            ->select('*')
            ->from('topup')
            ->where('idpemilik', $idpemilik)
            ->where('status', 'belum_lunas')
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get();
            
        return $query->result();
    }
    
    public function get_active_entry_by_idpemilik($idpemilik)
    {  
        $query = $this->db
            ->select('*')
            ->from('topup')
            ->where('idpemilik', $idpemilik)
            ->where('status', 'belum_lunas')
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get();
            
        return $query->result();
    }
    
    public function get_active_entry_by_idpemilik_and_nominal($idpemilik, $nominal)
    {  
        $query = $this->db
            ->select('*')
            ->from('topup')
            ->where('idpemilik', $idpemilik)
            ->where('nominal', $nominal)
            ->where('status', 'belum_lunas')
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get();
            
        return $query->result();
    }
    
    public function get_entry_by_idpemilik_and_reference($idpemilik, $reference, $nominal)
    {  
        $query = $this->db
            ->select('*')
            ->from('topup')
            ->where('idpemilik', $idpemilik)
            ->where('id_ref_jatim', $reference)
            ->where('nominal', $nominal)
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get();
            
        return $query->result();
    }
    
    public function insert_entry()
    {
        $this->idpemilik = $this->session->userdata('idpemilik');
        $this->nominal  = $this->input->post('nominal');
        $this->berita  = $this->input->post('berita');
        $this->status  = 'belum_lunas';
        $this->created_at  = date('Y-m-d H:i:s');

        if (!$this->db->insert('topup', $this)) {
            return false;
        }
        
        return $this->db->insert_id();
    }
    
    public function update_entry($id, $idva, $expireddate)
    {
        $data = [
            'no_va' => $idva,
            'expired_at' => $expireddate
        ];
        
        $this->db->where('id', $id);
        return $this->db->update('topup', $data);
    }
    
    public function update_entry_lunas($id, $id_ref_jatim)
    {
        $data = [
            'id_ref_jatim' => $id_ref_jatim,
            'status' => 'lunas'
        ];
        
        $this->db->where('id', $id);
        return $this->db->update('topup', $data);
    }
    
    public function update_entry_nonaktif($id)
    {
        $data = [
            'status' => 'nonaktif',
        ];
        
        $this->db->where('id', $id);
        return $this->db->update('topup', $data);
    }

}
?>