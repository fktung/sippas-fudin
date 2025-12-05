<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->library('form_validation');
		$this->load->model('Mhome', 'home');
	}

	public function index()
	{
		$this->form_validation->set_rules('username', 'Username', 'trim|required', [
			'required' => 'Username harap di isi'
		]);
		$this->form_validation->set_rules('password', 'Password', 'trim|required', [
			'required' => 'Password harap di isi'
		]);

		if ($this->form_validation->run() == false) {
			$data['title'] = "Login Admin TPA";
			$this->load->view('login/login', $data);
		} else {
			//sukses
			$this->_login();
		}
	}

	private function _login()
	{
		$username = $this->input->post('username');
		$password = $this->input->post('password');

		$user = $this->db->get_where('userlogin', ['username' => $username])->row_array();

		if ($user) {
			//user ada
			if (md5($password) == $user['passwd']) {
				$data = [
					'username' 	=> $user['username'],
					'idpemilik'	=> $user['idpemilik'],
					'level' 	=> $user['level_id'],
					'nama' 		=> $user['nama']
				];
				$this->session->set_userdata($data);
				redirect('home');
			} else {
				$this->session->set_flashdata(
					'message',
					'<div class="alert alert-danger alert-dismissible" role="alert">
					<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			        Password salah !!
                	</div>'
				);
				redirect('auth');
			}
		} else {
			$this->session->set_flashdata(
				'message',
				'<div class="alert alert-danger alert-dismissible" role="alert">
				<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            Username tidak tersedia!!
            </div>'
			);
			redirect('auth');
		}
	}

	public function logout()
	{
		$this->session->unset_userdata('username');
		$this->session->unset_userdata('level');
		$this->session->unset_userdata('idpemilik');
		$this->session->unset_userdata('nama');
		$this->session->set_flashdata(
			'message',
			'<div class="alert alert-success alert-dismissible" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			Berhasil Logout Dari Aplikasi!
			</div>'
		);
		redirect('auth');
	}

	public function blocked()
	{
		$this->load->view('login/blocked');
	}

	public function ubahpassword()
	{
		$result = $this->home->updatePassword();
		if ($result) {
			$msg['success'] = $result['result'];
			$msg['pesan']   = $result['message'];
			$msg['type'] 	= 'update';
		}
		echo json_encode($msg);
	}
}
