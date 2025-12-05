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
class Curlbankjatim extends REST_Controller {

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
        $this->load->model('verifikator/Verifikasi_model');
        $this->load->helper('string');
    }

    /***
    * LOGIN
    ***/

    public function index_get(){
        $this->load->library('curl');
$result = $this->curl->simple_get('http://sriwijaya.bankjatim.co.id/');
var_dump($result);
die();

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
        //$this->output->enable_profiler(TRUE);
        $tanggal = strtolower($this->input->get('tanggal'));
        $data = $this->Verifikasi_model->tampil_data($tanggal)->result();
        print_r($tanggal);
        if (sizeof($data)>0)
        {
            $this->set_response($data, REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        }
        else
        {
            $this->set_response($data, REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        }
        
    } 

    /***
    * POST CREATE
    ***/
    public function index_post()
    {
      $access = true;
      foreach (getallheaders() as $name => $value) {
          //echo "$name: $value\n";
          if (($name=="Authorization") && ($value=="c5821a61de381a75431a0c1376b7a127")){
              $access = true;
          }
      }
      if ($access==false){
          echo "you cannot access this api";
          return;
      }
       //$this->output->enable_profiler(TRUE);
       $idjenissampah = strtolower($this->input->post('idjenissampah'));
       $username = $this->input->post('username');
       $koordinat = $this->input->post('koordinat');
       $keterangan = $this->input->post('keterangan');
       $data = array(
              'idjenissampah' => $idjenissampah,
              'username' => $username,
              'koordinat' => $koordinat,
              'keterangan' => $keterangan
              ); 
        $message = [
              'id' => "0",
              'status' => "TRUE",
              'message' => 'Save successfull'
        ];
        
        if ($status=="Masuk"){
              $datachecklog = array(
                'checkin' => date('Y-m-d H:i:s')
                );
              $id = $this->Penimbangan_model->update_data($datachecklog, 'penimbangan', $pemilik[0]->id, date('Y-m-d'));  
        }
        if ($status=="Keluar"){
          $datachecklog = array(
            'checkout' => date('Y-m-d H:i:s')
            );
          $id = $this->Penimbangan_model->update_data($datachecklog, 'penimbangan', $pemilik[0]->id, date('Y-m-d'));  
    }


      $this->set_response($message, REST_Controller::HTTP_CREATED); // CREATED (201) being the HTTP 
        
    }

}