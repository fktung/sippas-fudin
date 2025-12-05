<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Website extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library('form_validation');
		$this->load->model('Mhome', 'home');
		$this->load->model('Mwebsite', 'website');
	}

	public function index()
	{	

		$data['isi']=$this->website->get_content(23,3);
		$data['berita']=$this->website->get_content(25);
		$data['menu']	= $this->website->get_menu();
		$data['sub_menu'] = $this->website->get_sub_menu()->result();
		$data['slider'] = $this->website->get_slider();
		$data['content']="website/home";
		// echo "<pre>";print_r($data);exit();
		$this->load->view('website/index',$data);
	}
	public function editSlider($id){
		$data['slider']=$this->website->get_slider($id);
		$data['title'] = "DLHK | SLIDER ";
		$data['title1'] = "Website Slider";
		$data['dashboard'] = "Website Slider";
		$data['headtable'] = "Data Website Slider";
		$this->load->view('website/v_edit_slider', $data);
	}
	public function slider()
	{
		$data['slider'] = $this->website->get_slider();
		$data['title'] = "DLHK | SLIDER ";
		$data['title1'] = "Website Slider";
		$data['dashboard'] = "Website Slider";
		$data['headtable'] = "Data Website Slider";
		$this->load->view('website/v_slider', $data);

	}
	public function menu($id = null)
	{
		$jenis=substr($id, -1);		
		$data['menu']	= $this->website->get_menu();
		$data['sub_menu'] = $this->website->get_sub_menu()->result();
		$jumlah_karakter = strlen($id);
		$id_kategori = substr($id, 0, $jumlah_karakter-1);
		if($jenis==1){			
			$data['isi'] = $this->website->get_sub_menu($id_kategori)->first_row();
			$data['content']="website/tampilan1";
			$this->load->view('website/index',$data);

		}elseif ($jenis==2) {
			$data['isi'] = $this->website->get_sub_menu2($id_kategori)->result();
			if($id_kategori==24){
				$data['kateg']="PUBLIKASI";
			}else if($id_kategori==25){
				$data['kateg']="BERITA";
			}
			$get_tampilan= $this->website->get_tampilan($id_kategori)->first_row();
			$data['content']= "website/".$get_tampilan->tipe_tampilan;
			$this->load->view('website/index',$data);

		}else{
			redirect('website');
		}

	}
	public function menuadm($id){
		$data['isi']=$this->website->get_content($id);
		$data['title'] = "DLHK | WEBSITE ";
		$data['title1'] = "Website";
		$data['dashboard'] = "Website ";
		$data['headtable'] = "Data Website";
		$data['id']=$id;
		$this->load->view('website/v_website', $data);
	}
	public function websiteTambah($id,$website){
		if($id==0){
			$data['judul']="";
			$data['id']="";
			$data['image']="";
			$data['deskripsi']="";
			$data['website']=$website;
			$data['title'] = "DLHK | WEBSITE ";
			$data['title1'] = "Website";
			$data['dashboard'] = "Website ";
			$data['headtable'] = "Data Website";
			$this->load->view('website/v_tambah_website', $data);
		}else{
			$isi=$this->db->query("select * from tb_website_content where id = '$id'")->first_row();
			// echo $isi->deskripsi;exit();
			$data['judul']=$isi->nama;
			$data['id']=$isi->id;
			$data['image']=$isi->image;
			$data['deskripsi']=$isi->deskripsi;
			$data['website']=$website;
			$data['title'] = "DLHK | WEBSITE ";
			$data['title1'] = "Website";
			$data['dashboard'] = "Website ";
			$data['headtable'] = "Data Website";
			$this->load->view('website/v_tambah_website', $data);
		}

	}
	public function websiteSimpan(){
		$id 	= $this->input->post("id");
		$website= $this->input->post("website");
		$judul  = $this->input->post("nama");
		$deskripsi= $this->input->post("deskripsi");

		if($id==""){
			
				$imagename	= $this->generateRandomString().".jpg";
				$config['upload_path']   = 'assets/assets/images/profil/';
				$config['allowed_types'] = 'gif|jpg|png|jpeg';
				$config['file_name']	 = $imagename;
				$this->load->library('upload', $config);
				$this->upload->initialize($config);
				// $this->upload->do_upload('img');
				if (!$this->upload->do_upload('img')) {
					$data = array(
						"id_menu_sub" => $website,
						"nama"	=> $judul,
						"deskripsi"=>$deskripsi,
					);	
				}else{
				$file = $this->upload->data();
				$gambar = $file['file_name'];
				$data = array(
						"id_menu_sub" => $website,
						"nama"	=> $judul,
						"deskripsi"=>$deskripsi,
						"image" => $gambar,
					);
				}
				$insert=$this->db->insert('tb_website_content',$data);
				if ($insert) {
					redirect('website/menuadm/'.$website);
				}


		}else{
				$img=$this->db->query("select * from tb_website_content where id = '$id'")->first_row();
				if($img->image != ""){
					$ptch = "assets/assets/images/profil/$img->image";
					unlink($ptch);
				}


				$imagename	= $this->generateRandomString().".jpg";
				$config['upload_path']   = 'assets/assets/images/profil/';
				$config['allowed_types'] = 'gif|jpg|png|jpeg';
				$config['file_name']	 = $imagename;
				$this->load->library('upload', $config);
				$this->upload->initialize($config);
				// $this->upload->do_upload('img');
				if (!$this->upload->do_upload('img')) {
					$data = array(
						"id_menu_sub" => $website,
						"nama"	=> $judul,
						"deskripsi"=>$deskripsi,
					);	
				}else{
				$file = $this->upload->data();
				$gambar = $file['file_name'];
				$data = array(
						"id_menu_sub" => $website,
						"nama"	=> $judul,
						"deskripsi"=>$deskripsi,
						"image" => $gambar,
					);
				}
				$this->db->where('id', $id);
				$update=$this->db->update('tb_website_content',$data);
				if ($update) {
					redirect('website/menuadm/'.$website);
				}


		}

	}
	public function websiteHapus($id,$website){
		$img=$this->db->query("select * from tb_website_content where id = '$id'")->first_row();
				if($img->image != ""){
					$ptch = "assets/assets/images/profil/$img->image";
					unlink($ptch);
				}
		$this->db->where("id",$id);
		$delete=$this->db->delete("tb_website_content");
		if ($delete) {
					redirect('website/menuadm/'.$website);
				}
	}
	public function simpanEditSlider(){
		$id =$this->input->post('id');
		$img=$this->db->query("select * from tb_slider where id = '$id'")->first_row();
		$ptch = "assets/assets/images/slide/$img->img";
		unlink($ptch);

		$imagename	= $this->generateRandomString().".jpg";
				$config['upload_path']   = 'assets/assets/images/slide/';
				$config['allowed_types'] = 'gif|jpg|png|jpeg';
				$config['file_name']	 = $imagename;
				$this->load->library('upload', $config);
				$this->upload->initialize($config);
				$this->upload->do_upload('img');
				$file = $this->upload->data();
				$gambar = $file['file_name'];
				$data = array(
					'img' 	=> $gambar,
				);
				$this->db->where('id', $id);
				$query = $this->db->update('tb_slider', $data);
				if ($query) {
					redirect('Website/slider');
				}
				


	}
	function generateRandomString($length = 50)
	{
		return substr(str_shuffle(str_repeat($x = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length / strlen($x)))), 1, $length);
	}
}