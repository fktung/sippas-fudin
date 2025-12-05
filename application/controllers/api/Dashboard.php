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
class Dashboard extends REST_Controller {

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
        $this->load->model('api/Rekappenimbangan_model');
        $this->load->model('api/Rekappembayaran_model');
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
        
        $bulan = $this->input->get('bulan', date('Y-m'));
        
        $data = $this->Rekappenimbangan_model->data_bulanan($bulan);
        foreach ($data as &$d) {
            $d = (double) $d;    
        }
        
        $response = [
            'data' => [
                'value' => $data,
                'bulan' => $bulan
            ]
        ];
        
        return $this->set_response($response, REST_Controller::HTTP_OK);
    }
    
    public function monthly_get() {
        // check session
        if (!$this->session->has_userdata('username')) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please login again!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $bulan = $this->input->get('bulan', date('Y-m'));
        
        $data_penimbangan = $this->Rekappenimbangan_model->data_bulanan($bulan);
        foreach ($data_penimbangan as &$d) {
            $d = (double) $d;    
        }
        
        $data_pembayaran = $this->Rekappembayaran_model->data_bulanan($bulan);
        foreach ($data_pembayaran as &$d1) {
            $d1 = (double) $d1;    
        }
        
        $response = [
            'data' => [
                'penimbangan' => [
                    'value' => $data_penimbangan,
                ],
                'pembayaran' => [
                    'value' => $data_pembayaran,
                ],
                'bulan' => $bulan
            ]
        ];
        
        return $this->set_response($response, REST_Controller::HTTP_OK);
    }
    
    public function yearly_get() {
        // check session
        if (!$this->session->has_userdata('username')) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Please login again!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $list_bulan = [
            '01' => 'Jan',
            '02' => 'Feb',
            '03' => 'Mar',
            '04' => 'Apr',
            '05' => 'Mei',
            '06' => 'Jun',
            '07' => 'Jul',
            '08' => 'Agu',
            '09' => 'Sep',
            '10' => 'Okt',
            '11' => 'Nov',
            '12' => 'Des',
        ];
        
        $tahun = $this->input->get('tahun', date('Y'));
        
        $data_penimbangan = $this->Rekappenimbangan_model->data_tahunan($tahun);

        foreach ($data_penimbangan as &$d) {
            $d['bulan'] = $list_bulan[$d['bulan']];
            $d['jumlah'] = (double) $d['jumlah'];
            $d['berat'] = (double) $d['berat'];
        }
        
        $res_pembayaran = $this->Rekappembayaran_model->data_tahunan($tahun);
        
        $data_pembayaran = [];
        for ($i = 1; $i <= 12; $i++) {
            $bln = str_pad($i, 2, '0', STR_PAD_LEFT);
            $data_pembayaran[] = [
                'bulan' => $list_bulan[$bln],
                'jumlah' => (isset($res_pembayaran[$bln]['jumlah'])) ? (double) $res_pembayaran[$bln]['jumlah'] : 0,
                'total' => (isset($res_pembayaran[$bln]['total'])) ? (double) $res_pembayaran[$bln]['total'] : 0,
            ];   
        }
        
        $response = [
            'data' => [
                'penimbangan' => [
                    'value' => $data_penimbangan,
                ],
                'pembayaran' => [
                    'value' => $data_pembayaran,
                ],
                'tahun' => $tahun
            ]
        ];
        
        return $this->set_response($response, REST_Controller::HTTP_OK);
    }

}