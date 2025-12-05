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
class Notification extends REST_Controller {

    function __construct()
    {
        // Construct the parent class
        parent::__construct();

        // Configure limits on our controller methods
        // Ensure you have created the 'limits' table and enabled 'limits' within application/config/rest.php
        $this->methods['users_get']['limit'] = 500; // 500 requests per hour per user/key
        $this->methods['users_post']['limit'] = 100; // 100 requests per hour per user/key
        $this->methods['users_delete']['limit'] = 50; // 50 requests per hour per user/key
    }

    public function index_get(){
        //$this->output->enable_profiler(TRUE);
        $url = 'https://fcm.googleapis.com/fcm/send';
        $id = 'eYNyKj2UdkA:APA91bF1qHwpwjmoO46DdqdiVIj84KBQ2T-ZNP2FJ2NUymchzDontxLAebzJf_TmIKo-ZhmP_JqHGiI4M44uGvI8KU6mi_JUgj-LcxKcvPyE_xs03CaNB6vcsxtfZXrBRMilsGm7iKYy';
        $id = 'dmimF4QyO94:APA91bGNAxcLZcV91d7tLH7XjOqw1JDk3MKWpIaamX8mejgBnwlPNp5YNDYRzN1oWL21QNU39dAY3Inskh-tdRKdKeCrj1FVRRqBSsVtgYMxtp-Lp9GARtOvBFipidjJ7W7JffhrYlAL';
        $mess = 'Dapatkan ikan koi kualitas terbaik';
        $fields = array (
                'to' => '/topics/refresh1',//$id
                'notification' => array (
                        "body" => $mess,
                        "title" => "Royal KOI Indonesia",
                        "icon" => "myicon",
                ),
                'data' => array(
                        "action"=>"bidding",
                        "productid" => "1"
                )
        );
        $fields = json_encode ( $fields );
        $headers = array (
                'Authorization: key=' . "AAAAkj36r5E:APA91bGpm1j_Ofu71cPB2VSq5gTSHJbmL9ZoLlwCQoiqYaSF7hIIRz2qrgiBWQlC3YpkqwbihzMdWvhQoNMVFESB5GcOVJo39-cswO3vsVy_-ciX5KOLmRTkEYHTF4robEXueP2iSZuO",
                'Content-Type: application/json'
        );

        $ch = curl_init ();
        curl_setopt ( $ch, CURLOPT_URL, $url );
        curl_setopt ( $ch, CURLOPT_POST, true );
        curl_setopt ( $ch, CURLOPT_HTTPHEADER, $headers );
        curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
        curl_setopt ( $ch, CURLOPT_POSTFIELDS, $fields );

        $result = curl_exec ( $ch );
        print_r($result);
        curl_close ( $ch );
    }

    /***
    * POST CREATE
    ***/

    public function index_post()
    {
       //$this->output->enable_profiler(TRUE);
       $token = $this->input->post('token');
       $title = $this->input->post('title');
       $body = $this->input->post('body');
       $id="";
       $message = [
            'id' => $id,
            'message' => 'Save successfull'
        ];
        $url = 'https://fcm.googleapis.com/fcm/send';
        $id = $token;
        $mess = $body;
        $fields = array (
                'to' => $id,
                'notification' => array (
                        "body" => $mess,
                        "title" => $title,
                        "icon" => "myicon"
                )
        );
        $fields = json_encode ( $fields );
        $headers = array (
                'Authorization: key=' . "AAAAkj36r5E:APA91bGpm1j_Ofu71cPB2VSq5gTSHJbmL9ZoLlwCQoiqYaSF7hIIRz2qrgiBWQlC3YpkqwbihzMdWvhQoNMVFESB5GcOVJo39-cswO3vsVy_-ciX5KOLmRTkEYHTF4robEXueP2iSZuO",
                'Content-Type: application/json'
        );

        $ch = curl_init ();
        curl_setopt ( $ch, CURLOPT_URL, $url );
        curl_setopt ( $ch, CURLOPT_POST, true );
        curl_setopt ( $ch, CURLOPT_HTTPHEADER, $headers );
        curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
        curl_setopt ( $ch, CURLOPT_POSTFIELDS, $fields );

        $result = curl_exec ( $ch );
        print_r($result);
        curl_close ( $ch );
    }

}