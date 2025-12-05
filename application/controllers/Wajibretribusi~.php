<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Wajibretribusi extends CI_Controller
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

		$data['title'] = "DLHK | Wajib Retribusi ";
		$data['title1'] = "Wajib Retribusi";
		$data['dashboard'] = "Wajib Retribusi";
		$data['headtable'] = "Data Wajib Retribusi";
		$data['kecamatan'] = $this->trayek->getKecamatan();
		//if ($level != '3') {
			$this->load->view('master/v_wajibretribusi', $data);
		//} else {
		//	$this->load->view('master/v_wajibretribusitruck', $data);
		//}
	}

	public function tampilwr()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->wr->count_all();
		$sql_data	= $this->wr->filter($search, $limit, $start);
		$sql_filter = $this->wr->count_filter($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {
				if ($d->flagproses == '1') {
					$flag = '<span class="badge badge-warning">REGISTERED</span>';
				} else {
					$flag = '<a href="javascript:;" class="btn btn-warning btn-sm item-tagihan" data="' . $d->id . '"><i class="fa fa-fw fa-upload"> </i></a>';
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
					'nominal'	=>	number_format($d->nominal, 0, ',', '.'),
					'tagihan'	=>	$flag,
					'edit' 		=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->id . '"><i class="fa fa-fw fa-edit"> </i></a>',
					'delete' 	=>	'<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="' . $d->id . '"><i class="fa fa-fw fa-trash"> </i></a>'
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

	public function inputwr()
	{
		$result = $this->wr->addWr();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'add';
		}
		echo json_encode($msg);
	}

	public function viewwr()
	{
		$result = $this->wr->viewWr();
		echo json_encode($result);
	}

	public function updatewr()
	{
		$result = $this->wr->updateWr();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'update';
		}
		echo json_encode($msg);
	}

	public function deletewr()
	{
		$result = $this->wr->deleteWr();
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
					);
				echo json_encode($arr_result);
			}
		}
	}

	public function getwrtagihan()
	{
		$result = $this->wr->viewWRTagihan();
		echo json_encode($result);
	}

	public function getWajibRetribusi1()
	{
		$nama = $this->input->get('kec');
		$hasil = $this->pemilik->getAllPemilik($nama);
		echo json_encode($hasil);
	}
}