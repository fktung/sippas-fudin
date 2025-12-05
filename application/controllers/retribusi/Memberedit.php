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
class Memberedit extends REST_Controller {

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
        $this->load->model('api/Member_model');
        $this->load->helper('string');
    }

    /***
    * LOGIN
    ***/

    public function index_get(){
        // Users from a data store e.g. database
        $id = $this->get('email');
        $users = $this->Member_model->get_data_member_byemail($id);
        
        if (sizeof($users)>0)
        {
            $this->set_response($users[0], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        }
        else
        {
            $this->set_response([
                'status' => FALSE,
                'message' => 'Username/Password Salah!'
            ], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
        }
        
    }

    /***
    * POST CREATE
    ***/

    public function index_post()
    {
       //$this->output->enable_profiler(TRUE);
      $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
      $this->form_validation->set_rules('phone', 'Phone', 'trim|required');

       if($this->form_validation->run() == FALSE) {
          $message = [
              'id' => NULL,
              'status' => 'FAILED',
              'message' => validation_errors()
          ];
          $this->response($message, REST_Controller::HTTP_BAD_REQUEST); // BAD_REQUEST (400) being the HTTP 
       }else{
         $email = strtolower($this->input->post('email'));
         $firstname = $this->input->post('firstname');
         $lastname = $this->input->post('lastname'); 
         $phone = $this->input->post('phone');
         $phonewa = $this->input->post('phonewa'); 
         $data = array(
                'firstname' => $firstname,
                'lastname' => $lastname,
                'phone' => $phone,
                'phonewa' => $phonewa
                );
        $id = $this->Member_model->update_data($data, 'member', $email);

        $message = [
              'id' => $id,
              'status' => 'SUCCESS',
              'message' => 'Save successfull',
              'email' => $email,
              'firstname' => $firstname,
              'lastname' => $lastname,
              'phone' => $phone,
              'phonewa' => $phonewa
          ];

        $this->set_response($message, REST_Controller::HTTP_CREATED); // CREATED (201) being the HTTP 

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

        
        $emailmessage = "<html><head><meta http-equiv='Content-Type' content='text/html; charset=utf-8'></head><body>Dear, ".$firstname."<br><br> Anda telah berhasil update profile. </br> </br> 
        <br>
        Best regards, 
        RoyalKOi</body></html>";
        
        $config['mailtype'] = 'html';
        $this->email->initialize($config);
        
        $this->email->from('noreply@royalkoi.id', 'RoyalKoi');
        $this->email->to($email);
        // $this->email->cc('adienet@gmail.com');
        
        $this->email->subject('Change Profile Royal KOI');
        $this->email->message($emailmessage);
        
        $this->email->send();

        
      }
    }

    /***
    * POST CREATE
    ***/

    public function index_put()
    {
       //$this->output->enable_profiler(TRUE);
       $email = $this->input->post('email');
       $password = $this->input->post('password');
       $firstname = $this->input->post('firstname');
       $lastname = $this->input->post('lastname'); 
       $phone = $this->input->post('phone'); 
       $verificationcode = random_string('numeric', 6);
       $data = array(
              'password' => $password,
              'firstname' => $firstname,
              'lastname' => $lastname,
              'phone' => $phone,
              'verificationcode' => $verificationcode,
              'status' => 'INACTIVE'
              );
      $id = $this->Member_model->update_data($data, 'member', $email);
      $message = [
            'id' => $id,
            'message' => 'Save successfull'
        ];

      $this->set_response($message, REST_Controller::HTTP_NO_CONTENT); // CREATED (201) being the HTTP response code
    }

    public function index_delete()
    {
        $id = (int) $this->get('email');

        // Validate the id.
        if ($id <= 0)
        {
            // Set the response and exit
            $this->response(NULL, REST_Controller::HTTP_BAD_REQUEST); // BAD_REQUEST (400) being the HTTP response code
        }

        // $this->some_model->delete_something($id);
        $message = [
            'id' => $id,
            'message' => 'Deleted the resource'
        ];

        $this->set_response($message, REST_Controller::HTTP_NO_CONTENT); // NO_CONTENT (204) being the HTTP response code
    }

}