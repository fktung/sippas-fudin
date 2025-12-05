<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Msbsampah extends CI_Model
{
	public function getTruck(){
		$id = $this->input->get('id');		
		$this->db->select('*');
		$this->db->from('truck');
		$this->db->where('idpemilik', $id);
		$query = $this->db->get();
		
		if($query->num_rows() > 0){
			return $query->row();
		}else{
			return false;
		}
	}
	
	function cariNolambung($kode){
		$this->db->select('*');
		$this->db->from('truck');
        $this->db->like('nolambung', $kode , 'both');
        $this->db->order_by('idtruck', 'ASC');
        $this->db->limit(10);
        return $this->db->get()->result();
    }
	
	public function getKecamatan(){	
		$this->db->select('*');
		$this->db->from('kecamatan');
		$this->db->order_by('kecamatan', 'ASC');
		$query = $this->db->get();
		
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
	}
	
	public function filter($search, $limit, $start){
		$this->db->select('*');
		$this->db->from('sumbersampah');
		$this->db->join('truck','truck.idtruck = sumbersampah.idtruck');
		$this->db->join('wajibretribusi','wajibretribusi.id = sumbersampah.idpemilik');
		$this->db->like('namapemilik', $search);
		$this->db->or_like('sumbersampah.sopir', $search);
		$this->db->or_like('sumbersampah.nopol', $search);
		$this->db->limit($limit,$start);
		$this->db->order_by('truck.idpemilik','ASC');
		return $this->db->get();
	}
	
	public function count_all(){
		$this->db->select('*');
		$this->db->from('sumbersampah');
		$this->db->join('truck','truck.idtruck = sumbersampah.idtruck');
		$this->db->join('wajibretribusi','wajibretribusi.id = sumbersampah.idpemilik');
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}
	
	public function count_filter($search){
		$this->db->select('*');
		$this->db->from('sumbersampah');
		$this->db->join('truck','truck.idtruck = sumbersampah.idtruck');
		$this->db->join('wajibretribusi','wajibretribusi.id = sumbersampah.idpemilik');
		$this->db->like('namapemilik', $search);
		$this->db->or_like('sumbersampah.sopir', $search);
		$this->db->or_like('sumbersampah.nopol', $search);
		return $this->db->get()->num_rows();
	}
  	
	public function addSumber()
    {		
		$field = array(
			'idpemilik'		=> htmlspecialchars($this->input->post('kd_pemilik', true)),
			'idtruck'		=> htmlspecialchars($this->input->post('kd_truck', true)),
			'nopol'			=> htmlspecialchars(strtoupper($this->input->post('np', true))),
			'sopir'			=> htmlspecialchars(strtoupper($this->input->post('sopir', true))),
			'kecamatan'		=> htmlspecialchars(strtoupper($this->input->post('kecamatan', true))),
			'beratsampah'	=> htmlspecialchars($this->input->post('beratsampah', true)),
			'alamatsumber'		=> htmlspecialchars(strtoupper($this->input->post('alamat', true))),
			'contactpersonsumber'	=> htmlspecialchars(strtoupper($this->input->post('cp', true))),
			'koordinat'		=> '-'
		);
		$this->db->insert('sumbersampah', $field);
		return true;
    }
		
	public function viewSumber(){
		$id = $this->input->get('id');		
		$this->db->select('*,CONCAT(namapemilik," ", alamat) as pemilik');
		$this->db->from('sumbersampah');
		$this->db->join('wajibretribusi','wajibretribusi.id = sumbersampah.idpemilik');
		$this->db->where('idsumber', $id);
		$query = $this->db->get();
		
		if($query->num_rows() > 0){
			return $query->row();
		}else{
			return false;
		}
	}
	
	public function updateSumber()
    {
        $id = $this->input->post('kd_sumber');
        $field = array(
			'idpemilik'		=> htmlspecialchars($this->input->post('kd_pemilik', true)),
			'idtruck'		=> htmlspecialchars($this->input->post('kd_truck', true)),
			'nopol'			=> htmlspecialchars(strtoupper($this->input->post('np', true))),
			'sopir'			=> htmlspecialchars(strtoupper($this->input->post('sopir', true))),
			'kecamatan'		=> htmlspecialchars(strtoupper($this->input->post('kecamatan', true))),
			'beratsampah'	=> htmlspecialchars($this->input->post('beratsampah', true)),
			'alamatsumber'		=> htmlspecialchars(strtoupper($this->input->post('alamat', true))),
			'contactpersonsumber'	=> htmlspecialchars(strtoupper($this->input->post('cp', true))),
			'koordinat'		=> '-'
        );
        $this->db->where('idsumber', $id);
		$this->db->update('sumbersampah', $field); 
		return true;
		    
		
    }
	
	public function deleteSumber()
    {
        $id = $this->input->get('id');
        $this->db->where('idsumber', $id);
		$this->db->delete('sumbersampah'); 
    }
	
}
