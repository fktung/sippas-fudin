<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LaporanTopup extends CI_Controller {
	public function __construct()
    {
        parent::__construct();
		is_logged_in();
        $this->load->library('form_validation');
		$this->load->helper('tanggal_indonesia');
		//$this->load->model('Mpemilik','pemilik');
		$this->load->model('Mtopup','Topup');
    }

	public function index()
	{
		$data['title'] = "DLHK | Laporan Topup ";
		$data['title1'] = "Laporan Topup";
		$data['dashboard'] = "Laporan Topup";
		$data['headtable'] = "Laporan Topup";
		$this->load->view('laporan/v_laporantopup',$data);
		
	}
	
	public function tampilTopup()
	{
		$sql_data	= $this->Topup->filter(); 
		
		$result = array('data' => $sql_data);
		
        echo json_encode($result);
	}
	
}