<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pembuangan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('form_validation');
        $this->load->model('Mpembuangan', 'mpem');
    }

    public function index()
    {
        $level = $this->session->level;

        $data['title'] = "DLHK | Master Pembuangan ";
        $data['title1'] = "Master Pembuangan";
        $data['dashboard'] = "Master Pembuangan";
        $data['headtable'] = "Data Master Pembuangan";
        //$data['kecamatan'] = $this->trayek->getKecamatan();

        $this->load->view('master/v_pembuangan_sortir', $data);
    }

    function allpembuangan()
	{
		$result = $this->mpem->getPembuangan();
		if (count($result) > 0) {
			foreach ($result as $row)
				$arr_result[] = array(
					'kode'  => $row->pembuangan_id,
					'label' => $row->pembuangan_nama,
				);
			echo json_encode($arr_result);
		}
	}

    public function tampilpembuangan()
    {
        $draw      = $_POST['draw'];
        $search    = $_POST['search']['value'];
        $limit     = $_POST['length'];
        $start     = $_POST['start'];

        $no = ($start == 0) ? 1 : $start + 1;

        $sql_total  = $this->mpem->count_all();
        $sql_data   = $this->mpem->filter($search, $limit, $start);
        $sql_filter = $this->mpem->count_filter($search);


        if ($sql_data->num_rows() > 0) {
            foreach ($sql_data->result() as $d) {

                $data[] = array(
                    'no'                => $no++,
                    'pembuangan_nama'   => $d->pembuangan_nama,
                    'edit'              => '<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->pembuangan_id . '"><i class="fa fa-fw fa-edit"> </i></a>',
                    'delete'            => '<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="' . $d->pembuangan_id . '"><i class="fa fa-fw fa-trash"> </i></a>'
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

    public function inputpembuangan()
    {
        $result = $this->mpem->addpembuangan();
        if ($result) {
            $msg['success'] = $result['result'];
            $msg['pesan']   = $result['message'];
            $msg['type']     = 'add';
        }
        echo json_encode($msg);
    }

    public function viewmpem()
    {
        $result = $this->mpem->viewmpem();
        echo json_encode($result);
    }

    public function updatempem()
    {
        $result = $this->mpem->updatempem();
        if ($result) {
            $msg['success'] = $result['result'];
            $msg['pesan']   = $result['message'];
            $msg['type']     = 'update';
        }
        echo json_encode($msg);
    }

    public function deletempem()
    {
        $result = $this->mpem->deletempem();
        if ($result) {
            $msg['success'] = $result['result'];
            $msg['pesan']   = $result['message'];
            $msg['type']     = 'hapus';
        }
        echo json_encode($msg);
    }

    function getwajibretribusi()
    {
        if (isset($_GET['term'])) {
            $result = $this->mpem->cariWajibretribusi($_GET['term']);
            if (count($result) > 0) {
                foreach ($result as $row)
                    $arr_result[] = array(
                        'kode'  => $row->id,
                        'idva'  => $row->idva,
                        'nama'  => $row->namapemilik,
                        'pemilik'  => $row->pemilik,
                        'email'  => $row->email,
                        'alamat' => $row->alamat,
                        'value'    => $row->namapemilik,
                        'label' => $row->namapemilik,
                    );
                echo json_encode($arr_result);
            }
        }
    }

    public function getmpemtagihan()
    {
        $result = $this->mpem->viewmpemTagihan();
        echo json_encode($result);
    }

    public function getWajibRetribusi1()
    {
        $nama = $this->input->get('kec');
        $hasil = $this->pemilik->getAllPemilik($nama);
        echo json_encode($hasil);
    }
}
