<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tagihan extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		//is_logged_in();
		$this->load->library('form_validation');
		$this->load->model('Mtagihan', 'tagihan');
		$this->load->model('Mtrayektruck', 'trayek');
		$this->load->model('Mhome', 'home');
	}

	function getva()
	{
		if (isset($_GET['term'])) {
			$result = $this->tagihan->cariVa($_GET['term']);
			if (count($result) > 0) {
				foreach ($result as $row)
					$arr_result[] = array(
						'idva'  => $row->idva,
						'value'	=> $row->idva,
						'label' => $row->idva,
					);
				echo json_encode($arr_result);
			}
		}
	}

	public function index()
	{
		$data['title'] = "DLHK | Tagihan ";
		$data['title1'] = "Tagihan";
		$data['dashboard'] = "Tagihan";
		$data['headtable'] = "Data Tagihan";
		$data['tahun'] = $this->tagihan->getTahun();
		$data['bulan'] = $this->tagihan->getBulan();
		$data['kecamatan'] = $this->trayek->getKecamatan();
		$lunas = $this->home->getTagihanlunas();
		foreach ($lunas->result() as $d) {
			$data['lunas'] = number_format($d->total, 0, ',', '.');
		}
		$belum = $this->home->getTagihanbelum();
		foreach ($belum->result() as $d) {
			$data['belum'] = number_format($d->total, 0, ',', '.');
		}
		$akhir = $this->home->getTagihanakhir();
		foreach ($akhir->result() as $d) {
			$data['akhir'] = number_format($d->total, 0, ',', '.');
		}
		$this->load->view('master/v_tagihan', $data);
	}

	public function tampiltagihan()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->tagihan->count_all();
		$sql_data	= $this->tagihan->filter($search, $limit, $start);
		$sql_filter = $this->tagihan->count_filter($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'			=>	$no++,
					'virtual'		=>	$d->nova,
					'nama'			=>	$d->namapemilik,
					'alamat'		=>	$d->alamat,
					'periode'		=>	$d->periode,
					'jumlahtagihan'	=>	number_format($d->jumlahtagihan, 0, ',', '.'),
					'tglbayar'		=>	$d->tanggalbayar,
					'channel'		=>	$d->channelbank,
					'maxbayar'		=>	date("d-m-Y", strtotime($d->expiredate)),
					'edit' 			=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->id . '"><i class="fa fa-fw fa-edit"> </i></a>',
					'edittagihan'	=>	'<a href="javascript:;" class="btn btn-warning btn-sm item-edittagihan" data="' . $d->id . '"><i class="fa fa-fw fa-edit"> </i></a>',
					'ubahstatus'	=>	'<a href="javascript:;" class="btn btn-info btn-sm item-status" data="' . $d->id . '"><i class="fa fa-fw fa-edit"> </i></a>',
					'delete' 		=>	'<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="' . $d->id . '"><i class="fa fa-fw fa-trash"> </i></a>'
				);
			}
		} else {
			$data = array();
		}

		$result = array(
			'draw' => $draw,
			'recordsTotal' => $sql_total,
			'recordsFiltered' => $sql_filter,
			'data' => $data
		);
		echo json_encode($result);
	}

	public function tampiltagihanperumahan()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->tagihan->count_all_perumahan();
		$sql_data	= $this->tagihan->filter_perumahan($search, $limit, $start);
		$sql_filter = $this->tagihan->count_filter_perumahan($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'			=>	$no++,
					'virtual'	=>	$d->idva,
					'nama'		=>	$d->namapemilik,
					'alamat'	=>	$d->alamat,
					'jenis'		=>	$d->jenispemilik,
					'nominal'	=>	number_format($d->nominal, 0, ',', '.'),
				);
			}
		} else {
			$data = array();
		}

		$result = array(
			'draw' => $draw,
			'recordsTotal' => $sql_total,
			'recordsFiltered' => $sql_filter,
			'data' => $data
		);
		echo json_encode($result);
	}

	public function tampiltagihaninsidentil()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->tagihan->count_all_insidentil();
		$sql_data	= $this->tagihan->filter_insidentil($search, $limit, $start);
		$sql_filter = $this->tagihan->count_filter_insidentil($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'		=>	$no++,
					'virtual'	=>	$d->idva,
					'nama'		=>	$d->namapemilik,
					'alamat'	=>	$d->alamat,
					'jenis'		=>	$d->jenispemilik,
					'nominal'	=>	number_format($d->nominal, 0, ',', '.'),
					'pilih' 	=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-insidentil" data="' . $d->idva . '"><i class="fa fa-fw fa-share"> </i></a>'
				);
			}
		} else {
			$data = array();
		}

		$result = array(
			'draw' => $draw,
			'recordsTotal' => $sql_total,
			'recordsFiltered' => $sql_filter,
			'data' => $data
		);
		echo json_encode($result);
	}

	public function tampiltagihansingle()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->tagihan->count_all_single();
		$sql_data	= $this->tagihan->filter_single($search, $limit, $start);
		$sql_filter = $this->tagihan->count_filter_single($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'		=>	$no++,
					'virtual'	=>	$d->idva,
					'nama'		=>	$d->namapemilik,
					'alamat'	=>	$d->alamat,
					'jenis'		=>	$d->jenispemilik,
					'nominal'	=>	number_format($d->nominal, 0, ',', '.'),
					'pilih' 	=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-single" data="' . $d->idva . '"><i class="fa fa-fw fa-share"> </i></a>'
				);
			}
		} else {
			$data = array();
		}

		$result = array(
			'draw' => $draw,
			'recordsTotal' => $sql_total,
			'recordsFiltered' => $sql_filter,
			'data' => $data
		);
		echo json_encode($result);
	}

	public function inputtagihan()
	{
		$result = $this->tagihan->addtagihan();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'add';
		}
		echo json_encode($msg);
	}

	public function viewtagihan()
	{
		$result = $this->tagihan->viewtagihan();
		echo json_encode($result);
	}
	
	public function viewtagihanhapus()
	{
		$result = $this->tagihan->viewtagihanhapus();
		echo json_encode($result);
	}

	public function updatetagihan()
	{
		$result = $this->tagihan->updatetagihan();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'update';
		}
		echo json_encode($msg);
	}

	public function updatestatus()
	{
		$result = $this->tagihan->updateStatus();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'update';
		}
		echo json_encode($msg);
	}

	public function deletetagihan()
	{
		$result = $this->tagihan->deletetagihan();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'hapus';
		}
		echo json_encode($msg);
	}

	function getwajibretribusi()
	{
		if (isset($_GET['term'])) {
			$result = $this->tagihan->cariWajibretribusi($_GET['term']);
			if (count($result) > 0) {
				foreach ($result as $row)
					$arr_result[] = array(
						'kode'  => $row->id,
						'nama'  => $row->namapemilik,
						'alamat' => $row->alamat,
						'value'	=> $row->namapemilik,
						'label' => $row->namapemilik,
					);
				echo json_encode($arr_result);
			}
		}
	}

	public function getWajibRetribusi1()
	{
		$nama = $this->input->get('kec');
		$hasil = $this->pemilik->getAllPemilik($nama);
		echo json_encode($hasil);
	}
}
