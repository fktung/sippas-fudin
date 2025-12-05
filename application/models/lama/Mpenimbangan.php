<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mpenimbangan extends CI_Model
{
	function cariNolambung1($kode){
		$this->db->select('*');
		$this->db->from('sumbersampah');
		$this->db->join('wajibretribusi','wajibretribusi.id = sumbersampah.idpemilik');
        $this->db->like('idtruck', $kode , 'both');
        $this->db->order_by('idsumber', 'ASC');
        $this->db->limit(10);
        return $this->db->get()->result();
    }
	
	function cariNolambung($kode){
		$this->db->select('*');
		$this->db->from('truck');
		$this->db->join('wajibretribusi','wajibretribusi.id = truck.idpemilik');
        $this->db->like('truck.idtruck', $kode , 'both');
        $this->db->order_by('nolambung', 'ASC');
        $this->db->limit(10);
        return $this->db->get()->result();
    }
	
	public function getSumbersampah($id){
		//$this->db->select('GROUP_CONCAT(wajibretribusi.namapemilik SEPARATOR "," ) AS namapemilik');
		$this->db->select('wajibretribusi.namapemilik');
		$this->db->from('sumbersampah');
		$this->db->join('wajibretribusi','wajibretribusi.id = sumbersampah.idpemilik');
		$this->db->where('sumbersampah.idtruck',$id);
		return $this->db->get()->result();
		//return $berat;
	}
	
	public function getIndikator(){
		$this->db->select('berat');
		$this->db->from('indikator');
		$this->db->where('idtimbangan',1);
		$berat = $this->db->get()->row();
		return $berat;
	}
	
	public function getDateTime(){
		$tanggal = gmdate("Y-m-d H:i:s", time()+60*60*7);
		return array(
				'result' => true,
				'tanggal'  => $tanggal
			);
	}
	
	
	public function filter($search, $limit, $start){
		$this->db->select('*');
		$this->db->from('penimbangan');
		$this->db->join('wajibretribusi','wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck','truck.idtruck = penimbangan.idtruck');
		$this->db->like('wajibretribusi.namapemilik', $search);
		$this->db->or_like('truck.sopir', $search);
		$this->db->or_like('truck.nopol', $search);
		$this->db->limit($limit,$start);
		$this->db->order_by('tanggalmasuk','DESC');
		return $this->db->get();
	}
	
	public function count_all(){
		$this->db->select('*');
		$this->db->from('penimbangan');
		$this->db->join('wajibretribusi','wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck','truck.idtruck = penimbangan.idtruck');
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}
	
	public function count_filter($search){
		$this->db->select('*');
		$this->db->from('penimbangan');
		$this->db->join('wajibretribusi','wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck','truck.idtruck = penimbangan.idtruck');
		$this->db->like('wajibretribusi.namapemilik', $search);
		$this->db->or_like('truck.sopir', $search);
		$this->db->or_like('truck.nopol', $search);
		return $this->db->get()->num_rows();
	}
  	
	public function addPenimbangan()
    {	
		$idpemilik	= htmlspecialchars($this->input->post('kd_pemilik', true));
		$jenis		= htmlspecialchars($this->input->post('jenis', true));
		$masuk 		= htmlspecialchars($this->input->post('tonmasuk1', true));
		$berat 		= htmlspecialchars($this->input->post('berat', true));
		$netto 		= $masuk-$berat;
		
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->where('id',$idpemilik);
		$hasil = $this->db->get()->result();
		
		foreach ($hasil as $row ) {
			if($jenis == "DLHK"){
				$field = array(
				'nolambung'		=> htmlspecialchars($this->input->post('nolambung', true)),
				'rfid'			=> '0',
				'idpemilik'		=> htmlspecialchars($this->input->post('kd_pemilik', true)),
				'idtruck'		=> htmlspecialchars($this->input->post('kd_truck', true)),
				'tanggalmasuk'	=> htmlspecialchars(date("Y-m-d H:i", strtotime(htmlspecialchars($this->input->post('tglmasuk1', true))))),
				'tanggalkeluar'	=> gmdate("Y-m-d H:i", time()+60*60*7),
				'tonasemasuk'	=> htmlspecialchars($this->input->post('tonmasuk1', true)),
				'tonasekeluar'	=> htmlspecialchars($this->input->post('berat', true)),
				'netto'			=> $netto,
				'rupiah'		=> '0',
				'status'		=> '1',
				'operator'		=> '-',
				);
				$this->db->insert('penimbangan', $field);
				
				//$this->db->set('saldotonase', "saldotonase - $netto", FALSE);
				//$this->db->where('id', $idpemilik);
				//$this->db->update('pemilik');
				
				return true;
			}else{
				if($netto > $row->saldotonase){
					return false;
				}else{					
					$field = array(
					'nolambung'		=> htmlspecialchars($this->input->post('nolambung', true)),
					'rfid'			=> '0',
					'idpemilik'		=> htmlspecialchars($this->input->post('kd_pemilik', true)),
					'idtruck'		=> htmlspecialchars($this->input->post('kd_truck', true)),
					'tanggalmasuk'	=> htmlspecialchars(date("Y-m-d H:i", strtotime(htmlspecialchars($this->input->post('tglmasuk1', true))))),
					'tanggalkeluar'	=> gmdate("Y-m-d H:i", time()+60*60*7),
					'tonasemasuk'	=> htmlspecialchars($this->input->post('tonmasuk1', true)),
					'tonasekeluar'	=> htmlspecialchars($this->input->post('berat', true)),
					'netto'			=> $netto,
					'rupiah'		=> '0',
					'status'		=> '1',
					'operator'		=> '-',
					);
					$this->db->insert('penimbangan', $field);
					
					$this->db->set('saldotonase', "saldotonase - $netto", FALSE);
					$this->db->where('id', $idpemilik);
					$this->db->update('wajibretribusi');
					
					return true;
				}
			}
			
		}
		
    }
	
	public function report($awal,$akhir){
		$this->db->select('*');
		$this->db->from('penimbangan');
		$this->db->join('wajibretribusi','wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck','truck.idtruck = penimbangan.idtruck');
		$this->db->where('penimbangan.tanggalmasuk >=', date("Y-m-d", strtotime(htmlspecialchars($this->input->post('tanggalawal')))));
		$this->db->where('penimbangan.tanggalkeluar <=', date("Y-m-d", strtotime(htmlspecialchars($this->input->post('tanggalakhir')))));
		$this->db->order_by('penimbangan.tanggalmasuk', 'ASC');
		
		$query = $this->db->get();
		
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}	
	
}
