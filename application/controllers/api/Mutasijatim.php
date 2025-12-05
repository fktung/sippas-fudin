<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// This can be removed if you use __autoload() in config.php OR use Modular Extensions
/** @noinspection PhpIncludeInspection */
require APPPATH . '/libraries/REST_Controller.php';

// use namespace
use Restserver\Libraries\REST_Controller;

class Mutasijatim extends REST_Controller
{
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
    }
    
    public function index_get() {
        if (empty($this->input->get('tglawal'))) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'tglawal required!'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        $tglawal = $this->input->get('tglawal');
        
        if (empty($this->input->get('tglakhir'))) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'tglakhir required!'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        $tglakhir = $this->input->get('tglakhir');
        
        $url = 'https://majapahit.bankjatim.co.id/digital/rest/nontrx/v';

        $data = array(
            'key' => 'zWqIewSe9Ac4JhagYdknIEl2YDrGliNodjuu1HrAeV0c1mRqgtWep/cp7XKr1kuxTqOs4pqhJIfT2FVfm0ZnxkbDC+tFyz5Z/cPUeW72dZQ6oErcQuYpDUs9abBQLF0/',
            'tglawal' => $tglawal,
            'tglakhir' => $tglakhir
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
        
        $response = json_decode($response);
        
        return $this->set_response($response, REST_Controller::HTTP_OK);
    }
}