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
class User extends REST_Controller {

    function __construct()
    {
        // Construct the parent class
        parent::__construct();

        // Configure limits on our controller methods
        // Ensure you have created the 'limits' table and enabled 'limits' within application/config/rest.php
        $this->methods['index_get']['limit'] = 500; // 500 requests per hour per user/key
        $this->methods['index_post']['limit'] = 100; // 100 requests per hour per user/key
        $this->methods['index_put']['limit'] = 100; // 100 requests per hour per user/key
        $this->methods['index_delete']['limit'] = 50; // 50 requests per hour per user/key
        $this->load->model('outsource/User_model');
        $this->load->helper('string');
    }

    /***
    * LOGIN
    ***/

    public function index_get(){
        $access = false;
        foreach (getallheaders() as $name => $value) {
            //echo "$name: $value\n";
            if (($name=="Authorization") && ($value=="c5821a61de381a75431a0c1376b7a127")){
                $access = true;
            }
        }
        //if ($access==false){
        //    echo "you cannot access this api";
        //    return;
        //}
        // Users from a data store e.g. database
        $id = $this->get('username');
        $password = $this->get('password');
        $users = $this->User_model->get_data_user($id,$password)->result();
        
        if (sizeof($users)>0)
        {
            $this->set_response($users[0], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        }
        else
        {
            $this->set_response([
                'status' => "FALSE",
                'message' => 'Username/Password Salah!'
            ], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
        }
        
    }

    /***
    * POST CREATE
    ***/
    public function index_post()
    {

        // $access = true;
        // foreach (getallheaders() as $name => $value) {
        //     //echo "$name: $value\n";
        //     if (($name=="Authorization") && ($value=="c5821a61de381a75431a0c1376b7a127")){
        //         $access = true;
        //     }
        // }
        // if ($access==false){
        //     echo "you cannot access this api";
        //     return;
        // }
        //$this->output->enable_profiler(TRUE); 
        $data = array(
              'username' => $this->post('username'),
              'password' => $this->post('password')
              );
        $username = $this->post('username');
        $password = $this->post('password');
        $users = $this->User_model->get_data_user($username,$password)->row();
        
        if (count($users)>0)
        {
            $message = [
                'data' => $users,
                'status' => "TRUE",
                'message' => 'Login successfull',
                'accessToken'=> 'app_access_token', 
                'refreshToken'=> 'app_refresh_token'
            ];
            $this->set_response($message, REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            
        }
        else
        {
            $message = [
                'data' => "0",
                'status' => "FALSE",
                'message' => 'Login failed',
                'accessToken'=> 'app_access_token', 
                'refreshToken'=> 'app_refresh_token'
            ];
            $this->set_response($message, REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        }
        
      $this->set_response($message, REST_Controller::HTTP_CREATED); // CREATED (201) being the HTTP 
        
    }

}