<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mwajibretribusi extends CI_Model
{
	function cariWajibretribusi($kode)
	{
		$this->db->select('id,CONCAT(namapemilik," ", alamat) as namapemilik, alamat, namapemilik as pemilik, email, idva, kecamatan');
		$this->db->like('CONCAT(namapemilik," ", alamat)', $kode, 'both');
		//$this->db->like('namapemilik', $kode , 'both');
		$this->db->order_by('id', 'ASC');
		$this->db->limit(20);
		return $this->db->get('wajibretribusi')->result();
	}

	public function getAllPemilik($nama)
	{
		$this->db->select('id,CONCAT(namapemilik," ", alamat) as namapemilik');
		//$this->db->limit(20);
		$this->db->from('wajibretribusi');
		$this->db->like('CONCAT(namapemilik," ", alamat)', $nama);
		$query = $this->db->get()->result_array();
	}

	public function viewWRTagihan()
	{
		$id = $this->input->get('id');
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->where('idva', $id);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return false;
		}
	}


	public function filter($search, $limit, $start)
	{
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->like('id', $search);
		$this->db->or_like('namapemilik', $search);
		$this->db->or_like('alamat', $search);
		$this->db->or_like('email', $search);
		$this->db->or_like('telp', $search);
		$this->db->or_like('contactperson', $search);
		$this->db->or_like('jenispemilik', $search);
		$this->db->or_like('idva', $search);
		$this->db->or_like('kecamatan', $search);
		$this->db->limit($limit, $start);
		$this->db->order_by('idva', 'ASC');
		return $this->db->get();
	}

	public function count_all()
	{
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter($search)
	{
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->like('id', $search);
		$this->db->or_like('namapemilik', $search);
		$this->db->or_like('alamat', $search);
		$this->db->or_like('email', $search);
		$this->db->or_like('telp', $search);
		$this->db->or_like('contactperson', $search);
		$this->db->or_like('jenispemilik', $search);
		$this->db->or_like('idva', $search);
		$this->db->or_like('kecamatan', $search);
		return $this->db->get()->num_rows();
	}

	public function addWr()
	{
		// 17017 12 02 1002776
		// 17017 07 05 2005384
		$kecamatan  = htmlspecialchars($this->input->post('kecamatan', true));
		$bidang	    = htmlspecialchars($this->input->post('bidang', true));
		$kodebidang = htmlspecialchars($this->input->post('kode', true));
		if ($kecamatan == 'BALONGBENDO') {
			$kodekec = '01';
		} else if ($kecamatan == 'BUDURAN') {
			$kodekec = '02';
		} else if ($kecamatan == 'CANDI') {
			$kodekec = '03';
		} else if ($kecamatan == 'GEDANGAN') {
			$kodekec = '04';
		} else if ($kecamatan == 'JABON') {
			$kodekec = '05';
		} else if ($kecamatan == 'KREMBUNG') {
			$kodekec = '06';
		} else if ($kecamatan == 'KRIAN') {
			$kodekec = '07';
		} else if ($kecamatan == 'PORONG') {
			$kodekec = '08';
		} else if ($kecamatan == 'PRAMBON') {
			$kodekec = '09';
		} else if ($kecamatan == 'SEDATI') {
			$kodekec = '10';
		} else if ($kecamatan == 'SIDOARJO') {
			$kodekec = '11';
		} else if ($kecamatan == 'SUKODONO') {
			$kodekec = '12';
		} else if ($kecamatan == 'TAMAN') {
			$kodekec = '13';
		} else if ($kecamatan == 'TANGGULANGIN') {
			$kodekec = '14';
		} else if ($kecamatan == 'TARIK') {
			$kodekec = '15';
		} else if ($kecamatan == 'TULANGAN') {
			$kodekec = '16';
		} else if ($kecamatan == 'WARU') {
			$kodekec = '17';
		} else if ($kecamatan == 'WONOAYU') {
			$kodekec = '18';
		}
		// printf($kodekec);
		// die();

		$this->db->select('MAX(substr(idva,10,7))+1 as idvamax');
		$this->db->from('wajibretribusi');
		$query = $this->db->get();
		foreach ($query->result() as $row) {
			$idva = "17017" . $kodekec . $kodebidang . $row->idvamax;
		}

		$field = array(
			'idva'			=> $idva,
			'namapemilik'	=> htmlspecialchars(strtoupper($this->input->post('nama', true))),
			'alamat'		=> htmlspecialchars(strtoupper($this->input->post('alamat', true))),
			'email'			=> htmlspecialchars($this->input->post('email', true)),
			'telp'			=> htmlspecialchars($this->input->post('telpon', true)),
			'contactperson' => htmlspecialchars(strtoupper($this->input->post('cp', true))),
			'koordinat'		=> htmlspecialchars($this->input->post('koordinat', true)),
			'jenispemilik'	=> htmlspecialchars(strtoupper($this->input->post('jenispemilik', true))),
			'kode'			=> $kodebidang,
			'bidang'		=> $bidang,
			'kecamatan'		=> $kecamatan,
			'nominal'		=> htmlspecialchars($this->input->post('nominal', true)),
			'saldorupiah'	=> htmlspecialchars(0),
			'saldotonase'	=> htmlspecialchars(0),
			'status'		=> htmlspecialchars($this->input->post('statuswr', true)),
			'maxberat'		=> htmlspecialchars($this->input->post('maxberat', true)),
			'blockportal'	=> htmlspecialchars($this->input->post('blockportal', true)),
			'maxritasi'	=> htmlspecialchars($this->input->post('maxritasi', true)),
		);
		$this->db->insert('wajibretribusi', $field);
		return array(
			'result' => true,
			'message'  => 'Berhasil Input Wajib Retribusi'
		);
	}

	public function viewWr()
	{
		$id = $this->input->get('id');
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->where('id', $id);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return false;
		}
	}

	public function updateWr()
	{
		$id = $this->input->post('kd_pemilik');
		$field = array(
			'namapemilik'	=> htmlspecialchars(strtoupper($this->input->post('nama', true))),
			'alamat'		=> htmlspecialchars(strtoupper($this->input->post('alamat', true))),
			'email'			=> htmlspecialchars($this->input->post('email', true)),
			'telp'			=> htmlspecialchars($this->input->post('telpon', true)),
			'contactperson' => htmlspecialchars(strtoupper($this->input->post('cp', true))),
			'koordinat'		=> htmlspecialchars($this->input->post('koordinat', true)),
			'jenispemilik'	=> htmlspecialchars(strtoupper($this->input->post('jenispemilik', true))),
			'kode'			=> htmlspecialchars($this->input->post('kode', true)),
			'bidang'		=> htmlspecialchars($this->input->post('bidang', true)),
			'kecamatan'		=> htmlspecialchars($this->input->post('kecamatan', true)),
			'nominal'		=> htmlspecialchars($this->input->post('nominal', true)),
			'status'		=> htmlspecialchars($this->input->post('statuswr', true)),
			'maxberat'		=> htmlspecialchars($this->input->post('maxberat', true)),
			'blockportal'	=> htmlspecialchars($this->input->post('blockportal', true)),
			'maxritasi'		=> htmlspecialchars($this->input->post('maxritasi', true)),
		);
		$this->db->where('id', $id);
		$this->db->update('wajibretribusi', $field);
		return array(
			'result'   => true,
			'message'  => 'Berhasil Ubah Data Wajib Retribusi'
		);
	}

	public function deleteWr()
	{
		$id = $this->input->get('id');
		$this->db->where('id', $id);
		$this->db->delete('wajibretribusi');
		return array(
			'result'   => true,
			'message'  => 'Berhasil Hapus Data Wajib Retribusi'
		);
	}
}
