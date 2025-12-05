<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hakakses extends CI_Controller {
	public function __construct()
    {
        parent::__construct();
		is_logged_in();
        $this->load->library('form_validation');
		$this->load->model('Mhakakses','hakses');
    }

	public function index()
	{
		$data['title'] = "DLHK | Hak Akses ";
		$data['title1'] = "Hak Akses";
		$data['dashboard'] = "Hak Akses";
		$data['headtable'] = "Data Hak Akses";
		$this->load->view('master/v_hakakses',$data);
    }
    
    public function tampilhakses()
	{
		$draw 	= $_POST['draw'];		
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];		
		
		$no = ($start==0)? 1:$start+1;		
		
		$sql_total	= $this->hakses->count_all(); 
		$sql_data	= $this->hakses->filter($search, $limit, $start); 
		$sql_filter = $this->hakses->count_filter($search);
		
		
		if($sql_data->num_rows() > 0){
		foreach($sql_data->result() as $d){
		
		$data[] = array(
				'no'		=>	$no++,
				'nama'		=>	$d->level_name,
				'edit' 			=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->level_id . '"><i class="fa fa-fw fa-edit"> </i></a>',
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

	public function edit()
	{
		$result = $this->hakses->addAkses();
		$msg['success'] = $result;
		$msg['type'] = 'add';
		if ($result) {
			$msg['success'] = true;
		}
		echo json_encode($msg);
	}

	public function tampiHakaksesedit()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->hakses->count_all_akses();
		$sql_data	= $this->hakses->filterakses($search, $limit, $start);
		$sql_filter = $this->hakses->count_filter_akses($search);

		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'			=>	$no++,
					'menu_header_name'	=>	$d->menu_header_name.'<input type="hidden" name="menu_header_id[]" value="'.$d->menu_header_id.'">',
					'menu_name'	=>	$d->title.'<input type="hidden" name="sub_id[]" value="'.$d->sub_id.'"><input type="hidden" name="akses[]" value="0">',
					'access' 		=>	($d->access=="YES")?'<input type="checkbox" name="akses_'.$d->sub_id.'" value="1" checked>':'<input type="checkbox" name="akses_'.$d->sub_id.'" value="1">'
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
	
}