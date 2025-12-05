<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Simulator extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('form', 'url', 'file'));
        $this->load->model('retribusi/Simulator_model');
    }

    public function index()
    {
    	//$this->output->enable_profiler(TRUE);
    	//select seqno
    	$seqno = $this->Simulator_model->seqno_data()->result();
    	$no = $seqno[0]->seqno;
    	print_r($seqno[0]->seqno);
    	
    	//select simulator data
    	$data = $this->Simulator_model->tampil_data($no)->result();

    	//update indikator
    	$data = array(
              'berat' => $data[0]->berat."00",
              'indikator' => $data[0]->indikator
              );
    	$id = $this->Simulator_model->update_data_indicator($data, 'indikator', "1");

    	//update seqno
        $data = array(
              'seqno' => $no+1
              );
    	$id = $this->Simulator_model->update_data_seqno($data, 'simulatorseq', "");

    	if($no>=10){
    		//update seqno 1
			$data = array(
              'seqno' => "1"
              );
    	$id = $this->Simulator_model->update_data_seqno($data, 'simulatorseq', "");    		
    	}
    }
}
