<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penimbangan_model extends CI_Model {
    
    public function list_entry()
    {
        
        $date = date('Ym');
        $start_date = '';
        $end_date = '';
        $idpemilik = $this->session->userdata('idpemilik');
        $levelid = $this->session->userdata('levelid');
        
        if (!empty($this->input->get('date'))) {
            $date = $this->input->get('date');
        }
        
        if (!empty($this->input->get('start_date'))) {
            $start_date = $this->input->get('start_date');
        }
        
        if (!empty($this->input->get('end_date'))) {
            $end_date = $this->input->get('end_date');
        }
        
        if (!empty($this->input->get('idpemilik'))) {
            if ($levelid != '7') { // untuk verifikator dan kasir
                $idpemilik = $this->input->get('idpemilik');
            }
        }
        
        if (!empty($this->input->get('idva'))) {
            if ($levelid != '7') { // untuk verifikator dan kasir
                $wr = $this->db->select('id')->from('wajibretribusi')->where('idva', $this->input->get('idva'))->get()->result();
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
            $searchQuery = " (tanggalmasuk like '%".$searchValue."%' or truck.nopol like '%".$searchValue."%' or truck.sopir like'%".$searchValue."%' ) ";
        }
        
        // ## Total number of records without filtering
        // $this->db->select('count(*) as allcount');
        // if ($levelid == '7') {
        //     $this->db->where('penimbangan.idpemilik', $idpemilik);
        // }
        // $this->db->where('date_format(tanggalmasuk,\'%Y\')', $year);
        // $this->db->where('date_format(tanggalmasuk,\'%m\')', $month);
        // $this->db->where('date_format(tanggalmasuk,\'%d\')', $day);
        // $records = $this->db->from('penimbangan')->join('truck', 'penimbangan.idtruck = truck.idtruck')->get()->result();
        // $totalRecords = $records[0]->allcount;
        
        ## Total number of record with filtering
        // $this->db->select('count(*) as allcount');
        // if ($searchQuery != '') {
        //     $this->db->where($searchQuery);
        // }
        
        // if ($levelid == '7') {
        //     $this->db->where('penimbangan.idpemilik', $idpemilik);
        // }
        // $this->db->where('date_format(tanggalmasuk,\'%Y\')', $year);
        // $this->db->where('date_format(tanggalmasuk,\'%m\')', $month);
        // $this->db->where('date_format(tanggalmasuk,\'%d\')', $day);
        // $records = $this->db->from('penimbangan')->join('truck', 'penimbangan.idtruck = truck.idtruck')->get()->result();
        // $totalRecordwithFilter = $records[0]->allcount;
        
        $query = $this->db
            ->select([
                'penimbangan.*', 
                'wajibretribusi.idva', 
                'wajibretribusi.namapemilik', 
                'wajibretribusi.alamat', 
                'wajibretribusi.jenispemilik',
                'truck.nolambung as truck_nolambung',
                'truck.nopol as truck_nopol',
                'truck.sopir as truck_sopir',
                'truck.jeniskendaraan as truck_jeniskendaraan',
            ])
            ->from('penimbangan')
            ->join('wajibretribusi', 'penimbangan.idpemilik = wajibretribusi.id')
            ->join('truck', 'penimbangan.idtruck = truck.idtruck')
            
            // ->order_by($columnName, $columnSortOrder)
            // ->limit($rowperpage, $start)
            ->order_by('id', 'desc');
            
        if (!empty($start_date) && !empty($end_date)) {
            $query->where('date_format(tanggalmasuk,\'%Y%m%d\') >=', date('Ymd', strtotime($start_date)))
                ->where('date_format(tanggalmasuk,\'%Y%m%d\') <=', date('Ymd', strtotime($end_date)));
        } else {
            // $query->where('date_format(tanggalmasuk,\'%Y-%m-%d\')', $date);
            $query->where('date_format(tanggalmasuk,\'%Y%m\')', $date);
        }
        
            
        if ($searchQuery != '') {
            $query->where($searchQuery);
        }
        
        if ($levelid == '7') {
            $query->where('penimbangan.idpemilik', $idpemilik);
        } else {
            if (!empty($idpemilik)) {
                $this->db->where('penimbangan.idpemilik', $idpemilik);    
            }
            
            $this->db->where('penimbangan.verifikator', null); 
        }
        
        $data = $query->get()->result();
        
        ## Response
         $response = array(
            "data" => $data
         );
        
        return $response;
    }
    
    public function list_verified_entry()
    {
        $date = '';
        $start_date = '';
        $end_date = '';
        $idpemilik = $this->session->userdata('idpemilik');
        $levelid = $this->session->userdata('levelid');
        
        if (!empty($this->input->get('date'))) {
            $date = $this->input->get('date');
        }
        
        if (!empty($this->input->get('start_date'))) {
            $start_date = $this->input->get('start_date');
        }
        
        if (!empty($this->input->get('end_date'))) {
            $end_date = $this->input->get('end_date');
        }
        
        // if (!empty($this->input->get('idpemilik'))) {
        //     if ($levelid != '7') { // untuk verifikator dan kasir
        //         $idpemilik = $this->input->get('idpemilik');
        //     }
        // }
        
        if (!empty($this->input->get('idva')) && $this->input->get('idva') != '') {
            if ($levelid != '7') { // untuk verifikator dan kasir
                $wr = $this->db->select('id')->from('wajibretribusi')->where('idva', $this->input->get('idva'))->get()->result();
                if (!empty($wr)) {
                    $idpemilik = $wr[0]->id;
                } else $idpemilik = 'idpemilik';
            }
        }
        
        $searchValue = "";
        if (!empty($this->input->get('search')['value'])) {
            $searchValue = $this->input->get('search')['value']; // Search value
        }
        
        ## Search 
        $searchQuery = "";
        if ($searchValue != '') {
            $searchQuery = " (tanggalmasuk like '%".$searchValue."%' or truck.nopol like '%".$searchValue."%' or truck.sopir like'%".$searchValue."%' ) ";
        }
        
        $query = $this->db
            ->select([
                'penimbangan.*', 
                'wajibretribusi.idva', 
                'wajibretribusi.namapemilik', 
                'wajibretribusi.alamat', 
                'wajibretribusi.jenispemilik', 
                'truck.nolambung as truck_nolambung',
                'truck.nopol as truck_nopol',
                'truck.sopir as truck_sopir',
                'truck.jeniskendaraan as truck_jeniskendaraan',
                'tarif.namatarif as namatarif_angkutan',
                'tarif.tarif as tarif_angkutan',
                'jenis_sampah.jenissampah as jenis_sampah',
                'jenis_sampah.tarif as tarif_jenis_sampah',
                'gettotaltarif(penimbangan.id) as total_tarif',
                'getkeringanan(penimbangan.id) as keringanan_tarif',
            ])
            ->from('penimbangan')
            ->join('truck', 'penimbangan.idtruck = truck.idtruck')
            ->join('wajibretribusi', 'penimbangan.idpemilik = wajibretribusi.id')
            ->join('tarif', 'wajibretribusi.id_jenis_zona = tarif.id_jenis_zona and truck.id_jenis_kendaraan = tarif.id_jenis_kendaraan', 'left')
            ->join('jenis_sampah', 'penimbangan.idjenissampah = jenis_sampah.id', 'left')
            ->join('jenis_kendaraan', 'truck.id_jenis_kendaraan = jenis_kendaraan.id', 'left')
            ->where('penimbangan.verifikator !=', '')
            ->order_by('id', 'desc');
            
        if (!empty($start_date) && !empty($end_date)) {
            $query->where('date_format(tanggalmasuk,\'%Y%m%d\') >=', date('Ymd', strtotime($start_date)))
                ->where('date_format(tanggalmasuk,\'%Y%m%d\') <=', date('Ymd', strtotime($end_date)));
        } else if (!empty($date)) {
            $query->where('date_format(tanggalmasuk,\'%Y-%m-%d\')', $date);
        }
            
        if ($searchQuery != '') {
            $query->where($searchQuery);
        }
        
        if ($levelid == '7') {
            $query->where('penimbangan.idpemilik', $idpemilik);
        } else {
            if (!empty($idpemilik)) {
                $query->where('penimbangan.idpemilik', $idpemilik);    
            }
            
            $query->where('penimbangan.terbayar', 0);
        }
        
        $data = $query->get()->result();
        
        ## Response
         $response = array(
            "data" => $data,
         );
        
        return $response;
    }
    
    public function list_paid_entry()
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
                $wr = $this->db->select('id')->from('wajibretribusi')->where('idva', $this->input->get('idva'))->get()->result();
                if (!empty($wr)) {
                    $idpemilik = $wr[0]->id;
                } else $idpemilik = 'idpemilik';
            }
        }
        
        $searchValue = $this->input->get('search')['value']; // Search value
        
        ## Search 
        $searchQuery = "";
        if ($searchValue != '') {
            $searchQuery = " (tanggalmasuk like '%".$searchValue."%' or truck.nopol like '%".$searchValue."%' or truck.sopir like'%".$searchValue."%' ) ";
        }
        
        $query = $this->db
            ->select([
                'penimbangan.*', 
                'wajibretribusi.idva',
                'wajibretribusi.namapemilik',
                'wajibretribusi.alamat',
                'truck.nolambung as truck_nolambung',
                'truck.nopol as truck_nopol',
                'truck.sopir as truck_sopir',
                'truck.jeniskendaraan as truck_jeniskendaraan',
                'tarif.namatarif as namatarif_angkutan',
                'tarif.tarif as tarif_angkutan',
                'jenis_sampah.jenissampah as jenis_sampah',
                'jenis_sampah.tarif as tarif_jenis_sampah',
                'gettotaltarif(penimbangan.id) as total_tarif',
                'getkeringanan(penimbangan.id) as keringanan_tarif',
            ])
            ->from('penimbangan')
            ->join('truck', 'penimbangan.idtruck = truck.idtruck')
            ->join('wajibretribusi', 'penimbangan.idpemilik = wajibretribusi.id')
            ->join('tarif', 'wajibretribusi.id_jenis_zona = tarif.id_jenis_zona and truck.id_jenis_kendaraan = tarif.id_jenis_kendaraan', 'left')
            ->join('jenis_sampah', 'penimbangan.idjenissampah = jenis_sampah.id', 'left')
            ->join('jenis_kendaraan', 'truck.id_jenis_kendaraan = jenis_kendaraan.id', 'left')
            ->where('date_format(tanggalmasuk,\'%Y-%m-%d\')', $date)
            ->where('penimbangan.verifikator !=', '')
            ->where('penimbangan.terbayar', 1)
            ->order_by('id', 'desc');
            
        if ($searchQuery != '') {
            $query->where($searchQuery);
        }
        
        if ($levelid == '7') {
            $query->where('penimbangan.idpemilik', $idpemilik);
        } else {
            if (!empty($idpemilik)) {
                $this->db->where('penimbangan.idpemilik', $idpemilik);    
            }
        }
        
        $data = $query->get()->result();
        
        ## Response
         $response = array(
            "data" => $data
         );
        
        return $response;
    }
    
    public function list_bayarnanti_entry()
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
                $wr = $this->db->select('id')->from('wajibretribusi')->where('idva', $this->input->get('idva'))->get()->result();
                if (!empty($wr)) {
                    $idpemilik = $wr[0]->id;
                } else $idpemilik = 'idpemilik';
            }
        }
        
        $searchValue = $this->input->get('search')['value']; // Search value
        
        ## Search 
        $searchQuery = "";
        if ($searchValue != '') {
            $searchQuery = " (tanggalmasuk like '%".$searchValue."%' or truck.nopol like '%".$searchValue."%' or truck.sopir like'%".$searchValue."%' ) ";
        }
        
        $query = $this->db
            ->select([
                'penimbangan.*', 
                'truck.nolambung as truck_nolambung',
                'truck.nopol as truck_nopol',
                'truck.sopir as truck_sopir',
                'truck.jeniskendaraan as truck_jeniskendaraan',
                'tarif.namatarif as namatarif_angkutan',
                'tarif.tarif as tarif_angkutan',
                'jenis_sampah.jenissampah as jenis_sampah',
                'jenis_sampah.tarif as tarif_jenis_sampah',
                'gettotaltarif(penimbangan.id) as total_tarif',
                'getkeringanan(penimbangan.id) as keringanan_tarif',
            ])
            ->from('penimbangan')
            ->join('truck', 'penimbangan.idtruck = truck.idtruck')
            ->join('wajibretribusi', 'penimbangan.idpemilik = wajibretribusi.id')
            ->join('tarif', 'wajibretribusi.id_jenis_zona = tarif.id_jenis_zona and truck.id_jenis_kendaraan = tarif.id_jenis_kendaraan', 'left')
            ->join('jenis_sampah', 'penimbangan.idjenissampah = jenis_sampah.id', 'left')
            ->join('jenis_kendaraan', 'truck.id_jenis_kendaraan = jenis_kendaraan.id', 'left')
            ->where('date_format(tanggalmasuk,\'%Y-%m-%d\')', $date)
            ->where('penimbangan.verifikator !=', '')
            ->where('penimbangan.terbayar', 2)
            ->order_by('id', 'desc');
            
        if ($searchQuery != '') {
            $query->where($searchQuery);
        }
        
        if ($levelid == '7') {
            $query->where('penimbangan.idpemilik', $idpemilik);
        } else {
            if (!empty($idpemilik)) {
                $this->db->where('penimbangan.idpemilik', $idpemilik);    
            }
        }
        
        $data = $query->get()->result();
        
        ## Response
         $response = array(
            "data" => $data
         );
        
        return $response;
    }
    
    public function get_entry($id)
    {
        $idpemilik = $this->session->userdata('idpemilik');
        $levelid = $this->session->userdata('levelid');
        
        $query = $this->db
            ->select([
                'penimbangan.*', 
                'penimbangan.tonasemasuk as bruto',
                'penimbangan.tonasekeluar as tara',
                'truck.nolambung as truck_nolambung',
                'truck.nopol as truck_nopol',
                'truck.sopir as truck_sopir',
                'jenis_kendaraan.jenis_kendaraan as truck_jeniskendaraan',
                'jenis_sampah.jenissampah as jenis_sampah_nama',
                'jenis_sampah.tarif as jenis_sampah_tarif',
                'wajibretribusi.idva as wajibretribusi_idva',
                'wajibretribusi.namapemilik as wajibretribusi_namapemilik',
                'wajibretribusi.jenispemilik as jenispemilik',
                'tarif.namatarif as nama_tarif',
                'tarif.tarif as tarif_angkutan',
                'jenis_sampah.tarif as tarif_jenis_sampah',
                'getkeringanan(penimbangan.id) as keringanan_tarif',
                '(gettotaltarif(penimbangan.id) - (gettotaltarif(penimbangan.id) * getkeringanan(penimbangan.id) / 100)) as total_tarif'
            ])
            ->from('penimbangan')
            ->join('truck', 'penimbangan.idtruck = truck.idtruck')
            ->join('wajibretribusi', 'penimbangan.idpemilik = wajibretribusi.id')
            ->join('tarif', 'wajibretribusi.id_jenis_zona = tarif.id_jenis_zona and truck.id_jenis_kendaraan = tarif.id_jenis_kendaraan', 'left')
            ->join('jenis_sampah', 'penimbangan.idjenissampah = jenis_sampah.id', 'left')
            ->join('jenis_kendaraan', 'truck.id_jenis_kendaraan = jenis_kendaraan.id', 'left')
            ->where('penimbangan.id', $id);
            
        
        if ($levelid == '7') {
            $query->where('penimbangan.idpemilik', $idpemilik);
        }
            
        return $query->get()->result();
    }
    
    public function verifikasi($id, $idjenissampah)
    {
        $verifikator = $this->session->userdata('username');
        
        $data = array(
            'verifikator' => $verifikator,
            'tanggalverifikator' => date('Y-m-d H:i:s'),
            'idjenissampah' => $idjenissampah
        );
        
        $this->db->where('id', $id);
        $update = $this->db->update('penimbangan', $data);
        
        return $update;
    }
    
    public function bayar_nanti($id)
    {
        $data = array(
            'terbayar' => 2
        );
        
        $this->db->where('id', $id);
        $update = $this->db->update('penimbangan', $data);
        
        return $update;   
    }
    
    public function update_paid($id)
    {
        $data = array(
            'terbayar' => 1
        );
        
        $this->db->where('id', $id);
        $update = $this->db->update('penimbangan', $data);
        
        return $update;
    }
    
    public function insert_foto_jenissampah($id, $filename)
    {
        $verifikator = $this->session->userdata('username');
        
        $data = array(
            'idpenimbangan' => $id,
            'namafile' => $filename,
        );
        
        $this->db->where('id', $id);
        $insert = $this->db->insert('foto_jenis_sampah', $data);
        
        return $insert;
    }
    
    public function get_tagihan($id)
    {
        $total = 0;
        
        $sql = 'SELECT gettotaltarif(?) as total_tarif, getkeringanan(?) as keringanan';
        $result = $this->db->query($sql, [$id, $id])->result();
        $total_tarif = $result[0]->total_tarif;
        $keringanan = $result[0]->keringanan;
        
        $total = $total_tarif - ($total_tarif * $keringanan / 100);
        
        return $total;
    }

}
?>