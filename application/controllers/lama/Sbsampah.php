<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sbsampah extends CI_Controller {
	public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
		$this->load->model('Mpemilik','pemilik');
		$this->load->model('Mtruck','truck');
		$this->load->model('Msbsampah','sbsampah');
    }

	public function index()
	{
		$data['title'] = "DLHK | Trayek Truk ";
		$data['dashboard'] = "Trayek Truk";
		$data['headtable'] = "Data Trayek Truk";
		$data['kecamatan'] = $this->sbsampah->getKecamatan();
		$this->load->view('master/v_sbsampah',$data);
		
	}
	
	function get_lambung(){
		if (isset($_GET['term'])) {
			$result = $this->sbsampah->cariNolambung($_GET['term']);
			if (count($result) > 0) {
				foreach ($result as $row)
					$arr_result[] = array(
						'nolambung'  => $row->nolambung,
						'idtruck'  => $row->idtruck,
						'nopol'  => $row->nopol,
						'sopir'  => $row->sopir,
						'value'	=> $row->nolambung,
						'label' => $row->nolambung,
				 );
					echo json_encode($arr_result);
				}
		}
	}
	
	public function tampilSumber()
	{
		$draw 	= $_POST['draw'];		
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];		
		
		$no = ($start==0)? 1:$start+1;		
		
		$sql_total	= $this->sbsampah->count_all(); 
		$sql_data	= $this->sbsampah->filter($search, $limit, $start); 
		$sql_filter = $this->sbsampah->count_filter($search);
		
		
		if($sql_data->num_rows() > 0){
		foreach($sql_data->result() as $d){
		
		$data[] = array(
				'no'		=>	$no++,
				'nama'		=>	$d->namapemilik,
				'sopir'		=>	$d->sopir,
				'nopol'		=>	$d->nopol,
				'kecamatan'	=>	$d->kecamatan,
				'alamat'		=>	$d->alamatsumber,
				'edit' 		=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="'.$d->idsumber.'"><i class="fa fa-fw fa-edit"> </i></a>',
				'delete' 	=>	'<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="'.$d->idsumber.'"><i class="fa fa-fw fa-trash"> </i></a>'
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
	
	public function inputsumber()
    {
        $result = $this->sbsampah->addSumber();
        $msg['success'] = false;
		$msg['type'] = 'add';
        if ($result) {
            $msg['success'] = true;
        }
        echo json_encode($msg);  
    }
	
	public function viewsumber(){
		$result = $this->sbsampah->viewSumber();
		echo json_encode($result);
	}
	
	public function updatesumber(){
		$result = $this->sbsampah->updateSumber();
		$msg['success'] = false;
		$msg['type'] = 'update';
        if ($result) {
            $msg['success'] = true;
        }
        echo json_encode($msg);
	}
	
	public function deletesumber(){
		$result = $this->sbsampah->deleteSumber();
		$msg['success'] = false;
		$msg['type'] = 'delete';
        if ($result) {
            $msg['success'] = delete;
        }
        echo json_encode($msg);
	}
	
}
