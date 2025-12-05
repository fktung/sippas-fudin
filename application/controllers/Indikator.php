<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Indikator extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		//is_logged_in();
		$this->load->library('form_validation');
		$this->load->helper('tanggal_indonesia');
		//$this->load->model('Mpemilik','pemilik');
		$this->load->model('MIndikator', 'indikator');
	}

    public function index()
	{
		$result = $this->indikator->getIndikator();
		echo json_encode($result);
	}
	
	public function getindikator($id)
	{
		$result = $this->indikator->getIndikatorBerat($id);
		echo json_encode($result);
	}

	public function updateberat($id,$berat)
	{
		$result = $this->indikator->updateBerat($id,$berat);
		echo json_encode($result);
	}

    public function updateipaddress($id,$ipaddress)
	{
		$result = $this->indikator->updateIpaddress($id,$ipaddress);
		echo json_encode($result);
	}

	public function getPortal($id)
	{
		$result = $this->indikator->getPortal($id);
		$this->indikator->updateTutupPortal($id);
		echo json_encode($result);
	}


}