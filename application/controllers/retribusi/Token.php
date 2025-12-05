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
class Token extends REST_Controller {

    function __construct()
    {
        // Construct the parent class
        parent::__construct();

        // Configure limits on our controller methods
        // Ensure you have created the 'limits' table and enabled 'limits' within application/config/rest.php
        $this->methods['index_post']['limit'] = 500; // 500 requests per hour per user/key
        $this->load->model('api/Member_model');
        $this->load->helper('string');
    }

    /***
    * TOKEN PUT
    ***/

    public function index_post(){
        //$this->output->enable_profiler(TRUE);
        // Users from a data store e.g. database
        $email = $this->post('email');
        $token = $this->post('token'); 
        $data = array(
              'token' => $token
              );
        $id = $this->Member_model->update_data($data, 'member', $email);
        $message = [
                'id' => $id,
                'message' => 'Token successfull updated'
            ];
          $this->set_response($message, REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
    }
}