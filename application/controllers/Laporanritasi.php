<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporanritasi extends CI_Controller {
	public function __construct()
    {
        parent::__construct();
		is_logged_in();
        $this->load->library('form_validation');
		$this->load->helper('tanggal_indonesia');
		//$this->load->model('Mpemilik','pemilik');
		$this->load->model('Mritasi','ritasi');
    }

	public function index()
	{
		$data['title'] = "DLHK | Laporan Ritasi ";
		$data['title1'] = "Laporan Ritasi";
		$data['dashboard'] = "Laporan Ritasi";
		$data['headtable'] = "Laporan Ritasi";
		$this->load->view('laporan/v_laporanritasi',$data);
		
	}
	
	public function tampilRitasi()
	{
		$sql_data	= $this->ritasi->filter(); 
		
		$result = array('data' => $sql_data);
		
        echo json_encode($result);
	}
	
}