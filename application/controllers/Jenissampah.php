<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Jenissampah extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('form_validation');
        $this->load->model('Mjenissampah', 'mjenissampah');
    }

    public function index()
    {
        $level = $this->session->level;

        $data['title'] = "DLHK | Master Jenis Sampah ";
        $data['title1'] = "Master Jenis Sampah";
        $data['dashboard'] = "Master Jenis Sampah";
        $data['headtable'] = "Data Master Jenis Sampah";
        //$data['kecamatan'] = $this->trayek->getKecamatan();

        $this->load->view('master/v_jenissampah', $data);
    }

    function alljenissampah()
	{
		$result = $this->mjenissampah->getAll();
		if (count($result) > 0) {
			foreach ($result as $row)
				$arr_result[] = array(
					'kode'  => $row->id,
					'label' => $row->jenissampah,
				);
			echo json_encode($arr_result);
		}
	}

    public function tampil()
    {
        $draw      = $_POST['draw'];
        $search    = $_POST['search']['value'];
        $limit     = $_POST['length'];
        $start     = $_POST['start'];

        $no = ($start == 0) ? 1 : $start + 1;

        $sql_total  = $this->mjenissampah->count_all();
        $sql_data   = $this->mjenissampah->filter($search, $limit, $start);
        $sql_filter = $this->mjenissampah->count_filter($search);


        if ($sql_data->num_rows() > 0) {
            foreach ($sql_data->result() as $d) {

                $data[] = array(
                    'no'                => $no++,
                    'jenissampah'   => $d->jenissampah,
                    'tarif'   => $d->tarif,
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

    public function input()
    {
        $result = $this->mjenissampah->add();
        if ($result) {
            $msg['success'] = $result['result'];
            $msg['pesan']   = $result['message'];
            $msg['type']     = 'add';
        }
        echo json_encode($msg);
    }

    public function view()
    {
        $result = $this->mjenissampah->view();
        echo json_encode($result);
    }

    public function update()
    {
        $result = $this->mjenissampah->update();
        if ($result) {
            $msg['success'] = $result['result'];
            $msg['pesan']   = $result['message'];
            $msg['type']     = 'update';
        }
        echo json_encode($msg);
    }

    public function delete()
    {
        $result = $this->mjenissampah->delete();
        if ($result) {
            $msg['success'] = $result['result'];
            $msg['pesan']   = $result['message'];
            $msg['type']     = 'hapus';
        }
        echo json_encode($msg);
    }

}