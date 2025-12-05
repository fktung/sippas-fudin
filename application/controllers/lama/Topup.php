<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Topup extends CI_Controller {
	public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
		$this->load->helper('tanggal_indonesia');
		$this->load->model('Mtarif','tarif');
		$this->load->model('Mtopup','topup');
		$this->load->model('Mpemilik','pemilik');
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

	public function index()
	{
		$data['title'] = "DLHK | Top Up ";
		$data['dashboard'] = "Top Up";
		$data['headtable'] = "Data Top Up";
		$data['tarif'] = $this->tarif->getTarif();
		$this->load->view('transaksi/v_topup',$data);
		
	}
		
	public function tampilTopup()
	{
		$draw 	= $_POST['draw'];		
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];		
		
		$no = ($start==0)? 1:$start+1;		
		
		$sql_total	= $this->topup->count_all(); 
		$sql_data	= $this->topup->filter($search, $limit, $start); 
		$sql_filter = $this->topup->count_filter($search);
		
		
		if($sql_data->num_rows() > 0){
		foreach($sql_data->result() as $d){
		
		$data[] = array(
				'no'		=>	$no++,
				'nama'		=>	$d->namapemilik,
				'tarif'		=>	number_format($d->jumlahbayar,0,',','.'),
				'tonase'	=>	$d->tonase,
				'tanggal'	=>	$d->tanggal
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
	
	public function inputtopup()
    {
        $result = $this->topup->addTopup();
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
	$data['laporan'] = $this->topup->report($awal,$akhir);
	$data['title'] = "TPA | Report Topup";
	$mpdf = new \Mpdf\Mpdf(['format' => [210, 330],'margin_top' => 8]);
	$html = $this->load->view('laporan/pdf_topup',$data,true);
	$mpdf->AddPage('P');
	$mpdf->WriteHTML($html);
	$mpdf->Output('ReportTopup'.$awal.'.pdf', 'I');
	}
	
}
