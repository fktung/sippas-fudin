<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mpenjualan extends CI_Model
{

	public function filter($search, $limit, $start)
	{
		$this->db->select('penjualan_hasil_pilahan.*, wajibretribusi.namapemilik as pembeli ');
		$this->db->from('penjualan_hasil_pilahan');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = penjualan_hasil_pilahan.idpembeli');
		$this->db->like('wajibretribusi.namapemilik', $search);
		if ($limit != 1) {
			$this->db->limit($limit, $start);
		}
		$this->db->order_by('penjualan_hasil_pilahan.id', 'DESC');
		return $this->db->get();
	}

	public function count_all()
	{
		$this->db->select('*');
		$this->db->from('penjualan_hasil_pilahan');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = penjualan_hasil_pilahan.idpembeli');
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter($search)
	{
		$this->db->select('*');
		$this->db->from('penjualan_hasil_pilahan');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = penjualan_hasil_pilahan.idpembeli');
		$this->db->like('wajibretribusi.namapemilik', $search);
		return $this->db->get()->num_rows();
	}

	public function add()
	{
	    $field = array(
			'tanggal_penjualan'	=> $this->input->post('tanggal', true),
			'idpembeli'		    => $this->input->post('idpembeli', true),
			'keterangan'		=> $this->input->post('keterangan', true),
			'subtotal'			=> $this->input->post('subtotal', true),
			'diskon'		    => 0,
			'pajak'	            => 0,
			'grand_total'	    => $this->input->post('subtotal', true),
			'status'	        => 'unpaid',
			'no_va'	            => $this->input->post('nova', true),
			'created_by'	    => $this->session->userdata('username'),
		);
		
		$penjualan = $this->db->insert('penjualan_hasil_pilahan', $field);
		$id_penjualan = $this->db->insert_id();
		
		$subtotal = 0;
	    $jsonItems = json_decode($this->input->post('jsonItems', true));
	    foreach ($jsonItems as $item) {
	        // get tarif
	        $barang = $this->db->select('*')
	            ->from('barang_pilahan')
	            ->where('id', $item->id)
	            ->get()->row();
	        
	        $total = $barang->tarif * $item->qty;
	        
	        $field = array(
	            'idpenjualan' => $id_penjualan,
	            'idbarang' => $item->id,
	            'qty' => $item->qty,
	            'tarif' => $barang->tarif,
	            'total' => $total,
	            'tgl_timbang' => $item->tanggal,
	        );
	        
	        $this->db->insert('penjualan_hasil_pilahan_detail', $field);
	        
	        $subtotal += $total;
	    }
	    
	    // update subtotal
	    $field = [
	        'subtotal' => $subtotal,
	        'grand_total' => $subtotal,
	    ];
	    $update_penjualan = $this->db->where('id', $id_penjualan)->update('penjualan_hasil_pilahan', $field);
		
		return true;
	}

	public function view()
	{
		$id = $this->input->get('id');
		$this->db->select('penjualan_hasil_pilahan.*, wajibretribusi.namapemilik as pembeli, userlogin.nama as kasir');
		$this->db->from('penjualan_hasil_pilahan');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = penjualan_hasil_pilahan.idpembeli');
		$this->db->join('userlogin', 'penjualan_hasil_pilahan.created_by = userlogin.username');
		$this->db->where('penjualan_hasil_pilahan.id', $id);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
		    $data = $query->row();
		    
		    $this->db->select('penjualan_hasil_pilahan_detail.*, barang_pilahan.nama');
		    $this->db->from('penjualan_hasil_pilahan_detail');
		    $this->db->join('barang_pilahan', 'barang_pilahan.id = penjualan_hasil_pilahan_detail.idbarang');
		    $this->db->where('penjualan_hasil_pilahan_detail.idpenjualan', $id);
		    $detail = $this->db->get()->result();
		    
			return [
			    'data' => $data,
			    'detail' => $detail
			];
		} else {
			return false;
		}
	}

	public function update()
	{
		$id = $this->input->post('kd_sumber1');
		$field = array(
			'idpembeli'		=> htmlspecialchars($this->input->post('kd_pemilik1', true)),
			'idtruck'		=> htmlspecialchars($this->input->post('kd_truck1', true)),
			'nopol'			=> htmlspecialchars(strtoupper($this->input->post('np1', true))),
			'sopir'			=> htmlspecialchars(strtoupper($this->input->post('sopir1', true))),
			'kecamatan'		=> htmlspecialchars(strtoupper($this->input->post('kecamatan1', true))),
			'beratsampah'	=> htmlspecialchars($this->input->post('beratsampah1', true)),
			'alamatsumber'		=> htmlspecialchars(strtoupper($this->input->post('alamat2', true))),
			'contactpersonsumber'	=> htmlspecialchars(strtoupper($this->input->post('cp1', true))),
			'koordinat'		=> '-'
		);
		$this->db->where('idsumber', $id);
		$this->db->update('penjualan_hasil_pilahan', $field);
		return true;
	}

	public function delete()
	{
		$id = $this->input->get('id');
		$this->db->where('id', $id);
		$this->db->delete('penjualan_hasil_pilahan');
	}
	
	public function get_data_by_id($id)
	{
	    $this->db->select('penjualan_hasil_pilahan.*');
		$this->db->from('penjualan_hasil_pilahan');
		$this->db->where('penjualan_hasil_pilahan.id', $id);
		$query = $this->db->get();
		
		$data = $query->row();
		
		return $data;
	}
	
	public function update_paid($idpenjualan, $idpembeli, $ref)
	{
		$field = array(
		    'status'        => 'paid',
			'id_ref_jatim'	=> $ref,
			'paid_at'		=> date('Y-m-d H:i:s'),
			'paid_by'		=> $this->session->userdata('username')
		);
		$this->db->where('id', $idpenjualan);
		$this->db->where('idpembeli', $idpembeli);
		$this->db->update('penjualan_hasil_pilahan', $field);
		
		return true;
	}
}