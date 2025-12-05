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
	
	public function viewUUID(){	
		$id = $this->input->get('id');
		$this->db->select('*');
		$this->db->from('truck');
		$this->db->join('wajibretribusi','wajibretribusi.id = truck.idpemilik');
		$this->db->where('truck.uuid', $id);
		$query = $this->db->get();
		
		if($query->num_rows() > 0){
			return $query->row();
		}else{
			return false;
		}
	}
	
	public function getSumbersampah($id){
		//$this->db->select('GROUP_CONCAT(wajibretribusi.namapemilik SEPARATOR "," ) AS namapemilik');
		$this->db->select('CONCAT(wajibretribusi.namapemilik,"(", checklog.tanggal,")") as hasil');
		//$this->db->select('wajibretribusi.namapemilik');
		$this->db->from('wajibretribusi');
		$this->db->join('checklog','checklog.idpemilik = wajibretribusi.id');
		$this->db->where('sumbersampah.idtruck',$id);
		return $this->db->get()->result();
		//return $berat;
	}

	public function getChecklog($id){
		$now = gmdate("Y-m-d", time()+60*60*7);
		$this->db->select('CONCAT(wajibretribusi.namapemilik," (", checklog.tanggal,")") as hasil');
		$this->db->from('wajibretribusi');
		$this->db->join('checklog','checklog.idpemilik = wajibretribusi.idva');
		$this->db->join('sumbersampah','sumbersampah.idpemilik = wajibretribusi.idva');
		$this->db->join('truck','truck.idtruck = sumbersampah.idtruck');
		$this->db->where('truck.nolambung',$id);
		$this->db->where('date(checklog.tanggal)',$now);
		$this->db->order_by('checklog.tanggal','DESC');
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

	public function getUUID(){
		$this->db->select('uuid,tgl_masuk');
		$this->db->from('indikator');
		$this->db->where('idtimbangan',1);
		$uuid = $this->db->get()->row();
		return $uuid;
	}
	
	public function getDateTime(){
		$tanggal = gmdate("Y-m-d H:i:s", time()+60*60*7);
		return array(
				'result' => true,
				'tanggal'  => $tanggal
			);
	}

	public function updateUUIDindikator($uuid)
    {
        $id = '1';
        $field = array(
			'uuid'			=> $uuid,
			'tgl_masuk'		=> gmdate("Y-m-d H:i:s", time()+60*60*7)	
        );
        $this->db->where('idtimbangan', $id);
		$this->db->update('indikator', $field); 
		return true;
		    
		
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
		$masuk 		= htmlspecialchars($this->input->post('tonasemasuk', true));
		$berat 		= htmlspecialchars($this->input->post('tonasekeluar', true));
		$netto 		= $masuk-$berat;
		
		$this->db->select('*');
		$this->db->from('wajibretribusi');
		$this->db->where('id',$idpemilik);
		$hasil = $this->db->get()->result();
		
		foreach ($hasil as $row ) {
			if($jenis == "DLHK"){
				$field = array(
				'nolambung'		=> htmlspecialchars($this->input->post('nolambung1', true)),
				'rfid'			=> htmlspecialchars($this->input->post('rfid', true)),
				'idpemilik'		=> htmlspecialchars($this->input->post('idpemilik', true)),
				'idtruck'		=> htmlspecialchars($this->input->post('idtruck', true)),
				'tanggalmasuk'	=> htmlspecialchars($this->input->post('tglmasuk', true)),
				'tanggalkeluar'	=> gmdate("Y-m-d H:i", time()+60*60*7),
				'tonasemasuk'	=> htmlspecialchars($this->input->post('tonasemasuk', true)),
				'tonasekeluar'	=> htmlspecialchars($this->input->post('tonasekeluar', true)),
				'netto'			=> $netto,
				'rupiah'		=> '0',
				'status'		=> '1',
				'operator'		=> $this->session->userdata('username')
				);
				$this->db->insert('penimbangan', $field);
				
				$id = '1';
				$indikator = array(
					'uuid'			=> "0",
					'tgl_masuk'		=> ""	
				);
				$this->db->where('idtimbangan', $id);
				$this->db->update('indikator', $indikator); 

				return array(
					'result'   => true,
					'message'  => 'Berhasil input penimbangan'
				);
			}else{
				if($netto > $row->saldotonase){
					return array(
						'result'   => false,
						'message'  => 'Saldo Tidak Mencukupi, Silahkan '
					);
				}else{					
					$field = array(
						'nolambung'		=> htmlspecialchars($this->input->post('nolambung1', true)),
						'rfid'			=> htmlspecialchars($this->input->post('rfid', true)),
						'idpemilik'		=> htmlspecialchars($this->input->post('idpemilik', true)),
						'idtruck'		=> htmlspecialchars($this->input->post('idtruck', true)),
						'tanggalmasuk'	=> htmlspecialchars($this->input->post('tglmasuk', true)),
						'tanggalkeluar'	=> gmdate("Y-m-d H:i", time()+60*60*7),
						'tonasemasuk'	=> htmlspecialchars($this->input->post('tonasemasuk', true)),
						'tonasekeluar'	=> htmlspecialchars($this->input->post('tonasekeluar', true)),
						'netto'			=> $netto,
						'rupiah'		=> '0',
						'status'		=> '1',
						'operator'		=> $this->session->userdata('username')
					);
					$this->db->insert('penimbangan', $field);
					
					$this->db->set('saldotonase', "saldotonase - $netto", FALSE);
					$this->db->where('id', $idpemilik);
					$this->db->update('wajibretribusi');
					return array(
						'result'   => true,
						'message'  => 'Berhasil input penimbangan'
					);
				}
			}
			
		}
		
    }
	
	public function filter_laporan($search, $limit, $start){
		$bulan  = $this->input->post('bulan');
		$tahun  = $this->input->post('tahun');
		$this->db->select('*');
		$this->db->from('penimbangan');		
		$this->db->join('wajibretribusi','wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck','truck.idtruck = penimbangan.idtruck');
		$this->db->group_start();
		$this->db->like('wajibretribusi.namapemilik', $search);
		$this->db->or_like('truck.sopir', $search);
		$this->db->or_like('truck.nopol', $search);
		$this->db->group_end();
		$this->db->where('MONTH(tanggalmasuk)', $bulan);
		$this->db->where('YEAR(tanggalmasuk)', $tahun);
		$this->db->limit($limit,$start);
		$this->db->order_by('tanggalmasuk','DESC');
		return $this->db->get();
	}
	
	public function count_all_laporan(){
		$bulan  = $this->input->post('bulan');
		$tahun  = $this->input->post('tahun');
		$this->db->select('*');
		$this->db->from('penimbangan');
		$this->db->join('wajibretribusi','wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck','truck.idtruck = penimbangan.idtruck');
		$this->db->where('MONTH(tanggalmasuk)', $bulan);
		$this->db->where('YEAR(tanggalmasuk)', $tahun);
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}
	
	public function count_filter_laporan($search){
		$bulan  = $this->input->post('bulan');
		$tahun  = $this->input->post('tahun');
		$this->db->select('*');
		$this->db->from('penimbangan');
		$this->db->join('wajibretribusi','wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck','truck.idtruck = penimbangan.idtruck');
		$this->db->group_start();
		$this->db->like('wajibretribusi.namapemilik', $search);
		$this->db->or_like('truck.sopir', $search);
		$this->db->or_like('truck.nopol', $search);
		$this->db->group_end();
		$this->db->where('MONTH(tanggalmasuk)', $bulan);
		$this->db->where('YEAR(tanggalmasuk)', $tahun);
		return $this->db->get()->num_rows();
	}
	
	public function report($bulan,$tahun){
		$this->db->select('*');
		$this->db->from('penimbangan');
		$this->db->join('wajibretribusi','wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck','truck.idtruck = penimbangan.idtruck');		
		$this->db->where('MONTH(tanggalmasuk)', $bulan);
		$this->db->where('YEAR(tanggalmasuk)', $tahun);
		$this->db->order_by('penimbangan.tanggalmasuk', 'ASC');
		
		$query = $this->db->get();
		
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}	
	
}
