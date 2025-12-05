<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tarif extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('form_validation');
        $this->load->model('Mtarif', 'mtarif');
        $this->load->model('Mjeniskendaraan', 'JenisKendaraan');
        $this->load->model('Mjeniszona', 'JenisZona');
    }

    public function index()
    {
        $level = $this->session->level;

        $data['title'] = "DLHK | Master Tarif ";
        $data['title1'] = "Master Tarif";
        $data['dashboard'] = "Master Tarif";
        $data['headtable'] = "Data Master Tarif";
        //$data['kecamatan'] = $this->trayek->getKecamatan();
        $data['jenis_kendaraan'] = $this->JenisKendaraan->get();
        $data['jenis_zona'] = $this->JenisZona->get();

        $this->load->view('master/v_tarif', $data);
    }

    public function tampiltarif()
    {
        $draw      = $_POST['draw'];
        $search    = $_POST['search']['value'];
        $limit     = $_POST['length'];
        $start     = $_POST['start'];

        $no = ($start == 0) ? 1 : $start + 1;

        $sql_total  = $this->mtarif->count_all();
        $sql_data   = $this->mtarif->filter($search, $limit, $start);
        $sql_filter = $this->mtarif->count_filter($search);


        if ($sql_data->num_rows() > 0) {
            foreach ($sql_data->result() as $d) {

                $data[] = array(
                    'no'                => $no++,
                    'namatarif'   => $d->namatarif,
                    'jenis_zona'   => $d->jenis_zona,
                    'jenis_kendaraan'   => $d->jenis_kendaraan,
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

    public function inputtarif()
    {
        $result = $this->mtarif->addtarif();
        if ($result) {
            $msg['success'] = $result['result'];
            $msg['pesan']   = $result['message'];
            $msg['type']     = 'add';
        }
        echo json_encode($msg);
    }

    public function viewtarif()
    {
        $result = $this->mtarif->view();
        echo json_encode($result);
    }

    public function updatetarif()
    {
        $result = $this->mtarif->update();
        if ($result) {
            $msg['success'] = $result['result'];
            $msg['pesan']   = $result['message'];
            $msg['type']     = 'update';
        }
        echo json_encode($msg);
    }

    public function deletetarif()
    {
        $result = $this->mtarif->deletetarif();
        if ($result) {
            $msg['success'] = $result['result'];
            $msg['pesan']   = $result['message'];
            $msg['type']     = 'hapus';
        }
        echo json_encode($msg);
    }

}