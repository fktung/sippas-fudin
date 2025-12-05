<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mtruck extends CI_Model
{
	public function getTruck($kode,$pemilik){
		$this->db->like('sopir', $kode , 'both');
		$this->db->where('idpemilik',$pemilik);
        $this->db->order_by('idtruck', 'ASC');
        $this->db->limit(10);
        return $this->db->get('truck')->result();
	}
	
	public function filter($search, $limit, $start){
		$this->db->select('*');
		$this->db->from('truck');
		$this->db->join('pemilik','pemilik.id = truck.idpemilik');
		$this->db->like('namapemilik', $search);
		$this->db->or_like('sopir', $search);
		$this->db->or_like('nopol', $search);
		$this->db->limit($limit,$start);
		$this->db->order_by('truck.idpemilik','ASC');
		//$this->db->group_by('truck.idpemilik');
		return $this->db->get();
	}
	
	public function count_all(){
		$this->db->select('*');
		$this->db->from('truck');
		$this->db->join('pemilik','pemilik.id = truck.idpemilik');
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}
	
	public function count_filter($search){
		$this->db->select('*');
		$this->db->from('truck');
		$this->db->join('pemilik','pemilik.id = truck.idpemilik');
		$this->db->like('namapemilik', $search);
		$this->db->or_like('sopir', $search);
		$this->db->or_like('nopol', $search);
		return $this->db->get()->num_rows();
	}
  	
	public function addTruck()
    {		
		$field = array(
			'idpemilik'		=> htmlspecialchars($this->input->post('kd_pemilik', true)),
			'nolambung'		=> htmlspecialchars($this->input->post('nolambung', true)),
			'nopol'			=> htmlspecialchars(strtoupper($this->input->post('nopol', true))),
			'sopir'			=> htmlspecialchars(strtoupper($this->input->post('sopir', true))),
			'jeniskendaraan'=> htmlspecialchars(strtoupper($this->input->post('jeniskendaraan', true))),
			'volumetruck'	=> htmlspecialchars($this->input->post('volumetruck', true)),
			'tahunpembuatan'=> htmlspecialchars($this->input->post('tahunpembuatan', true)),
			'warna'			=> htmlspecialchars($this->input->post('warna', true)),
			'norangka'		=> htmlspecialchars(strtoupper($this->input->post('norangka', true))),
			'nomesin'		=> htmlspecialchars(strtoupper($this->input->post('nomesin', true))),
			'nobpkb'		=> htmlspecialchars(strtoupper($this->input->post('nobpkb', true))),
			'bbm'			=> htmlspecialchars(strtoupper($this->input->post('bbm', true))),
			'stnk'			=> htmlspecialchars($this->input->post('stnk', true)),
			'beratkosong'	=> htmlspecialchars($this->input->post('beratkosong', true)),
			'tonasemaksimal'=> htmlspecialchars($this->input->post('tonasemaksimal', true)),
			'statustruck'   => "PENDING"
		);
		$this->db->insert('truck', $field);
		return true;
    }
		
	public function viewTruck(){
		$id = $this->input->get('id');		
		$this->db->select('*,CONCAT(namapemilik," ", alamat) as pemilik');
		$this->db->from('truck');
		$this->db->join('pemilik','pemilik.id = truck.idpemilik');
		$this->db->where('idtruck', $id);
		$query = $this->db->get();
		
		if($query->num_rows() > 0){
			return $query->row();
		}else{
			return false;
		}
	}
	
	public function updateTruck()
    {
        $id = $this->input->post('kd_truck');
        $field = array(
			'idpemilik'		=> htmlspecialchars($this->input->post('kd_pemilik', true)),
			'nolambung'		=> htmlspecialchars($this->input->post('nolambung', true)),
			'nopol'			=> htmlspecialchars(strtoupper($this->input->post('nopol', true))),
			'sopir'			=> htmlspecialchars(strtoupper($this->input->post('sopir', true))),
			'jeniskendaraan'=> htmlspecialchars(strtoupper($this->input->post('jeniskendaraan', true))),
			'volumetruck'	=> htmlspecialchars($this->input->post('volumetruck', true)),
			'tahunpembuatan'=> htmlspecialchars($this->input->post('tahunpembuatan', true)),
			'warna'			=> htmlspecialchars($this->input->post('warna', true)),
			'norangka'		=> htmlspecialchars(strtoupper($this->input->post('norangka', true))),
			'nomesin'		=> htmlspecialchars(strtoupper($this->input->post('nomesin', true))),
			'nobpkb'		=> htmlspecialchars(strtoupper($this->input->post('nobpkb', true))),
			'bbm'			=> htmlspecialchars(strtoupper($this->input->post('bbm', true))),
			'stnk'			=> htmlspecialchars($this->input->post('stnk', true)),
			'beratkosong'	=> htmlspecialchars($this->input->post('beratkosong', true)),
			'tonasemaksimal'=> htmlspecialchars($this->input->post('tonasemaksimal', true))	
        );
        $this->db->where('idtruck', $id);
		$this->db->update('truck', $field); 
		return true;
		    
		
    }
	
	public function deleteTruck()
    {
        $id = $this->input->get('id');
        $this->db->where('idtruck', $id);
		$this->db->delete('truck'); 
    }
	
}
