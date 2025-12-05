<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tagihanlain_model extends CI_Model {

    public $id;
    public $idwajibretribusi;
    public $keterangan;
    public $no_va;
    public $nominal;
    public $expired_at;
    public $id_ref_jatim;
    public $status;
    public $created_at;
    public $created_by;
    public $approved_at;
    public $approved_by;
    public $cancel_at;
    public $cancel_by;
    public $completed_at;
    public $completed_by;
    public $lunas_at;
    public $id_ref_lunas;
    
    public function list_entry()
    {
        $idpemilik = $this->session->userdata('idpemilik');
        $levelid = $this->session->userdata('levelid');
        
        $query = $this->db
            ->select('tagihan_lain.*, wajibretribusi.namapemilik')
            ->from('tagihan_lain')
            ->join('wajibretribusi', 'tagihan_lain.idwajibretribusi = wajibretribusi.id');
        
        if ($levelid == '7') {
            $query->where('tagihan_lain.idwajibretribusi', $idpemilik);
        }
            
        return $query->get()->result();
    }
    
    public function get_entry($id)
    {
        $idpemilik = $this->session->userdata('idpemilik');
        $levelid = $this->session->userdata('levelid');
        
        $query = $this->db
            ->select('tagihan_lain.*, wajibretribusi.namapemilik')
            ->from('tagihan_lain')
            ->join('wajibretribusi', 'tagihan_lain.idwajibretribusi = wajibretribusi.id')
            ->where('tagihan_lain.id', $id);
        
        if ($levelid == '7') {
            $query->where('tagihan_lain.idwajibretribusi', $idpemilik);
        }
            
        return $query->get()->row();
    }
    
    public function get_data_by_va($va)
    {
        $query = $this->db
            ->select('tagihan_lain.*')
            ->from('tagihan_lain')
            ->where('tagihan_lain.status', 'approved')
            ->where('tagihan_lain.no_va', $va);
            
        return $query->get()->row();
    }
    
    public function insert_entry($idwajibretribusi, $keterangan, $nominal)
    {
        $created_by = $this->session->userdata('username');
        
        $this->idwajibretribusi = $idwajibretribusi;
        $this->keterangan  = $keterangan;
        $this->nominal  = $nominal;
        $this->status = 'pending';
        $this->created_by = $created_by;
        $this->created_at  = date('Y-m-d H:i:s');

        return $this->db->insert('tagihan_lain', $this);
    }
    
    public function get_max_va()
    {
        $this->db->select('MAX(RIGHT(no_va, 3)) as id');
        $this->db->where('LEFT(no_va, 13) = ', '1701700'. date('ymd'));
        $query = $this->db->get('tagihan_lain');
        $row = $query->row();
        $maxId = $row->id;
        
        return $maxId;
    }
    
    public function set_va($id, $idva, $expireddate)
    {
        $approved_by = $this->session->userdata('username');
        
        $data = [
            'no_va' => $idva,
            'expired_at' => $expireddate,
            'approved_by' => $approved_by,
            'approved_at' => date('Y-m-d H:i:s'),
            'status' => 'approved'
        ];
        
        $this->db->where('id', $id);
        
        return $this->db->update('tagihan_lain', $data);
    }
    
    public function cancel_va($id, $idva, $expireddate)
    {
        $cancel_by = $this->session->userdata('username');
        
        $data = [
            'no_va' => $idva,
            'expired_at' => $expireddate,
            'cancel_by' => $cancel_by,
            'cancel_at' => date('Y-m-d H:i:s'),
            'status' => 'cancel',
        ];
        
        $this->db->where('id', $id);
        
        return $this->db->update('tagihan_lain', $data);
    }

    public function complete_va($id, $refference)
    {
        $completed_by = $this->session->userdata('username');
        
        $data = [
            'id_ref_jatim' => $refference,
            'completed_by' => $completed_by,
            'completed_at' => date('Y-m-d H:i:s'),
            'status' => 'completed',
        ];
        
        $this->db->where('id', $id);
        
        return $this->db->update('tagihan_lain', $data);
    }
    
    public function lunas_va($va, $reference)
    {
        $data = [
            'id_ref_lunas' => $reference,
            'lunas_at' => date('Y-m-d H:i:s'),
            'status' => 'lunas',
        ];
        
        $this->db->where('no_va', $va);
        
        return $this->db->update('tagihan_lain', $data);
    }
    
}
?>