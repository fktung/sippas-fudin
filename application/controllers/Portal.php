<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Portal extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		is_logged_in();
		$this->load->library('form_validation');
		$this->load->helper('tanggal_indonesia');
		$this->load->model('MIndikator', 'indikator');
	}

	public function index()
	{
		$data['title'] = "DLHK | Portal ";
		$data['title1'] = "Data Portal";
		$data['dashboard'] = "Data Portal";
		$data['headtable'] = "Data Portal";
		$this->load->view('master/v_portal', $data);
	}

    public function bukaportalmasuk()
	{
		$data['title'] = "DLHK | Portal ";
		$data['title1'] = "Data Portal";
		$data['dashboard'] = "Data Portal";
		$data['headtable'] = "Data Portal";
        $this->indikator->updateBukaPortalMasuk();
		$this->load->view('master/v_portal', $data);
	}

    public function bukaportalkeluar()
	{
		$data['title'] = "DLHK | Portal ";
		$data['title1'] = "Data Portal";
		$data['dashboard'] = "Data Portal";
		$data['headtable'] = "Data Portal";
        $this->indikator->updateBukaPortalKeluar();
		$this->load->view('master/v_portal', $data);
	}
}