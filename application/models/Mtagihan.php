<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mtagihan extends CI_Model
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

	function cariVa($kode)
	{
		$this->db->select('*');
		$this->db->like('idva', $kode, 'both');
		//$this->db->like('namapemilik', $kode , 'both');
		$this->db->order_by('idva', 'ASC');
		$this->db->limit(20);
		return $this->db->get('wajibretribusi')->result();
	}

	public function filter($search, $limit, $start)
	{
		$status = $this->input->post('statusbidang');
		$kecamatan = $this->input->post('kecamatan');
		$periode = $this->input->post('periode');
		$this->db->select('*');
		$this->db->from('tagihan');
		$this->db->group_start();
		$this->db->like('id', $search);
		$this->db->or_like('nova', $search);
		$this->db->or_like('namapemilik', $search);
		$this->db->group_end();
		if ($kecamatan != '0') {
			$this->db->where('kecamatan', $kecamatan);
		}
		if ($status == '1') {
			$this->db->where('kode !=', 22);
			$this->db->where('kode !=', 33);
		} else if ($status == '22') {
			$this->db->where('kode', $status);
		} else if ($status == '33') {
			$this->db->where('kode', $status);
		}

		$this->db->where('periode', $periode);
		$this->db->where('status', 'BELUM');
		$this->db->limit($limit, $start);
		$this->db->order_by('id', 'ASC');
		return $this->db->get();
	}

	public function count_all()
	{
		$status = $this->input->post('statusbidang');
		$kecamatan = $this->input->post('kecamatan');
		$periode = $this->input->post('periode');
		$this->db->select('*');
		$this->db->from('tagihan');
		if ($kecamatan != '0') {
			$this->db->where('kecamatan', $kecamatan);
		}
		if ($status == '1') {
			$this->db->where('kode !=', 22);
			$this->db->where('kode !=', 33);
		} else if ($status == '22') {
			$this->db->where('kode', $status);
		} else if ($status == '33') {
			$this->db->where('kode', $status);
		}

		$this->db->where('periode', $periode);
		$this->db->where('status', 'BELUM');
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter($search)
	{
		$status = $this->input->post('statusbidang');
		$kecamatan = $this->input->post('kecamatan');
		$periode = $this->input->post('periode');
		$this->db->select('*');
		$this->db->from('tagihan');
		$this->db->group_start();
		$this->db->like('id', $search);
		$this->db->or_like('nova', $search);
		$this->db->or_like('namapemilik', $search);
		$this->db->group_end();
		if ($kecamatan != '0') {
			$this->db->where('kecamatan', $kecamatan);
		}
		if ($status == '1') {
			$this->db->where('kode !=', 22);
			$this->db->where('kode !=', 33);
		} else if ($status == '22') {
			$this->db->where('kode', $status);
		} else if ($status == '33') {
			$this->db->where('kode', $status);
		}

		$this->db->where('periode', $periode);
		$this->db->where('status', 'BELUM');
		return $this->db->get()->num_rows();
	}

	public function filter_perumahan($search, $limit, $start)
	{
		$kecamatan = $this->input->post('kecamatan');
		$kode = '22';
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->group_start();
		$this->db->or_like('namapemilik', $search);
		$this->db->or_like('alamat', $search);
		$this->db->or_like('jenispemilik', $search);
		$this->db->or_like('idva', $search);
		$this->db->or_like('kecamatan', $search);
		$this->db->group_end();
		$this->db->where('kode', $kode);
		$this->db->where('kecamatan', $kecamatan);
		$this->db->limit($limit, $start);
		$this->db->order_by('id', 'ASC');
		return $this->db->get();
	}

	public function count_all_perumahan()
	{
		$kecamatan = $this->input->post('kecamatan');
		$kode = '22';
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->where('kode', $kode);
		$this->db->where('kecamatan', $kecamatan);
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter_perumahan($search)
	{
		$kecamatan = $this->input->post('kecamatan');
		$kode = '22';
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->group_start();
		$this->db->or_like('namapemilik', $search);
		$this->db->or_like('alamat', $search);
		$this->db->or_like('jenispemilik', $search);
		$this->db->or_like('idva', $search);
		$this->db->or_like('kecamatan', $search);
		$this->db->group_end();
		$this->db->where('kode', $kode);
		$this->db->where('kecamatan', $kecamatan);
		return $this->db->get()->num_rows();
	}

	public function filter_insidentil($search, $limit, $start)
	{
		$kode = '33';
		$flag = '1';
		$status = 'PIUTANG';
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->group_start();
		$this->db->or_like('namapemilik', $search);
		$this->db->or_like('alamat', $search);
		$this->db->or_like('jenispemilik', $search);
		$this->db->or_like('idva', $search);
		$this->db->or_like('kecamatan', $search);
		$this->db->group_end();
		$this->db->where('kode', $kode);
		$this->db->where('flagproses', $flag);
		//$this->db->where('status', $status);
		$this->db->limit($limit, $start);
		$this->db->order_by('kecamatan', 'ASC');
		return $this->db->get();
	}

	public function count_all_insidentil()
	{
		$kode = '33';
		$flag = '1';
		$status = 'PIUTANG';
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->where('kode', $kode);
		$this->db->where('flagproses', $flag);
		//$this->db->where('status', $status);
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter_insidentil($search)
	{
		$kode = '33';
		$flag = '1';
		$status = 'PIUTANG';
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->group_start();
		$this->db->or_like('namapemilik', $search);
		$this->db->or_like('alamat', $search);
		$this->db->or_like('jenispemilik', $search);
		$this->db->or_like('idva', $search);
		$this->db->or_like('kecamatan', $search);
		$this->db->group_end();
		$this->db->where('kode', $kode);
		$this->db->where('flagproses', $flag);
		//$this->db->where('status', $status);
		return $this->db->get()->num_rows();
	}

	public function filter_single($search, $limit, $start)
	{
		$flag = '1';
		$status = 'NONTITIKANGKUT';
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->group_start();
		$this->db->or_like('namapemilik', $search);
		$this->db->or_like('alamat', $search);
		$this->db->or_like('jenispemilik', $search);
		$this->db->or_like('idva', $search);
		$this->db->or_like('kecamatan', $search);
		$this->db->group_end();
		$this->db->where('flagproses', $flag);
		$this->db->where('status', $status);
		$this->db->limit($limit, $start);
		$this->db->order_by('kecamatan', 'ASC');
		return $this->db->get();
	}

	public function count_all_single()
	{
		$flag = '1';
		$status = 'PIUTANG';
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->where('flagproses', $flag);
		$this->db->where('status', $status);
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter_single($search)
	{
		$flag = '1';
		$status = 'PIUTANG';
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->group_start();
		$this->db->or_like('namapemilik', $search);
		$this->db->or_like('alamat', $search);
		$this->db->or_like('jenispemilik', $search);
		$this->db->or_like('idva', $search);
		$this->db->or_like('kecamatan', $search);
		$this->db->group_end();
		$this->db->where('flagproses', $flag);
		$this->db->where('status', $status);
		return $this->db->get()->num_rows();
	}

	public function addtagihan()
	{
		$tglbayar = htmlspecialchars($this->input->post('tglbayar', true));
		if ($tglbayar == "") {
			$bayar = "";
		} else {
			$bayar = date("Y-m-d", strtotime(htmlspecialchars($this->input->post('tglbayar', true))));
		}
		$field = array(
			'idwajibretribusi'	=> htmlspecialchars(strtoupper($this->input->post('virtual', true))),
			'periode'			=> htmlspecialchars(strtoupper($this->input->post('periode', true))),
			'nova'				=> htmlspecialchars(strtoupper($this->input->post('virtual', true))),
			'jumlahtagihan'		=> htmlspecialchars($this->input->post('jumlahtagihan', true)),
			'status'			=> htmlspecialchars($this->input->post('statusbayar', true)),
			'tanggalbayar' 		=> $bayar,
			'namapemilik'		=> htmlspecialchars(strtoupper($this->input->post('nama1', true))),
			'alamat'			=> htmlspecialchars(strtoupper($this->input->post('alamat1', true)))
		);
		$this->db->insert('tagihan', $field);
		return array(
			'result' => true,
			'message'  => 'Berhasil Input Tagihan'
		);
	}

	public function viewtagihan()
	{
		$id = $this->input->get('id');
		$this->db->select('tagihan.id,tagihan.jumlahtagihan,wajibretribusi.namapemilik,wajibretribusi.idva,wajibretribusi.nominal,SUM(tagihan.jumlahtagihan+wajibretribusi.nominal) as tagihanbaru');
		$this->db->from('tagihan');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = tagihan.nova');
		$this->db->where('tagihan.id', $id);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return false;
		}
	}

	public function viewtagihanhapus()
	{
		$id = $this->input->get('id');
		$this->db->select('*');
		$this->db->from('tagihan');
		//$this->db->join('wajibretribusi', 'wajibretribusi.idva = tagihan.nova');
		$this->db->where('id', $id);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return false;
		}
	}

	public function updatetagihan()
	{
		$id 		= $this->input->post('idtagihan');
		$va 		= $this->input->post('viwa');

		$field = array(
			'nominal'	=> htmlspecialchars(strtoupper($this->input->post('nominalbaru', true)))
		);
		$this->db->where('idva', $va);
		$this->db->update('wajibretribusi', $field);

		$this->db->where('id', $id);
		$this->db->delete('tagihan');

		return array(
			'result'   => true,
			'message'  => 'Berhasil Ubah Tagihan Wajib Retribusi'
		);
	}

	public function updateStatus()
	{
		$id 		= $this->input->post('idtagihan');

		$field = array(
			'status' 		=> 'LUNAS',
			'tanggalbayar' 	=> date("Y-m-d H:i:s", strtotime($this->input->post('tgl_bayar', true))),
			'amount'		=> htmlspecialchars(strtoupper($this->input->post('amount', true)))
		);
		$this->db->where('id', $id);
		$this->db->update('tagihan', $field);

		return array(
			'result'   => true,
			'message'  => 'Berhasil Ubah Status Tagihan'
		);
	}

	public function deletetagihan()
	{
		$id = $this->input->get('id');
		$this->db->where('id', $id);
		$this->db->delete('tagihan');
		return array(
			'result'   => true,
			'message'  => 'Berhasil Hapus Tagihan Wajib Retribusi'
		);
	}

	public function filter_laporan($search, $limit, $start)
	{
		$bulan  = $this->input->post('bulan');
		$tahun  = $this->input->post('tahun');
		$periode = $bulan . '-' . $tahun;
		$this->db->select("tagihan.*,wajibretribusi.maxritasi,
		(select count(*) from penimbangan p 
		where p.idpemilik=wajibretribusi.id AND 
		DATE_FORMAT(p.tanggalmasuk,'%m-%Y')=DATE_FORMAT(NOW(),'%m-%Y'))pemakaianritasi");
		$this->db->from('tagihan');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = tagihan.idwajibretribusi');
		$this->db->group_start();
		$this->db->like('tagihan.id', $search);
		$this->db->or_like('tagihan.nova', $search);
		$this->db->or_like('tagihan.namapemilik', $search);
		$this->db->group_end();
		$this->db->where('tagihan.periode', $periode);
		$this->db->where('tagihan.status', 'BELUM');
		if ($limit != 1) {
			$this->db->limit($limit, $start);
		}
		$this->db->order_by('tanggalbayar', 'DESC');
		//print_r($this->db->last_query());die();
		return $this->db->get();
	}

	public function count_all_laporan()
	{
		$bulan  = $this->input->post('bulan');
		$tahun  = $this->input->post('tahun');
		$periode = $bulan . '-' . $tahun;
		$this->db->select("tagihan.*,wajibretribusi.maxritasi,
		(select count(*) from penimbangan p 
		where p.idpemilik=wajibretribusi.id AND 
		DATE_FORMAT(p.tanggalmasuk,'%m-%Y')=DATE_FORMAT(NOW(),'%m-%Y'))pemakaianritasi");
		$this->db->from('tagihan');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = tagihan.idwajibretribusi');
		$this->db->where('tagihan.periode', $periode);
		$this->db->where('tagihan.status', 'BELUM');
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter_laporan($search)
	{
		$bulan  = $this->input->post('bulan');
		$tahun  = $this->input->post('tahun');
		$periode = $bulan . '-' . $tahun;
		$this->db->select("tagihan.*,wajibretribusi.maxritasi,
		(select count(*) from penimbangan p 
		where p.idpemilik=wajibretribusi.id AND 
		DATE_FORMAT(p.tanggalmasuk,'%m-%Y')=DATE_FORMAT(NOW(),'%m-%Y'))pemakaianritasi");
		$this->db->from('tagihan');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = tagihan.idwajibretribusi');
		$this->db->group_start();
		$this->db->like('tagihan.id', $search);
		$this->db->or_like('tagihan.nova', $search);
		$this->db->or_like('tagihan.namapemilik', $search);
		$this->db->group_end();
		$this->db->where('tagihan.periode', $periode);
		$this->db->where('tagihan.status', 'BELUM');
		return $this->db->get()->num_rows();
	}

	public function filter_laporanlunas($search, $limit, $start)
	{
		$awal  = $this->input->post('awal');
		$akhir  = $this->input->post('akhir');
		$this->db->select("tagihan.*,wajibretribusi.maxritasi,
		(select count(*) from penimbangan p 
		where p.idpemilik=wajibretribusi.id AND 
		DATE_FORMAT(p.tanggalmasuk,'%m-%Y')=DATE_FORMAT(tagihan.periodebayar,'%m-%Y'))pemakaianritasi");
		$this->db->from('tagihan');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = tagihan.idwajibretribusi');
		$this->db->group_start();
		$this->db->like('tagihan.id', $search);
		$this->db->or_like('tagihan.nova', $search);
		$this->db->or_like('tagihan.namapemilik', $search);
		$this->db->group_end();
		$this->db->where("date(tagihan.tanggalbayar) BETWEEN '$awal' AND '$akhir'");
// 		$this->db->where('tanggalbayar >=', $awal);
// 		$this->db->where('tanggalbayar <=', $akhir);
		if ($limit != 1) {
			$this->db->limit($limit, $start);
		}
		$this->db->order_by('tanggalbayar', 'ASC');
		return $this->db->get();
	}

	public function count_all_laporanlunas()
	{
		$awal  = $this->input->post('awal');
		$akhir  = $this->input->post('akhir');
		$this->db->select("tagihan.*,wajibretribusi.maxritasi,
		(select count(*) from penimbangan p 
		where p.idpemilik=wajibretribusi.id AND 
		DATE_FORMAT(p.tanggalmasuk,'%m-%Y')=DATE_FORMAT(tagihan.periodebayar,'%m-%Y'))pemakaianritasi");
		$this->db->from('tagihan');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = tagihan.idwajibretribusi');
		$this->db->where("date(tagihan.tanggalbayar) BETWEEN '$awal' AND '$akhir'");
// 		$this->db->where('tanggalbayar >=', $awal);
// 		$this->db->where('tanggalbayar <=', $akhir);
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter_laporanlunas($search)
	{
		$awal  = $this->input->post('awal');
		$akhir  = $this->input->post('akhir');
		$this->db->select("tagihan.*,wajibretribusi.maxritasi,
		(select count(*) from penimbangan p 
		where p.idpemilik=wajibretribusi.id AND 
		DATE_FORMAT(p.tanggalmasuk,'%m-%Y')=DATE_FORMAT(tagihan.periodebayar,'%m-%Y'))pemakaianritasi");
		$this->db->from('tagihan');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = tagihan.idwajibretribusi');
		$this->db->group_start();
		$this->db->like('tagihan.id', $search);
		$this->db->or_like('tagihan.nova', $search);
		$this->db->or_like('tagihan.namapemilik', $search);
		$this->db->group_end();
		$this->db->where("date(tagihan.tanggalbayar) BETWEEN '$awal' AND '$akhir'");
// 		$this->db->where('tanggalbayar >=', $awal);
// 		$this->db->where('tanggalbayar <=', $akhir);
		return $this->db->get()->num_rows();
	}

	public function laporanlunas($awal, $akhir)
	{
		$this->db->select("tagihan.*,wajibretribusi.maxritasi,
		(select count(*) from penimbangan p 
		where p.idpemilik=wajibretribusi.id AND 
		DATE_FORMAT(p.tanggalmasuk,'%m-%Y')=DATE_FORMAT(tagihan.periodebayar,'%m-%Y'))pemakaianritasi");
		$this->db->from('tagihan');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = tagihan.idwajibretribusi');
		$this->db->where("date(tagihan.tanggalbayar) BETWEEN '$awal' AND '$akhir'");
// 		$this->db->where('tanggalbayar >=', $awal);
// 		$this->db->where('tanggalbayar <=', $akhir);
		$this->db->order_by('tagihan.tanggalbayar', 'ASC');
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}

	public function laporan($periode)
	{
		$this->db->select("tagihan.*,wajibretribusi.maxritasi,
		(select count(*) from penimbangan p 
		where p.idpemilik=wajibretribusi.id AND 
		DATE_FORMAT(p.tanggalmasuk,'%m-%Y')=DATE_FORMAT(tagihan.tanggalbayar,'%m-%Y'))pemakaianritasi");
		$this->db->from('tagihan');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = tagihan.idwajibretribusi');
		$this->db->where('tagihan.periode', $periode);
		$this->db->where('tagihan.status', 'BELUM');
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}

	public function testva()
	{

		$field = array(
			'VirtualAccount'	=> htmlspecialchars(strtoupper($this->input->post('VirtualAccount', true))),
			'Nama'				=> htmlspecialchars(strtoupper($this->input->post('Nama', true))),
			'TotalTagihan'		=> htmlspecialchars(strtoupper($this->input->post('TotalTagihan', true))),
			'TanggalExp'		=> htmlspecialchars($this->input->post('TanggalExp', true)),
			'Berita1'			=> htmlspecialchars($this->input->post('Berita1', true)),
			'Berita2'			=> htmlspecialchars($this->input->post('Berita2', true)),
			'Berita3'			=> htmlspecialchars($this->input->post('Berita3', true)),
			'Berita4'			=> htmlspecialchars($this->input->post('Berita4', true)),
			'Berita5'			=> htmlspecialchars($this->input->post('Berita5', true)),
		);
		$this->db->insert('test_va', $field);
		return array(
			'result' => true,
			'message'  => 'Berhasil Input Tagihan'
		);
	}
}