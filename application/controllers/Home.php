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

	public function topnetto_harian()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		//$sql_total	= $this->wr->count_netto($idpemilik, $tahunlayanan);
		$sql_data	= $this->home->filternettoharian($search);
		//$sql_filter = $this->wr->count_filternetto($search, $idpemilik, $tahunlayanan);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'		=>	$no++,
					'nama'	=>	$d->namapemilik,
					'netto'	=>	number_format($d->netto, 0, ',', '.'),
				);
			}
		} else {
			$data = array();
		}

		$result = array(
			'draw' => $draw,
			'data' => $data
		);
		echo json_encode($result);
	}

	public function topnetto_bulanan()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		//$sql_total	= $this->wr->count_netto($idpemilik, $tahunlayanan);
		$sql_data	= $this->home->filternettobulanan($search);
		//$sql_filter = $this->wr->count_filternetto($search, $idpemilik, $tahunlayanan);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'		=>	$no++,
					'nama'	=>	$d->namapemilik,
					'netto'	=>	number_format($d->netto, 0, ',', '.'),
				);
			}
		} else {
			$data = array();
		}

		$result = array(
			'draw' => $draw,
			'data' => $data
		);
		echo json_encode($result);
	}

	public function topnetto_tahunan()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		//$sql_total	= $this->wr->count_netto($idpemilik, $tahunlayanan);
		$sql_data	= $this->home->filternettotahunan($search);
		//$sql_filter = $this->wr->count_filternetto($search, $idpemilik, $tahunlayanan);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'		=>	$no++,
					'nama'	=>	$d->namapemilik,
					'netto'	=>	number_format($d->netto, 0, ',', '.'),
				);
			}
		} else {
			$data = array();
		}

		$result = array(
			'draw' => $draw,
			'data' => $data
		);
		echo json_encode($result);
	}
	
	public function chart_bulanan()
	{
	    $data = [];
	    $results = $this->home->getNettoBulanan(date('Y'));
	    for ($i = 1; $i <= 12; $i++) {
	        $month = str_pad($i, 2, '0', STR_PAD_LEFT);
	        $netto = array_filter($results, function($data) use ($month) {
	           return $data->month == $month;
	        });
	        $data[] = (!empty($netto)) ? (integer) array_values($netto)[0]->netto : 0;
	    }
	    
	    $prev_data = [];
	    $results = $this->home->getNettoBulanan(date('Y') - 1);
	    for ($i = 1; $i <= 12; $i++) {
	        $month = str_pad($i, 2, '0', STR_PAD_LEFT);
	        $netto = array_filter($results, function($prev_data) use ($month) {
	           return $prev_data->month == $month;
	        });
	        $prev_data[] = (!empty($netto)) ? (integer) array_values($netto)[0]->netto : 0;
	    }
	   
	    echo json_encode(['data' => $data, 'prev_data' => $prev_data]);
	}
	
	public function chart_pertanggal()
	{
	    list($year, $month) = explode('-', date('Y-m'));
	    
	    $data = [];
	    $label = [];
	    $results = $this->home->getNettoPerTanggal($year . $month);
	    $last_day = cal_days_in_month(CAL_GREGORIAN, (int) $month, $year);
	    for ($i = 1; $i <= $last_day; $i++) {
	        $date = str_pad($i, 2, '0', STR_PAD_LEFT);
	        $netto = array_filter($results, function($data) use ($date) {
	           return $data->date == $date;
	        });
	        $data[] = (!empty($netto)) ? (integer) array_values($netto)[0]->netto : 0;
	        $label[] = $date;
	    }
	    
	    echo json_encode(['data' => $data, 'label' => $label]);
	}
	
	public function chart_3tahun()
	{
	    $start = date('Y') - 1;
	    
	    $data = [];
	    $label = [];
	    $results = $this->home->getNetto3Tahun($start);
	    for ($i = $start; $i <= date('Y'); $i++) {
	        $year = $i;
	        $netto = array_filter($results, function($data) use ($year) {
	           return $data->year == $year;
	        });
	        $data[] = (!empty($netto)) ? (integer) array_values($netto)[0]->netto : 0;
	        $label[] = $year;
	    }
	    
	    echo json_encode(['data' => $data, 'label' => $label]);
	}
}