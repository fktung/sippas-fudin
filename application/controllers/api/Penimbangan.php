<?php

defined('BASEPATH') OR exit('No direct script access allowed');

// This can be removed if you use __autoload() in config.php OR use Modular Extensions
/** @noinspection PhpIncludeInspection */
require APPPATH . '/libraries/REST_Controller.php';

// use namespace
use Restserver\Libraries\REST_Controller;

/**
 * This is an example of a few basic user interaction methods you could use
 * all done with a hardcoded array
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 * @author          Phil Sturgeon, Chris Kacerguis
 * @license         MIT
 * @link            https://github.com/chriskacerguis/codeigniter-restserver
 */
class Penimbangan extends REST_Controller {

    function __construct()
    {
        $list_allowed = [
            // 'http://192.168.1.13:8080',
            'https://sippas.sidoarjokab.go.id', 
            'http://localhost:8080', 
            // 'http://tpa-apps.rumahkoding.net',
            // 'https://tpa-apps.rumahkoding.net',
        ];
        
        $http_origin = 'https://sippas.sidoarjokab.go.id';
        if (!empty($_SERVER['HTTP_ORIGIN'])) {
            $http_origin = $_SERVER['HTTP_ORIGIN'];
        }

        if (in_array($http_origin, $list_allowed)) {
            header('Access-Control-Allow-Origin: '. $http_origin);
        }
        
        header("Access-Control-Allow-Credentials: true");
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method == "OPTIONS") {
            if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
                // may also be using PUT, PATCH, HEAD etc
                header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
        
            if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
                header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");
                
            die();
        }
        
        // Construct the parent class
        parent::__construct();

        // Configure limits on our controller methods
        // Ensure you have created the 'limits' table and enabled 'limits' within application/config/rest.php
        // $this->methods['index_get']['limit'] = 500; // 500 requests per hour per user/key
        // $this->methods['index_post']['limit'] = 100; // 100 requests per hour per user/key
        // $this->methods['index_put']['limit'] = 100; // 100 requests per hour per user/key
        // $this->methods['index_delete']['limit'] = 50; // 50 requests per hour per user/key
        $this->load->model('api/Penimbangan_model');
        $this->load->model('api/Pembayarandetail_model');
        $this->load->model('api/Fotojenissampah_model');
        $this->load->model('api/Checklog_model');
        $this->load->library('session');
    }
    
    public function index_get() {
        // check session
        if (!$this->session->has_userdata('username')) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please login again!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $response = $this->Penimbangan_model->list_entry();
        
        return $this->set_response($response, REST_Controller::HTTP_OK);
    }
    
    public function verified_get() {
        // check session
        if (!$this->session->has_userdata('username')) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please login again!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $response = $this->Penimbangan_model->list_verified_entry();
        
        $data = [];
        foreach ($response['data'] as $item) {
            $data[] = [
                'id' => $item->id,
                'nolambung' => $item->nolambung,
                'rfid' => $item->rfid,
                'idpemilik' => $item->idpemilik,
                'idtruck' => $item->idtruck,
                'tanggalmasuk' => $item->tanggalmasuk,
                'tanggalkeluar' => $item->tanggalkeluar,
                'tonasemasuk' => $item->tonasemasuk,
                'tonasekeluar' => $item->tonasekeluar,
                'netto' => $item->netto,
                'rupiah' => $item->rupiah,
                'status' => $item->status,
                'operator' => $item->operator,
                'image' => $item->image,
                'imagekeluar' => $item->imagekeluar,
                'lokasisorting' => $item->lokasisorting,
                'checkin' => $item->checkin,
                'checkout' => $item->checkout,
                'verifikator' => $item->verifikator,
                'tanggalverifikator' => $item->tanggalverifikator,
                'idjenissampah' => $item->idjenissampah,
                'terbayar' => $item->terbayar,
                'keterangan' => $item->keterangan,
                'idva' => $item->idva,
                'namapemilik' => $item->namapemilik,
                'alamat' => $item->alamat,
                'jenispemilik' => $item->jenispemilik,
                'truck_nolambung' => $item->truck_nolambung,
                'truck_nopol' => $item->truck_nopol,
                'truck_sopir' => $item->truck_sopir,
                'truck_jeniskendaraan' => $item->truck_jeniskendaraan,
                'namatarif_angkutan' => $item->namatarif_angkutan,
                'tarif_angkutan' => $item->tarif_angkutan,
                'jenis_sampah' => $item->jenis_sampah,
                'tarif_jenis_sampah' => $item->tarif_jenis_sampah,
                'total_tarif' => $item->total_tarif - ($item->total_tarif * $item->keringanan_tarif / 100),
                'xtotal_tarif' => $item->total_tarif,
                'keringanan_tarif' => $item->keringanan_tarif,
            ];
            
        }
        
        return $this->set_response(['data' => $data], REST_Controller::HTTP_OK);
    }
    
    public function paid_get() {
        // check session
        if (!$this->session->has_userdata('username')) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please login again!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $response = $this->Penimbangan_model->list_paid_entry();
        
        return $this->set_response($response, REST_Controller::HTTP_OK);
    }
    
    public function bayarnanti_get() {
        // check session
        if (!$this->session->has_userdata('username')) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please login again!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $response = $this->Penimbangan_model->list_bayarnanti_entry();
        
        return $this->set_response($response, REST_Controller::HTTP_OK);
    }
    
    public function detail_get($id) {
        // check session
        if (!$this->session->has_userdata('username')) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please login again!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $data = $this->Penimbangan_model->get_entry($id);
        if (empty($data)) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Data not found!'
            ], REST_Controller::HTTP_NOT_FOUND);   
        }
        
        $data = $data[0];

        $no_skrd = $data->id . "/". date('d/mY', strtotime($data->tanggalkeluar));
        $data->no_skrd = $no_skrd;
        
        $no_ssrd = '';
        if ($data->terbayar == '1') {
            $pembayaran = $this->Pembayarandetail_model->get_pembayaran_by_id_penimbangan($data->id);
            $no_ssrd = $pembayaran[0]->id. "/". date('d/mY', strtotime($pembayaran[0]->created_at));
        }
        
        $data->no_ssrd = $no_ssrd;
        
        $foto_jenis_sampah = $this->Fotojenissampah_model->list_entry($id);
        $idva = $data->wajibretribusi_idva;
        $date = date('Ymd', strtotime($data->tanggalmasuk));
        $checklog = $this->Checklog_model->list_entry($idva, $date);
        
        $foto_jenis_sampah = array_map(function ($row) {
            return [
                'path_file' => base_url() .'assets/img/verifikasi/'. $row->namafile,
                'created_at' => $row->created_at
            ];
        }, (array) $foto_jenis_sampah);
        
        $response = [
            'data' => $data,
            'detail_foto_jenis_sampah' => $foto_jenis_sampah,
            'detail_checklog' => $checklog,
        ];
        
        return $this->set_response($response, REST_Controller::HTTP_OK);
    }
    
    public function verifikasi_post($id) {
        // check session
        if (!$this->session->has_userdata('username')) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please login again!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $data = $this->Penimbangan_model->get_entry($id);
        if (empty($data)) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Data not found!'
            ], REST_Controller::HTTP_NOT_FOUND);   
        }
        
        $idjenissampah = $this->input->post('idjenissampah');
        $verifikasi = $this->Penimbangan_model->verifikasi($id, $idjenissampah);
        if (!$verifikasi) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Verifikasi gagal!'
            ], REST_Controller::HTTP_BAD_REQUEST); 
        }
        
        return $this->set_response([
            'status' => "TRUE",
            'message' => 'Verifikasi berhasil!'
        ], REST_Controller::HTTP_OK); 
        
    }
    
    public function upload_post($id) {
        // check session
        if (!$this->session->has_userdata('username')) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please login again!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $data = $this->Penimbangan_model->get_entry($id);
        if (empty($data)) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Data not found!'
            ], REST_Controller::HTTP_NOT_FOUND);   
        }
        
        if (empty($_FILES['file']['name'])) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please upload file!'
            ], REST_Controller::HTTP_BAD_REQUEST); 
        }
        
        $file_name = date("YmdHis") . str_replace(" ", "", strtolower($_FILES['file']['name']));
        
        $config['upload_path']          = './assets/img/verifikasi/';
        $config['allowed_types']        = 'jpg|png|jpeg';
        // $config['max_size']             = 2000;
        $config['file_name']            = $file_name;
        // $config['max_height']           = 768;

        $this->load->library('upload', $config);

        if ( ! $this->upload->do_upload('file')) {
            $error = $this->upload->display_errors();

            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Data not found!',
                'error' => $error,
            ], REST_Controller::HTTP_NOT_FOUND); 
        }
        
        // insert
        $insert = $this->Fotojenissampah_model->insert_entry($id, $file_name);
        
        if (!$insert) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Upload Foto Verifikasi gagal!'
            ], REST_Controller::HTTP_BAD_REQUEST); 
        }
        
        return $this->set_response([
            'status' => "TRUE",
            'message' => 'Upload Foto Verifikasi berhasil!'
        ], REST_Controller::HTTP_OK); 
    }

}