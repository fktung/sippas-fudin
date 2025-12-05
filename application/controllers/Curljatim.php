<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Curljatim extends CI_Controller
{
	public function __construct()
	{
// Mark the start time
                $start_time = microtime(true);

                parent::__construct();

                // Mark the end time
                $end_time = microtime(true);

                // Calculate execution time
                $execution_time = $end_time - $start_time;
                // Display the execution time
                echo "Execution Time: " . $execution_time . " seconds<br>";
// 		parent::__construct();
// 		is_logged_in();
// 		$this->load->library('form_validation');
// 		$this->load->model('Mhome', 'home');
//		$this->load->model('Mpenimbangan', 'penimbangan'); 
	}

	public function index()
	{
//print_r(debug_backtrace());
die('test');
	    
// 		$data['title'] = "DLHK | HOME ";
// 		$data['title1'] = "Dashboard";
// 		$data['dashboard'] = "Selamat Datang";
// 		$data['breadcrumb'] = "Selamat Datang";
// 		$lunas = $this->home->getTagihanlunas();
// 		foreach ($lunas->result() as $d) {
// 			$data['lunas'] = number_format($d->total, 0, ',', '.');
// 		}
// 		$belum = $this->home->getTagihanbelum();
// 		foreach ($belum->result() as $d) {
// 			$data['belum'] = number_format($d->total, 0, ',', '.');
// 		}
// 		$akhir = $this->home->getTagihanakhir();
// 		foreach ($akhir->result() as $d) {
// 			$data['akhir'] = number_format($d->total, 0, ',', '.');
// 		}
// 		$this->load->view('v_home', $data);
    
//        $ch = curl_init(); 
        
 //       $url = "https://sriwijaya.bankjatim.co.id/digital/rest/nontrx";
        // $url = "https://dummy.restapiexample.com/api/v1/employee/1";

        // set url 
  //      curl_setopt($ch, CURLOPT_URL, $url);
    
        // return the transfer as a string 
   //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
        // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    
        // $output contains the output string 
    //    $output = curl_exec($ch); 
    
        // tutup curl 
     //   curl_close($ch);      

    // menampilkan hasil curl
    
    // $output=null;
    // $retval=null;
    // passthru('traceroute sriwijaya.bankjatim.co.id');
    // echo "Returned with status $retval and output:\n";
      //  print($output);
	}
}
