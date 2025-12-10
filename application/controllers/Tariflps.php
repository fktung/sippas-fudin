<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Tariflps extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    is_logged_in();
    $this->load->library('form_validation');
    $this->load->model('Mtariflps', 'mtariflps');
    $this->load->model('Mjeniszona', 'JenisZona');
    $this->load->model('Mgolongan', 'Golongan');
  }

  public function index()
  {
    $data['title'] = "Master Tarif LPS";
    $data['title1'] = "Master Tarif LPS";
    $data['dashboard'] = "Master Tarif LPS";
    $data['headtable'] = "Data Tarif LPS";
    $data['tarif_lps'] = $this->mtariflps->get();
    $data['golongan'] = $this->Golongan->get();
    $this->load->view('master/v_tariflps', $data);
  }

  public function tampiltariflps()
  {
    $draw      = $_POST['draw'];
    $search    = $_POST['search']['value'];
    $limit     = $_POST['length'];
    $start     = $_POST['start'];

    $no = ($start == 0) ? 1 : $start + 1;

    $sql_total  = $this->mtariflps->count_all();
    $sql_data   = $this->mtariflps->filter($search, $limit, $start);
    $sql_filter = $this->mtariflps->count_filter($search);


    if ($sql_data->num_rows() > 0) {
      foreach ($sql_data->result() as $d) {

        $data[] = array(
          'no'                => $no++,
          'nama'   => $d->nama,
          'jenis_zona'   => $d->jenis_zona,
          'golongan'   => $d->golongan,
          'tarif_perkg'   => $d->tarif_perkg,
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

  public function inserttariflps()
  {
    $result = $this->mtariflps->inserttariflps();
    if ($result) {
      $msg['success'] = $result['result'];
      $msg['pesan']   = $result['message'];
      $msg['type']     = 'add';
    }
    echo json_encode($msg);
  }

  public function viewtariflps()
  {
    $result = $this->mtariflps->view();
    echo json_encode($result);
  }

  public function updatetariflps()
  {
    $result = $this->mtariflps->update();
    if ($result) {
      $msg['success'] = $result['result'];
      $msg['pesan']   = $result['message'];
      $msg['type']     = 'update';
    }
    echo json_encode($msg);
  }

  public function deletetariflps()
  {
    $result = $this->mtariflps->delete();
    if ($result) {
      $msg['success'] = $result['result'];
      $msg['pesan']   = $result['message'];
      $msg['type']     = 'hapus';
    }
    echo json_encode($msg);
  }
}
