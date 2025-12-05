<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penimbangan extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		//is_logged_in();
		$this->load->library('form_validation');
		$this->load->helper('tanggal_indonesia');
		//$this->load->model('Mpemilik','pemilik');
		$this->load->model('Mpenimbangan', 'penimbangan');
		$this->load->model('Mpembuangan', 'pembuangan');
		$this->load->model('Mwajibretribusi', 'wr');
	}

	public function index()
	{
	    $levelid = $this->session->userdata('level');
	    
		$data['title'] = "DLHK | Penimbangan ";
		$data['title1'] = "Data Penimbangan";
		$data['dashboard'] = "Data Penimbangan";
		$data['headtable'] = "Data Penimbangan";
// 		$this->load->view('transaksi/v_penimbangan', $data);
		
		if ($levelid == '5') {
		    $this->load->view('transaksi/v_penimbangan', $data);
		} else {
		    $this->load->view('transaksi/v_penimbangan_view', $data);
		}
	}

	public function operator()
	{
		$data['title'] = "DLHK | Operator Penimbangan ";
		$data['title1'] = "Penimbangan Operator";
		$data['dashboard'] = "Penimbangan";
		$data['headtable'] = "Data Penimbangan";
		$this->load->view('transaksi/penimbanganoperator', $data);
	}

	public function operatorpenimbangan()
	{
		is_logged_in();
		$data['title'] = "DLHK | Operator Penimbangan Masuk";
		$data['dashboard'] = "Penimbangan";
		$data['headtable'] = "Data Penimbangan";
		$data['timbangan'] = $this->penimbangan->getUUID();
		$data['pembuangan'] = $this->pembuangan->getPembuangan();
		$this->load->view('transaksi/v_penimbangan_operator', $data);
	}

	public function operatorpenimbangankeluar()
	{
		is_logged_in();
		$data['title'] = "DLHK | Operator Penimbangan Keluar";
		$data['dashboard'] = "Penimbangan";
		$data['headtable'] = "Data Penimbangan";
		$data['timbangan'] = $this->penimbangan->getUUIDkeluar();
		$data['pembuangan'] = $this->pembuangan->getPembuangan();
		$this->load->view('transaksi/v_penimbangan_operator_keluar', $data);
	}

	public function lokasi()
	{
		$data['title'] = "DLHK | Lokasi Penimbangan ";
		$data['title1'] = "Penimbangan Lokasi";
		$data['dashboard'] = "Penimbangan";
		$data['headtable'] = "Data Penimbangan";
		$this->load->view('transaksi/penimbanganlokasi', $data);
	}

	public function lokasipenimbangan()
	{
		$data['title'] = "DLHK | Lokasi Penimbangan Masuk";
		$data['dashboard'] = "Penimbangan";
		$data['headtable'] = "Data Penimbangan";
		$data['timbangan'] = $this->penimbangan->getUUID();
		$this->load->view('transaksi/v_penimbangan_lokasi', $data);
	}

	public function lokasipenimbangankeluar()
	{
		$data['title'] = "DLHK | Lokasi Penimbangan Keluar";
		$data['dashboard'] = "Penimbangan";
		$data['headtable'] = "Data Penimbangan";
		$data['timbangan'] = $this->penimbangan->getUUIDkeluar();
		$this->load->view('transaksi/v_penimbangan_lokasi_keluar', $data);
	}

	function get_detaillambung()
	{
		if (isset($_GET['term'])) {
			$result = $this->penimbangan->cariNolambung($_GET['term']);
			if (count($result) > 0) {
				foreach ($result as $row)
					$arr_result[] = array(
						'nolambung'  => $row->idtruck,
						'namapemilik'  => $row->namapemilik,
						'idpemilik'  => $row->idpemilik,
						'berat'  => $row->beratkosong,
						'jenis'  => $row->jenispemilik,
						'nopol'  => $row->nopol,
						'sopir'  => $row->sopir,
						'value'	=> $row->idtruck,
						'label' => $row->idtruck,
					);
				echo json_encode($arr_result);
			}
		}
	}

	public function get_detailuuid()
	{
		$result = $this->penimbangan->viewUUID();
		echo json_encode($result);
	}

	public function get_detailuuid_keluar()
	{
		$result = $this->penimbangan->viewUUIDkeluar();
		echo json_encode($result);
	}

	public function get_pemakaiantonase()
	{
		$result = $this->penimbangan->getPemakaianTonase();
		echo json_encode($result);
	}

	public function get_pemakaianritasi()
	{
		$result = $this->penimbangan->getPemakaianRitasi();
		echo json_encode($result);
	}

	public function get_ritasi_info($idva)
	{
		$result = $this->penimbangan->getRitasiInfo($idva);
		echo json_encode($result);
	}

	public function getberatkosong()
	{
		$result = $this->penimbangan->getBeratKosong();
		echo json_encode($result);
	}

	public function getChecklog($id)
	{
		$result = $this->penimbangan->getChecklog($id);
		echo json_encode($result);
	}

	public function getuuid()
	{
		$result = $this->penimbangan->getUUID();
		echo json_encode($result);
	}

	public function getuuidkeluar()
	{
		$result = $this->penimbangan->getUUIDkeluar();
		echo json_encode($result);
	}

	public function getindikator()
	{
		$result = $this->penimbangan->getIndikator();
		echo json_encode($result);
	}

	public function getindikatorkeluar()
	{
		$result = $this->penimbangan->getIndikatorkeluar();
		echo json_encode($result);
	}

	public function getdatetime()
	{
		$result = $this->penimbangan->getDateTime();
		echo json_encode($result);
	}

	public function tampilPenimbangan()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->penimbangan->count_all($search);
		$sql_data	= $this->penimbangan->filter($search, $limit, $start);
		$sql_filter = $this->penimbangan->count_filter($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {
				$status = "";
				if ($d->status == 1) {
					$status = '<span class="badge badge-success">SELESAI</span>';
				}
				
				$btn_edit = '<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->id . '">Review </i></a>';
				if ($d->terbayar == 1) {
				    $btn_edit = '<a href="javascript:;" class="btn btn-primary btn-sm disabled" tabindex="-1" role="button" aria-disabled="true">Review</i></a>';
				}
				
				$image = '<img width="50" height="auto" src="' . base_url() . "/assets/img/penimbangan/" . $d->image . '"></img>';
				$imagekeluar = '<img width="50" height="auto" src="' . base_url() . "/assets/img/penimbangan/" . $d->imagekeluar . '"></img>';
				if (date('Ymd') > '20240828') {
				    $image = '<img width="50" height="auto" src="' . base_url() . "/assets/img/penimbangan/" . date('Ymd') . "/" . $d->image . '"/>';
				    $imagekeluar = '<img width="50" height="auto" src="' . base_url() . "/assets/img/penimbangan/" . date('Ymd') . "/" . $d->imagekeluar . '"/>';
				}
				
				$sopir = (empty($d->nama_sopir)) ? $d->sopir : $d->nama_sopir;
				
				$nama = $d->namapemilik;
				if (!empty($d->keterangan_penimbangan) && $d->keterangan_penimbangan != 'manual') {
                    // $nama = $nama . "<br><small>". $d->keterangan_penimbangan ."</small>";
				}
				
				$jamkeluar = $d->jamkeluar;
				if (!empty($d->foto_verifikasi)) {
			        //$jamkeluar .= '<img width="50" height="auto" src="' . base_url() . "/assets/img/verifikasi/" . $d->foto_verifikasi . '"/>';
			    }
				
				$data[] = array(
					'no'		=>	$no++,
					'nama'		=>	$nama,
					'alamat'		=>	$d->alamat,
					'nolambung'		=>	$d->nolambung,
					'nopol'		=>	$d->nopol,
					'sopir'		=>	$sopir,
					'lokasisorting'		=>	$d->lokasisorting,
					'jenis_zona'		=>	$d->jenis_zona,
					'jenispemilik'	=>	$d->jenispemilik,
					'tanggalmasuk'	=>	$d->tanggalmasuk,
					'tanggalkeluar'	=>	$d->tanggalkeluar,
					'jammasuk'	=>	$d->jammasuk,
					'jamkeluar'	=>	$jamkeluar,
					'tonmasuk'	=>	$d->tonasemasuk,
					'tonkeluar'	=>	$d->tonasekeluar,
					'netto'	=>	$d->netto,
					'operator'	=>	$d->operator,
					'verifikator'	=>	$d->verifikator,
					'tanggalverifikator'	=>	$d->tanggalverifikator,
					'jenissampah'	=>	$d->jenissampah,
					'keterangan'	=>	$d->keterangan_penimbangan,
					'tarif_jenis_sampah'	=>	$d->tarif_jenis_sampah,
				    'namatarif_angkutan' => $d->namatarif_angkutan,
				    'tarif_angkutan' => $d->tarif_angkutan,
				    'tagihan' => $d->total_tarif - ($d->total_tarif * $d->keringanan_tarif / 100),
				    'terbayar' => $d->terbayar,
				    'tanggal_bayar' => ($d->terbayar) ? $d->tanggal_bayar : '',
					'edit' 		=>	$btn_edit,
					'image'      => $image,
					'imagekeluar'      => $imagekeluar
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

	public function tampilTrayek()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->penimbangan->count_all_trayek();
		$sql_data	= $this->penimbangan->filter_trayek($search, $limit, $start);
		$sql_filter = $this->penimbangan->count_filter_trayek($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'		=>	$no++,
					'nama'		=>	$d->namapemilik,
					'alamat'	=>	$d->alamat,
					'pilih' 		=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-pilih" data="' . $d->idpemilik . '"><i class="fa fa-fw fa-edit"> </i></a>',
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

	public function inputpenimbangan()
	{
		$result = $this->penimbangan->addPenimbangan();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'add';
		}
		echo json_encode($msg);
	}

	public function inputpenimbanganmanual()
	{
		$result = $this->penimbangan->addPenimbanganManual();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'add';
		}
		echo json_encode($msg);
	}

	public function inputpenimbangankeluar()
	{
		$result = $this->penimbangan->addPenimbanganKeluar();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'update';
		}
		echo json_encode($msg);
	}
	
	public function updatePenimbangan()
	{
		$result = $this->penimbangan->updatePenimbanganManual();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'update';
		}
		echo json_encode($msg);
	}

	public function addlokasi()
	{
		$result = $this->penimbangan->addLokasi();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'penimbangan';
		}
		echo json_encode($msg);
	}

	public function updateuuidindikator($uuid)
	{
		$result = $this->penimbangan->updateUUIDindikator($uuid);
		$msg['success'] = false;
		$msg['type'] = 'add';
		if ($result) {
			$msg['success'] = true;
		}
		echo json_encode($msg);
	}

	public function updateuuidindikatorkeluar($uuid)
	{
		$result = $this->penimbangan->updateUUIDindikatorkeluar($uuid);
		$msg['success'] = false;
		$msg['type'] = 'add';
		if ($result) {
			$msg['success'] = true;
		}
		echo json_encode($msg);
	}

	public function getwr()
	{
		$result = $this->wr->viewWRTagihan();
		echo json_encode($result);
	}

	public function laporan()
	{
		$awal = $this->input->post('tanggalawal');
		$akhir = $this->input->post('tanggalakhir');
		$data['awal'] = $awal;
		$data['akhir'] = $akhir;
		$data['laporan'] = $this->penimbangan->report($awal, $akhir);
		$data['title'] = "TPA | Report Penimbangan";
		$mpdf = new \Mpdf\Mpdf(['format' => [210, 330], 'margin_top' => 8]);
		$html = $this->load->view('laporan/pdf_penimbangan', $data, true);
		$mpdf->AddPage('P');
		$mpdf->WriteHTML($html);
		$mpdf->Output('ReportPenimbangan' . $awal . '.pdf', 'I');
	}
	
	public function detailPenimbangan()
	{
	    $id = $this->input->get('id');
	    $result = $this->penimbangan->getDetailPenimbangan($id);
	    echo json_encode($result);
	}
}