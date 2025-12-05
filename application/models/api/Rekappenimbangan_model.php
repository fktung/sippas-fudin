<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekappenimbangan_model extends CI_Model {
    
    public function data_bulanan($bulan)
    {
        $idpemilik = $this->session->userdata('idpemilik');
        $levelid = $this->session->userdata('levelid');
        
        $query = $this->db
            ->select_sum('jumlah_penimbangan', 'total_penimbangan')
            ->select_sum('berat_penimbangan', 'total_berat')
            ->from('v_rekap_penimbangan_wajibretribusi')
            ->where('bulan', $bulan);
            
        if ($levelid == '7') {
            $query->where('v_rekap_penimbangan_wajibretribusi.idpemilik', $idpemilik);
        }
            
        return $query->get()->row();
    }

    public function data_tahunan($tahun)
    {
        $query = $this->db->select('SUM(jumlah_penimbangan) as jml, SUM(berat_penimbangan) as berat, RIGHT(bulan, 2) as bln', false)
            ->from('v_rekap_penimbangan_wajibretribusi')
            ->where('bulan like', '2023%')
            ->group_by('bln');
        
        $data = [];
        foreach ($query->get()->result() as $row) {
            $data[] = [
                'bulan' => $row->bln,
                'jumlah' => $row->jml,
                'berat' => $row->berat,
            ];
        }

        return $data;
    }
}
?>