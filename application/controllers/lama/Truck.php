<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Truck extends CI_Controller {
	public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
		$this->load->model('Mpemilik','pemilik');
		$this->load->model('Mtruck','truck');
    }
	
	function get_autocomplete(){
		if (isset($_GET['term'])) {
			$result = $this->pemilik->cariKode($_GET['term']);
			if (count($result) > 0) {
				foreach ($result as $row)
					$arr_result[] = array(
						'kode'  => $row->id,
						'nama'  => $row->namapemilik,
						'value'	=> $row->namapemilik,
						'label' => $row->namapemilik,
				 );
					echo json_encode($arr_result);
				}
		}
	}
	
	function get_truck($pemilik){
		if (isset($_GET['term'])) {
			$result = $this->truck->getTruck($_GET['term'],$pemilik);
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

	public function index()
	{
		$data['title'] = "DLHK | Truck ";
		$data['dashboard'] = "Truck";
		$data['headtable'] = "Data Truck";
		$this->load->view('master/v_truck',$data);
		
	}
	
	public function tampilTruck()
	{
		$draw 	= $_POST['draw'];		
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];		
		
		$no = ($start==0)? 1:$start+1;		
		
		$sql_total	= $this->truck->count_all(); 
		$sql_data	= $this->truck->filter($search, $limit, $start); 
		$sql_filter = $this->truck->count_filter($search);
		
		
		if($sql_data->num_rows() > 0){
		foreach($sql_data->result() as $d){
		$status;
		if($d->statustruck == "PENDING"){
			$status = '<span class="badge badge-warning">'.$d->statustruck.'</span>';
		}else{
			$status = '<span class="badge badge-success">'.$d->statustruck.'</span>';
		}
		
		$data[] = array(
				'no'		=>	$no++,
				'nama'		=>	$d->namapemilik,
				'sopir'		=>	$d->sopir,
				'nopol'		=>	$d->nopol,
				'volum'		=>	$d->volumetruck,
				'status'	=>	$status,
				'edit' 		=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="'.$d->idtruck.'"><i class="fa fa-fw fa-edit"> </i></a>',
				'delete' 	=>	'<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="'.$d->idtruck.'"><i class="fa fa-fw fa-trash"> </i></a>'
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
	
	public function viewtruck(){
		$result = $this->truck->viewTruck();
		echo json_encode($result);
	}
	
	public function updatetruck(){
		$result = $this->truck->updateTruck();
		$msg['success'] = false;
		$msg['type'] = 'update';
        if ($result) {
            $msg['success'] = true;
        }
        echo json_encode($msg);
	}
	
	public function deletetruck(){
		$result = $this->truck->deleteTruck();
		$msg['success'] = false;
		$msg['type'] = 'delete';
        if ($result) {
            $msg['success'] = delete;
        }
        echo json_encode($msg);
	}
	
}
