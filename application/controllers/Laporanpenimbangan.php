<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporanpenimbangan extends CI_Controller {
	public function __construct()
    {
        parent::__construct();
		is_logged_in();
        $this->load->library('form_validation');
		$this->load->helper('tanggal_indonesia');
		//$this->load->model('Mpemilik','pemilik');
		$this->load->model('Mpenimbangan','penimbangan');
		$this->load->model('Mtagihan','tagihan');
    }

	public function index()
	{
	    $levelid = $this->session->userdata('level');
	    
		$data['title'] = "DLHK | Laporan Penimbangan ";
		$data['title1'] = "Laporan Penimbangan";
		$data['dashboard'] = "Laporan Penimbangan";
		$data['headtable'] = "Laporan Penimbangan";
		$data['tahun'] = $this->tagihan->getTahun();
		$data['bulan'] = $this->tagihan->getBulan();
		
		if ($levelid == '3') {
		    $this->load->view('laporan/v_laporanpenimbangan_view',$data);
		} else {
		    $this->load->view('laporan/v_laporanpenimbangan',$data);
		}
		
	}
	
	public function tampilPenimbangan()
	{
		$draw 	= $_POST['draw'];		
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];		
		
		$no = ($start==0)? 1:$start+1;		
		
		$sql_total	= $this->penimbangan->count_all_laporan(); 
		$sql_data	= $this->penimbangan->filter_laporan($search, $limit, $start); 
		$sql_filter = $this->penimbangan->count_filter_laporan($search);
		
		
		if($sql_data->num_rows() > 0){
		foreach($sql_data->result() as $d){
		$status;
		if($d->status == 1){
			$status = '<span class="badge badge-success">SELESAI</span>';
		}
		
		$image = '<img width="50" height="auto" src="' . base_url() . "/assets/img/penimbangan/" . $d->image . '"></img>';
		$imagekeluar = '<img width="50" height="auto" src="' . base_url() . "/assets/img/penimbangan/" . $d->imagekeluar . '"></img>';
		if (date('Ymd', strtotime($d->tanggalkeluar)) > '20240827') {
		    $image = '<img width="50" height="auto" src="' . base_url() . "/assets/img/penimbangan/" . date('Ymd', strtotime($d->tanggalkeluar)) . "/" . $d->image . '"></img>';
		    $imagekeluar = '<img width="50" height="auto" src="' . base_url() . "/assets/img/penimbangan/" . date('Ymd', strtotime($d->tanggalkeluar)) . "/" . $d->imagekeluar . '"></img>';
		}
		
		$data[] = array(
				'no'		=>	$no++,
				'nama'		=>	$d->namapemilik,
				'nopol'		=>	$d->nopol,
				'nolambung'		=>	$d->nolambung,
				'sopir'		=>	(empty($d->nama_sopir)) ? $d->sopir : $d->nama_sopir,
				'alamat'		=>	$d->alamat,
				'jenispemilik'	=>	$d->jenispemilik,
				'jenis_kendaraan'	=>	$d->jenis_kendaraan,
				'checkin'	=>	$d->checkin,
				'checkout'	=>	$d->checkout,
				'tgmasuk'	=>	$d->tanggalmasuk,
				'tgkeluar'	=>	$d->tanggalkeluar,
				'tonmasuk'	=>	$d->tonasemasuk,
				'tonkeluar'	=>	$d->tonasekeluar,
				'netto'	=>	$d->netto,
				'operator'	=>	$d->operator,
				'verifikator'	=>	$d->verifikator,
				'tanggalverifikator' =>	$d->tanggalverifikator,
				'jenissampah'	=>	$d->jenissampah,
				'tarif_jenis_sampah'	=>	$d->tarif_jenis_sampah,
				'namatarif_angkutan' => $d->namatarif_angkutan,
				'tarif_angkutan' => $d->tarif_angkutan,
				'tagihan' => $d->total_tarif - ($d->total_tarif * $d->keringanan_tarif / 100),
				'terbayar' => $d->terbayar,
				'tanggal_bayar' => $d->tanggal_bayar,
				'edit' 		=>	'<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->id . '"><i class="fa fa-fw fa-edit"> </i></a>',
				'image'      => $image,
				'imagekeluar'      => $imagekeluar,
				'print'      => '<a class="btn btn-success" target="_blank" href="'.base_url()."/laporanpenimbangan/struk/".$d->idstruk.'">Cetak</a>'
				);
		}
		}else{
			$data = array();
		}
		
		$result = array('draw'=>$draw,
						'recordsTotal'=>$sql_total,
						'recordsFiltered'=>$sql_filter,
						'data'=>$data);
        echo json_encode($result);
		
	}
	
	
	public function laporan1($bulan,$tahun){		
	$data['laporan'] = $this->penimbangan->report($bulan,$tahun);
	$data['title'] = "TPA | Laporan Penimbangan";
	$mpdf = new \Mpdf\Mpdf(['format' => [210, 330],'margin_top' => 8]);
	$html = $this->load->view('laporan/pdf_penimbangan',$data,true);
	$mpdf->AddPage('P');
	$mpdf->WriteHTML($html);
	$mpdf->Output('ReportPenimbangan.pdf', 'I');
	}
	
	public function laporan($tglawal,$tglakhir){		
	$data['laporan'] = $this->penimbangan->report($tglawal,$tglakhir);
	$this->load->view('laporan/penimbanganpdf',$data);
	}
	
	public function struk($id)
	{
		$data["timbangan"] = $this->penimbangan->getDataPenimbangan($id);
		$this->load->view('laporan/v_strukpenimbangan',$data);
	}
	
}