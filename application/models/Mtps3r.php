<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mtps3r extends CI_Model
{
	public function getTahun()
	{
		$this->db->select('*');
		$this->db->from('tb_tahun');
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}

	public function getBulan()
	{
		$this->db->select('*');
		$this->db->from('tb_bulan');
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}

	public function filter_laporan($search, $limit, $start)
	{
		$bulan  = $this->input->post('bulan');
		$tahun  = $this->input->post('tahun');
		$this->db->select('tps3r.*,wajibretribusi.namapemilik,wajibretribusi.kecamatan');
		$this->db->from('tps3r');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = tps3r.idva');
		//$this->db->or_like('wajibretribusi.idva', $search);
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);
		if ($limit != 1) {
			$this->db->limit($limit, $start);
		}
		$this->db->order_by('username', 'ASC');
		return $this->db->get();
	}

	public function count_all_laporan()
	{
		$bulan  = $this->input->post('bulan');
		$tahun  = $this->input->post('tahun');
		$this->db->select('tps3r.*,wajibretribusi.*');
		$this->db->from('tps3r');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = tps3r.idva');
		$this->db->where('tps3r.bulan', $bulan);
		$this->db->where('tps3r.tahun', $tahun);
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter_laporan($search)
	{
		$bulan  = $this->input->post('bulan');
		$tahun  = $this->input->post('tahun');
		$this->db->select('tps3r.*,wajibretribusi.namapemilik,wajibretribusi.kecamatan');
		$this->db->from('tps3r');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = tps3r.idva');
		//$this->db->or_like('wajibretribusi.idva', $search);
		$this->db->where('tps3r.bulan', $bulan);
		$this->db->where('tps3r.tahun', $tahun);
		return $this->db->get()->num_rows();
	}

	public function laporan($periode, $status)
	{
		$this->db->select('tps3r.*,wajibretribusi.namapemilik,wajibretribusi.kecamatan');
		$this->db->from('tps3r');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = tps3r.idva');
		//$this->db->or_like('wajibretribusi.idva', $search);
		$this->db->where('tps3r.bulan', $bulan);
		$this->db->where('tps3r.tahun', $tahun);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}
}
