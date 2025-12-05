<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporantagihanlunas extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('form_validation');
        $this->load->model('Mtagihan', 'tagihan');
    }

    public function index()
    {
        $data['title'] = "Laporan Tagihan Lunas";
        $data['title1'] = "Laporan Tagihan Lunas";
        $data['dashboard'] = "Laporan Tagihan Lunas";
        $data['headtable'] = "Data Laporan Tagihan Lunas";
        $data['tahun'] = $this->tagihan->getTahun();
        $data['bulan'] = $this->tagihan->getBulan();
        $this->load->view('laporan/v_laporantagihanlunas', $data);
    }

    public function tampillaporantagihanlunas()
    {
        $draw     = $_POST['draw'];
        $search   = $_POST['search']['value'];
        $limit    = $_POST['length'];
        $start    = $_POST['start'];

        $no = ($start == 0) ? 1 : $start + 1;

        $sql_total    = $this->tagihan->count_all_laporanlunas();
        $sql_data    = $this->tagihan->filter_laporanlunas($search, $limit, $start);
        $sql_filter = $this->tagihan->count_filter_laporanlunas($search);


        if ($sql_data->num_rows() > 0) {
            foreach ($sql_data->result() as $d) {

                $data[] = array(
                    'no'            =>    $no++,
                    'virtual'        =>    $d->nova,
                    'nama'            =>    $d->namapemilik,
                    'alamat'        =>    $d->alamat,
                    'periode'        =>    $d->periode,
                    'maxritasi'        =>    $d->maxritasi,
                    'pemakaianritasi'        =>    $d->pemakaianritasi,
                    'sisaritasi'        =>    ($d->maxritasi - $d->pemakaianritasi),
                    'jumlahtagihan'    =>    number_format($d->jumlahtagihan, 0, ',', '.'),
                    'tglbayar'        =>    $d->tanggalbayar,
                    'channel'        =>    $d->channelbank,
                    'status'        =>    $d->status,
                    'edit'             =>    '<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->id . '"><i class="fa fa-fw fa-edit"> </i></a>',
                    'delete'         =>    '<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="' . $d->id . '"><i class="fa fa-fw fa-trash"> </i></a>'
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

    public function laporan1($periode, $status)
    {
        //$bulan  = $this->input->post('bulan');
        //$tahun  = $this->input->post('tahun');
        //$status = $this->input->post('status');
        //$periode = $bulan.'-'.$tahun;	
        $data['laporan'] = $this->tagihan->laporan($periode, $status);
        $data['title'] = "TPA | Laporan Tagihan";
        $mpdf = new \Mpdf\Mpdf(['format' => [210, 330], 'margin_top' => 8]);
        $html = $this->load->view('laporan/pdf_tagihan', $data, true);
        $mpdf->AddPage('P');
        $mpdf->WriteHTML($html);
        $mpdf->Output('ReportTagihan.pdf', 'I');
    }

    public function laporan($awal, $akhir)
    {
        $data['laporan'] = $this->tagihan->laporanlunas($awal, $akhir);
        $this->load->view('laporan/tagihanlunaspdf', $data);
    }
}
