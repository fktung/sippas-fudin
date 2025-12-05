<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemilik extends CI_Controller {
	public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
		$this->load->model('Mpemilik','pemilik');
    }

	public function index()
	{
		$data['title'] = "DLHK | Wajib Retribusi ";
		$data['dashboard'] = "Wajib Retribusi";
		$data['headtable'] = "Data Wajib Retribusi";
		$this->load->view('master/v_pemilik',$data);
		
	}
	
	public function getAllPemilik(){
		$nama = $this->input->get('kec');
		$hasil = $this->pemilik->getAllPemilik($nama);
		echo json_encode($hasil);
	}
	
	public function tampilPemilik()
	{
		$draw 	= $_POST['draw'];		
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];		
		
		$no = ($start==0)? 1:$start+1;		
		
		$sql_total	= $this->pemilik->count_all(); 
		$sql_data	= $this->pemilik->filter($search, $limit, $start); 
		$sql_filter = $this->pemilik->count_filter($search);
		
		
		if($sql_data->num_rows() > 0){
		foreach($sql_data->result() as $d){
		
		$data[] = array(
				'no'		=>	$no++,
				'virtual'		=>	$d->idva,
				'nama'		=>	$d->namapemilik,
				'alamat'	=>	$d->alamat,
				'email'		=>	$d->email,
				'telpon'	=>	$d->telp,
				'cp'		=>	$d->contactperson,
				'jenis'		=>	$d->jenispemilik,
				'saldo'		=>	$d->saldorupiah,
				'tonase'	=>	$d->saldotonase,
				'edit' 		=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="'.$d->id.'"><i class="fa fa-fw fa-edit"> </i></a>',
				'delete' 	=>	'<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="'.$d->id.'"><i class="fa fa-fw fa-trash"> </i></a>'
				);
		}
		}else{
			$data = array();
		}
		
		$result = array('draw'=>$draw,
						'recordsTotal'=>$sql_total,
						'recordsFiltered'=>$sql_filter,
						'data'=>$data);
        echo json_encode($result);
		
	}
	
	public function inputpemilik()
    {
        $result = $this->pemilik->addPemilik();
        $msg['success'] = false;
		$msg['type'] = 'add';
        if ($result) {
            $msg['success'] = true;
        }
        echo json_encode($msg);  
    }
	
	public function viewpemilik(){
		$result = $this->pemilik->viewPemilik();
		echo json_encode($result);
	}
	
	public function updatepemilik(){
		$result = $this->pemilik->updatePemilik();
		$msg['success'] = false;
		$msg['type'] = 'update';
        if ($result) {
            $msg['success'] = true;
        }
        echo json_encode($msg);
	}
	
	public function deletepemilik(){
		$result = $this->pemilik->deletePemilik();
		$msg['success'] = false;
		$msg['type'] = 'delete';
        if ($result) {
            $msg['success'] = delete;
        }
        echo json_encode($msg);
	}
	
}
