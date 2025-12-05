<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mchecklog extends CI_Model
{
	public function filter_laporan($search, $limit, $start)
	{
		$awal   = date("Y-m-d", strtotime($this->input->post('awal', true)));
		$akhir  = date("Y-m-d", strtotime($this->input->post('akhir', true)));
		$this->db->select('checklog.*,wajibretribusi.alamat as alamat,userlogin.nama');
		$this->db->from('checklog');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = checklog.idpemilik');
		$this->db->join('userlogin', 'userlogin.username = checklog.username');
		$this->db->group_start();
		$this->db->like('checklog.username', $search);
		//$this->db->or_like('nova', $search);
		//$this->db->or_like('namapemilik', $search);
		$this->db->group_end();
		$this->db->where('DATE(tanggal) >=', $awal);
		$this->db->where('DATE(tanggal) <=', $akhir);
		if ($limit != 1) {
			$this->db->limit($limit, $start);
		}
		$this->db->order_by('tanggal', 'DESC');
		return $this->db->get();
	}

	public function count_all_laporan()
	{
		$awal   = date("Y-m-d", strtotime($this->input->post('awal', true)));
		$akhir  = date("Y-m-d", strtotime($this->input->post('akhir', true)));
		$this->db->select('checklog.*,wajibretribusi.alamat as alamat,userlogin.nama');
		$this->db->from('checklog');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = checklog.idpemilik');
		$this->db->join('userlogin', 'userlogin.username = checklog.username');
		$this->db->where('DATE(tanggal) >=', $awal);
		$this->db->where('DATE(tanggal) <=', $akhir);
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter_laporan($search)
	{
		$awal   = date("Y-m-d", strtotime($this->input->post('awal', true)));
		$akhir  = date("Y-m-d", strtotime($this->input->post('akhir', true)));
		$this->db->select('checklog.*,wajibretribusi.alamat as alamat,userlogin.nama');
		$this->db->from('checklog');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = checklog.idpemilik');
		$this->db->join('userlogin', 'userlogin.username = checklog.username');
		$this->db->group_start();
		$this->db->like('checklog.username', $search);
		//$this->db->or_like('nova', $search);
		//$this->db->or_like('namapemilik', $search);
		$this->db->group_end();
		$this->db->where('DATE(tanggal) >=', $awal);
		$this->db->where('DATE(tanggal) <=', $akhir);
		return $this->db->get()->num_rows();
	}

	public function report($awal, $akhir)
	{
		$this->db->select('checklog.*,wajibretribusi.alamat as alamat,userlogin.nama');
		$this->db->from('checklog');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = checklog.idpemilik');
		$this->db->join('userlogin', 'userlogin.username = checklog.username');
		$this->db->where('tanggal >=', $awal);
		$this->db->where('tanggal <=', $akhir);
		$this->db->order_by('tanggal', 'DESC');
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}
}
