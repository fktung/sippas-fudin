<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Vtariftruck extends CI_Model
{   
    public function view($id)
	{
		$this->db->select('*');
		$this->db->from('v_tarif_truck');
		$this->db->where('idtruck', $id);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return false;
		}
	}

}