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
class Tagihanlain extends REST_Controller {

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
        $this->load->model('api/Tagihanlain_model');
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
        
        $data = $this->Tagihanlain_model->list_entry();
        $response = [
            'data' => $data
        ];
        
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
        
        // check level
        $allowed_role = ['4', '13'];
        if (!in_array($this->session->userdata('levelid'), $allowed_role)) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Role user tidak diijinkan!'
            ], REST_Controller::HTTP_UNAUTHORIZED);   
        }
        
        if (empty($this->post('va_pjl'))) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'va_pjl required'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        if (empty($this->post('keterangan'))) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Keterangan required'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        if (empty($this->post('nominal'))) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Nominal required'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        $va_pjl = $this->post('va_pjl');
        $keterangan = $this->post('keterangan');
        $nominal = $this->post('nominal');
        
        $user = $this->Wajibretribusi_model->get_data_by_idva($va_pjl);
        if (empty($user)) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'VA tidak ditemukan'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        $idwajibretribusi = $user[0]->id;
        
        $insert_id = $this->Tagihanlain_model->insert_entry($idwajibretribusi, $keterangan, $nominal);
        if (!$insert_id) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Save failed!'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        return $this->set_response(['message' => 'Success'], REST_Controller::HTTP_OK);
    }
    
    public function approve_post($id) {
        // check session
        if (!$this->session->has_userdata('username')) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please login again!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $data = $this->Tagihanlain_model->get_entry($id);
        if (empty($data)) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Data tagihan tidak ditemukan!'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
        
        // create va bank jatim
        $idva = '1701700' . date('ymd') . '001' ;
        $max_va = $this->Tagihanlain_model->get_max_va();
        if (!empty($max_va)) {
            $idva = '1701700' . date('ymd') . str_pad(($max_va + 1), 3, '0', STR_PAD_LEFT) ;
        }
        
        $namapemilik = $data->namapemilik;
        $nominal = (double) $data->nominal;
        $berita = $data->keterangan;
        $today = date('Y-m-d');
        $expiredate = date('Ymd', strtotime($today . ' + 2 years'));
        $expiredate2 = date('Y-m-d', strtotime($today . ' + 2 years'));
        $flag = 1;
        
        $data = array(
            'VirtualAccount' => $idva,
            'Nama' => preg_replace('/\W+/', ' ', $namapemilik),
            'TotalTagihan' => $nominal,
            'TanggalExp' => $expiredate,
            'Berita1' => "Pembayaran tagihan lain-lain",
            'Berita2' => $berita,
            'Berita3' => $id,
            'Berita4' => "",
            'Berita5' => "",
            'FlagProses' => $flag
        );
        
        $jsonDataEncoded = json_encode($data);
        
        // log
        file_put_contents('logs-jtmva-'.date('Ym').'.txt', $jsonDataEncoded.PHP_EOL , FILE_APPEND | LOCK_EX);
        
        $url = 'https://jatimva.bankjatim.co.id/Va/RegPen';
        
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
        
        file_put_contents('logs-jtmva-'.date('Ym').'.txt', $response.PHP_EOL , FILE_APPEND | LOCK_EX);
        
        $data_response = json_decode($response);
        
        if ($data_response->Status->ResponseCode == '00') {
            $this->Tagihanlain_model->set_va($id, $idva, $expiredate2);
        }
        
        return $this->set_response(['message' => 'Success'], REST_Controller::HTTP_OK);
    }
    
    public function complete_post($id)
    {
         // check session
        if (!$this->session->has_userdata('username')) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please login again!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $data = $this->Tagihanlain_model->get_entry($id);
        if (empty($data)) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Data tagihan tidak ditemukan!'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
        
        $total = $data->nominal;
        $description = $data->no_va."#".$data->id;
        $url = 'https://sriwijaya.bankjatim.co.id/digital/rest/trx/ErOverbook';
        // $url = 'https://majapahit.bankjatim.co.id/digital/rest/trx/ErOverbook';

        $data = array(
            'key' => 'uW3uETIz5aoPfr582/Q/JV44ZM4Ed/D1a/CWpYd2LPl0iKDck2QA1Zf8S8QAelLVjpkXV5IAHNFYH/W7UuymQ4RpZ7mz1nYe1ii2J6F/MOgzCdwE3ldMHCYLcraKxng5',
            // 'key' => 'zWqIewSe9Ac4JhagYdknIEl2YDrGliNodjuu1HrAeV0c1mRqgtWep/cp7XKr1kuxTqOs4pqhJIfT2FVfm0ZnxkbDC+tFyz5Z/cPUeW72dZQ6oErcQuYpDUs9abBQLF0/',
            'destinationAccount' => '0017515675',
            // 'destinationAccount' => '0261084228',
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
                $this->Tagihanlain_model->complete_va($data->id, $response->coreReference);
                $status = 'TRUE';
                $message = 'Pembayaran berhasil';
                
                // trigger insert mutasi
                // $this->Mutasi_model->insert_entry('OUT', $description, $total, $data->id, $idpemilik);
            }
        }

        return $this->set_response(['message' => $message], REST_Controller::HTTP_OK);
    }
    
    public function cancel_post($id) {
        // check session
        if (!$this->session->has_userdata('username')) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please login again!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $data = $this->Tagihanlain_model->get_entry($id);
        if (empty($data)) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Data tagihan tidak ditemukan!'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
        
        // create va bank jatim
        $idva = $data->no_va;
        $namapemilik = $data->namapemilik;
        $nominal = (double) $data->nominal;
        $berita = $data->keterangan;
        $day = $data->expired_at;
        $expiredate = date('Ymd', strtotime($day));
        $expiredate2 = date('Y-m-d', strtotime($day));
        $flag = 3;
        
        $data = array(
            'VirtualAccount' => $idva,
            'Nama' => preg_replace('/\W+/', ' ', $namapemilik),
            'TotalTagihan' => $nominal,
            'TanggalExp' => $expiredate,
            'Berita1' => "Pembayaran tagihan lain-lain",
            'Berita2' => $berita,
            'Berita3' => $id,
            'Berita4' => "",
            'Berita5' => "",
            'FlagProses' => $flag
        );
        
        $jsonDataEncoded = json_encode($data);
        
        // log
        file_put_contents('logs-jtmva-'.date('Ym').'.txt', $jsonDataEncoded.PHP_EOL , FILE_APPEND | LOCK_EX);
        
        $url = 'https://jatimva.bankjatim.co.id/Va/RegPen';
        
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
        
        file_put_contents('logs-jtmva-'.date('Ym').'.txt', $response.PHP_EOL , FILE_APPEND | LOCK_EX);
        
        $data_response = json_decode($response);
        
        if ($data_response->Status->ResponseCode == '00') {
            $this->Tagihanlain_model->cancel_va($id, $idva, $expiredate2);
        }
        
        return $this->set_response(['message' => 'Success'], REST_Controller::HTTP_OK);
    }

}