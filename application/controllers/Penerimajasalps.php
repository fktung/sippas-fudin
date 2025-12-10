<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Penerimajasalps extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    is_logged_in();
    $this->load->model('Mpenerimajasalps', 'Mpenerimajasalps');
    $this->load->model('Mgolongan', 'Golongan');
    $this->load->model('Mtariflps', 'Tariflps');
  }

  public function index()
  {
    $data['title'] = "Master Penerima Jasa LPS";
    $data['title1'] = "Master Penerima Jasa LPS";
    $data['dashboard'] = "Master Penerima Jasa LPS";
    $data['headtable'] = "Data Penerima Jasa LPS";
    $data['tarif_lps'] = $this->Tariflps->get();
    $data['golongan'] = $this->Golongan->get();
    $data['daya_listrik'] = array(
      '450 VA',
      '900 VA',
      '1300 VA',
      '2200 VA',
      '3500 VA',
      '4400 VA',
      '5500 VA',
      '6600 VA'
    );
    $data['jenis_harga'] = array(
      'Bulanan',
      'Per Kg'
    );
    $this->load->view('master/v_penerimajasalps', $data);
  }

  public function insertpenerimajasalps()
  {
    $result = $this->Mpenerimajasalps->insert();
    if ($result) {
      $msg['success'] = $result['result'];
      $msg['pesan']   = $result['message'];
      $msg['type']     = 'add';
    }
    echo json_encode($result);
  }

  public function tampilpenerimajasalps()
  {

    $draw      = $_POST['draw'];
    $search    = $_POST['search']['value'];
    $limit     = $_POST['length'];
    $start     = $_POST['start'];

    $no = ($start == 0) ? 1 : $start + 1;

    $sql_total  = $this->Mpenerimajasalps->count_all();
    $sql_data   = $this->Mpenerimajasalps->filter($search, $limit, $start);
    $sql_filter = $this->Mpenerimajasalps->count_filter($search);

    if ($sql_data->num_rows() > 0) {
      foreach ($sql_data->result() as $d) {

        $data[] = array(
          'no'                => $no++,
          'nama'              => $d->nama,
          'wajibretribusi'    => $d->wajibretribusi,
          'golongan'          => $d->golongan,
          'tarif_lps'         => $d->tarif_lps,
          'status'            => $d->status == 1 ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Tidak Aktif</span>',
          'edit'              => '<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->id . '"><i class="fa fa-fw fa-edit"> </i></a>',
          'delete'            => '<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="' . $d->id . '"><i class="fa fa-fw fa-trash"> </i></a>'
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
}
