<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mwajibretribusi extends CI_Model
{
	function cariWajibretribusi($kode, $kode_layanan = '')
	{
		$this->db->select('id,CONCAT(namapemilik," ", alamat) as namapemilik, alamat, namapemilik as pemilik, email, idva, kecamatan, jenispemilik');
		
		if (!empty($kode_layanan)) {
		    $this->db->where('kode_layanan', $kode_layanan);    
		}
		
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
		
		// -1 = select all
		if ($limit > 0) {
		    $this->db->limit($limit, $start);
	    }
	    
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

	public function filterkalkulator($search, $limit, $start, $idva)
	{
		$this->db->select('*');
		$this->db->from('kalkulator_report');
		$this->db->group_start();
		$this->db->or_like('idva', $search);
		$this->db->group_end();
		$this->db->where('idva', $idva);
		$this->db->limit($limit, $start);
		$this->db->order_by('tgl_input', 'DESC');
		return $this->db->get();
	}

	public function count_allkalkulator($idva)
	{
		$this->db->select('*');
		$this->db->from('kalkulator_report');
		$this->db->where('idva', $idva);
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filterkalkulator($search, $idva)
	{
		$this->db->select('*');
		$this->db->from('kalkulator_report');
		$this->db->group_start();
		$this->db->or_like('idva', $search);
		$this->db->group_end();
		$this->db->where('idva', $idva);
		return $this->db->get()->num_rows();
	}

	public function filternetto($search, $idpemilik, $tahunlayanan)
	{
		$this->db->select('MONTH(tanggalmasuk) as bulan ,SUM(netto) as netto');
		$this->db->from('penimbangan');
		$this->db->where('idpemilik', $idpemilik);
		$this->db->where('YEAR(tanggalmasuk)', $tahunlayanan);
		$this->db->group_by('MONTH(tanggalmasuk)');
		return $this->db->get();
	}

	public function addWr()
	{
		// 17017 12 02 1002776
		// 17017 07 05 2005384
		$kecamatan  = htmlspecialchars($this->input->post('kecamatan', true));
		$layanan_blud	    = htmlspecialchars($this->input->post('layanan_blud', true));
		$kode_layanan = htmlspecialchars($this->input->post('kode_layanan', true));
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
			$idva = "17017" . $kodekec . $kode_layanan . $row->idvamax;
		}

		$field = array(
			'idva'			=> $idva,
			'namapemilik'	=> htmlspecialchars(strtoupper($this->input->post('nama', true))),
			'alamat'		=> htmlspecialchars(strtoupper($this->input->post('alamat', true))),
			'email'			=> htmlspecialchars($this->input->post('email', true)),
			'telp'			=> htmlspecialchars($this->input->post('telpon', true)),
			'layanan_kk'			=> htmlspecialchars($this->input->post('layanan_kk', true)),
			'layanan_lain'			=> htmlspecialchars($this->input->post('layanan_lain', true)),
			'contactperson' => htmlspecialchars(strtoupper($this->input->post('cp', true))),
			'jabatan_cp' => htmlspecialchars(strtoupper($this->input->post('jabatan_cp', true))),
			'jenis_kelembagaan' => htmlspecialchars(strtoupper($this->input->post('jenis_kelembagaan', true))),
			'nama_kelembagaan' => htmlspecialchars(strtoupper($this->input->post('nama_kelembagaan', true))),
			'koordinat'		=> htmlspecialchars($this->input->post('koordinat', true)),
			// 'idtarif'		=> htmlspecialchars($this->input->post('idtarif', true)),
			'id_jenis_zona'		=> (integer) $this->input->post('id_jenis_zona', true),
			'keringanantarif'		=> (integer) $this->input->post('keringanantarif', true),
			'jarak'		    => (double) $this->input->post('jarak_tpa', true),
			'jenispemilik'	=> htmlspecialchars(strtoupper($this->input->post('jenispemilik', true))),
			'kode_layanan'			=> $kode_layanan,
			'layanan_blud'		=> $layanan_blud,
			'kecamatan'		=> $kecamatan,
			'flagproses'	=> '0',
			'nominal'		=> (double) $this->input->post('nominal', true),
			'saldorupiah'	=> 0,
			'saldotonase'	=> 0,
			'status'		=> htmlspecialchars($this->input->post('statuswr', true)),
			'maxberat'		=> (double) $this->input->post('maxberat', true),
			'blockportal'	=> htmlspecialchars($this->input->post('blockportal', true)),
			'maxritasi'	=> (integer) $this->input->post('maxritasi', true),
			//'idtarif'	=> htmlspecialchars($this->input->post('idtarif', true)),
		);
		$this->db->insert('wajibretribusi', $field);

		$fieldkalkulator = array(
			'idva'								=> $idva,
			'tarif_kk'							=> '0',
			'jml_kk'							=> '0',
			'retribusi'							=> '0',
			'jml_jiwa_kk'						=> '0',
			'jml_seluruh_jiwa'					=> '0',
			'timbulan_sampah_jiwa'				=> '0.54',
			'timbulan_sampah_hari'				=> '0',
			'kewajiban_pengelolaan'				=> '0.3',
			'jml_kewajiban_pengelolaan'			=> '0',
			'jml_timbulan_sampah'				=> '0',
			'jml_hari'							=> '30',
			'jml_timbulan_sampah_pengelolaan'	=> '0',
			'konversi'							=> '300',
			'jml_kubikasi'						=> '0',
			'ambang_kubikasi'					=> '10',
			'asumsi_pengangkutan'				=> '0',
			'asumsi_jml_minggu'					=> '4',
			'asumsi_jml_pelayanan'				=> '0',
			'ritasi'							=> '0'
		);
		$this->db->insert('kalkulator', $fieldkalkulator);

		return array(
			'result' => true,
			'message'  => 'Berhasil Input Wajib Retribusi'
		);
	}

	public function addWrTest()
	{
		// 17017 12 02 1002776
		// 17017 07 05 2005384
		$kecamatan  = htmlspecialchars($this->input->post('kecamatan', true));
		$layanan_blud	    = htmlspecialchars($this->input->post('layanan_blud', true));
		$kode_layanan = htmlspecialchars($this->input->post('kode_layanan', true));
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
			$idva = "17017" . $kodekec . $kode_layanan . $row->idvamax;
		}

		$field = array(
			'idva'			=> $idva,
			'namapemilik'	=> htmlspecialchars(strtoupper($this->input->post('nama', true))),
			'alamat'		=> htmlspecialchars(strtoupper($this->input->post('alamat', true))),
			'email'			=> htmlspecialchars($this->input->post('email', true)),
			'telp'			=> htmlspecialchars($this->input->post('telpon', true)),
			'layanan_kk'			=> htmlspecialchars($this->input->post('layanan_kk', true)),
			'layanan_lain'			=> htmlspecialchars($this->input->post('layanan_lain', true)),
			'contactperson' => htmlspecialchars(strtoupper($this->input->post('cp', true))),
			'jabatan_cp' => htmlspecialchars(strtoupper($this->input->post('jabatan_cp', true))),
			'jenis_kelembagaan' => htmlspecialchars(strtoupper($this->input->post('jenis_kelembagaan', true))),
			'nama_kelembagaan' => htmlspecialchars(strtoupper($this->input->post('nama_kelembagaan', true))),
			'koordinat'		=> htmlspecialchars($this->input->post('koordinat', true)),
			'id_jenis_zona'		=> htmlspecialchars($this->input->post('id_jenis_zona', true)),
			'keringanantarif'		=> htmlspecialchars($this->input->post('keringanantarif', true)),
			'jarak'		    => htmlspecialchars($this->input->post('jarak_tpa', true)),
			'jenispemilik'	=> htmlspecialchars(strtoupper($this->input->post('jenispemilik', true))),
			'kode_layanan'			=> $kode_layanan,
			'layanan_blud'		=> $layanan_blud,
			'kecamatan'		=> $kecamatan,
			'flagproses'	=> '0',
			'nominal'		=> htmlspecialchars($this->input->post('nominal', true)),
			'saldorupiah'	=> htmlspecialchars(0),
			'saldotonase'	=> htmlspecialchars(0),
			'status'		=> htmlspecialchars($this->input->post('statuswr', true)),
			'maxberat'		=> htmlspecialchars($this->input->post('maxberat', true)),
			'blockportal'	=> htmlspecialchars($this->input->post('blockportal', true)),
			'maxritasi'	=> htmlspecialchars($this->input->post('maxritasi', true)),
			//'idtarif'	=> htmlspecialchars($this->input->post('idtarif', true)),
		);
		$this->db->insert('wajibretribusi', $field);

		$fieldkalkulator = array(
			'idva'								=> $idva,
			'tarif_kk'							=> '0',
			'jml_kk'							=> '0',
			'retribusi'							=> '0',
			'jml_jiwa_kk'						=> '0',
			'jml_seluruh_jiwa'					=> '0',
			'timbulan_sampah_jiwa'				=> '0.54',
			'timbulan_sampah_hari'				=> '0',
			'kewajiban_pengelolaan'				=> '0.3',
			'jml_kewajiban_pengelolaan'			=> '0',
			'jml_timbulan_sampah'				=> '0',
			'jml_hari'							=> '30',
			'jml_timbulan_sampah_pengelolaan'	=> '0',
			'konversi'							=> '300',
			'jml_kubikasi'						=> '0',
			'ambang_kubikasi'					=> '10',
			'asumsi_pengangkutan'				=> '0',
			'asumsi_jml_minggu'					=> '4',
			'asumsi_jml_pelayanan'				=> '0',
			'ritasi'							=> '0'
		);
		$this->db->insert('kalkulator', $fieldkalkulator);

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

	public function viewKalkulator()
	{
		$id = $this->input->get('id');
		$this->db->select('wajibretribusi.namapemilik,wajibretribusi.alamat,kalkulator.*');
		$this->db->from('kalkulator');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = kalkulator.idva');
		$this->db->where('kalkulator.idva', $id);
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
			'layanan_kk'			=> htmlspecialchars($this->input->post('layanan_kk', true)),
			'layanan_lain'			=> htmlspecialchars($this->input->post('layanan_lain', true)),
			'contactperson' => htmlspecialchars(strtoupper($this->input->post('cp', true))),
			'jabatan_cp'    => htmlspecialchars(strtoupper($this->input->post('jabatan_cp', true))),
			'jenis_kelembagaan' => htmlspecialchars(strtoupper($this->input->post('jenis_kelembagaan', true))),
			'nama_kelembagaan' => htmlspecialchars(strtoupper($this->input->post('nama_kelembagaan', true))),
			'koordinat'		=> htmlspecialchars($this->input->post('koordinat', true)),
			'jenispemilik'	=> htmlspecialchars(strtoupper($this->input->post('jenispemilik', true))),
			'kode_layanan'			=> htmlspecialchars($this->input->post('kode_layanan', true)),
			'layanan_blud'		=> htmlspecialchars($this->input->post('layanan_blud', true)),
			'kecamatan'		=> htmlspecialchars($this->input->post('kecamatan', true)),
			'nominal'		=> (double) $this->input->post('nominal', true),
			'status'		=> htmlspecialchars($this->input->post('statuswr', true)),
			'maxberat'		=> (double) $this->input->post('maxberat', true),
			'blockportal'	=> htmlspecialchars($this->input->post('blockportal', true)),
			'maxritasi'		=> (integer) $this->input->post('maxritasi', true),
			'id_jenis_zona'		=> (integer) $this->input->post('id_jenis_zona', true),
			// 'idtarif'		=> htmlspecialchars($this->input->post('idtarif', true)),
			'keringanantarif'		=> (integer) $this->input->post('keringanantarif', true),
			'jarak'		    => (double) $this->input->post('jarak_tpa', true),
		);
		$this->db->where('id', $id);
		$this->db->update('wajibretribusi', $field);
		return array(
			'result'   => true,
			'message'  => 'Berhasil Ubah Data Wajib Retribusi'
		);
	}

	public function updateKalkulator()
	{
		$id = $this->input->post('id');
		$field = array(
			'tarif_kk'			=> htmlspecialchars($this->input->post('tarif_kk', true)),
			'jml_kk'			=> htmlspecialchars($this->input->post('jml_kk', true)),
			'retribusi'			=> htmlspecialchars($this->input->post('retribusi', true)),
			'jml_jiwa_kk'			=> htmlspecialchars($this->input->post('jml_jiwa_kk', true)),
			'jml_seluruh_jiwa'			=> htmlspecialchars($this->input->post('jml_seluruh_jiwa', true)),
			'timbulan_sampah_jiwa'			=> htmlspecialchars($this->input->post('timbulan_sampah_jiwa', true)),
			'timbulan_sampah_hari'			=> htmlspecialchars($this->input->post('timbulan_sampah_hari', true)),
			'kewajiban_pengelolaan'			=> htmlspecialchars($this->input->post('kewajiban_pengelolaan', true)),
			'jml_kewajiban_pengelolaan'			=> htmlspecialchars($this->input->post('jml_kewajiban_pengelolaan', true)),
			'jml_timbulan_sampah'			=> htmlspecialchars($this->input->post('jml_timbulan_sampah', true)),
			'jml_hari'			=> htmlspecialchars($this->input->post('jml_hari', true)),
			'jml_timbulan_sampah_pengelolaan'			=> htmlspecialchars($this->input->post('jml_timbulan_sampah_pengelolaan', true)),
			'konversi'			=> htmlspecialchars($this->input->post('konversi', true)),
			'jml_kubikasi'			=> htmlspecialchars($this->input->post('jml_kubikasi', true)),
			'ambang_kubikasi'			=> htmlspecialchars($this->input->post('ambang_kubikasi', true)),
			'asumsi_pengangkutan'			=> htmlspecialchars($this->input->post('asumsi_pengangkutan', true)),
			'asumsi_jml_minggu'			=> htmlspecialchars($this->input->post('asumsi_jml_minggu', true)),
			'asumsi_jml_pelayanan'			=> htmlspecialchars($this->input->post('asumsi_jml_pelayanan', true)),
			'ritasi'			=> htmlspecialchars($this->input->post('ritasi', true)),
		);
		$this->db->where('id', $id);
		$this->db->update('kalkulator', $field);

		$fieldkalkulator = array(
			'idva'								=> htmlspecialchars($this->input->post('virtual', true)),
			'tarif_kk'			=> htmlspecialchars($this->input->post('tarif_kk', true)),
			'jml_kk'			=> htmlspecialchars($this->input->post('jml_kk', true)),
			'retribusi'			=> htmlspecialchars($this->input->post('retribusi', true)),
			'jml_jiwa_kk'			=> htmlspecialchars($this->input->post('jml_jiwa_kk', true)),
			'jml_seluruh_jiwa'			=> htmlspecialchars($this->input->post('jml_seluruh_jiwa', true)),
			'timbulan_sampah_jiwa'			=> htmlspecialchars($this->input->post('timbulan_sampah_jiwa', true)),
			'timbulan_sampah_hari'			=> htmlspecialchars($this->input->post('timbulan_sampah_hari', true)),
			'kewajiban_pengelolaan'			=> htmlspecialchars($this->input->post('kewajiban_pengelolaan', true)),
			'jml_kewajiban_pengelolaan'			=> htmlspecialchars($this->input->post('jml_kewajiban_pengelolaan', true)),
			'jml_timbulan_sampah'			=> htmlspecialchars($this->input->post('jml_timbulan_sampah', true)),
			'jml_hari'			=> htmlspecialchars($this->input->post('jml_hari', true)),
			'jml_timbulan_sampah_pengelolaan'			=> htmlspecialchars($this->input->post('jml_timbulan_sampah_pengelolaan', true)),
			'konversi'			=> htmlspecialchars($this->input->post('konversi', true)),
			'jml_kubikasi'			=> htmlspecialchars($this->input->post('jml_kubikasi', true)),
			'ambang_kubikasi'			=> htmlspecialchars($this->input->post('ambang_kubikasi', true)),
			'asumsi_pengangkutan'			=> htmlspecialchars($this->input->post('asumsi_pengangkutan', true)),
			'asumsi_jml_minggu'			=> htmlspecialchars($this->input->post('asumsi_jml_minggu', true)),
			'asumsi_jml_pelayanan'			=> htmlspecialchars($this->input->post('asumsi_jml_pelayanan', true)),
			'ritasi'			=> htmlspecialchars($this->input->post('ritasi', true)),
			'tgl_input'			=> gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
		);
		$this->db->insert('kalkulator_report', $fieldkalkulator);

		return array(
			'result'   => true,
			'message'  => 'Berhasil Ubah Data Kalkulator Wajib Retribusi'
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

	public function getTarif()
	{
		$this->db->select('*');
		$this->db->from('tarif');
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
		$query = $this->db->get()->result_array();
	}

	public function filter_approval($search, $limit, $start)
	{
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->group_start();
		$this->db->like('id', $search);
		$this->db->or_like('namapemilik', $search);
		$this->db->or_like('alamat', $search);
		$this->db->or_like('email', $search);
		$this->db->or_like('telp', $search);
		$this->db->or_like('contactperson', $search);
		$this->db->or_like('jenispemilik', $search);
		$this->db->or_like('idva', $search);
		$this->db->or_like('kecamatan', $search);
		$this->db->group_end();
		$this->db->where('flagproses', "0");
		$this->db->limit($limit, $start);
		$this->db->order_by('idva', 'ASC');
		return $this->db->get();
	}

	public function count_all_approval()
	{
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->where('flagproses', "0");
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter_approval($search)
	{
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->group_start();
		$this->db->like('id', $search);
		$this->db->or_like('namapemilik', $search);
		$this->db->or_like('alamat', $search);
		$this->db->or_like('email', $search);
		$this->db->or_like('telp', $search);
		$this->db->or_like('contactperson', $search);
		$this->db->or_like('jenispemilik', $search);
		$this->db->or_like('idva', $search);
		$this->db->or_like('kecamatan', $search);
		$this->db->group_end();
		$this->db->where('flagproses', "0");
		return $this->db->get()->num_rows();
	}

	public function updateStatus()
	{
		$id = $this->input->post('id_approval');
		$field = array(
			'flagproses'		=> htmlspecialchars($this->input->post('flagproses', true)),
		);
		$this->db->where('id', $id);
		$this->db->update('wajibretribusi', $field);
		return true;
	}

	public function get_saldo_by_idpemilik($idpemilik)
	{
		$sql = "SELECT SUM(amount_in) - SUM(amount_out) as saldo from mutasi where idpemilik=?";

		$results = $this->db->query($sql, [$idpemilik])->result();

		return (float) $results[0]->saldo;
	}
}
