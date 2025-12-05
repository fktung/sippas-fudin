<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penjualan extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		is_logged_in();
		$this->load->library('form_validation');
		$this->load->model('Mwajibretribusi', 'wr');
		$this->load->model('Mbarangpilah', 'barang');
		$this->load->model('Mpenjualan', 'penjualan');
		$this->load->model('api/Mutasi_model');
		$this->load->library('session');
	}

	public function index()
	{
		$data['title'] = "Penjualan Hasil Pilah ";
		$data['title1'] = "Penjualan Hasil Pilah";
		$data['dashboard'] = "Penjualan Hasil Pilah";
		$data['headtable'] = "Data Penjualan Hasil Pilah";
		$data['barang'] = $this->barang->getAll();
		$this->load->view('transaksi/v_penjualan', $data);
	}

	function getpembeli()
	{
		if (isset($_GET['term'])) {
		  //  03 adalah kode layanan penjualan barang hasil olah
			$result = $this->wr->cariWajibretribusi($_GET['term'], '03');
			if (count($result) > 0) {
				foreach ($result as $row)
					$arr_result[] = array(
						'kode'  => $row->id,
						'idva'  => $row->idva,
						'nama'  => $row->namapemilik,
						'email'  => $row->email,
						'alamat' => $row->alamat,
						'kecamatan' => $row->kecamatan,
						'value'	=> $row->namapemilik,
						'label' => $row->namapemilik,
					);
				echo json_encode($arr_result);
			}
		}
	}

	public function tampil()
	{
		$draw 	= $_POST['draw'];
		$search = $_POST['search']['value'];
		$limit 	= $_POST['length'];
		$start 	= $_POST['start'];

		$no = ($start == 0) ? 1 : $start + 1;

		$sql_total	= $this->penjualan->count_all();
		$sql_data	= $this->penjualan->filter($search, $limit, $start);
		$sql_filter = $this->penjualan->count_filter($search);


		if ($sql_data->num_rows() > 0) {
			foreach ($sql_data->result() as $d) {

				$data[] = array(
					'no'		    =>	$no++,
					'pembeli'	    =>	$d->pembeli,
					'tanggal'	    =>	$d->tanggal_penjualan,
					'status'	    =>	$d->status,
					'no_va'	        =>	$d->no_va,
					'grand_total'	=>	$d->grand_total,
					'pay' 	        =>	($d->status == 'unpaid') ? '<a href="javascript:;" class="btn btn-warning btn-sm item-pay" data="' . $d->id . '" data-toggle="tooltip" data-placement="top" title="Bayar"><i class="fa fa-fw fa-credit-card"> </i></a>' : '',
					'print' 	    =>	'<a href="javascript:;" class="btn btn-success btn-sm item-print" data="' . $d->id . '" data-toggle="tooltip" data-placement="top" title="Print"><i class="fa fa-fw fa-print"> </i></a>',
					'edit' 		    =>	($d->status == 'unpaid') ? '<a href="javascript:;" class="btn btn-primary btn-sm item-edit" data="' . $d->id . '" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-fw fa-edit"> </i></a>' : '',
					'delete' 	    =>	($d->status == 'unpaid') ? '<a href="javascript:;" class="btn btn-danger btn-sm item-delete" data="' . $d->id . '" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-fw fa-trash"> </i></a>': ''
				);
			}
		} else {
			$data = array();
		}

		$result = array(
			'draw' => $draw,
			'recordsTotal' => $sql_total,
			'recordsFiltered' => $sql_filter,
			'data' => $data
		);
		echo json_encode($result);
	}

	public function input()
	{
		$result = $this->penjualan->add();
		$msg['success'] = false;
		$msg['type'] = 'add';
		if ($result) {
			$msg['success'] = true;
		}
		echo json_encode($msg);
	}

	public function view()
	{
		$result = $this->penjualan->view();
		echo json_encode($result);
	}

	public function update()
	{
		$result = $this->penjualan->update();
		$msg['success'] = false;
		$msg['type'] = 'update';
		if ($result) {
			$msg['success'] = true;
		}
		echo json_encode($msg);
	}

	public function delete()
	{
		$result = $this->penjualan->delete();
		$msg['success'] = false;
		$msg['type'] = 'delete';
		if ($result) {
			$msg['success'] = true;
		}
		echo json_encode($msg);
	}
	
	public function pay()
	{
	    $msg['success'] = false;
		$msg['type'] = 'pay';
		
	    // check session
        if (!$this->session->has_userdata('username')) {
            $msg['message'] = 'Please login again';
            echo json_encode($msg);
            die();
        }
        
        $idpenjualan = $this->input->post('id');
        
        // validate idpenjualan
        if (empty($idpenjualan)) {
            $msg['message'] = 'id not valid';
            echo json_encode($msg);
            die();
        }
        
        $penjualan = $this->penjualan->get_data_by_id($idpenjualan);
        if (empty($penjualan)) {
            $msg['message'] = 'id not valid';
            echo json_encode($msg);
            die();
        }
        
        $idpembeli = $penjualan->idpembeli;
        $total = $penjualan->grand_total;
        $idva = $penjualan->no_va;
        
        // prevent dobel bayar
        if ($this->session->has_userdata('last_id_penjualan')) {
            $last_id_penjualan = $this->session->userdata('last_id_penjualan');
            if ($last_id_penjualan == md5($idpenjualan . date('YmdHi'))) {
                $msg['message'] = 'id not valid';
                echo json_encode($msg);
                die();
            }
        }
        
        // check saldo
        $saldo = $this->Mutasi_model->get_saldo_by_idpemilik($idpembeli);
        if ($saldo < $total) {
            $msg['message'] = 'Maaf, saldo (Rp'. number_format($saldo, 0, ',', '.') .') tidak mencukupi!';
            echo json_encode($msg);
            die();
        }
        
        // prevent double
        $this->session->set_userdata('last_id_penjualan', md5($idpenjualan . date('YmdHi')));
        
        $description = $idva."#".$idpenjualan."#penjualan";
        // die($description);
        
        // $url = 'https://sriwijaya.bankjatim.co.id/digital/rest/trx/ErOverbook';
        $url = 'https://majapahit.bankjatim.co.id/digital/rest/trx/ErOverbook';

        $data = array(
            // 'key' => 'uW3uETIz5aoPfr582/Q/JV44ZM4Ed/D1a/CWpYd2LPl0iKDck2QA1Zf8S8QAelLVjpkXV5IAHNFYH/W7UuymQ4RpZ7mz1nYe1ii2J6F/MOgzCdwE3ldMHCYLcraKxng5',
            'key' => 'zWqIewSe9Ac4JhagYdknIEl2YDrGliNodjuu1HrAeV0c1mRqgtWep/cp7XKr1kuxTqOs4pqhJIfT2FVfm0ZnxkbDC+tFyz5Z/cPUeW72dZQ6oErcQuYpDUs9abBQLF0/',
            // 'destinationAccount' => '0017515675',
            'destinationAccount' => '0261084228',
            'Amount' => $total,
            'Description' => $description
        );
        
        $jsonDataEncoded = json_encode($data);
        
        // log
        file_put_contents('logs-jtm-'.date('Ym').'.txt', $jsonDataEncoded.PHP_EOL , FILE_APPEND | LOCK_EX);
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);
        
        // log
        file_put_contents('logs-jtm-'.date('Ym').'.txt', $response.PHP_EOL , FILE_APPEND | LOCK_EX);
        
        $msg['message'] = "Empty response from bjatim";
        if (!empty($response)) {
            $response = json_decode($response);
            if ($response->responseCode == '00') {
                $this->penjualan->update_paid($idpenjualan, $idpembeli, $response->coreReference);
                
                $msg['success'] = true;
                $msg['message'] = 'Pembayaran berhasil';
                
                // trigger insert mutasi
                $this->Mutasi_model->insert_entry('OUT', $description, $total, $idpenjualan, $idpembeli);
            }
        }
        
        
		echo json_encode($msg);
	}
	
	public function print()
	{
	    $data['data'] = $this->penjualan->view();
	    $data['detail'] = [];
	    
	    $this->load->view('transaksi/v_print_penjualan', $data);
	}

}