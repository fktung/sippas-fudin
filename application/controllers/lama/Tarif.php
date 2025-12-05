<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tarif extends CI_Controller {
	public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
		$this->load->model('Mtarif','tarif');
    }

	public function index()
	{
		$data['title'] = "DLHK | Tarif ";
		$data['dashboard'] = "Tarif";
		$data['headtable'] = "Data Tarif";
		$this->load->view('master/v_tarif',$data);
		
	}
		
	public function tampilTarif()
	{
		$draw 	= $_POST['draw'];		
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];		
		
		$no = ($start==0)? 1:$start+1;		
		
		$sql_total	= $this->tarif->count_all(); 
		$sql_data	= $this->tarif->filter($search, $limit, $start); 
		$sql_filter = $this->tarif->count_filter($search);
		
		
		if($sql_data->num_rows() > 0){
		foreach($sql_data->result() as $d){
		
		$data[] = array(
				'no'		=>	$no++,
				'nama'		=>	$d->namatarif,
				'tarif'		=>	number_format($d->tarif,0,',','.'),
				'tonase'	=>	$d->tonase,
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
	
	public function inputtarif()
    {
        $result = $this->tarif->addTarif();
        $msg['success'] = false;
		$msg['type'] = 'add';
        if ($result) {
            $msg['success'] = true;
        }
        echo json_encode($msg);  
    }
	
	public function viewtarif(){
		$result = $this->tarif->viewTarif();
		echo json_encode($result);
	}
	
	public function updatetarif(){
		$result = $this->tarif->updateTarif();
		$msg['success'] = false;
		$msg['type'] = 'update';
        if ($result) {
            $msg['success'] = true;
        }
        echo json_encode($msg);
	}
	
	public function deletetarif(){
		$result = $this->tarif->deleteTarif();
		$msg['success'] = false;
		$msg['type'] = 'delete';
        if ($result) {
            $msg['success'] = delete;
        }
        echo json_encode($msg);
	}
	
}
