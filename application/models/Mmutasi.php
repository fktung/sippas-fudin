<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mmutasi extends CI_Model
{

	public function filter()
	{
		$tglawal  = $this->input->post('tanggalawal');
// 		$tglawal  = '2023-11-01';
		$tglakhir  = $this->input->post('tanggalakhir');
// 		$tglakhir  = '2023-11-01';
		
		$query = $this->db->select_sum('amount_in')
	        ->from('mutasi')
	        ->where('created_at <', $tglawal." 00:00:01");
	    $amount_in = $query->get()->row()->amount_in;
	    
	    $query = $this->db->select_sum('amount_out')
	        ->from('mutasi')
	        ->where('created_at <', $tglawal." 00:00:01");
	    $amount_out = $query->get()->row()->amount_out;
		
		$query = $this->db->select('idpemilik')
		    ->distinct()
	        ->from('mutasi')
	        ->where('created_at >=', $tglawal." 00:00:01")
	        ->where('created_at <=', $tglakhir." 23:59:59");
		    
		$saldo = $amount_in - $amount_out;
		$data[] = [
	        'id' => '',
	        'idva' => 'SALDO LALU',
	        'nama' => '',
	        'tanggal' => $tglawal,
	        'masuk' => 0,
	        'keluar' => 0,
	        'saldo' => $saldo,
	        'referensi' => '',
	    ];
		foreach ($query->get()->result() as $row) {
		    $subquery = $this->db->select('m.*, w.idva, w.namapemilik, t.id_ref_jatim as topup_ref, IFNULL(p.id_ref_jatim, ph.id_ref_jatim) as pembayaran_ref')
	            ->from('mutasi as m')
	            ->join('wajibretribusi as w', 'm.idpemilik = w.id', 'left')
	            ->join('topup as t', 'm.ref_id = t.id', 'left')
	            ->join('pembayaran as p', 'm.ref_id = p.id', 'left')
	            ->join('penjualan_hasil_pilahan as ph', 'm.ref_id = ph.id', 'left')
	            ->where('m.created_at >=', $tglawal." 00:00:01")
	            ->where('m.created_at <=', $tglakhir." 23:59:59")
	            ->where('m.idpemilik', $row->idpemilik);
		    foreach ($subquery->get()->result() as $subrow) {
		        $saldo += ($subrow->amount_in - $subrow->amount_out);
		        
		        $referensi = '';
		        if ($subrow->amount_in <= 0) {
		            $referensi = $subrow->pembayaran_ref;
		        } else {
		            $referensi = $subrow->topup_ref;
		        }
		        
    		    $data[] = [
    		        'id' => $row->idpemilik,
    		        'idva' => $subrow->idva,
    		        'nama' => $subrow->namapemilik,
    		        'tanggal' => $subrow->created_at,
    		        'masuk' => $subrow->amount_in,
    		        'keluar' => $subrow->amount_out,
    		        'saldo' => $saldo,
    		        'referensi' => $referensi,
    		    ];
		    }
		}
		
		return $data;
	}

	public function count_all_laporan()
	{
		$tglawal  = $this->input->post('tanggalawal');
		$tglakhir  = $this->input->post('tanggalakhir');
		$this->db->select('*');
		$this->db->from('penimbangan');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck', 'truck.idtruck = penimbangan.idtruck');
		$this->db->where('penimbangan.tanggalmasuk >=', $tglawal." 00:00:01");
		$this->db->where('penimbangan.tanggalmasuk <=', $tglakhir." 23:59:59");
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter_laporan($search)
	{
		$tglawal  = $this->input->post('tanggalawal');
		$tglakhir  = $this->input->post('tanggalakhir');
		$this->db->select('penimbangan.*,penimbangan.id idstruk');
		$this->db->from('penimbangan');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck', 'truck.idtruck = penimbangan.idtruck');
		$this->db->group_start();
		$this->db->like('wajibretribusi.namapemilik', $search);
		$this->db->or_like('truck.sopir', $search);
		$this->db->or_like('truck.nopol', $search);
		$this->db->group_end();
		$this->db->where('penimbangan.tanggalmasuk >=', $tglawal." 00:00:01");
		$this->db->where('penimbangan.tanggalmasuk <=', $tglakhir." 23:59:59");
		return $this->db->get()->num_rows();
	}

}