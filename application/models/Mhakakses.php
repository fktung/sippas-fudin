<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mhakakses extends CI_Model
{
	
	public function filter($search, $limit, $start){
		$this->db->select('*');
		$this->db->from('level');
		$this->db->like('level_name', $search);
		$this->db->limit($limit,$start);
		$this->db->order_by('level_id','ASC');
		return $this->db->get();
	}
	
	public function count_all(){
		$this->db->select('*');
		$this->db->from('level');
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}
	
	public function count_filter($search){
		$this->db->select('*');
		$this->db->from('level');
		$this->db->like('level_name', $search);
		return $this->db->get()->num_rows();
	}

	public function filterakses($search, $limit, $start){
		$level_id = $_POST["level_id"];
		return $this->db->query("select menu_header.*,menu_sub.*,
							if(
								(select count(l.sub_id) from menu_access l 
									WHERE l.menu_header_id=menu_header.menu_header_id
									AND l.sub_id=menu_sub.sub_id
									AND l.level_id=".intval($level_id)."
							    )=1,'YES','NO') as access
						from menu_sub, menu_header
						where menu_header.menu_header_id = menu_sub.menu_header_id
						AND menu_sub.is_active='1'
						order by menu_header.menu_header_id, menu_sub.sub_id ");
	}
	
	public function count_all_akses(){
		$level_id = $_POST["level_id"];
		$jum_query = $this->db->query("select menu_header.*,menu_sub.*,
							if(
								(select count(l.sub_id) from menu_access l 
									WHERE l.menu_header_id=menu_header.menu_header_id
									AND l.sub_id=menu_sub.sub_id
									AND l.level_id=".intval($level_id)."
							    )=1,'YES','NO') as access
						from menu_sub, menu_header
						where menu_header.menu_header_id = menu_sub.menu_header_id
						AND menu_sub.is_active='1'");
		return $jum_query->num_rows();
	}
	
	public function count_filter_akses($search){
		$level_id = $_POST["level_id"];
		$jum_query = $this->db->query("select menu_header.*,menu_sub.*,
							if(
								(select count(l.sub_id) from menu_access l 
									WHERE l.menu_header_id=menu_header.menu_header_id
									AND l.sub_id=menu_sub.sub_id
									AND l.level_id=".intval($level_id)."
							    )=1,'YES','NO') as access
						from menu_sub, menu_header
						where menu_header.menu_header_id = menu_sub.menu_header_id
						AND menu_sub.is_active='1'");
		return $jum_query->num_rows();
	}
  	
	public function addAkses()
	{
		$id = $_POST["level_id"];
		$this->db->where('level_id', $id);
		$this->db->delete('menu_access');
		$access = $this->input->post('akses');
		$menu_header_id = $this->input->post('menu_header_id');
		$sub_id = $this->input->post('sub_id');
		
		foreach ($sub_id as $key => $value) {
			if ($this->input->post('akses_'.$sub_id[$key])=="1"){
				$field = array(
					'level_id'		=> $id,
					'menu_header_id'=> $menu_header_id[$key],
					'sub_id'		=> $sub_id[$key],
				);
				$this->db->insert('menu_access', $field);
				print_r($this->db->last_query());
			}
		}
		return true;
	}
	
}