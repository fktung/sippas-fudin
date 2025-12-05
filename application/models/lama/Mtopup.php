<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mtopup extends CI_Model
{	
	public function filter($search, $limit, $start){
		$this->db->select('*');
		$this->db->from('topup');
		$this->db->join('pemilik','pemilik.id = topup.idpemilik');
		$this->db->like('namapemilik', $search);
		$this->db->limit($limit,$start);
		$this->db->order_by('tanggal','DESC');
		return $this->db->get();
	}
	
	public function count_all(){
		$this->db->select('*');
		$this->db->from('topup');
		$this->db->join('pemilik','pemilik.id = topup.idpemilik');
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}
	
	public function count_filter($search){
		$this->db->select('*');
		$this->db->from('topup');
		$this->db->join('pemilik','pemilik.id = topup.idpemilik');
		$this->db->like('namapemilik', $search);
		return $this->db->get()->num_rows();
	}
  	
	public function addTopup()
    {		
		$idtarif 	= $this->input->post('tarif');
		$idpemilik	= htmlspecialchars($this->input->post('kd_pemilik', true));
		
		$this->db->select('*');
		$this->db->from('tarif');
		$this->db->where('id',$idtarif);
		$hasil = $this->db->get()->result();
		$result = array();
		
		foreach ($hasil as $row ) {
			  $field = array(
					'tanggal' 		=> gmdate("Y-m-d H:i:s", time()+60*60*7),
					'idpemilik' 	=> $idpemilik,
					'jumlahbayar' 	=> $row->tarif,
					'tonase' 		=> $row->tonase
			  );
			  
				$this->db->set('saldorupiah', "saldorupiah + $row->tarif", FALSE);
				$this->db->set('saldotonase', "saldotonase + $row->tonase", FALSE);
				$this->db->where('id', $idpemilik);
				$this->db->update('pemilik');
			  
		}
		$this->db->insert('topup', $field);
		
		

		return true;
    }
		
	public function report($awal,$akhir){
		$this->db->select('*');
		$this->db->from('topup');
		$this->db->join('pemilik','pemilik.id = topup.idpemilik');
		$this->db->where('topup.tanggal >=', date("Y-m-d", strtotime(htmlspecialchars($this->input->post('tanggalawal')))));
		$this->db->where('topup.tanggal <=', date("Y-m-d", strtotime(htmlspecialchars($this->input->post('tanggalakhir')))));
		$this->db->order_by('topup.tanggal', 'ASC');
		
		$query = $this->db->get();
		
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}
	
}
