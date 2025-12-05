<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporanchecklog extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		//is_logged_in();
		$this->load->library('form_validation');
		$this->load->helper('tanggal_indonesia');
		//$this->load->model('Mpemilik','pemilik');
		$this->load->model('Mchecklog', 'checklog');
		$this->load->model('Mtagihan', 'tagihan');
	}

	public function index()
	{
		$data['title'] = "Laporan Checklog ";
		$data['title1'] = "Laporan Checklog";
		$data['dashboard'] = "Laporan Checklog";
		$data['headtable'] = "Laporan Checklog";
		$data['tahun'] = $this->tagihan->getTahun();
		$data['bulan'] = $this->tagihan->getBulan();
		$this->load->view('laporan/v_laporanchecklog', $data);
	}

	public function tampil()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->checklog->count_all_laporan();
		$sql_data	= $this->checklog->filter_laporan($search, $limit, $start);
		$sql_filter = $this->checklog->count_filter_laporan($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {
				$status;
				if ($d->status == 1) {
					$status = '<span class="badge badge-success">SELESAI</span>';
				}

				$data[] = array(
					'no'		=>	$no++,
					'username'		=>	$d->nama,
					'tanggal'		=>	$d->tanggal,
					'koordinat'	=>	'<a href="http://www.google.com/maps/search/' . $d->koordinat . '" target="_blank">Lihat Lokasi</a>',
					'titikangkut'	=>	$d->alamat,
					'status'	=>	$d->status,
					'keterangan'	=>	$d->keterangan,
					'berat'	=>	$d->berat,
					'edit' 		=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->id . '"><i class="fa fa-fw fa-edit"> </i></a>',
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

	public function laporan($awal, $akhir)
	{
		$data['laporan'] = $this->checklog->report($awal, $akhir);
		$this->load->view('laporan/checklogpdf', $data);
	}
}
