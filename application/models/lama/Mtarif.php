<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mtarif extends CI_Model
{	
	public function getTarif()
    {
        $this->db->select('*');
		$this->db->from('tarif');
		$hasil = $this->db->get();
        if ($hasil->num_rows() > 0) {
            return $hasil->result();
        } else {
            return false;
        }
    }
	
	public function filter($search, $limit, $start){
		$this->db->select('*');
		$this->db->from('tarif');
		$this->db->like('id', $search);
		$this->db->or_like('namatarif', $search);
		$this->db->or_like('tarif', $search);
		$this->db->or_like('tonase', $search);
		$this->db->limit($limit,$start);
		$this->db->order_by('id','ASC');
		return $this->db->get();
	}
	
	public function count_all(){
		$this->db->select('*');
		$this->db->from('tarif');
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}
	
	public function count_filter($search){
		$this->db->select('*');
		$this->db->from('tarif');
		$this->db->like('id', $search);
		$this->db->or_like('namatarif', $search);
		$this->db->or_like('tarif', $search);
		$this->db->or_like('tonase', $search);
		return $this->db->get()->num_rows();
	}
  	
	public function addTarif()
    {		
		$field = array(
			'namatarif'		=> htmlspecialchars(strtoupper($this->input->post('namatarif', true))),
			'tarif'			=> htmlspecialchars($this->input->post('tarif', true)),
			'tonase'		=> htmlspecialchars($this->input->post('tonase', true))
		);
		$this->db->insert('tarif', $field);
		return true;
    }
		
	public function viewTarif(){
		$id = $this->input->get('id');		
		$this->db->select('*');
		$this->db->from('tarif');
		$this->db->where('id', $id);
		$query = $this->db->get();
		
		if($query->num_rows() > 0){
			return $query->row();
		}else{
			return false;
		}
	}
	
	public function updateTarif()
    {
        $id = $this->input->post('kd_tarif');
        $field = array(
			'namatarif'		=> htmlspecialchars(strtoupper($this->input->post('namatarif', true))),
			'tarif'			=> htmlspecialchars($this->input->post('tarif', true)),
			'tonase'		=> htmlspecialchars($this->input->post('tonase', true))	
        );
        $this->db->where('id', $id);
		$this->db->update('tarif', $field); 
		return true;
		    
		
    }
	
	public function deleteTarif()
    {
        $id = $this->input->get('id');
        $this->db->where('id', $id);
		$this->db->delete('tarif'); 
    }
	
}
