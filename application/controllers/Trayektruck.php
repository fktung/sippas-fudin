<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Trayektruck extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		is_logged_in();
		$this->load->library('form_validation');
		$this->load->model('Mwajibretribusi', 'wr');
		$this->load->model('Mtruck', 'truck');
		$this->load->model('Mtrayektruck', 'trayek');
	}

	public function index()
	{
		$data['title'] = "Trayek Truck ";
		$data['title1'] = "Trayek Truck";
		$data['dashboard'] = "Trayek Truck";
		$data['headtable'] = "Data Trayek Truck";
		$data['kecamatan'] = $this->trayek->getKecamatan();
		$this->load->view('master/v_trayektruck', $data);
	}

	function get_lambung()
	{
		if (isset($_GET['term'])) {
			$result = $this->trayek->cariNolambung($_GET['term']);
			if (count($result) > 0) {
				foreach ($result as $row)
					$arr_result[] = array(
						'nolambung'  => $row->nolambung,
						'idtruck'  => $row->idtruck,
						'nopol'  => $row->nopol,
						'sopir'  => $row->sopir,
						'value'	=> $row->nolambung,
						'label' => $row->nolambung ." - ". $row->sopir ." - ". $row->nopol,
					);
				echo json_encode($arr_result);
			}
		}
	}

	function getwajibretribusi()
	{
		if (isset($_GET['term'])) {
			$result = $this->wr->cariWajibretribusi($_GET['term']);
			if (count($result) > 0) {
				foreach ($result as $row)
					$arr_result[] = array(
						'kode'  => $row->id,
						'idva'  => $row->idva,
						'nama'  => $row->namapemilik,
						'pemilik'  => $row->pemilik,
						'email'  => $row->email,
						'alamat' => $row->alamat,
						'kecamatan' => $row->kecamatan,
						'value'	=> $row->namapemilik,
						'label' => $row->namapemilik,
					);
				echo json_encode($arr_result);
			}
		}
	}

	public function tampilTrayek()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->trayek->count_all_nolambung();
		$sql_data	= $this->trayek->filternolambung($search, $limit, $start);
		$sql_filter = $this->trayek->count_filter_nolambung($search);

		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'			=>	$no++,
					'nama'			=>	$d->namapemilik,
					'alamatsumber'		=>	$d->alamatsumber,
					'kecamatan'		=>	$d->kecamatan,
					'beratkosong'	=>	$d->beratkosong,
					'contactperson'	=>	$d->contactperson,
					'delete' 		=>	'<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="' . $d->idtruck . '"><i class="fa fa-fw fa-trash"> </i></a>',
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

	public function tampilSumber()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->trayek->count_all();
		$sql_data	= $this->trayek->filter($search, $limit, $start);
		$sql_filter = $this->trayek->count_filter($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'		=>	$no++,
					'nama'		=>	$d->namapemilik,
					'sopir'		=>	$d->sopir,
					'nopol'		=>	$d->nopol,
					'kecamatan'	=>	$d->kecamatan,
					'alamat'		=>	$d->alamatsumber,
					'edit' 		=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->idsumber . '"><i class="fa fa-fw fa-edit"> </i></a>',
					'delete' 	=>	'<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="' . $d->idsumber . '"><i class="fa fa-fw fa-trash"> </i></a>'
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

	public function inputsumber()
	{
		$result = $this->trayek->addSumber();
		$msg['success'] = false;
		$msg['type'] = 'add';
		if ($result) {
			$msg['success'] = true;
		}
		echo json_encode($msg);
	}

	public function viewsumber()
	{
		$result = $this->trayek->viewSumber();
		echo json_encode($result);
	}

	public function updatesumber()
	{
		$result = $this->trayek->updateSumber();
		$msg['success'] = false;
		$msg['type'] = 'update';
		if ($result) {
			$msg['success'] = true;
		}
		echo json_encode($msg);
	}

	public function deletesumber()
	{
		$result = $this->trayek->deleteSumber();
		$msg['success'] = false;
		$msg['type'] = 'delete';
		if ($result) {
			$msg['success'] = delete;
		}
		echo json_encode($msg);
	}

	public function percobaan()
	{
		$data['title'] = "DLHK | Penimbangan ";
		$this->load->view('transaksi/v_percobaan2', $data);
	}
}