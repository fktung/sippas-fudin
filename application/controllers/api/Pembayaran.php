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
class Pembayaran extends REST_Controller {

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
        $this->load->model('api/Pembayaran_model');
        $this->load->model('api/Pembayarandetail_model');
        $this->load->model('api/Penimbangan_model');
        $this->load->model('api/Mutasi_model');
        $this->load->model('api/Wajibretribusi_model');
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
        
        $response = $this->Pembayaran_model->list_entry();
        
        return $this->set_response($response, REST_Controller::HTTP_OK);
    }
    
    public function index_post() {
        // check session
        if (!$this->session->has_userdata('username')) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please login again!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $idpemilik = $this->post('idpemilik');
        $berita = $this->post('berita');
        
        // validate idpemilik
        if (empty($idpemilik)) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Idpemilik dibutuhkan!'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        $wr = $this->Wajibretribusi_model->get_data_by_id($idpemilik);
        if (empty($wr)) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Idpemilik tidak ditemukan!'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        $idva = $wr[0]->idva;
        
        $total = 0;
        $idpenimbangans = $this->post('idpenimbangan');
        
        // prevent dobel bayar
        if ($this->session->has_userdata('last_id_penimbangans')) {
            $last_id_penimbangans = $this->session->userdata('last_id_penimbangans');
            if ($last_id_penimbangans == md5($idpenimbangans . date('YmdHi'))) {
                return $this->set_response([
                    'status' => "FALSE",
                    'message' => 'Idpenimbangan sama!'
                ], REST_Controller::HTTP_BAD_REQUEST); 
            }
        }
        
        $jsonDataEncoded = json_encode($idpenimbangans);
         // log
        file_put_contents('logs-bayar-jtm-'.date('Ym').'.txt', $jsonDataEncoded.PHP_EOL , FILE_APPEND | LOCK_EX);
        
        // validasi idpenimbangans utk mencegah pembayaran double
        $idpenimbangans = array_filter($idpenimbangans, function($idpenimbangan) {
            $data = $this->Penimbangan_model->get_entry($idpenimbangan);
            return (!empty($data)) && ($data->terbayar == 0);
        });
        
        if (empty($idpenimbangans)) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Idpenimbangan tidak valid!'
            ], REST_Controller::HTTP_BAD_REQUEST);   
        }
        
        $array_total = [];
        foreach ($idpenimbangans as $key => $idpenimbangan) {
            $total_tagihan = $this->Penimbangan_model->get_tagihan($idpenimbangan);
            $total = $total + $total_tagihan;
            
            $array_total[$key] = $total_tagihan;
        }
        
        // check saldo
        $saldo = $this->Mutasi_model->get_saldo_by_idpemilik($idpemilik);
        if ($saldo < $total) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Maaf, saldo (Rp'. number_format($saldo, 0, ',', '.') .') tidak mencukupi!'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        $insert_id = $this->Pembayaran_model->insert_entry($idpemilik, $total, $berita);
        
        // save detail penimbangan
        foreach ($idpenimbangans as $key => $idpenimbangan) {
            $data = $this->Penimbangan_model->get_entry($idpenimbangan);
            
            if (!empty($data)) {
                $data = $data[0];
                
                $idtruk = $data->idtruck;
                $sopir = $data->truck_sopir;
                $bruto = $data->tonasemasuk;
                $tara = $data->tonasekeluar;
                $neto = $data->netto;
                $tarif_angkutan = $data->tarif_angkutan;
                $tarif_sampah = $data->tarif_jenis_sampah;
                $tarif_keringanan = $data->keringanan_tarif;
                
                $this->Pembayarandetail_model->insert_entry($insert_id, $idpenimbangan, $idtruk, $sopir, $bruto, $tara, $neto, $tarif_angkutan, $tarif_sampah, $tarif_keringanan, $array_total[$key]);    
            }
            
        }
        
        // prevent double
        $this->session->set_userdata('last_id_penimbangans', md5($idpenimbangans . date('YmdHi')));
        
        $description = $idva."#".$insert_id;
        // $url = 'https://sriwijaya.bankjatim.co.id/digital/rest/trx/ErOverbook';
        $url = 'https://majapahit.bankjatim.co.id/digital/rest/trx/ErOverbook';

        $data = array(
            // 'key' => 'uW3uETIz5aoPfr582/Q/JV44ZM4Ed/D1a/CWpYd2LPl0iKDck2QA1Zf8S8QAelLVjpkXV5IAHNFYH/W7UuymQ4RpZ7mz1nYe1ii2J6F/MOgzCdwE3ldMHCYLcraKxng5',
            'key' => 'zWqIewSe9Ac4JhagYdknIEl2YDrGliNodjuu1HrAeV0c1mRqgtWep/cp7XKr1kuxTqOs4pqhJIfT2FVfm0ZnxkbDC+tFyz5Z/cPUeW72dZQ6oErcQuYpDUs9abBQLF0/',
            // 'destinationAccount' => '0017515675',
            'destinationAccount' => '0261084228',
            'Amount' => $total,
            'Description' => $description
        );
        
        $jsonDataEncoded = json_encode($data);
        
        
        // log
        file_put_contents('logs-jtm-'.date('Ym').'.txt', $jsonDataEncoded.PHP_EOL , FILE_APPEND | LOCK_EX);
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);
        
        // log
        file_put_contents('logs-jtm-'.date('Ym').'.txt', $response.PHP_EOL , FILE_APPEND | LOCK_EX);
        
        $status = 'FALSE';
        $message = "Empty response from bjatim";
        if (!empty($response)) {
            $response = json_decode($response);
            if ($response->responseCode == '00') {
                $this->Pembayaran_model->update_entry($insert_id, $idpemilik, $response->coreReference);
                $status = 'TRUE';
                $message = 'Pembayaran berhasil';
                
                // trigger insert mutasi
                $this->Mutasi_model->insert_entry('OUT', $description, $total, $insert_id, $idpemilik);
                
                // update terbayar
                foreach ($idpenimbangans as $idpenimbangan) {
                    $this->Penimbangan_model->update_paid($idpenimbangan);
                }
            }
        }
        
        // jika total tarif 0
        if ($total == 0) {
            $this->Pembayaran_model->update_entry($insert_id, $idpemilik, $response->coreReference);
            $status = 'TRUE';
            $message = 'Pembayaran berhasil';
            
            // trigger insert mutasi
            $this->Mutasi_model->insert_entry('OUT', $description, $total, $insert_id, $idpemilik);
            
            // update terbayar
            foreach ($idpenimbangans as $idpenimbangan) {
                $this->Penimbangan_model->update_paid($idpenimbangan);
            }
        }
        
        $data = $this->Pembayaran_model->get_entry($insert_id);
        $data = $data[0];
        $details = $this->Pembayarandetail_model->list_entry($insert_id);
        
        // file_put_contents('log_response_payment.log', json_encode([
        //     'status' => $status,
        //     'message' => $message,
        //     'data' => $data,
        //     'details' => $details
        // ]).PHP_EOL, FILE_APPEND | LOCK_EX);
        
        return $this->set_response([
            'status' => $status,
            'message' => $message,
            'data' => $data,
            'details' => $details
        ], REST_Controller::HTTP_OK);
    }
    
    public function bayar_nanti() {
        // check session
        if (!$this->session->has_userdata('username')) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please login again!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $idpenimbangan = $this->post('idpenimbangan');
        $this->Penimbangan_model->bayar_nanti($idpenimbangan);
        
        $data = $this->Penimbangan_model->get_entry($idpenimbangan);
        $data = $data[0];
        
        return $this->set_response([
            'status' => 'TRUE',
            'data' => $data
        ], REST_Controller::HTTP_OK);
        
    }
    
    public function detail_get($id) {
        // check session
        if (!$this->session->has_userdata('username')) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please login again!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $data = $this->Pembayaran_model->get_entry($id);
        if (empty($data)) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Data not found!'
            ], REST_Controller::HTTP_NOT_FOUND);   
        }
        
        $data = $data[0];
        $data->no_ssrd = '';
        
        $details = $this->Pembayarandetail_model->list_entry($id);
        
        foreach ($details as &$detail) {
            $no_skrd = $detail->idpenimbangan . "/". date('d/mY', strtotime($detail->tanggalkeluar));
            $detail->no_skrd = $no_skrd;
        }
        
        if ($data->status == 'lunas') {
            $data->no_ssrd = $no_skrd;
            
            // jika gelondongan no skrd berbeda
            if (sizeof($details) > 1) {
                $data->no_ssrd = $data->id . "/" . date('d/mY', strtotime($data->created_at));    
            }
        }
        
        $response = [
            'data' => $data,
            'details' => $details
        ];
        
        return $this->set_response($response, REST_Controller::HTTP_OK);
    }

}