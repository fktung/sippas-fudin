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
class Email extends REST_Controller {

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
        $this->output->enable_profiler(TRUE);
        /*
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL,"https://royalkoi.id/invoice?no_pembelian=" . $id_pembelian);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $dataCURL = curl_exec($ch);
        curl_close ($ch);
        */
        $config = [
            'mailtype'  => 'html',
            'charset'   => 'utf-8',
            'protocol'  => 'smtp',
            'smtp_host' => 'mail.royalkoi.id',
            'smtp_user' => 'noreply@royalkoi.id',  // Email gmail
            'smtp_pass'   => 'royalkoi123#',  // Password gmail
            'smtp_crypto' => 'ssl',
            'smtp_port'   => 465,
            'crlf'    => "\r\n",
            'newline' => "\r\n"
        ];

        // Load library email dan konfigurasinya
        $this->load->library('email', $config);

        $cust_email = "adienet@gmail.com";
        $emailmessage = "<html><head><meta http-equiv='Content-Type' content='text/html; charset=utf-8'></head><body>Dear, <br><br> Proses pembelian product anda di Pandawa telah di-Reject dengan alasan. Jika ada yang perlu dipertayakan bisa langsung hubungi admin pandawa melalui email (admin@pandawa.co). </br> </br> Best regards, Admin Pandawa</body></html>";
        
        $config['mailtype'] = 'html';
        $this->email->initialize($config);
        
        $this->email->from('noreply@royalkoi.id', 'RoyalKoi');
        $this->email->to($cust_email);
        // $this->email->cc('adienet@gmail.com');
        
        $this->email->subject('TEST');
        $this->email->message($emailmessage);
        
        $this->email->send();
    }

}