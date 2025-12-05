<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporantps3r extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		is_logged_in();
		$this->load->library('form_validation');
		$this->load->model('Mtps3r', 'tps3r');
	}

	public function index()
	{
		$data['title'] = "Laporan TPS3R ";
		$data['title1'] = "Laporan TPS3R";
		$data['dashboard'] = "Laporan TPS3R";
		$data['headtable'] = "Data Laporan TPS3R";
		$data['tahun'] = $this->tps3r->getTahun();
		$data['bulan'] = $this->tps3r->getBulan();
		$this->load->view('laporan/v_laporantps3r', $data);
	}

	public function tampillaporantps3r()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->tps3r->count_all_laporan();
		$sql_data	= $this->tps3r->filter_laporan($search, $limit, $start);
		$sql_filter = $this->tps3r->count_filter_laporan($search);


		if ($sql_data->num_rows() > 0) {
			$data = $sql_data->result();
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

	public function laporan1($periode, $status)
	{
		//$bulan  = $this->input->post('bulan');
		//$tahun  = $this->input->post('tahun');
		//$status = $this->input->post('status');
		//$periode = $bulan.'-'.$tahun;	
		$data['laporan'] = $this->tps3r->laporan($periode, $status);
		$data['title'] = "TPA | Laporan tps3r";
		$mpdf = new \Mpdf\Mpdf(['format' => [210, 330], 'margin_top' => 8]);
		$html = $this->load->view('laporan/pdf_tps3r', $data, true);
		$mpdf->AddPage('P');
		$mpdf->WriteHTML($html);
		$mpdf->Output('Reporttps3r.pdf', 'I');
	}

	public function laporan($periode, $status)
	{
		$data['laporan'] = $this->tps3r->laporan($periode, $status);
		$this->load->view('laporan/tps3rpdf', $data);
	}
}
