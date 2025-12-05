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
class Sendnotif extends REST_Controller {

    function __construct()
    {
        // Construct the parent class
        parent::__construct();

        // Configure limits on our controller methods
        // Ensure you have created the 'limits' table and enabled 'limits' within application/config/rest.php
        $this->methods['users_get']['limit'] = 500; // 500 requests per hour per user/key
        $this->methods['users_post']['limit'] = 100; // 100 requests per hour per user/key
        $this->methods['users_delete']['limit'] = 50; // 50 requests per hour per user/key
        $this->load->model('api/Notification_model');
    }

    public function index_get(){
        //$this->output->enable_profiler(TRUE);
        $notif = $this->Notification_model->get_data_notification();

        if (sizeof($notif)>0){

            foreach ($notif as $row):


                $url = 'https://fcm.googleapis.com/fcm/send';
                
                $id = $row->token;
                $mess = $row->productname." dibid oleh ".$row->firstname;
                $fields = array (
                        'to' => $id,
                        'notification' => array (
                                "body" => $mess,
                                "title" => "Informasi Bidding",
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
                
                curl_close ( $ch );

                $data = array(
                  'sent' => '1',
                  'statusresult' => $result,
                  'token' => $id
                  );
                $status = $this->Notification_model->update_data($data, 'notification', $row->id);
            endforeach;
        }

    }

    

}