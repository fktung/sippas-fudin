<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekappembayaran_model extends CI_Model {
    
    public function data_bulanan($bulan)
    {
        $idpemilik = $this->session->userdata('idpemilik');
        $levelid = $this->session->userdata('levelid');
        
        $query = $this->db
            ->select_sum('jumlah_pembayaran', 'jumlah_pembayaran')
            ->select_sum('total_pembayaran', 'total_pembayaran')
            ->from('v_rekap_pembayaran_wajibretribusi')
            ->where('bulan', $bulan);
            
        if ($levelid == '7') {
            $query->where('v_rekap_pembayaran_wajibretribusi.idpemilik', $idpemilik);
        }
            
        return $query->get()->row();
    }

    public function data_tahunan($tahun)
    {
        $query = $this->db->select('SUM(jumlah_pembayaran) as jml, SUM(total_pembayaran) as total, RIGHT(bulan, 2) as bln', false)
            ->from('v_rekap_pembayaran_wajibretribusi')
            ->where('bulan like', '2023%')
            ->group_by('bln');
        
        $data = [];
        foreach ($query->get()->result() as $row) {
            $data[$row->bln] = [
                'bulan' => $row->bln,
                'jumlah' => $row->jml,
                'total' => $row->total,
            ];
        }

        return $data;
    }
}
?>