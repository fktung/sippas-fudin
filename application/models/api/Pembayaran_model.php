<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_model extends CI_Model {
    
    public $idpemilik;
    public $berita;
    public $total;
    public $status;
    public $id_ref_jatim;
    public $kasir;
    public $created_at;
    
    public function list_entry()
    {
        $date = date('Y-m-d');
        $idpemilik = $this->session->userdata('idpemilik');
        $levelid = $this->session->userdata('levelid');
        
        if (!empty($this->input->get('date'))) {
            $date = $this->input->get('date');
        }
        
        if (!empty($this->input->get('idpemilik'))) {
            if ($levelid != '7') { // untuk verifikator dan kasir
                $idpemilik = $this->input->get('idpemilik');
            }
        }
        
        if (!empty($this->input->get('idva'))) {
            if ($levelid != '7') { // untuk verifikator dan kasir
                $wr = $this->select('id')->from('wajibretribusi')->where('idva', $idva)->get()->result();
                if (!empty($wr)) {
                    $idpemilik = $wr[0]->id;
                } else $idpemilik = 'idpemilik';
            }
        }
        
        ## Read value
        // $draw = $this->input->get('draw');
        // $start = $this->input->get('start');
        // $rowperpage = $this->input->get('length'); // Rows display per page
        // $columnIndex = $this->input->get('order')[0]['column']; // Column index
        // $columnName = $this->input->get('columns')[$columnIndex]['data']; // Column name
        // $columnSortOrder = $this->input->get('order')[0]['dir']; // asc or desc
        $searchValue = $this->input->get('search')['value']; // Search value
        
        ## Search 
        $searchQuery = "";
        if ($searchValue != '') {
            $searchQuery = " (berita like '%".$searchValue."%' or total like '%".$searchValue."%' or status like'%".$searchValue."%' ) ";
        }
        
        ## Total number of records without filtering
        // $this->db->select('count(*) as allcount');
        // if ($levelid == '7') {
        //     $this->db->where('pembayaran.idpemilik', $idpemilik);
        // }
        
        // $this->db->where('date_format(created_at,\'%Y%m\')', $year . $month);
        // $records = $this->db->from('pembayaran')->get()->result();
        // $totalRecords = $records[0]->allcount;
        
        // ## Total number of record with filtering
        // $this->db->select('count(*) as allcount');
        // if ($searchQuery != '') {
        //     $this->db->where($searchQuery);
        // }
        
        // if ($levelid == '7') {
        //     $this->db->where('pembayaran.idpemilik', $idpemilik);
        // }
        
        // $this->db->where('date_format(created_at,\'%Y%m\')', $year . $month);
        // $records = $this->db->from('pembayaran')->get()->result();
        // $totalRecordwithFilter = $records[0]->allcount;
        
        $query = $this->db
            ->select([
                'pembayaran.*', 
                'wajibretribusi.idva', 
                'wajibretribusi.namapemilik', 
                'wajibretribusi.alamat', 
                'wajibretribusi.jenispemilik', 
            ])
            ->from('pembayaran')
            ->join('wajibretribusi', 'pembayaran.idpemilik = wajibretribusi.id')
            ->where('date_format(created_at,\'%Y-%m-%d\')', $date)
            ->where('pembayaran.status', 'lunas')
            // ->order_by($columnName, $columnSortOrder)
            // ->limit($rowperpage, $start)
            ->order_by('id', 'desc');
            
        if ($searchQuery != '') {
            $query->where($searchQuery);
        }
        
        if ($levelid == '7') {
            $query->where('pembayaran.idpemilik', $idpemilik);
        } else {
            if (!empty($idpemilik)) {
                $this->db->where('pembayaran.idpemilik', $idpemilik);    
            }
        }
        
        $data = $query->get()->result();
        
        
        ## Search 
        $searchQuery = "";
        if ($searchValue != '') {
            $searchQuery = " (keterangan like '%".$searchValue."%' or grand_total like '%".$searchValue."%' or status like'%".$searchValue."%' ) ";
        }
        
        $query = $this->db
            ->select([
                'penjualan_hasil_pilahan.id', 
	            'penjualan_hasil_pilahan.idpembeli as idpemilik', 
	            'penjualan_hasil_pilahan.keterangan as berita', 
	            'penjualan_hasil_pilahan.grand_total as total', 
	            'penjualan_hasil_pilahan.status',   
	            'penjualan_hasil_pilahan.id_ref_jatim', 
	            'penjualan_hasil_pilahan.paid_by as kasir', 
	            'penjualan_hasil_pilahan.paid_at as created_at', 
                'wajibretribusi.idva', 
                'wajibretribusi.namapemilik', 
                'wajibretribusi.alamat', 
                'wajibretribusi.jenispemilik', 
            ])
            ->from('penjualan_hasil_pilahan')
            ->join('wajibretribusi', 'penjualan_hasil_pilahan.idpembeli = wajibretribusi.id')
            ->where('date_format(penjualan_hasil_pilahan.paid_at,\'%Y-%m-%d\')', $date)
            ->where('penjualan_hasil_pilahan.status', 'paid')
            // ->order_by($columnName, $columnSortOrder)
            // ->limit($rowperpage, $start)
            ->order_by('id', 'desc');
            
        if ($searchQuery != '') {
            $query->where($searchQuery);
        }
        
        if ($levelid == '7') {
            $query->where('penjualan_hasil_pilahan.idpembeli', $idpemilik);
        } else {
            if (!empty($idpemilik)) {
                $this->db->where('penjualan_hasil_pilahan.idpembeli', $idpemilik);    
            }
        }
        
        $data_penjualan = $query->get()->result();
        foreach ($data_penjualan as &$row) {
            $row->status = ($row->status == 'paid') ? 'lunas' : '';
        }
        
        ## Response
         $response = array(
            "data" => array_merge($data, $data_penjualan)
         );
        
        return $response;
    }
    
    public function get_entry($id)
    {
        $idpemilik = $this->session->userdata('idpemilik');
        $levelid = $this->session->userdata('levelid');
        
        $query = $this->db
            ->select([
                'pembayaran.id',
                'pembayaran.berita',
                'pembayaran.total',
                'pembayaran.status',
                'pembayaran.id_ref_jatim',
                'pembayaran.created_at',
                'userlogin.nama as kasir'
            ])
            ->from('pembayaran')
            ->join('userlogin', 'pembayaran.kasir = userlogin.username')
            ->where('pembayaran.id', $id);
            
        
        if ($levelid == '7') {
            $query->where('pembayaran.idpemilik', $idpemilik);
        }
            
        return $query->get()->result();
    }
    
    public function insert_entry($idpemilik, $total, $berita)
    {
        $this->idpemilik = $idpemilik;
        $this->total  = $total;
        $this->berita  = $berita;
        $this->status  = 'belum_lunas';
        $this->kasir  = $this->session->userdata('username');
        $this->created_at  = date('Y-m-d H:i:s');

        if (!$this->db->insert('pembayaran', $this)) {
            return false;
        }
        
        return $this->db->insert_id();
    }
    
    public function update_entry($id, $idpemilik, $ref)
    {
        $this->id_ref_jatim = $ref;
        $this->status  = 'lunas';
        $this->kasir  = $this->session->userdata('username');

        $this->db->where('id', $id);
        if (!$this->db->update('pembayaran', $this)) {
            return false;
        }
        
        return true;
    }

}
?>