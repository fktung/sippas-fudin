<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Approvaljasalayanan extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		is_logged_in();
		$this->load->library('form_validation');
		$this->load->model('Mwajibretribusi', 'wr');
		$this->load->model('Mtrayektruck', 'trayek');
	}

	public function index()
	{
		$level = $this->session->level;

		$data['title'] = "DLHK | Approval Penerima Jasa Layanan ";
		$data['title1'] = "Approval Penerima Jasa";
		$data['dashboard'] = "Approval Penerima Jasa Layanan";
		$data['headtable'] = "Data Approval Penerima Jasa Layanan";
		$data['kecamatan'] = $this->trayek->getKecamatan();
		$data['tarif'] = $this->wr->getTarif();
		$this->load->view('master/v_approval_penerimajasa', $data);
	}

	public function tampilwr()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->wr->count_all_approval();
		$sql_data	= $this->wr->filter_approval($search, $limit, $start);
		$sql_filter = $this->wr->count_filter_approval($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {
				if ($d->flagproses == '1') {
					$flag = '<span class="badge badge-success">ACTIVE</span>';
				} else {
					$flag = '<span class="badge badge-warning">PENDING</span>';
				}

				$data[] = array(
					'no'		=>	$no++,
					'virtual'	=>	$d->idva,
					'nama'		=>	$d->namapemilik,
					'alamat'	=>	$d->alamat,
					'email'		=>	$d->email,
					'telpon'	=>	$d->telp,
					'cp'		=>	$d->contactperson,
					'jenis'		=>	$d->jenispemilik,
					'nominal'	=>	number_format($d->saldorupiah, 0, ',', '.'),
					'tagihan'	=>	$flag,
					'edit' 		=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->id . '"><i class="fa fa-fw fa-edit"> </i></a>',
					'approval' 		=>	'<a href="javascript:;" class="btn btn-success btn-sm item-approval" data="' . $d->id . '"><i class="fa fa-fw fa-check-square"> </i></a>',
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
		$result = $this->wr->updateStatus();
		$msg['success'] = false;
		$msg['type'] = 'update';
		if ($result) {
			$msg['success'] = true;
		}
		echo json_encode($msg);
	}
}