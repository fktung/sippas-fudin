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
class Mutasi extends REST_Controller {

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
        $this->load->model('api/Mutasi_model');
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
        
        $data = $this->Mutasi_model->list_entry();
        $response = [
            'data' => $data
        ];
        
        return $this->set_response($response, REST_Controller::HTTP_OK);
    }

    public function saldo_get() {
        $saldo = $this->Mutasi_model->get_saldo();
        return $this->set_response(['saldo' => $saldo], REST_Controller::HTTP_OK);
    }
    
    public function jatim_get() {
        // $url = 'https://sriwijaya.bankjatim.co.id/digital/rest/nontrx/DescNew';
        // $url = 'https://majapahit.bankjatim.co.id/digital/rest/nontrx/DescNew';
        // $url = 'https://majapahit.bankjatim.co.id/digital/rest/nontrx/v';
        $url = 'https://majapahit.bankjatim.co.id/digital/rest/nontrx/DescNew';
        $data = array(
            'key' => 'pOA/apHoWiYuXHj9PjGMRJVAtvDJ0HhZwZjjR/qbKV5YQIMnf21Z80Bx+VWQBGIcA/Vgip/UmsHqz9ehI+e/fPN/5gPQPIWuh93DqjvK6XU1oSU/BLpeaR+RXhg7ZLEf',
            // 'key' => 'Yas1sxj/ueG3RyWXhdT9aeFizKS1QHq4x+moq/HLkjwC72ief9vzAYkQLTZ5mlScon3Q8j/egI2WACOPJzdwHAN7lRaf5q9Du92tY9lcMUlikeXs5VaOnqVQ+zimEzRC',
            'cari' => '17017',
            // 'Tanggal' => '20230801',
            'tglakhir' => '20230220'
        );
        
        $jsonDataEncoded = json_encode($data);
        
        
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
        
        // print_r($response);
    }

}