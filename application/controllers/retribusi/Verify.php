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
class Verify extends REST_Controller {

    function __construct()
    {
        // Construct the parent class
        parent::__construct();

        // Configure limits on our controller methods
        // Ensure you have created the 'limits' table and enabled 'limits' within application/config/rest.php
        $this->methods['index_get']['limit'] = 500; // 500 requests per hour per user/key
        $this->load->model('api/Member_model');
        $this->load->helper('string');
    }

    /***
    * LOGIN
    ***/

    public function index_get(){
        // Users from a data store e.g. database
        $email = $this->get('email');
        $verifycode = $this->get('verifycode'); 
        $users = $this->Member_model->get_data_verify($email,$verifycode)->result();
        
        if (sizeof($users)>0)
        {
          $data = array(
              'verificationcode' => $verifycode,
              'status' => 'ACTIVE'
              );
          $id = $this->Member_model->update_data($data, 'member', $email);
          $message = [
                'id' => $id,
                'status' => 'VALID',
                'message' => 'Verify code successfull'
            ];
          $this->set_response($message, REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        }
        else
        {
            $this->set_response([
                'status' => 'INVALID',
                'message' => 'Verify code wrong'
            ], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
        }
        
    }
}