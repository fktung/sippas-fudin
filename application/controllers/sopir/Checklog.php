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
class Checklog extends REST_Controller {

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
        $this->load->model('sopir/Checklog_model');
        $this->load->model('sopir/Pemilik_model');
        $this->load->model('sopir/Penimbangan_model');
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
        //$this->output->enable_profiler(TRUE);
        $username = strtolower($this->input->get('username'));
        $users = $this->Checklog_model->tampil_data($username)->result();
        if (sizeof($users)>0)
        {
            $this->set_response($users, REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        }
        else
        {
            $this->set_response($users, REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        }
        
    }

    /**
     * Calculates the great-circle distance between two points, with
     * the Haversine formula.
     * @param float $latitudeFrom Latitude of start point in [deg decimal]
     * @param float $longitudeFrom Longitude of start point in [deg decimal]
     * @param float $latitudeTo Latitude of target point in [deg decimal]
     * @param float $longitudeTo Longitude of target point in [deg decimal]
     * @param float $earthRadius Mean earth radius in [m]
     * @return float Distance between points in [m] (same as earthRadius)
     */
    public function haversineGreatCircleDistance(
      $latitudeFrom, $longitudeFrom, $latitudeTo, $longitudeTo, $earthRadius = 6371000)
    {
      // convert from degrees to radians
      $latFrom = deg2rad($latitudeFrom);
      $lonFrom = deg2rad($longitudeFrom);
      $latTo = deg2rad($latitudeTo);
      $lonTo = deg2rad($longitudeTo);

      $latDelta = $latTo - $latFrom;
      $lonDelta = $lonTo - $lonFrom;

      $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
        cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
      return $angle * $earthRadius;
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
       $idpemilik = strtolower($this->input->post('idpemilik'));
       $username = $this->input->post('username');
       $koordinat = $this->input->post('koordinat');
       $keterangan = $this->input->post('keterangan');
       $berat = $this->input->post('berat'); 
       $status = $this->input->post('status'); 
       $data = array(
              'idpemilik' => $idpemilik,
              'username' => $username,
              'koordinat' => $koordinat,
              'status' => $status,
              'keterangan' => $keterangan,
              'berat' => $berat
              );
      $pemilik = $this->Pemilik_model->get_data_pemilik($idpemilik)->result();
      /*
      $koordinatpemilik = $pemilik[0]->koordinat;
      $koordinatpemilik = str_replace(" ","", $koordinatpemilik);
      //echo $koordinatpemilik;
      if ($koordinatpemilik==""){
        $message = [
          'id' => "0",
          'status' => "FALSE",
          'message' => 'Latitude Longitude Lokasi Belum di set'
        ];  
        $this->set_response($message, REST_Controller::HTTP_CREATED); // CREATED (201) being the HTTP 
        return;
      }
      list($latpemilik, $lonpemilik) = explode(',', $koordinatpemilik);
      //-7.3940231<br>112.6181707<br>-7.3940231<br>112.6181707
      //print_r($latpemilik."<br>");
      //print_r($lonpemilik."<br>");

      list($latchecklog, $lonchecklog) = explode(', ', $koordinat);
      //$latchecklog="-7.2948466";
      //$lonchechlog="112.6878425";
      //print_r($latchecklog."<br>");
      //print_r($lonchecklog."<br>");
      

      $message = [];
      $distance = $this->haversineGreatCircleDistance((float)$latpemilik, (float)$lonpemilik, (float)$latchecklog, (float)$lonchecklog, 6371000);
      //print_r($distance);
      $distance = 400;
      if ($distance<500){
        $message = [
              'id' => "0",
              'status' => "TRUE",
              'message' => 'Save successfull'
        ];
        $id = $this->Checklog_model->input_data($data, 'checklog');  
      }else{
        $message = [
              'id' => "0",
              'status' => "FALSE",
              'message' => 'Jarak anda terlalu jauh '.round($distance)." meter."
        ];  
      }*/
        $message = [
              'id' => "0",
              'status' => "TRUE",
              'message' => 'Save successfull'
        ];
        $id = $this->Checklog_model->input_data($data, 'checklog');  
        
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