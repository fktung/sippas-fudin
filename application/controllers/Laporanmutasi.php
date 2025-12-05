<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporanmutasi extends CI_Controller {
	public function __construct()
    {
        parent::__construct();
		is_logged_in();
        $this->load->library('form_validation');
		$this->load->helper('tanggal_indonesia');
		//$this->load->model('Mpemilik','pemilik');
		$this->load->model('Mmutasi','mutasi');
		$this->load->model('Mtagihan','tagihan');
    }

	public function index()
	{
		$data['title'] = "DLHK | Laporan Mutasi ";
		$data['title1'] = "Laporan Mutasi";
		$data['dashboard'] = "Laporan Mutasi";
		$data['headtable'] = "Laporan Mutasi";
		$this->load->view('laporan/v_laporanmutasi',$data);
		
	}
	
	public function tampilMutasi()
	{
		$sql_data	= $this->mutasi->filter(); 
		
		$result = array('data' => $sql_data);
		
        echo json_encode($result);
	}
	
}