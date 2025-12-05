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
class Indikator extends REST_Controller {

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
        $this->load->model('retribusi/Indikator_model');
        $this->load->helper('string');
    }

    public function index_get(){
        // Users from a data store e.g. database
        $indikator = $this->get('berat');
        $id = "1";
        $data = array(
            'idtimbangan' => $id,
            'berat' => $indikator
            );
        $id = $this->Indikator_model->update_data($data, 'indikator', $id);
        echo "sukses";
    }
    

    /***
    * POST CREATE
    ***/
    public function index_post()
    {
       //$this->output->enable_profiler(TRUE);
       $id = $this->input->post('id');
       $berat = $this->input->post('berat');
       $indikator = $this->input->post('indikator');
       $data = array(
              'idtimbangan' => $id,
              'berat' => $berat,
              'indikator' => $indikator
              );
      $id = $this->Indikator_model->update_data($data, 'indikator', $id);
      $message = [
            'id' => $id,
            'message' => 'Save successfull'
        ];

      $this->set_response($message, REST_Controller::HTTP_CREATED); // CREATED (201) being the HTTP response code
    }

}