<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengguna extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		is_logged_in();
		$this->load->library('form_validation');
		$this->load->model('Mpengguna', 'pengguna');
	}

	function getTruck()
	{
		if (isset($_GET['term'])) {
			$result = $this->pengguna->cariTruck($_GET['term']);
			if (count($result) > 0) {
				foreach ($result as $row)
					$arr_result[] = array(
						'idtruck'  	=> $row->idtruck,
						'idva'  	=> $row->idva,
						'sopir'  	=> $row->sopir,
						'value'		=> $row->nopol,
						'label' 	=> $row->nopol,
					);
				echo json_encode($arr_result);
			}
		}
	}

	public function index()
	{
	    $level = $this->session->userdata('level');
	    if($level == 1 ){
    		$data['title1'] = "Pengguna";
    		$data['dashboard'] = "Pengguna DLHK";
	    }else if($level == 3 ){
    		$data['title1'] = "Pengguna";
    		$data['dashboard'] = "Pengguna Sopir";
	    }else if($level == 4 ){
    		$data['title1'] = "Pengguna";
    		$data['dashboard'] = "Pengguna Penerima Jasa Layanan";
	    }else if($level == 11 ){
    		$data['title1'] = "Pengguna";
    		$data['dashboard'] = "Pengguna Verifikator";
	    }else if($level == 12 ){
    		$data['title1'] = "Pengguna";
    		$data['dashboard'] = "Pengguna Outsource";
	    }
		$data['title'] = "DLHK | Pengguna";
		$data['headtable'] = "Data Pengguna";
		$data['penggunadlhk'] = $this->pengguna->getPenggunaDLHK();
		$this->load->view('master/v_pengguna', $data);
	}
	
	public function outsource()
	{
	    $level = $this->session->userdata('level');
        $data['title1'] = "Pengguna Outsource";
    	$data['dashboard'] = "Pengguna Outsource";
		$data['title'] = "DLHK | Pengguna";
		$data['headtable'] = "Data Pengguna";
		$data['penggunadlhk'] = $this->pengguna->getPenggunaDLHK();
		$this->load->view('master/v_pengguna', $data);
	}

	public function tampilpenggunaDLHK()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->pengguna->count_allDLHK();
		$sql_data	= $this->pengguna->filterDLHK($search, $limit, $start);
		$sql_filter = $this->pengguna->count_filterDLHK($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'		=>	$no++,
					'username'	=>	$d->username,
					'nama'		=>	$d->nama,
					'email'		=>	$d->email,
					'hp'		=>	$d->hp,
					'level'		=>	$d->level_name,
					'edit' 		=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->username . '"><i class="fa fa-fw fa-edit"> </i></a>',
					'delete' 	=>	'<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="' . $d->username . '"><i class="fa fa-fw fa-trash"> </i></a>'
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

	public function tampilpenggunaWR()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->pengguna->count_allWR();
		$sql_data	= $this->pengguna->filterWR($search, $limit, $start);
		$sql_filter = $this->pengguna->count_filterWR($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'		=>	$no++,
					'username'	=>	$d->username,
					'nama'		=>	$d->nama,
					'namawr'	=>	$d->namapemilik,
					'hp'		=>	$d->hp,
					'level'		=>	$d->level_name,
					'edit' 		=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->username . '"><i class="fa fa-fw fa-edit"> </i></a>',
					'delete' 	=>	'<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="' . $d->username . '"><i class="fa fa-fw fa-trash"> </i></a>'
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

	public function tampilpenggunaSopir()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->pengguna->count_allSopir();
		$sql_data	= $this->pengguna->filterSopir($search, $limit, $start);
		$sql_filter = $this->pengguna->count_filterSopir($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'		=>	$no++,
					'username'	=>	$d->username,
					'nama'		=>	$d->nama,
					'email'		=>	$d->emailsopir,
					'hp'		=>	$d->hp,
					'level'		=>	$d->level_name,
					'edit' 		=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->username . '"><i class="fa fa-fw fa-edit"> </i></a>',
					'delete' 	=>	'<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="' . $d->username . '"><i class="fa fa-fw fa-trash"> </i></a>'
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

	public function tampilpenggunaOutsource()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->pengguna->count_allOutsource();
		$sql_data	= $this->pengguna->filterOutsource($search, $limit, $start);
		$sql_filter = $this->pengguna->count_filterOutsource($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'		=>	$no++,
					'username'	=>	$d->username,
					'nama'		=>	$d->nama,
					'email'		=>	$d->email,
					'hp'		=>	$d->hp,
					'level'		=>	$d->level_name,
					'edit' 		=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->username . '"><i class="fa fa-fw fa-edit"> </i></a>',
					'delete' 	=>	'<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="' . $d->username . '"><i class="fa fa-fw fa-trash"> </i></a>'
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
	
	public function tampilpenggunaverifikator()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->pengguna->count_allVerifikator();
		$sql_data	= $this->pengguna->filterVerifikator($search, $limit, $start);
		$sql_filter = $this->pengguna->count_filterVerifikator($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'		=>	$no++,
					'username'	=>	$d->username,
					'nama'		=>	$d->nama,
					'email'		=>	$d->email,
					'hp'		=>	$d->hp,
					'level'		=>	$d->level_name,
					'edit' 		=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->username . '"><i class="fa fa-fw fa-edit"> </i></a>',
					'delete' 	=>	'<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="' . $d->username . '"><i class="fa fa-fw fa-trash"> </i></a>'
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

	public function tampiltpst()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->pengguna->count_alltpst();
		$sql_data	= $this->pengguna->filtertpst($search, $limit, $start);
		$sql_filter = $this->pengguna->count_filtertpst($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'		=>	$no++,
					'namapemilik'	=>	$d->namapemilik,
					'alamat'		=>	$d->alamat,
					'kecamatan'		=>	$d->kecamatan,
					'contactperson'	=>	$d->contactperson,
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

	public function inputpenggunadlhk()
	{
		$result = $this->pengguna->addpenggunadlhk();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'add';
		}
		echo json_encode($msg);
	}

	public function inputpenggunawr()
	{
		$result = $this->pengguna->addpenggunaWR();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'add';
		}
		echo json_encode($msg);
	}

	public function inputpenggunasopir()
	{
		$result = $this->pengguna->addpenggunaSOPIR();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'add';
		}
		echo json_encode($msg);
	}

	public function inputpenggunaoutsource()
	{
		$result = $this->pengguna->addpenggunaoutsource();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'add';
		}
		echo json_encode($msg);
	}
	
	public function inputpenggunaverifikator()
	{
		$result = $this->pengguna->addpenggunaverifikator();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'add';
		}
		echo json_encode($msg);
	}

	public function inputtpst()
	{
		$result = $this->pengguna->addtpst();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'add';
		}
		echo json_encode($msg);
	}

	public function viewpengguna()
	{
		$result = $this->pengguna->viewPengguna();
		echo json_encode($result);
	}

	public function viewpenggunawr()
	{
		$result = $this->pengguna->viewPenggunaWR();
		echo json_encode($result);
	}

	public function viewpenggunasopir()
	{
		$result = $this->pengguna->viewPenggunaSOPIR();
		echo json_encode($result);
	}

	public function viewpenggunaos()
	{
		$result = $this->pengguna->viewPenggunaOS();
		echo json_encode($result);
	}
	
	public function viewpenggunaverifikator()
	{
		$result = $this->pengguna->viewPenggunaVerifikator();
		echo json_encode($result);
	}

	public function updatepenggunadlhk()
	{
		$result = $this->pengguna->updatePenggunaDLHK();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'update';
		}
		echo json_encode($msg);
	}

	public function updatepenggunawr()
	{
		$result = $this->pengguna->updatePenggunaWR();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'update';
		}
		echo json_encode($msg);
	}

	public function updatepenggunasopir()
	{
		$result = $this->pengguna->updatePenggunaSOPIR();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'update';
		}
		echo json_encode($msg);
	}

	public function updatepenggunaos()
	{
		$result = $this->pengguna->updatePenggunaOS();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'update';
		}
		echo json_encode($msg);
	}
	
	public function updatepenggunaverifikator()
	{
		$result = $this->pengguna->updatePenggunaVerifikator();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'update';
		}
		echo json_encode($msg);
	}

	public function deletepenggunadlhk()
	{
		$result = $this->pengguna->deletePenggunaDLHK();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'hapus';
		}
		echo json_encode($msg);
	}

	public function deletepenggunaos()
	{
		$result = $this->pengguna->deletePenggunaOS();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'hapus';
		}
		echo json_encode($msg);
	}
	
	public function deletepenggunaverifikator()
	{
		$result = $this->pengguna->deletePenggunaVerifikator();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'hapus';
		}
		echo json_encode($msg);
	}

	public function deletepenggunaostpst()
	{
		$result = $this->pengguna->deletePenggunaOStpst();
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
			$result = $this->pengguna->cariWajibretribusi($_GET['term']);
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

	public function getpenggunatagihan()
	{
		$result = $this->pengguna->viewpenggunaTagihan();
		echo json_encode($result);
	}

	public function getWajibRetribusi1()
	{
		$nama = $this->input->get('kec');
		$hasil = $this->pemilik->getAllPemilik($nama);
		echo json_encode($hasil);
	}
}