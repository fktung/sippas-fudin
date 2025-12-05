<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mtopup extends CI_Model
{

	public function filter()
	{
		$tglawal  = $this->input->post('tanggalawal');
		$tglakhir  = $this->input->post('tanggalakhir');
		
		$dt1 = date('Ymd', strtotime($tglawal));
		$dt2 = date('Ymd', strtotime($tglakhir));
		
		$this->db->select([
		    't.nominal',
		    't.berita',
		    't.status',
		    't.no_va',
		    't.expired_at',
		    't.created_at',
		    'w.namapemilik',
		]);
        $this->db->from('topup t');
        $this->db->join('wajibretribusi w', 't.idpemilik = w.id');
		$this->db->where('t.created_at >=', $tglawal." 00:00:01");
		$this->db->where('t.created_at <=', $tglakhir." 23:59:59");
        $this->db->order_by('created_at', 'desc');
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
		$this->db->select('topup.*');
		$this->db->from('topup');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = topup.idpemilik');
		$this->db->where('topup.created_at >=', $tglawal." 00:00:01");
		$this->db->where('topup.created_at <=', $tglakhir." 23:59:59");
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter_laporan($search)
	{
		$tglawal  = $this->input->post('tanggalawal');
		$tglakhir  = $this->input->post('tanggalakhir');
		
		$this->db->select('topup.*');
		$this->db->from('topup');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = topup.idpemilik');
		$this->db->group_start();
		$this->db->like('wajibretribusi.namapemilik', $search);
		$this->db->or_like('topup.nominal', $search);
		$this->db->or_like('topup.no_va', $search);
		$this->db->group_end();
		$this->db->where('topup.created_at >=', $tglawal." 00:00:01");
		$this->db->where('topup.created_at <=', $tglakhir." 23:59:59");
		return $this->db->get()->num_rows();
	}

}