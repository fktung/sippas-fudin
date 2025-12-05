<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penimbangan extends CI_Controller {
	public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
		$this->load->helper('tanggal_indonesia');
		$this->load->model('Mpemilik','pemilik');
		$this->load->model('Mpenimbangan','penimbangan');
    }

	public function index()
	{
		$data['title'] = "DLHK | Penimbangan ";
		$data['dashboard'] = "Penimbangan";
		$data['headtable'] = "Data Penimbangan";
		$this->load->view('transaksi/v_penimbangan',$data);
		
	}
	
	function get_detaillambung(){
		if (isset($_GET['term'])) {
			$result = $this->penimbangan->cariNolambung($_GET['term']);
			if (count($result) > 0) {
				foreach ($result as $row)
					$arr_result[] = array(
						'nolambung'  => $row->idtruck,
						'namapemilik'  => $row->namapemilik,
						'idpemilik'  => $row->idpemilik,
						'berat'  => $row->beratkosong,
						'jenis'  => $row->jenispemilik,
						'nopol'  => $row->nopol,
						'sopir'  => $row->sopir,
						'value'	=> $row->idtruck,
						'label' => $row->idtruck,
				 );
					echo json_encode($arr_result);
				}
		}
	}
	
	public function getsumbersampah($id){
		$result = $this->penimbangan->getSumbersampah($id);
		
		echo json_encode($result);
	}
	
	public function getindikator(){
		$result = $this->penimbangan->getIndikator();
		echo json_encode($result);
	}
	public function getdatetime(){
		$result = $this->penimbangan->getDateTime();
		echo json_encode($result);
	}
	
	public function tampilPenimbangan()
	{
		$draw 	= $_POST['draw'];		
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];		
		
		$no = ($start==0)? 1:$start+1;		
		
		$sql_total	= $this->penimbangan->count_all(); 
		$sql_data	= $this->penimbangan->filter($search, $limit, $start); 
		$sql_filter = $this->penimbangan->count_filter($search);
		
		
		if($sql_data->num_rows() > 0){
		foreach($sql_data->result() as $d){
		$status;
		if($d->status == 1){
			$status = '<span class="badge badge-success">SELESAI</span>';
		}
		
		$data[] = array(
				'no'		=>	$no++,
				'nama'		=>	$d->namapemilik,
				'nopol'		=>	$d->nopol,
				'tgmasuk'	=>	$d->tanggalmasuk,
				'tonmasuk'	=>	$d->netto,
				'status'	=>	$status,
				'edit' 		=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="'.$d->id.'"><i class="fa fa-fw fa-edit"> </i></a>',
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
	
	public function inputpenimbangan()
    {
        $result = $this->penimbangan->addPenimbangan();
        $msg['success'] = false;
		$msg['type'] = 'add';
        if ($result) {
            $msg['success'] = true;
        }
        echo json_encode($msg);  
    }
	
	public function laporan(){		
	$awal = $this->input->post('tanggalawal');
	$akhir = $this->input->post('tanggalakhir');
	$data['awal'] = $awal;
	$data['akhir'] = $akhir;
	$data['laporan'] = $this->penimbangan->report($awal,$akhir);
	$data['title'] = "TPA | Report Penimbangan";
	$mpdf = new \Mpdf\Mpdf(['format' => [210, 330],'margin_top' => 8]);
	$html = $this->load->view('laporan/pdf_penimbangan',$data,true);
	$mpdf->AddPage('P');
	$mpdf->WriteHTML($html);
	$mpdf->Output('ReportPenimbangan'.$awal.'.pdf', 'I');
	}
	
}
