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
class Topup extends REST_Controller {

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
        
        // return $this->set_response([
        //     'status' => "FALSE",
        //     'message' => 'Topup under construction!'
        // ], REST_Controller::HTTP_BAD_REQUEST);

        // Configure limits on our controller methods
        // Ensure you have created the 'limits' table and enabled 'limits' within application/config/rest.php
        // $this->methods['index_get']['limit'] = 500; // 500 requests per hour per user/key
        // $this->methods['index_post']['limit'] = 100; // 100 requests per hour per user/key
        // $this->methods['index_put']['limit'] = 100; // 100 requests per hour per user/key
        // $this->methods['index_delete']['limit'] = 50; // 50 requests per hour per user/key
        $this->load->model('api/Topup_model');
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
        
        $data = $this->Topup_model->list_entry_active_this_month();
        // $data = $this->Topup_model->list_entry();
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
        
        if (empty($this->post('nominal'))) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Nominal required'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        $idpemilik = $this->session->userdata('idpemilik');
        $nominal  = $this->input->post('nominal', 0);
        
        // check existing
        $existing_topup = $this->Topup_model->get_active_entry_by_idpemilik_and_nominal($idpemilik, $nominal);
        if (!empty($existing_topup)) {
            $this->Topup_model->update_entry_nonaktif($existing_topup[0]->id);
            // return $this->set_response([
            //     'status' => "FALSE",
            //     'message' => 'Save failed, VA sebelumnya belum lunas!'
            // ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        $insert_id = $this->Topup_model->insert_entry();
        if (!$insert_id) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Save failed!'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        // create va bank jatim
        $idva = $this->session->userdata('idva');
        $namapemilik = $this->session->userdata('namapemilik');
        $nominal = (double) $this->post('nominal');
        $berita = $this->post('berita');
        $today = date('Y-m-d');
        $expiredate = date('Ymd', strtotime($today . ' + 1 month'));
        $expiredate2 = date('Y-m-d', strtotime($today . ' + 1 month'));
        $flag = 2;
        
        $data = array(
            'VirtualAccount' => $idva,
            'Nama' => preg_replace('/\W+/', ' ', $namapemilik),
            'TotalTagihan' => $nominal,
            'TanggalExp' => $expiredate,
            'Berita1' => "Pembayaran Topup",
            'Berita2' => $berita,
            'Berita3' => $insert_id,
            'Berita4' => "",
            'Berita5' => "",
            'FlagProses' => $flag
        );
        
        function createVA($data) {
            // substrict Nama params
            if (strlen($data['Nama']) > 50) {
                $temp = explode(" ", $data['Nama']);
                $new_name = $temp[0] . " " . $temp[sizeof($temp) -1];
                $data['Nama'] = $new_name;
            }
            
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
            
            return $response;
        }
        
        $response = createVA($data);
        $data_response = json_decode($response);
        
        if ($data_response->Status->ResponseCode == '56' || $data_response->Status->ResponseCode == 'XX') {
            // change flag
            $data['FlagProses'] = 1;
            $response = createVA($data);
            $data_response = json_decode($response);
         
        }   

        if ($data_response->Status->IsError) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => $data_response->Status->ErrorDesc
            ], REST_Controller::HTTP_BAD_REQUEST);
            die();
        }
        
        if ($data_response->Status->ResponseCode == '00') {
            $this->Topup_model->update_entry($insert_id, $idva, $expiredate2);
        }
        
        return $this->set_response(['message' => 'Success'], REST_Controller::HTTP_OK);
    }
    
    public function active_get() {
        // check session
        if (!$this->session->has_userdata('username')) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please login again!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $active = null;
        $data = $this->Topup_model->get_active_entry();
        if (!empty($data)) $active = $data[0];
        
        $response = [
            'data' => $active
        ];
        
        return $this->set_response($response, REST_Controller::HTTP_OK);
    }
    
    public function callback_post() {
        $data = json_decode(file_get_contents("php://input"));
        $va = $data->VirtualAccount;
        $amount = $data->Amount;
        $reference = $data->Reference;
        $tanggal = $data->Tanggal;
        
        print_r($data);
    }
    
    public function rekam_post() {
        // check session
        if (!$this->session->has_userdata('username')) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please login again!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        if (empty($this->post('no_va'))) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'no_va required'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        if (empty($this->post('nominal'))) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'nominal required'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        if (empty($this->post('ref'))) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'ref required'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        $va = $this->post('no_va');
        $reference = $this->post('ref');
        $amount = $this->post('nominal');
        
        $wr = $this->Wajibretribusi_model->get_data_by_idva($va);
        if (!empty($wr)) {
            $idpemilik = $wr[0]->id;
            
            // check reference in topup
            $existed_topup = $this->Topup_model->get_entry_by_idpemilik_and_reference($idpemilik, $reference, $amount);
            if (!empty($existed_topup)) {
                $respon['ErrorDesc'] = 'Sudah terbayar';
                $jsondata =  json_encode($respon, JSON_PRETTY_PRINT);
                echo $jsondata;
                die();
            }
            
            $topup = $this->Topup_model->get_active_entry_by_idpemilik_and_nominal($idpemilik, $amount);
            if (empty($topup)) {
                $respon['ErrorDesc'] = 'Topup tidak ditemukan';
                $jsondata =  json_encode($respon, JSON_PRETTY_PRINT);
                echo $jsondata;
                die();
            }
                
            $id_topup = $topup[0]->id;
            $description = $idpemilik."#".$id_topup;
            
            // update status topup
            $this->Topup_model->update_entry_lunas($id_topup, $reference);
            
            // insert mutasi
            if ($this->Mutasi_model->insert_entry('IN', $description, $amount, $id_topup, $idpemilik)) {
                // update saldo
                $saldo = $this->Mutasi_model->get_saldo_by_idpemilik($idpemilik);
                $this->Wajibretribusi_model->update_saldo_by_idpemilik($saldo, $idpemilik);
            }
            
            $jsondata =  json_encode(['Message' => 'Berhasil'], JSON_PRETTY_PRINT);
            echo $jsondata;
            die();
        }
        
    }

}