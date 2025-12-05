<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayarandetail_model extends CI_Model {
    
    public $idpembayaran;
    public $idpenimbangan;
    public $idtruk;
    public $sopir;
    public $bruto;
    public $tara;
    public $neto;
    public $tarif_angkutan;
    public $tarif_sampah;
    public $tarif_keringanan;
    public $total;
    

    public function list_entry($idpembayaran)
    {
        $query = $this->db
            ->select([
                'pembayaran_detail.*', 
                'penimbangan.tanggalmasuk',
                'penimbangan.tanggalkeluar',
                'penimbangan.operator',
                'wajibretribusi.idva', 
                'wajibretribusi.namapemilik', 
                'wajibretribusi.alamat', 
                'wajibretribusi.jenispemilik', 
                'truck.nopol as truck_nopol',
                'truck.jeniskendaraan as truck_jeniskendaraan',
                'tarif.namatarif as namatarif_angkutan',
                'jenis_sampah.jenissampah as jenis_sampah',
		'log_masuk.koordinat AS checkin_log'
            ])
            ->from('pembayaran_detail')
            ->join('pembayaran', 'pembayaran_detail.idpembayaran = pembayaran.id')
            ->join('penimbangan', 'pembayaran_detail.idpenimbangan = penimbangan.id')
            ->join('wajibretribusi', 'pembayaran.idpemilik = wajibretribusi.id')
            ->join('truck', 'pembayaran_detail.idtruk = truck.idtruck')
            ->join('tarif', 'wajibretribusi.id_jenis_zona = tarif.id_jenis_zona and truck.id_jenis_kendaraan = tarif.id_jenis_kendaraan', 'left')
            ->join('jenis_sampah', 'penimbangan.idjenissampah = jenis_sampah.id', 'left')
            ->join('jenis_kendaraan', 'truck.id_jenis_kendaraan = jenis_kendaraan.id', 'left')
	    ->join("
		(
		  SELECT 
		    idpemilik,
		    DATE(tanggal) as tgl,
		    SUBSTRING_INDEX(GROUP_CONCAT(koordinat ORDER BY tanggal DESC SEPARATOR '||'), '||', 1) AS koordinat
		  FROM checklog
		  WHERE status='Masuk' 
		  GROUP BY idpemilik, DATE(tanggal)
		) as log_masuk
	     ", "log_masuk.idpemilik = wajibretribusi.idva AND log_masuk.tgl=DATE(penimbangan.tanggalmasuk)", 'left', false)
            ->where('pembayaran_detail.idpembayaran', $idpembayaran)
            ->order_by('penimbangan.id', 'DESC');
        
        $data = $query->get()->result();
        
        return $data;
    }
    
    public function insert_entry($idpembayaran, $idpenimbangan, $idtruk, $sopir, $bruto, $tara, $neto, $tarif_angkutan, $tarif_sampah, $tarif_keringanan, $total)
    {
        $this->idpembayaran = $idpembayaran;
        $this->idpenimbangan  = $idpenimbangan;
        $this->idtruk  = $idtruk;
        $this->sopir  = $sopir;
        $this->bruto  = $bruto;
        $this->tara  = $tara;
        $this->neto  = $neto;
        $this->tarif_angkutan  = (double) $tarif_angkutan;
        $this->tarif_sampah  = (double) $tarif_sampah;
        $this->tarif_keringanan  = (double) $tarif_keringanan;
        $this->total  = $total;

        if (!$this->db->insert('pembayaran_detail', $this)) {
            return false;
        }
        
        return true;
    }
    
    public function get_pembayaran_by_id_penimbangan($idpenimbangan)
    {
        $query = $this->db
            ->select([
                'pembayaran.*',
            ])
            ->from('pembayaran')
            ->join('pembayaran_detail', 'pembayaran_detail.idpembayaran = pembayaran.id')
            ->where('pembayaran_detail.idpenimbangan', $idpenimbangan)
            ->where('pembayaran.status', 'lunas');
            
        $data = $query->get()->result();
        
        return $data;
    }

}
?>
