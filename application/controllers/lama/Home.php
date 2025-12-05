<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
	public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
		$this->load->model('Mpemilik','pemilik');
    }

	public function index()
	{
		$data['title'] = "DLHK | HOME ";
		$data['dashboard'] = "Selamat Datang";
		$data['breadcrumb'] = "Selamat Datang";
		$this->load->view('v_home',$data);
	}
	
}
