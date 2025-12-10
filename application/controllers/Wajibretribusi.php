<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Wajibretribusi extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		is_logged_in();
		$this->load->library('form_validation');
		$this->load->model('Mwajibretribusi', 'wr');
		$this->load->model('Mtrayektruck', 'trayek');
		$this->load->model('Mjeniszona', 'JenisZona');
	}

	public function index()
	{
		$level = $this->session->level;

		$data['title'] = "DLHK | Penerima Jasa Layanan ";
		$data['title1'] = "Penerima Jasa Layanan";
		$data['dashboard'] = "Penerima Jasa Layanan";
		$data['headtable'] = "Data Penerima Jasa Layanan";
		$data['kecamatan'] = $this->trayek->getKecamatan();
		$data['jenis_zona'] = $this->JenisZona->get();
		if ($level != '3') {
			$this->load->view('master/v_penerimajasa', $data);
		} else {
			$this->load->view('master/v_wajibretribusitruck', $data);
		}
	}

	public function test()
	{
		$level = $this->session->level;

		$data['title'] = "DLHK | Penerima Jasa Layanan ";
		$data['title1'] = "Penerima Jasa Layanan";
		$data['dashboard'] = "Penerima Jasa Layanan";
		$data['headtable'] = "Data Penerima Jasa Layanan";
		$data['kecamatan'] = $this->trayek->getKecamatan();
		$data['tarif'] = $this->wr->getTarif();
		if ($level != '3') {
			$this->load->view('master/v_penerimajasa_edited', $data);
		} else {
			$this->load->view('master/v_wajibretribusitruck', $data);
		}
	}

	public function gettampilwr()
	{
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$sql_total	= $this->wr->count_all();
		$sql_data	= $this->wr->filter($search, $limit, $start);
		$sql_filter = $this->wr->count_filter($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'id'		=>	$d->id,
					'virtual'	=>	$d->idva,
					'nama'		=>	$d->namapemilik,
					'alamat'	=>	$d->alamat,
					'email'		=>	$d->email,
					'telpon'	=>	$d->telp,
					'cp'		=>	$d->contactperson,
					'jenis'		=>	$d->jenispemilik
				);
			}
		} else {
			$data = array();
		}

		$result = array(
			'recordsTotal' => $sql_total,
			'recordsFiltered' => $sql_filter,
			'data' => $data
		);
		echo json_encode($result);
	}

	public function tampilwr()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->wr->count_all();
		$sql_data	= $this->wr->filter($search, $limit, $start);
		$sql_filter = $this->wr->count_filter($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {
				if ($d->flagproses == '1') {
					$flag = '<span class="badge badge-success">ACTIVE</span>';
				} else {
					$flag = '<span class="badge badge-warning">PENDING</span>';
				}

				// get saldo wr
				$saldorupiah = $this->wr->get_saldo_by_idpemilik($d->id);

				$data[] = array(
					'no'		=>	$no++,
					'id'		=>	$d->id,
					'virtual'	=>	$d->idva,
					'nama'		=>	$d->namapemilik,
					'alamat'	=>	$d->alamat,
					'email'		=>	$d->email,
					'telpon'	=>	$d->telp,
					'cp'		=>	$d->contactperson,
					'jenis'		=>	$d->jenispemilik,
					'nominal'	=>	number_format($saldorupiah, 0, ',', '.'),
					'tagihan'	=>	$flag,
					'edit' 		=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->id . '"><i class="fa fa-fw fa-edit"> </i></a>',
					'delete' 	=>	'<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="' . $d->id . '"><i class="fa fa-fw fa-trash"> </i></a>',
					'cal' 		=>	'<a href="javascript:;" class="btn btn-info btn-sm item-calculator" data="' . $d->idva . '"><i class="fa fa-fw fa-calculator"> </i></a>
									<a href="javascript:;" class="btn btn-info btn-sm item-calculator-list" 
									data="' . $d->idva . '"
									dataidpemilik="' . $d->id . '"
									datanama="' . $d->namapemilik . '"
									dataalamat="' . $d->alamat . '"
									><i class="fa fa-fw fa-eye"> </i></a>',
					'kartu'		=>	'<a href="javascript:;" class="btn btn-info btn-sm item-kartu" data="' . $d->id . '"><i class="fa fa-fw fa-barcode"> </i></a>'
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

	public function tampillistkalkulator()
	{
		$idva = $this->input->post('idva', true);
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->wr->count_allkalkulator($idva);
		$sql_data	= $this->wr->filterkalkulator($search, $limit, $start, $idva);
		$sql_filter = $this->wr->count_filterkalkulator($search, $idva);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'		=>	$no++,
					'virtual'	=>	$d->idva,
					'tarifkk'	=>	number_format($d->tarif_kk, 0, ',', '.'),
					'jml_jiwa_kk'	=>	$d->jml_jiwa_kk,
					'jml_kk'	=>	$d->jml_kk,
					'timbulanhari'	=>	number_format($d->timbulan_sampah_hari, 0, ',', '.'),
					'timbulanbulan'	=>	number_format($d->jml_timbulan_sampah_pengelolaan, 0, ',', '.'),
					'pelayananbulan'	=>	number_format($d->asumsi_pengangkutan, 0, ',', '.'),
					'retribusi'	=>	number_format($d->retribusi, 0, ',', '.'),
					'tgl'	=>	date("d-m-Y H:i:s", strtotime($d->tgl_input)),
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

	public function tampilnetto()
	{
		$tahunlayanan = $this->input->post('tahunlayanan', true);
		$idpemilik = $this->input->post('idpemilik', true);
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		//$sql_total	= $this->wr->count_netto($idpemilik, $tahunlayanan);
		$sql_data	= $this->wr->filternetto($search, $idpemilik, $tahunlayanan);
		//$sql_filter = $this->wr->count_filternetto($search, $idpemilik, $tahunlayanan);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				if ($d->bulan == 1) {
					$namabulan = "Januari";
				} else if ($d->bulan == 2) {
					$namabulan = "Februari";
				} else if ($d->bulan == 3) {
					$namabulan = "Maret";
				} else if ($d->bulan == 4) {
					$namabulan = "April";
				} else if ($d->bulan == 5) {
					$namabulan = "Mei";
				} else if ($d->bulan == 6) {
					$namabulan = "Juni";
				} else if ($d->bulan == 7) {
					$namabulan = "Juli";
				} else if ($d->bulan == 8) {
					$namabulan = "Agustus";
				} else if ($d->bulan == 9) {
					$namabulan = "September";
				} else if ($d->bulan == 10) {
					$namabulan = "Oktober";
				} else if ($d->bulan == 11) {
					$namabulan = "November";
				} else {
					$namabulan = "Desember";
				}

				$data[] = array(
					'no'		=>	$no++,
					'bulan'	=>	$namabulan,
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

	public function inputwr()
	{
		$result = $this->wr->addWr();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'add';
		}
		echo json_encode($msg);
	}

	public function inputwrtest()
	{
		$result = $this->wr->addWrTest();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'add';
		}
		echo json_encode($msg);
	}

	public function viewwr()
	{
		$result = $this->wr->viewWr();
		echo json_encode($result);
	}

	public function viewkalkulator()
	{
		$result = $this->wr->viewKalkulator();
		echo json_encode($result);
	}

	public function updatewr()
	{
		$result = $this->wr->updateWr();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'update';
		}
		echo json_encode($msg);
	}

	public function updatekalkulator()
	{
		$result = $this->wr->updateKalkulator();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'update';
		}
		echo json_encode($msg);
	}

	public function deletewr()
	{
		$result = $this->wr->deleteWr();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'hapus';
		}
		echo json_encode($msg);
	}

	function getwajibretribusi()
	{
		if (isset($_GET['term'])) {
			$result = $this->wr->cariWajibretribusi($_GET['term']);
			if (count($result) > 0) {
				foreach ($result as $row)
					$arr_result[] = array(
						'kode'  => $row->id,
						'idva'  => $row->idva,
						'nama'  => $row->namapemilik,
						'pemilik'  => $row->pemilik,
						'email'  => $row->email,
						'alamat' => $row->alamat,
						'value'	=> $row->namapemilik,
						'label' => $row->namapemilik,
					);
				echo json_encode($arr_result);
			}
		}
	}

	public function getwrtagihan()
	{
		$result = $this->wr->viewWRTagihan();
		echo json_encode($result);
	}

	public function getWajibRetribusi1()
	{
		$nama = $this->input->get('kec');
		$hasil = $this->pemilik->getAllPemilik($nama);
		echo json_encode($hasil);
	}
}
