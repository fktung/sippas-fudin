<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mtruck extends CI_Model
{
	public function getTruck($kode, $pemilik)
	{
		$this->db->like('sopir', $kode, 'both');
		$this->db->where('idpemilik', $pemilik);
		$this->db->order_by('idtruck', 'ASC');
		$this->db->limit(10);
		return $this->db->get('truck')->result();
	}

	public function getAllTruck()
	{
		// $this->db->order_by('idtruck', 'ASC');
		
		// return $this->db->get('truck')->result();
		$this->db->select([
			'truck.idtruck',
			'truck.sopir',
			'truck.nopol',
			'truck.typekendaraan',
			'wajibretribusi.idva',
			'wajibretribusi.namapemilik',
			'wajibretribusi.alamat',
		]);
		$this->db->from('truck');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = truck.idpemilik');
		
		return $this->db->get()->result();
	}

	public function filter($search, $limit, $start, $orderCol, $order)
	{
		$jenispemilik = $this->input->post('jenispemilik');
		$this->db->select("truck.*,wajibretribusi.*, jenis_kendaraan.jenis_kendaraan,
		(select count(*) from penimbangan p 
		where p.idpemilik=wajibretribusi.id AND 
		DATE_FORMAT(p.tanggalmasuk,'%m-%Y')=DATE_FORMAT(NOW(),'%m-%Y'))pemakaianritasi");
		$this->db->from('truck');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = truck.idpemilik');
		$this->db->join('jenis_kendaraan', 'truck.id_jenis_kendaraan = jenis_kendaraan.id', 'left');
		$this->db->where('wajibretribusi.jenispemilik', $jenispemilik);
		if ($search!=""){
			$this->db->like('nolambung', $search);
			$this->db->or_like('namapemilik', $search);
			$this->db->or_like('idva', $search);
			$this->db->or_like('kecamatan', $search);
			$this->db->or_like('alamat', $search);
			$this->db->or_like('jenispemilik', $search);
			$this->db->or_like('jenis_kendaraan', $search);
			$this->db->or_like('sopir', $search);
			$this->db->or_like('nopol', $search);
			$this->db->or_like('uuid', $search);
			$this->db->or_like('maxritasi', $search);
			$this->db->or_like('status', $search);
		}

		$this->db->order_by($orderCol, $order);
		
		if ($limit != 1) {
			$this->db->limit($limit, $start);
		}
		// print_r([$orderCol, $order]);die();
		//$this->db->group_by('truck.idpemilik');
		return $this->db->get();
	}

	public function count_all()
	{
		$jenispemilik = $this->input->post('jenispemilik');
		$this->db->select('truck.*,wajibretribusi.*, jenis_kendaraan.jenis_kendaraan');
		$this->db->from('truck');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = truck.idpemilik');
		$this->db->join('jenis_kendaraan', 'truck.id_jenis_kendaraan = jenis_kendaraan.id', 'left');
		$this->db->where('wajibretribusi.jenispemilik', $jenispemilik);
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter($search)
	{
		$jenispemilik = $this->input->post('jenispemilik');
		$this->db->select('truck.*,wajibretribusi.*, jenis_kendaraan.jenis_kendaraan');
		$this->db->from('truck');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = truck.idpemilik');
		$this->db->join('jenis_kendaraan', 'truck.id_jenis_kendaraan = jenis_kendaraan.id', 'left');
		$this->db->where('wajibretribusi.jenispemilik', $jenispemilik);
		if ($search!=""){
			$this->db->like('nolambung', $search);
			$this->db->or_like('namapemilik', $search);
			$this->db->or_like('idva', $search);
			$this->db->or_like('alamat', $search);
			$this->db->or_like('kecamatan', $search);
			$this->db->or_like('jenispemilik', $search);
			$this->db->or_like('jenis_kendaraan', $search);
			$this->db->or_like('sopir', $search);
			$this->db->or_like('nopol', $search);
			$this->db->or_like('uuid', $search);
			$this->db->or_like('maxritasi', $search);
		}
		return $this->db->get()->num_rows();
	}

	public function filter_approval($search, $limit, $start)
	{
		$jenispemilik = $this->input->post('jenispemilik');
		$this->db->select("truck.*,wajibretribusi.*, jenis_kendaraan.jenis_kendaraan,
		(select count(*) from penimbangan p 
		where p.idpemilik=wajibretribusi.id AND 
		DATE_FORMAT(p.tanggalmasuk,'%m-%Y')=DATE_FORMAT(NOW(),'%m-%Y'))pemakaianritasi");
		$this->db->from('truck');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = truck.idpemilik');
		$this->db->join('jenis_kendaraan', 'truck.id_jenis_kendaraan = jenis_kendaraan.id', 'left');
		$this->db->where('wajibretribusi.jenispemilik', $jenispemilik);
		$this->db->where('truck.statustruck', "PENDING");
		if ($search!=""){
			$this->db->like('nolambung', $search);
			$this->db->or_like('namapemilik', $search);
			$this->db->or_like('idva', $search);
			$this->db->or_like('alamat', $search);
			$this->db->or_like('kecamatan', $search);
			$this->db->or_like('jenispemilik', $search);
			$this->db->or_like('jenis_kendaraan', $search);
			$this->db->or_like('sopir', $search);
			$this->db->or_like('nopol', $search);
			$this->db->or_like('uuid', $search);
			$this->db->or_like('maxritasi', $search);
		}
		if ($limit != 1) {
			$this->db->limit($limit, $start);
		}
		$this->db->order_by('truck.idpemilik', 'ASC');
		//print_r($this->db->last_query());die();
		//$this->db->group_by('truck.idpemilik');
		return $this->db->get();
	}

	public function count_all_approval()
	{
		$jenispemilik = $this->input->post('jenispemilik');
		$this->db->select('truck.*,wajibretribusi.*, jenis_kendaraan.jenis_kendaraan');
		$this->db->from('truck');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = truck.idpemilik');
		$this->db->join('jenis_kendaraan', 'truck.id_jenis_kendaraan = jenis_kendaraan.id', 'left');
		$this->db->where('wajibretribusi.jenispemilik', $jenispemilik);
		$this->db->where('truck.statustruck', "PENDING");
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter_approval($search)
	{
		$jenispemilik = $this->input->post('jenispemilik');
		$this->db->select('truck.*,wajibretribusi.*, jenis_kendaraan.jenis_kendaraan');
		$this->db->from('truck');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = truck.idpemilik');
		$this->db->join('jenis_kendaraan', 'truck.id_jenis_kendaraan = jenis_kendaraan.id', 'left');
		$this->db->where('wajibretribusi.jenispemilik', $jenispemilik);
		$this->db->where('truck.statustruck', "PENDING");
		if ($search!=""){
			$this->db->like('nolambung', $search);
			$this->db->or_like('namapemilik', $search);
			$this->db->or_like('idva', $search);
			$this->db->or_like('alamat', $search);
			$this->db->or_like('kecamatan', $search);
			$this->db->or_like('jenispemilik', $search);
			$this->db->or_like('jenis_kendaraan', $search);
			$this->db->or_like('sopir', $search);
			$this->db->or_like('nopol', $search);
			$this->db->or_like('uuid', $search);
			$this->db->or_like('maxritasi', $search);
		}
		return $this->db->get()->num_rows();
	}

	public function addTruck()
	{
		$field = array(
			'idpemilik'		=> htmlspecialchars($this->input->post('kd_pemilik', true)),
			'nolambung'		=> htmlspecialchars($this->input->post('nolambung', true)),
			'nopol'			=> htmlspecialchars(strtoupper($this->input->post('nopol', true))),
			'sopir'			=> htmlspecialchars(strtoupper($this->input->post('sopir', true))),
			'merk'			=> htmlspecialchars(strtoupper($this->input->post('merk', true))),
			// 'jeniskendaraan' => htmlspecialchars(strtoupper($this->input->post('jeniskendaraan', true))),
			'id_jenis_kendaraan' => htmlspecialchars(strtoupper($this->input->post('jeniskendaraan', true))),
			'typekendaraan'	=> htmlspecialchars($this->input->post('typekendaraan', true)),
			'tahunpembuatan' => htmlspecialchars($this->input->post('tahunpembuatan', true)),
			'tahunpengadaan' => htmlspecialchars($this->input->post('tahunpengadaan', true)),
			'warna'			=> htmlspecialchars(strtoupper($this->input->post('warna', true))),
			'norangka'		=> htmlspecialchars(strtoupper($this->input->post('norangka', true))),
			'nomesin'		=> htmlspecialchars(strtoupper($this->input->post('nomesin', true))),
			'nobpkb'		=> htmlspecialchars(strtoupper($this->input->post('nobpkb', true))),
			'bbm'			=> htmlspecialchars(strtoupper($this->input->post('bbm', true))),
			'stnk'			=> htmlspecialchars($this->input->post('stnk', true)),
			'keterangan'	=> htmlspecialchars($this->input->post('keterangan', true)),
			'username'	    => htmlspecialchars($this->input->post('username')),
			//'beratkosong'	=> htmlspecialchars($this->input->post('beratkosong', true)),
			//'tonasemaksimal' => htmlspecialchars($this->input->post('tonasemaksimal', true)),
			'statustruck'   => "PENDING"
		);
		$this->db->insert('truck', $field);
		return true;
	}

	public function viewTruck()
	{
		$id = $this->input->get('id');
		$this->db->select('*,CONCAT(namapemilik," ", alamat) as pemilik');
		$this->db->from('truck');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = truck.idpemilik');
		$this->db->where('idtruck', $id);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return false;
		}
	}

	public function updateTruckUUID()
	{
		$id = $this->input->post('kd_truck1');
		$uuid = $this->input->post('uuid');
		$this->db->select('*');
		$this->db->from('truck');
		$this->db->where('uuid', $uuid);
		$cekuuid = $this->db->get()->num_rows();
		if ($cekuuid > 0) {
			return array(
				'result'   => false,
				'message'  => 'UUID / RFID Sudah Dipakai Truck Lain'
			);
		} else {
			$field = array(
				'uuid'			=> htmlspecialchars(strtoupper($this->input->post('uuid', true)))
			);
			$this->db->where('idtruck', $id);
			$this->db->update('truck', $field);
			return array(
				'result'   => true,
				'message'  => 'Berhasil Input UUID / RFID Truck'
			);
		}
	}

	public function updateTruck()
	{
		$id = $this->input->post('kd_truck');
		$field = array(
			'idpemilik'		=> htmlspecialchars($this->input->post('kd_pemilik', true)),
			'nolambung'		=> htmlspecialchars($this->input->post('nolambung', true)),
			'nopol'			=> htmlspecialchars(strtoupper($this->input->post('nopol', true))),
			'sopir'			=> htmlspecialchars(strtoupper($this->input->post('sopir', true))),
			'merk'			=> htmlspecialchars(strtoupper($this->input->post('merk', true))),
			// 'jeniskendaraan' => htmlspecialchars(strtoupper($this->input->post('jeniskendaraan', true))),
			'id_jenis_kendaraan' => htmlspecialchars(strtoupper($this->input->post('jeniskendaraan', true))),
			'typekendaraan'	=> htmlspecialchars($this->input->post('typekendaraan', true)),
			'tahunpembuatan' => htmlspecialchars($this->input->post('tahunpembuatan', true)),
			'tahunpengadaan' => htmlspecialchars($this->input->post('tahunpengadaan', true)),
			'warna'			=> htmlspecialchars(strtoupper($this->input->post('warna', true))),
			'norangka'		=> htmlspecialchars(strtoupper($this->input->post('norangka', true))),
			'nomesin'		=> htmlspecialchars(strtoupper($this->input->post('nomesin', true))),
			'nobpkb'		=> htmlspecialchars(strtoupper($this->input->post('nobpkb', true))),
			'bbm'			=> htmlspecialchars(strtoupper($this->input->post('bbm', true))),
			'stnk'			=> htmlspecialchars($this->input->post('stnk', true)),
			'keterangan'	=> htmlspecialchars($this->input->post('keterangan', true)),
			'username'	    => htmlspecialchars($this->input->post('username')),
			//'beratkosong'	=> htmlspecialchars($this->input->post('beratkosong', true)),
			//'tonasemaksimal' => htmlspecialchars($this->input->post('tonasemaksimal', true))
		);
		$this->db->where('idtruck', $id);
		$this->db->update('truck', $field);
		return true;
	}

	public function updateStatus()
	{
		$id = $this->input->post('id_truck');
		$field = array(
			'statustruck'		=> htmlspecialchars($this->input->post('statustruck', true)),
		);
		$this->db->where('idtruck', $id);
		$this->db->update('truck', $field);
		return true;
	}

	public function deleteTruck()
	{
		$id = $this->input->get('id');
		$this->db->where('idtruck', $id);
		$this->db->delete('truck');
	}

	public function activateTruck()
	{
		$id = $this->input->get('id');
		$field = array(
			'aktif'		=> true,
		);
		$this->db->where('idtruck', $id);
		$this->db->update('truck', $field);
		return true;
	}

	public function deactivateTruck()
	{
		$id = $this->input->get('id');
		$field = array(
			'aktif'		=> false,
		);
		$this->db->where('idtruck', $id);
		$this->db->update('truck', $field);
		return true;
	}
}