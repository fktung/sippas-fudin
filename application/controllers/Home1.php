<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		is_logged_in();
		$this->load->library('form_validation');
		$this->load->model('Mhome', 'home');
	}

	public function index()
	{
		$data['title'] = "DLHK | HOME ";
		$data['title1'] = "Dashboard";
		$data['dashboard'] = "Selamat Datang";
		$data['breadcrumb'] = "Selamat Datang";
		$lunas = $this->home->getTagihanlunas();
		foreach ($lunas->result() as $d) {
			$data['lunas'] = number_format($d->total, 0, ',', '.');
		}
		$belum = $this->home->getTagihanbelum();
		foreach ($belum->result() as $d) {
			$data['belum'] = number_format($d->total, 0, ',', '.');
		}
		$akhir = $this->home->getTagihanakhir();
		foreach ($akhir->result() as $d) {
			$data['akhir'] = number_format($d->total, 0, ',', '.');
		}
		$this->load->view('v_home', $data);
	}
}
