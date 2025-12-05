<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mpengguna extends CI_Model
{
	function cariTruck($kode)
	{
		$this->db->select("concat(truck.nopol,' ', wajibretribusi.namapemilik, wajibretribusi.alamat) nopol,truck.idtruck,truck.sopir, wajibretribusi.idva");
		$this->db->from('truck');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = truck.idpemilik');
		$this->db->like('nopol', $kode, 'both');
		//$this->db->like('namapemilik', $kode , 'both');
		$this->db->order_by('idtruck', 'ASC');
		$this->db->limit(20);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}


	public function getPenggunaDLHK()
	{
		$this->db->select('*');
		$this->db->from('level');
		$this->db->where('level_id != 1');
		$this->db->where('level_id != 7');
		$this->db->where('level_id != 8');
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}


	public function filterDLHK($search, $limit, $start)
	{
		$this->db->select('*');
		$this->db->from('userlogin');
		$this->db->join('level', 'level.level_id = userlogin.level_id');
		$this->db->group_start();
		$this->db->like('username', $search);
		$this->db->or_like('userlogin.level_id', $search);
		$this->db->or_like('level_name', $search);
		$this->db->or_like('nama', $search);
		$this->db->or_like('email', $search);
		$this->db->group_end();
		$this->db->where('userlogin.level_id != 1');
		$this->db->where('userlogin.level_id != 7');
		$this->db->where('userlogin.level_id != 8');
		$this->db->where('userlogin.level_id != 9');
		$this->db->limit($limit, $start);
		$this->db->order_by('userlogin.level_id', 'ASC');
		return $this->db->get();
	}

	public function count_allDLHK()
	{
		$this->db->select('*');
		$this->db->from('userlogin');
		$this->db->join('level', 'level.level_id = userlogin.level_id');
		$this->db->where('userlogin.level_id != 1');
		$this->db->where('userlogin.level_id != 7');
		$this->db->where('userlogin.level_id != 8');
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filterDLHK($search)
	{
		$this->db->select('*');
		$this->db->from('userlogin');
		$this->db->join('level', 'level.level_id = userlogin.level_id');
		$this->db->group_start();
		$this->db->like('username', $search);
		$this->db->or_like('userlogin.level_id', $search);
		$this->db->or_like('level_name', $search);
		$this->db->or_like('nama', $search);
		$this->db->or_like('email', $search);
		$this->db->group_end();
		$this->db->where('userlogin.level_id != 1');
		$this->db->where('userlogin.level_id != 7');
		$this->db->where('userlogin.level_id != 8');
		return $this->db->get()->num_rows();
	}

	public function filterWR($search, $limit, $start)
	{
		$this->db->select('*');
		$this->db->from('userlogin');
		$this->db->join('level', 'level.level_id = userlogin.level_id');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = userlogin.idpemilik');
		$this->db->group_start();
		$this->db->like('username', $search);
		$this->db->or_like('userlogin.level_id', $search);
		$this->db->or_like('level_name', $search);
		$this->db->or_like('nama', $search);
		$this->db->or_like('userlogin.email', $search);
		$this->db->group_end();
		$this->db->where('userlogin.level_id = 7');
		$this->db->limit($limit, $start);
		$this->db->order_by('userlogin.level_id', 'ASC');
		return $this->db->get();
	}

	public function count_allWR()
	{
		$this->db->select('*');
		$this->db->from('userlogin');
		$this->db->join('level', 'level.level_id = userlogin.level_id');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = userlogin.idpemilik');
		$this->db->where('userlogin.level_id = 7');
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filterWR($search)
	{
		$this->db->select('*');
		$this->db->from('userlogin');
		$this->db->join('level', 'level.level_id = userlogin.level_id');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = userlogin.idpemilik');
		$this->db->group_start();
		$this->db->like('username', $search);
		$this->db->or_like('userlogin.level_id', $search);
		$this->db->or_like('level_name', $search);
		$this->db->or_like('nama', $search);
		$this->db->or_like('userlogin.email', $search);
		$this->db->group_end();
		$this->db->where('userlogin.level_id = 7');
		return $this->db->get()->num_rows();
	}

	public function filterSopir($search, $limit, $start)
	{
		$this->db->select('*,userlogin.email as emailsopir');
		$this->db->from('userlogin');
		$this->db->join('level', 'level.level_id = userlogin.level_id', 'left');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = userlogin.idpemilik', 'left');
		$this->db->group_start();
		$this->db->like('username', $search);
		$this->db->or_like('userlogin.level_id', $search);
		$this->db->or_like('level_name', $search);
		$this->db->or_like('nama', $search);
		$this->db->or_like('userlogin.email', $search);
		$this->db->group_end();
		$this->db->where('userlogin.level_id = 8');
		$this->db->limit($limit, $start);
		$this->db->order_by('userlogin.level_id', 'ASC');
		return $this->db->get();
	}

	public function count_allSopir()
	{
		$this->db->select('*,userlogin.email as emailsopir');
		$this->db->from('userlogin');
		$this->db->join('level', 'level.level_id = userlogin.level_id', 'left');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = userlogin.idpemilik', 'left');
		$this->db->where('userlogin.level_id = 8');
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filterSopir($search)
	{
		$this->db->select('*,userlogin.email as emailsopir');
		$this->db->from('userlogin');
		$this->db->join('level', 'level.level_id = userlogin.level_id', 'left');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = userlogin.idpemilik', 'left');
		$this->db->group_start();
		$this->db->like('username', $search);
		$this->db->or_like('userlogin.level_id', $search);
		$this->db->or_like('level_name', $search);
		$this->db->or_like('nama', $search);
		$this->db->or_like('userlogin.email', $search);
		$this->db->group_end();
		$this->db->where('userlogin.level_id = 8');
		return $this->db->get()->num_rows();
	}

	public function filterOutsource($search, $limit, $start)
	{
		$this->db->select('*');
		$this->db->from('userlogin');
		$this->db->join('level', 'level.level_id = userlogin.level_id');
		$this->db->group_start();
		$this->db->like('username', $search);
		$this->db->or_like('userlogin.level_id', $search);
		$this->db->or_like('level_name', $search);
		$this->db->or_like('nama', $search);
		$this->db->or_like('email', $search);
		$this->db->group_end();
		$this->db->where('userlogin.level_id = 9');
		$this->db->limit($limit, $start);
		$this->db->order_by('userlogin.level_id', 'ASC');
		return $this->db->get();
	}

	public function count_allOutsource()
	{
		$this->db->select('*');
		$this->db->from('userlogin');
		$this->db->join('level', 'level.level_id = userlogin.level_id');
		$this->db->where('userlogin.level_id = 9');
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filterOutsource($search)
	{
		$this->db->select('*');
		$this->db->from('userlogin');
		$this->db->join('level', 'level.level_id = userlogin.level_id');
		$this->db->group_start();
		$this->db->like('username', $search);
		$this->db->or_like('userlogin.level_id', $search);
		$this->db->or_like('level_name', $search);
		$this->db->or_like('nama', $search);
		$this->db->or_like('email', $search);
		$this->db->group_end();
		$this->db->where('userlogin.level_id = 9');
		return $this->db->get()->num_rows();
	}
	
	public function filterVerifikator($search, $limit, $start)
	{
		$this->db->select('*');
		$this->db->from('userlogin');
		$this->db->join('level', 'level.level_id = userlogin.level_id');
		$this->db->group_start();
		$this->db->like('username', $search);
		$this->db->or_like('userlogin.level_id', $search);
		$this->db->or_like('level_name', $search);
		$this->db->or_like('nama', $search);
		$this->db->or_like('email', $search);
		$this->db->group_end();
		$this->db->where('userlogin.level_id = 11');
		$this->db->limit($limit, $start);
		$this->db->order_by('userlogin.level_id', 'ASC');
		return $this->db->get();
	}

	public function count_allVerifikator()
	{
		$this->db->select('*');
		$this->db->from('userlogin');
		$this->db->join('level', 'level.level_id = userlogin.level_id');
		$this->db->where('userlogin.level_id = 11');
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filterVerifikator($search)
	{
		$this->db->select('*');
		$this->db->from('userlogin');
		$this->db->join('level', 'level.level_id = userlogin.level_id');
		$this->db->group_start();
		$this->db->like('username', $search);
		$this->db->or_like('userlogin.level_id', $search);
		$this->db->or_like('level_name', $search);
		$this->db->or_like('nama', $search);
		$this->db->or_like('email', $search);
		$this->db->group_end();
		$this->db->where('userlogin.level_id = 11');
		return $this->db->get()->num_rows();
	}

	public function filtertpst($search, $limit, $start)
	{
		$id = $_POST["id"];
		$this->db->select('penggunatpst.id id, wajibretribusi.namapemilik, 
		wajibretribusi.alamat, wajibretribusi.kecamatan, wajibretribusi.contactperson');
		$this->db->from('penggunatpst');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = penggunatpst.idva');
		$this->db->where('penggunatpst.username',$id);
		$this->db->limit($limit, $start);
		return $this->db->get();
	}

	public function count_alltpst()
	{
		$this->db->select('*');
		$this->db->from('penggunatpst');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = penggunatpst.idva');
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filtertpst($search)
	{
		$this->db->select('*');
		$this->db->from('penggunatpst');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = penggunatpst.idva');
		return $this->db->get()->num_rows();
	}

	public function addpenggunadlhk()
	{
		$username = $this->input->post('username');
		$cekusername = $this->db->get_where('userlogin', ['username' => $username])->num_rows();
		if ($cekusername > 0) {
			return array(
				'result' => false,
				'message'  => 'Username Sudah Terdaftar!'
			);
		} else {
			$field = array(
				'username'		=> htmlspecialchars($this->input->post('username', true)),
				'passwd'		=> md5(htmlspecialchars($this->input->post('passwd', true))),
				'level_id'		=> (int) $this->input->post('level', true),
				'nama'			=> htmlspecialchars(strtoupper($this->input->post('nama', true))),
				'email'			=> htmlspecialchars($this->input->post('email', true)),
				'hp' 			=> htmlspecialchars($this->input->post('hp', true)),
				'idpemilik'		=> '1',
				'status_aktif'	=> 'YES'
			);
			$this->db->insert('userlogin', $field);
			return array(
				'result' => true,
				'message'  => 'Berhasil Input Pengguna DLHK'
			);
		}
	}

	public function addpenggunaWR()
	{
		$username = $this->input->post('usernamewr');
		$cekusername = $this->db->get_where('userlogin', ['username' => $username])->num_rows();
		if ($cekusername > 0) {
			return array(
				'result' => false,
				'message'  => 'Username Sudah Terdaftar!'
			);
		} else {
			$field = array(
				'username'		=> htmlspecialchars($this->input->post('usernamewr', true)),
				'passwd'		=> md5(htmlspecialchars($this->input->post('passwdwr', true))),
				'level_id'		=> 7,
				'nama'			=> htmlspecialchars(strtoupper($this->input->post('namawr', true))),
				'email'			=> htmlspecialchars($this->input->post('emailwr', true)),
				'hp' 			=> htmlspecialchars($this->input->post('hpwr', true)),
				'idpemilik'		=> htmlspecialchars($this->input->post('idpemilik', true)),
				'status_aktif'	=> 'YES'
			);
			$this->db->insert('userlogin', $field);
			return array(
				'result' => true,
				'message'  => 'Berhasil Input Pengguna Wajib Retribusi'
			);
		}
	}

	public function addpenggunaSOPIR()
	{
		$username 		= $this->input->post('usernamesopir');
// 		$idtruck 		= $this->input->post('idtruck');
		$cekusername 	= $this->db->get_where('userlogin', ['username' => $username])->num_rows();
// 		$cekidtruck		= $this->db->get_where('userlogin', ['idtruck' => $idtruck])->num_rows();
		if ($cekusername > 0) {
			return array(
				'result' => false,
				'message'  => 'Username Sudah Terdaftar!'
			);
// 		} else if ($cekidtruck > 0) {
// 			return array(
// 				'result' => false,
// 				'message'  => 'No Polisi Sudah Terdaftar!'
// 			);
		} else {
			$field = array(
				'username'		=> htmlspecialchars($this->input->post('usernamesopir', true)),
				'passwd'		=> md5(htmlspecialchars($this->input->post('passwdsopir', true))),
				'level_id'		=> 8,
				'nama'			=> htmlspecialchars(strtoupper($this->input->post('namasopir', true))),
				// 'email'			=> htmlspecialchars($this->input->post('emailsopir', true)),
				'hp' 			=> htmlspecialchars($this->input->post('hpsopir', true)),
				'idpemilik'		=> htmlspecialchars($this->input->post('idva', true)),
				// 'idtruck'		=> htmlspecialchars($this->input->post('idtruck', true)),
				'status_aktif'	=> 'YES'
			);
			$this->db->insert('userlogin', $field);
			return array(
				'result' => true,
				'message'  => 'Berhasil Input Pengguna Sopir'
			);
		}
	}

	public function addpenggunaoutsource()
	{
		$username = $this->input->post('usernameos');
		$cekusername = $this->db->get_where('userlogin', ['username' => $username])->num_rows();
		if ($cekusername > 0) {
			return array(
				'result' => false,
				'message'  => 'Username Sudah Terdaftar!'
			);
		} else {
			$field = array(
				'username'		=> htmlspecialchars($this->input->post('usernameos', true)),
				'passwd'		=> md5(htmlspecialchars($this->input->post('passwdos', true))),
				'level_id'		=> 9,
				'nama'			=> htmlspecialchars(strtoupper($this->input->post('namaos', true))),
				'email'			=> htmlspecialchars($this->input->post('emailos', true)),
				'hp' 			=> htmlspecialchars($this->input->post('hpos', true)),
				'idpemilik'		=> htmlspecialchars($this->input->post('idpemilik', true)),
				'status_aktif'	=> 'YES'
			);
			$this->db->insert('userlogin', $field);
			return array(
				'result' => true,
				'message'  => 'Berhasil Input Pengguna Outsource'
			);
		}
	}
	
	public function addpenggunaverifikator()
	{
		$username = $this->input->post('usernameverifikator');
		$cekusername = $this->db->get_where('userlogin', ['username' => $username])->num_rows();
		if ($cekusername > 0) {
			return array(
				'result' => false,
				'message'  => 'Username Sudah Terdaftar!'
			);
		} else {
			$field = array(
				'username'		=> htmlspecialchars($this->input->post('usernameverifikator', true)),
				'passwd'		=> md5(htmlspecialchars($this->input->post('passwdverifikator', true))),
				'level_id'		=> 11,
				'nama'			=> htmlspecialchars(strtoupper($this->input->post('namaverifikator', true))),
				'email'			=> htmlspecialchars($this->input->post('emailverifikator', true)),
				'hp' 			=> htmlspecialchars($this->input->post('hpverifikator', true)),
				'idpemilik'		=> htmlspecialchars($this->input->post('idpemilik', true)),
				'status_aktif'	=> 'YES'
			);
			$this->db->insert('userlogin', $field);
			return array(
				'result' => true,
				'message'  => 'Berhasil Input Pengguna Verifikator'
			);
		}
	}

	public function addtpst()
	{
		$username = $this->input->post('username');
		$idva = $this->input->post('idva');
		$cekusername = $this->db->get_where('userlogin', ['username' => $username, 'username' => $idva])->num_rows();
		if ($cekusername > 0) {
			return array(
				'result' => false,
				'message'  => 'Username Sudah Terdaftar!'
			);
		} else {
			$field = array(
				'username'		=> htmlspecialchars($this->input->post('username', true)),
				'idva'			=> htmlspecialchars($this->input->post('idva', true))
			);
			$this->db->insert('penggunatpst', $field);
			return array(
				'result' => true,
				'message'  => 'Berhasil Input Pengguna TPST'
			);
		}
	}

	public function viewPengguna()
	{
		$id = $this->input->get('id');
		$this->db->select('*');
		$this->db->from('userlogin');
		$this->db->where('username', $id);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return false;
		}
	}

	public function viewPenggunaWR()
	{
		$id = $this->input->get('id');
		$this->db->select('CONCAT(namapemilik," ", alamat) as namapemilik, username, nama, userlogin.email as email, userlogin.hp as hp, idpemilik');
		$this->db->from('userlogin');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = userlogin.idpemilik');
		$this->db->where('username', $id);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return false;
		}
	}

	public function viewPenggunaSOPIR()
	{
		$id = $this->input->get('id');
		$this->db->select('*');
		$this->db->from('userlogin');
		$this->db->where('username', $id);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return false;
		}
	}

	public function viewPenggunaOS()
	{
		$id = $this->input->get('id');
		$this->db->select('username, nama, userlogin.email as email, userlogin.hp as hp');
		$this->db->from('userlogin');
		$this->db->where('username', $id);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return false;
		}
	}
	
	public function viewPenggunaVerifikator()
	{
		$id = $this->input->get('id');
		$this->db->select('username, nama, userlogin.email as email, userlogin.hp as hp');
		$this->db->from('userlogin');
		$this->db->where('username', $id);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return false;
		}
	}

	public function updatePenggunaDLHK()
	{
		$id = $this->input->post('username1');
		$field = array(
			'passwd'		=> md5(htmlspecialchars($this->input->post('passwd', true))),
			'level_id'		=> (int) $this->input->post('level', true),
			'nama'			=> htmlspecialchars(strtoupper($this->input->post('nama', true))),
			'email'			=> htmlspecialchars($this->input->post('email', true)),
			'hp' 			=> htmlspecialchars($this->input->post('hp', true))
		);
		$this->db->where('username', $id);
		$this->db->update('userlogin', $field);
		return array(
			'result'   => true,
			'message'  => 'Berhasil Ubah Pengguna DLHK'
		);
	}

	public function updatePenggunaWR()
	{
		$id = $this->input->post('usernamewr1');
		$field = array(
			'passwd'		=> md5(htmlspecialchars($this->input->post('passwdwr', true))),
			'nama'			=> htmlspecialchars(strtoupper($this->input->post('namawr', true))),
			'email'			=> htmlspecialchars($this->input->post('emailwr', true)),
			'hp' 			=> htmlspecialchars($this->input->post('hpwr', true))
		);
		$this->db->where('username', $id);
		$this->db->update('userlogin', $field);
		return array(
			'result'   => true,
			'message'  => 'Berhasil Ubah Pengguna Wajib Retribusi'
		);
	}

	public function updatePenggunaSOPIR()
	{
		$id = $this->input->post('usernamesopir1');
		$field = array(
			'passwd'		=> md5(htmlspecialchars($this->input->post('passwdsopir', true))),
			'nama'			=> htmlspecialchars(strtoupper($this->input->post('namasopir', true))),
// 			'email'			=> htmlspecialchars($this->input->post('emailsopir', true)),
			'hp' 			=> htmlspecialchars($this->input->post('hpsopir', true)),
// 			'idpemilik'		=> htmlspecialchars($this->input->post('idva', true)),
// 			'idtruck'		=> htmlspecialchars($this->input->post('idtruck', true))
		);
		$this->db->where('username', $id);
		$this->db->update('userlogin', $field);
		return array(
			'result'   => true,
			'message'  => 'Berhasil Ubah Pengguna Sopir'
		);
	}

	public function updatePenggunaOS()
	{
		$id = $this->input->post('usernameos');
		$field = array(
			'passwd'		=> md5(htmlspecialchars($this->input->post('passwdos', true))),
			'level_id'		=> (int) $this->input->post('levelos', true),
			'nama'			=> htmlspecialchars(strtoupper($this->input->post('namaos', true))),
			'email'			=> htmlspecialchars($this->input->post('emailos', true)),
			'hp' 			=> htmlspecialchars($this->input->post('hpos', true))
		);
		$this->db->where('username', $id);
		$this->db->update('userlogin', $field);
		return array(
			'result'   => true,
			'message'  => 'Berhasil Ubah Pengguna OUTSOURCE'
		);
	}
	
	public function updatePenggunaVERIFIKATOR()
	{
		$id = $this->input->post('usernameos');
		$field = array(
			'passwd'		=> md5(htmlspecialchars($this->input->post('passwdverifikator', true))),
			'level_id'		=> (int) $this->input->post('levelverifikator', true),
			'nama'			=> htmlspecialchars(strtoupper($this->input->post('namaverifikator', true))),
			'email'			=> htmlspecialchars($this->input->post('emailverifikator', true)),
			'hp' 			=> htmlspecialchars($this->input->post('hpverifikator', true))
		);
		$this->db->where('username', $id);
		$this->db->update('userlogin', $field);
		return array(
			'result'   => true,
			'message'  => 'Berhasil Ubah Pengguna VERIFIKATOR'
		);
	}

	public function deletePenggunaDLHK()
	{
		$id = $this->input->get('id');
		$this->db->where('username', $id);
		$this->db->delete('userlogin');
		return array(
			'result'   => true,
			'message'  => 'Berhasil Hapus Pengguna'
		);
	}

	public function deletePenggunaOS()
	{
		$id = $this->input->get('id');
		$this->db->where('username', $id);
		$this->db->delete('userlogin');
		return array(
			'result'   => true,
			'message'  => 'Berhasil Hapus Pengguna'
		);
	}
	
	public function deletePenggunaVERIFIKATOR()
	{
		$id = $this->input->get('id');
		$this->db->where('username', $id);
		$this->db->delete('userlogin');
		return array(
			'result'   => true,
			'message'  => 'Berhasil Hapus Pengguna'
		);
	}

	public function deletePenggunaOStpst()
	{
		$id = $this->input->get('id');
		$this->db->where('id', $id);
		$this->db->delete('penggunatpst');
		return array(
			'result'   => true,
			'message'  => 'Berhasil Hapus Pengguna OS TPST'
		);
	}
	
	public function cariSopir($nama)
	{
	    $this->db->select('username, nama');
		$this->db->where('level_id', '8');
		$this->db->where('status_aktif', 'YES');
		$this->db->where('idpemilik !=', '0');
		$this->db->like('nama', $nama, 'both');
		$this->db->order_by('nama', 'ASC');
		$this->db->limit(20);
		return $this->db->get('userlogin')->result();
	}
}
