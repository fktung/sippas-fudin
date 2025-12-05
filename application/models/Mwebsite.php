<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mwebsite extends CI_Model
{
	public function get_slider($jumlah = null){
		if($jumlah!=null){
			$this->db->where('id',$jumlah);
		}
		return $this->db->get('tb_slider')->result_array();
	}
	public function get_menu(){
		$this->db->where('ms.menu_header_id', '7');
		$this->db->join('tb_menu_sub_detail msj','ms.sub_id = msj.jenis_sub_id');
		return $this->db->get('menu_sub ms')->result();
	}
	public function get_sub_menu($id=null){
		if($id!=null){
			$this->db->where('id',$id);
		}
		return $this->db->get('tb_website_content');
	}
	public function get_tampilan($id=null){
		$this->db->where('jenis_sub_id',$id);
		return $this->db->get('tb_menu_sub_detail');
	}
	public function get_sub_menu2($id=null){
		$this->db->where('id_menu_sub',$id);
		return $this->db->get('tb_website_content');
	}
	public function get_content($id,$limit = null){
		$this->db->where('id_menu_sub',$id);
		if($limit != null){
			$this->db->limit($limit);
		}
		return $this->db->get('tb_website_content')->result();
	}
}
