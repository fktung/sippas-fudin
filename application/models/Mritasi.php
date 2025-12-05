<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mritasi extends CI_Model
{

	public function filter()
	{
		$tglawal  = $this->input->post('tanggalawal');
		$tglakhir  = $this->input->post('tanggalakhir');
		
		$dt1 = date('Ymd', strtotime($tglawal));
		$dt2 = date('Ymd', strtotime($tglakhir));
		
		$this->db->select('t.sopir, t.nolambung, t.nopol, w.namapemilik as titik_angkut, w.maxritasi, 
            (SELECT COUNT(p.id) 
             FROM penimbangan p 
             WHERE p.idtruck = t.idtruck 
             AND DATE_FORMAT(tanggalmasuk, "%Y%m%d") >= "'. $dt1 .'" 
             AND DATE_FORMAT(tanggalmasuk, "%Y%m%d") <= "'. $dt2 .'") as pemakaian_ritasi', false);
        
        $this->db->from('truck t');
        $this->db->join('wajibretribusi w', 't.idpemilik = w.id');
        $this->db->where('t.aktif', 1);
        $this->db->order_by('sopir');
        $data = [];
		foreach ($this->db->get()->result() as $row) {
		    $data[] = $row;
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