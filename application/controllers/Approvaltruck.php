<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Approvaltruck extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		is_logged_in();
		$this->load->library('form_validation');
		$this->load->model('Mwajibretribusi', 'wr');
		$this->load->model('Mtruck', 'truck');
	}

	public function index()
	{
		$data['title'] = "DLHK | Approval Truck ";
		$data['title1'] = "Approval Truck";
		$data['dashboard'] = "Approval Truck";
		$data['headtable'] = "Data Approval Truck";
		$this->load->view('master/v_approvaltruck', $data);
	}

	public function tampilTruck()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->truck->count_all_approval();
		$sql_data	= $this->truck->filter_approval($search, $limit, $start);
		$sql_filter = $this->truck->count_filter_approval($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {
				$status;
				if ($d->statustruck == "PENDING") {
					$status = '<span class="badge badge-warning">' . $d->statustruck . '</span>';
				} else {
					$status = '<span class="badge badge-success">' . $d->statustruck . '</span>';
				}

				$data[] = array(
					'no'		=>	$no++,
					'nolambung'		=>	$d->nolambung,
					'nama'		=>	$d->namapemilik,
					'sopir'		=>	$d->sopir,
					'nopol'		=>	$d->nopol,
					'beratkosong'		=>	$d->beratkosong,
					'status'	=>	$status,
					'edit' 		=>	(($d->statustruck=="PENDING")?'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->idtruck . '"><i class="fa fa-fw fa-edit"> </i></a>':''),
					'delete' 	=>	'<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="' . $d->idtruck . '"><i class="fa fa-fw fa-trash"> </i></a>',
					'uuid' 		=>	'<a href="javascript:;" class="btn btn-info btn-sm item-uuid" data="' . $d->idtruck . '"><i class="fa fa-fw fa-upload"> </i></a>'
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

	public function updatestatus()
	{
		$result = $this->truck->updateStatus();
		$msg['success'] = false;
		$msg['type'] = 'update';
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
}
