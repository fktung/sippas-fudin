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
class Auth extends REST_Controller {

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
        
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method == "OPTIONS") {
            if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
                // may also be using PUT, PATCH, HEAD etc
                header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
        
            if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
                header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");
                
            die();
        }
        
        header("Access-Control-Allow-Credentials: true");
        
        // Construct the parent class
        parent::__construct();

        // Configure limits on our controller methods
        // Ensure you have created the 'limits' table and enabled 'limits' within application/config/rest.php
        // $this->methods['index_get']['limit'] = 500; // 500 requests per hour per user/key
        // $this->methods['index_post']['limit'] = 100; // 100 requests per hour per user/key
        // $this->methods['index_put']['limit'] = 100; // 100 requests per hour per user/key
        // $this->methods['index_delete']['limit'] = 50; // 50 requests per hour per user/key
        $this->load->model('api/User_model');
        $this->load->model('api/Wajibretribusi_model');
        $this->load->library('session');
        // $this->load->helper('string');
        
    }

    /***
    * LOGIN
    ***/
    public function index_post() {
        if (empty($this->post('username'))) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Username required'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        if (empty($this->post('password'))) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Password required'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        $username = $this->post('username');
        $password = $this->post('password');
        
        $users = $this->User_model->get_data_user($username, $password);
        if (empty($users)) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Username or Password is wrong!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $user = (array) $users[0];

        $this->session->set_userdata($user);
        
        // session lifetime
        $user['lifetime'] = ini_get("session.gc_maxlifetime");
        
        return $this->set_response($user, REST_Controller::HTTP_OK);
        
    }
    
    public function changepass_post()
    {
        if (empty($this->session->has_userdata('username'))) {
            return $this->set_response([
                'status' => "FALSE",
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        if (empty($this->post('old_password'))) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Old password required'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        if (empty($this->post('new_password'))) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'New password required'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
        
        $username = $this->session->userdata('username');
        $old_password = $this->post('old_password');
        $new_password = $this->post('new_password');
        
        $users = $this->User_model->get_data_user($username, $old_password);
        if (empty($users)) {
            return $this->set_response([
                'status' => "FALSE",
                'message' => 'Old password is wrong!'
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $change = $this->User_model->changepass_data_user($username, $new_password);
        
        return $this->set_response([
            'status' => "TRUE",
        ], REST_Controller::HTTP_OK);
    }
    
    public function check_get() {
        if (empty($this->session->has_userdata('username'))) {
            return $this->set_response([
                'status' => "FALSE",
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        // echo date_default_timezone_get();
        return $this->set_response([
            'status' => "TRUE",
        ], REST_Controller::HTTP_OK);
    }
    
    public function me_get() {
        if (empty($this->session->has_userdata('username'))) {
            return $this->set_response([
                'status' => "FALSE",
            ], REST_Controller::HTTP_UNAUTHORIZED);
        }
        
        $me = null;
        $data = $this->Wajibretribusi_model->get_data();
        if (!empty($data)) {
            $me = $data[0];    
        }
        
        return $this->set_response([
            'status' => "TRUE",
            'data' => $me,
        ], REST_Controller::HTTP_OK);
    }
    
    public function signout_get() {
        $this->session->sess_destroy();
        
        return $this->set_response([], REST_Controller::HTTP_OK);
    }

}