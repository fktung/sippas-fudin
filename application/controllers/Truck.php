<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Truck extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		is_logged_in();
		$this->load->library('form_validation');
		$this->load->model('Mwajibretribusi', 'wr');
		$this->load->model('Mpengguna', 'pengguna');
		$this->load->model('Mtruck', 'truck');
		$this->load->model('Mjeniskendaraan', 'JenisKendaraan');
		$this->load->model('Vtariftruck', 'TarifTruck');
	}

	function get_truck($pemilik)
	{
		if (isset($_GET['term'])) {
			$result = $this->truck->getTruck($_GET['term'], $pemilik);
			if (count($result) > 0) {
				foreach ($result as $row)
					$arr_result[] = array(
						'kode'  => $row->idtruck,
						'nama'  => $row->sopir,
						'nopol'	=> $row->nopol,
						'value'	=> $row->sopir,
						'label' => $row->sopir,
					);
				echo json_encode($arr_result);
			}
		}
	}

	function alltruck()
	{
		$result = $this->truck->getAllTruck();
		if (count($result) > 0) {
			foreach ($result as $row)
				$arr_result[] = array(
					'kode'  => $row->idtruck,
					'label' => $row->sopir . ' (' . $row->nopol . ' - ' . $row->typekendaraan . ')',
					'tpst'  => $row->namapemilik,
					'alamat'  => $row->alamat,
				);
			echo json_encode($arr_result);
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
						'value'	=> $row->namapemilik,
						'label' => $row->namapemilik,
						'jenis' => $row->jenispemilik,
					);
				echo json_encode($arr_result);
			}
		}
	}

	function getsopir()
	{
		if (isset($_GET['term'])) {
			$result = $this->pengguna->cariSopir($_GET['term']);
			if (count($result) > 0) {
				foreach ($result as $row)
					$arr_result[] = array(
						'label'  => $row->nama,
						'value'  => $row->nama,
						'kode'  => $row->username,
					);
				echo json_encode($arr_result);
			}
		}
	}

	public function index()
	{
		$levelid = $this->session->userdata('level');

		$data['title'] = "Data Truck ";
		$data['title1'] = "Truck";
		$data['dashboard'] = "Truck";
		$data['headtable'] = "Data Truck";
		$data['jenis_kendaraan'] = $this->JenisKendaraan->get();

		if (!in_array($levelid, ['4', '5', '6'])) {
			$this->load->view('master/v_truck', $data);
		} else {
			$this->load->view('master/v_truck_view', $data);
		}
	}

	public function tampilTruck()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];
		$orderColIndex = $_POST['order'][0]['column'];
		$orderCol = $_POST['columns'][$orderColIndex]['data'];
		$order = $_POST['order'][0]['dir'];

		if ($orderCol == 'no') $orderCol = 'namapemilik';
		if ($orderCol == 'nolambung') $orderCol = 'cast(nolambung as unsigned)';

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->truck->count_all();
		$sql_data	= $this->truck->filter($search, $limit, $start, $orderCol, $order);
		$sql_filter = $this->truck->count_filter($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {
				$nama_tarif = "";
				$tarif = 0;
				$status = "";

				if ($d->statustruck == "PENDING") {
					$status = '<span class="badge badge-warning">' . $d->statustruck . '</span>';
				} else {
					$status = '<span class="badge badge-success">' . $d->statustruck . '</span>';
				}

				if (!$d->aktif) {
					$status = '<span class="badge badge-warning">TIDAK AKTIF</span>';
				}

				$v_tarif = $this->TarifTruck->view($d->idtruck);
				if ($v_tarif) {
					$nama_tarif = $v_tarif->namatarif;
					$tarif = $v_tarif->tarif;
				}

				$jenis_kendaraan = '';
				if ($d->jenispemilik == 'DLHK') {
					$jenis_kendaraan = $d->jenis_kendaraan;
				}

				$data[] = array(
					'no'			=>	$no++,
					'nolambung'		=>	$d->nolambung,
					'namapemilik'	=>	$d->namapemilik,
					'idva'			=>	$d->idva,
					'kecamatan'		=>	$d->kecamatan,
					'alamat'		=>	$d->alamat,
					'jenispemilik'	=>	$d->jenispemilik,
					'jeniskendaraan'	=>	$d->jeniskendaraan,
					'jenis_kendaraan'	=>	$jenis_kendaraan,
					'sopir'			=>	$d->sopir,
					'username'		=>	$d->username,
					'nopol'			=>	$d->nopol,
					'beratkosong'	=>	$d->beratkosong,
					'uuid'			=>	$d->uuid,
					'uuidtext'		=>	$d->uuid,
					'maxritasi'		=>	$d->maxritasi,
					'pemakaianritasi' =>	$d->pemakaianritasi,
					'sisaritasi'	=> ($d->maxritasi - $d->pemakaianritasi),
					'status'		=>	$status,
					'nama_tarif'	=>	$nama_tarif,
					'tarif'			=>	$tarif,
					'keterangan'	=>	$d->keterangan,
					'aktif'			=>	(bool) $d->aktif,
					'edit' 			=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->idtruck . '" data-toggle="tooltip" data-placement="bottom" title="Edit"><i class="fa fa-fw fa-edit"> </i></a>',
					'delete' 		=>	'<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="' . $d->idtruck . '"><i class="fa fa-fw fa-trash"> </i></a>',
					'activate' 		=>	'<a href="javascript:;" class="btn btn-success btn-sm item-activate" data="' . $d->idtruck . '"><i class="fa fa-fw fa-check" title="Aktifkan"> </i></a>',
					'deactivate' 	=>	'<a href="javascript:;" class="btn btn-danger btn-sm item-deactivate" data="' . $d->idtruck . '"><i class="fa fa-fw fa-times" title="Non Aktifkan"> </i></a>',
					'uuid' 			=>	'<a href="javascript:;" class="btn btn-info btn-sm item-uuid" data="' . $d->idtruck . '"><i class="fa fa-fw fa-upload"> </i></a>'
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

	public function inputtruck()
	{
		$result = $this->truck->addTruck();
		$msg['success'] = false;
		$msg['type'] = 'add';
		if ($result) {
			$msg['success'] = true;
		}
		echo json_encode($msg);
	}

	public function viewtruck()
	{
		$result = $this->truck->viewTruck();
		echo json_encode($result);
	}

	public function updatetruck()
	{
		$result = $this->truck->updateTruck();
		$msg['success'] = false;
		$msg['type'] = 'update';
		if ($result) {
			$msg['success'] = true;
		}
		echo json_encode($msg);
	}

	public function updatetruckuuid()
	{
		$result = $this->truck->updateTruckUUID();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'uuid';
		}
		echo json_encode($msg);
	}

	public function deletetruck()
	{
		$result = $this->truck->deleteTruck();
		$msg['success'] = false;
		$msg['type'] = 'delete';
		if ($result) {
			$msg['success'] = 'delete';
		}
		echo json_encode($msg);
	}

	public function activatetruck()
	{
		$result = $this->truck->activateTruck();
		$msg['success'] = false;
		$msg['type'] = 'activate';
		if ($result) {
			$msg['success'] = 'activate';
		}
		echo json_encode($msg);
	}

	public function deactivatetruck()
	{
		$result = $this->truck->deactivateTruck();
		$msg['success'] = false;
		$msg['type'] = 'activate';
		if ($result) {
			$msg['success'] = 'deactivate';
		}
		echo json_encode($msg);
	}
}
