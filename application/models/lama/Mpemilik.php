<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mpemilik extends CI_Model
{
	function cariKode($kode){
		$this->db->select('id,CONCAT(namapemilik," ", alamat) as namapemilik');
		$this->db->like('CONCAT(namapemilik," ", alamat)', $kode , 'both');		
        //$this->db->like('namapemilik', $kode , 'both');
        $this->db->order_by('id', 'ASC');
        $this->db->limit(20);
        return $this->db->get('wajibretribusi')->result();
    }
	
	public function getAllPemilik($nama)
    {;		
		$this->db->select('id,CONCAT(namapemilik," ", alamat) as namapemilik');
		//$this->db->limit(20);
		$this->db->from('wajibretribusi');
		$this->db->like('CONCAT(namapemilik," ", alamat)', $nama);
		$query = $this->db->get()->result_array();
		
    }
	
	public function filter($search, $limit, $start){
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->like('id', $search);
		$this->db->or_like('namapemilik', $search);
		$this->db->or_like('alamat', $search);
		$this->db->or_like('email', $search);
		$this->db->or_like('telp', $search);
		$this->db->or_like('contactperson', $search);
		$this->db->or_like('jenispemilik', $search);
		$this->db->limit($limit,$start);
		$this->db->order_by('id','ASC');
		return $this->db->get();
	}
	
	public function count_all(){
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}
	
	public function count_filter($search){
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->like('id', $search);
		$this->db->or_like('namapemilik', $search);
		$this->db->or_like('alamat', $search);
		$this->db->or_like('email', $search);
		$this->db->or_like('telp', $search);
		$this->db->or_like('contactperson', $search);
		$this->db->or_like('jenispemilik', $search);
		return $this->db->get()->num_rows();
	}
  	
	public function addPemilik()
    {		
		$field = array(
			'idva'			=> htmlspecialchars(strtoupper($this->input->post('virtual', true))),
			'namapemilik'	=> htmlspecialchars(strtoupper($this->input->post('nama', true))),
			'alamat'		=> htmlspecialchars(strtoupper($this->input->post('alamat', true))),
			'email'			=> htmlspecialchars($this->input->post('email', true)),
			'telp'			=> htmlspecialchars($this->input->post('telpon', true)),
			'contactperson' => htmlspecialchars(strtoupper($this->input->post('cp', true))),
			'jenispemilik'	=> htmlspecialchars(strtoupper($this->input->post('jenispemilik', true))),
			'saldorupiah'	=> htmlspecialchars(0),			
			'saldotonase'	=> htmlspecialchars(0)
		);
		$this->db->insert('wajibretribusi', $field);
		return true;
    }
		
	public function viewPemilik(){
		$id = $this->input->get('id');		
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->where('id', $id);
		$query = $this->db->get();
		
		if($query->num_rows() > 0){
			return $query->row();
		}else{
			return false;
		}
	}
	
	public function updatePemilik()
    {
        $id = $this->input->post('kd_pemilik');
        $field = array(
			'idva'			=> htmlspecialchars(strtoupper($this->input->post('virtual', true))),
			'namapemilik'	=> htmlspecialchars(strtoupper($this->input->post('nama', true))),
			'alamat'		=> htmlspecialchars(strtoupper($this->input->post('alamat', true))),
			'email'			=> htmlspecialchars($this->input->post('email', true)),
			'telp'			=> htmlspecialchars($this->input->post('telpon', true)),
			'contactperson' => htmlspecialchars(strtoupper($this->input->post('cp', true))),
			'jenispemilik'	=> htmlspecialchars(strtoupper($this->input->post('jenispemilik', true)))	
        );
        $this->db->where('id', $id);
		$this->db->update('wajibretribusi', $field); 
		return true;
		    
		
    }
	
	public function deletePemilik()
    {
        $id = $this->input->get('id');
        $this->db->where('id', $id);
		$this->db->delete('wajibretribusi'); 
    }
	
}
