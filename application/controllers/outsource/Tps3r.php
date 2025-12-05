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
class Tps3r extends REST_Controller {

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
        $this->load->model('outsource/Tps3r_model');
        $this->load->helper('string');
    }

    /***
    * LOGIN
    ***/
    
    public function tpst_list_post()
    {
            $hasildata = $this->Tps3r_model->tpstlist($this->input->post());
            $rows = array();
            foreach ($hasildata->result() as $data) {
                $rows[] = $data;
            }
            $this->response([
                'status' => 'oke',
                'pesan' => 'Data tersedia',
                'data' => $rows
            ], REST_Controller::HTTP_OK);
    }
    
    public function input_outsource_post()
    {
        $hasildata = $this->Tps3r_model->input_outsource($this->input->post());
            $this->response([
                'status' => $hasildata['result'],
                'pesan' => $hasildata['pesan'],
            ], REST_Controller::HTTP_OK);
    }
    
    public function cek_outsource_post()
    {
        $hasildata = $this->Tps3r_model->cek_outsource($this->input->post());
            $this->response([
                'status' => $hasildata['result'],
                'pesan' => $hasildata['pesan'],
            ], REST_Controller::HTTP_OK);
    }

    public function index_geta(){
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
        $tahun = strtolower($this->input->get('tahun'));
        $bulan = strtolower($this->input->get('bulan'));
        $idva = strtolower($this->input->get('idva'));
        $users = $this->Tps3r_model->tampil_data($username,$tahun,$bulan,$idva)->result();
        if (sizeof($users)>0)
        {
            $this->set_response($users, REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        }
        else
        {
            $this->set_response($users, REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        }
        
    }

    /***
    * POST CREATE
    ***/
    public function index_posta()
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
        $data = array(
              'bulan' => $this->input->post('bulan'),
              'tahun' => $this->input->post('tahun'),
              'idva' => $this->input->post('idva'),
              'username' => $this->input->post('username'),
              'koordinat' => $this->input->post('koordinat'),
              'jml_penduduk_desa' => $this->input->post('jml_penduduk_desa'),
              'volume_sampah_perhari' => $this->input->post('volume_sampah_perhari'),
              'tahun_pembangunan' => $this->input->post('tahun_pembangunan'),
              'anggaran_pembangunan' => $this->input->post('anggaran_pembangunan'),
              'status' => $this->input->post('status'),
              'jml_rt' => $this->input->post('jml_rt'),
              'jml_rw' => $this->input->post('jml_rw'),
              'jumlah_unit_sumber_sampah' => $this->input->post('jumlah_unit_sumber_sampah'),
              'keterangan' => $this->input->post('keterangan'),
              'unit_gerobak' => $this->input->post('unit_gerobak'),
              'ritasi_per_hari_gerobak' => $this->input->post('ritasi_per_hari_gerobak'),
              'volume_per_bulan_gerobak' => $this->input->post('volume_per_bulan_gerobak'),
              'unit_motor_roda_tiga' => $this->input->post('unit_motor_roda_tiga'),
              'ritas_per_hari_motor' => $this->input->post('ritas_per_hari_motor'),
              'volume_per_bulan_motor' => $this->input->post('volume_per_bulan_motor'),
              'unit_pickup' => $this->input->post('unit_pickup'),
              'ritas_per_hari_pickup' => $this->input->post('ritas_per_hari_pickup'),
              'volume_per_bulan_pickup' => $this->input->post('volume_per_bulan_pickup'),
              'an_organik' => $this->input->post('an_organik'),
              'organik' => $this->input->post('organik'),
              'dumptruck_ritasi' => $this->input->post('dumptruck_ritasi'),
              'armroll_ritasi' => $this->input->post('armroll_ritasi')
              );
        $message = [
              'id' => "0",
              'status' => "TRUE",
              'message' => 'Save successfull'
        ];
        $id = $this->Tps3r_model->input_data($data, 'tps3r');  


      $this->set_response($message, REST_Controller::HTTP_CREATED); // CREATED (201) being the HTTP 
        
    }

}