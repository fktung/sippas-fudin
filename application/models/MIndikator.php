<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class MIndikator extends CI_Model
{

	public function getIndikator()
	{
		$this->db->select('*');
		$this->db->from('indikator');
		$berat = $this->db->get()->result();
		return $berat;
	}
	public function getIndikatorBerat($id)
	{
		$this->db->select('berat');
		$this->db->from('indikator');
		$this->db->where('idtimbangan', $id);
		$berat = $this->db->get()->first_row();
		return $berat;
	}

	public function updateBerat($id,$berat)
	{
		$field = array(
			'berat'			=> $berat
		);
		$this->db->where('idtimbangan', $id);
		$this->db->update('indikator', $field);
		return true;
	}

    public function updateIpaddress($id,$ipaddress)
	{
		$field = array(
			'ipaddressportal'		=> $ipaddress
		);
		$this->db->where('idtimbangan', $id);
		$this->db->update('indikator', $field);
		return true;
	}

	public function updateBukaPortalMasuk()
	{
		$field = array(
			'portal' => "BUKA"
		);
		$this->db->where('idtimbangan', "1");
		$this->db->update('indikator', $field);
		return true;
	}

	public function updateBukaPortalKeluar()
	{
		$field = array(
			'portal' => "BUKA"
		);
		$this->db->where('idtimbangan', "2");
		$this->db->update('indikator', $field);
		return true;
	}

	public function getPortal($id)
	{
		$this->db->select('portal');
		$this->db->from('indikator');
		$this->db->where('idtimbangan',$id);
		$portal = $this->db->get()->first_row();
		return $portal;
	}

	public function updateTutupPortal($id)
	{
		$field = array(
			'portal' => "TUTUP"
		);
		$this->db->where('idtimbangan', $id);
		$this->db->update('indikator', $field);
		return true;
	}
	
}