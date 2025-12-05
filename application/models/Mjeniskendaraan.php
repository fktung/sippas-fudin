<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mjeniskendaraan extends CI_Model
{

    public function get()
    {
        $this->db->select('*');
        $this->db->from('jenis_kendaraan');
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }


    public function filter($search, $limit, $start)
    {
        $this->db->select('*');
        $this->db->from('jenis_kendaraan');
        $this->db->like('jenis_kendaraan', $search);
        $this->db->limit($limit, $start);
        $this->db->order_by('id', 'ASC');
        return $this->db->get();
    }

    public function count_all()
    {
        $this->db->select('*');
        $this->db->from('jenis_kendaraan');
        $jum_query = $this->db->get();
        return $jum_query->num_rows();
    }

    public function count_filter($search)
    {
        $this->db->select('*');
        $this->db->from('jenis_kendaraan');
        $this->db->like('jenis_kendaraan', $search);
        return $this->db->get()->num_rows();
    }
    
    public function view()
	{
		$id = $this->input->get('id');
		$this->db->select('*');
		$this->db->from('jenis_kendaraan');
		$this->db->where('id', $id);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return false;
		}
	}
	
	public function update()
	{
		$id = $this->input->post('id');
		$field = array(
			'jenis_kendaraan'		=> htmlspecialchars($this->input->post('jenis_kendaraan', true))
		);
		$this->db->where('id', $id);
		$this->db->update('jenis_kendaraan', $field);
		return true;
	}

	public function delete()
	{
		$id = $this->input->get('id');
		$this->db->where('id', $id);
		$this->db->delete('jenis_kendaraan');
	}

    public function add()
    {
        $field = array(
            'jenis_kendaraan'    => htmlspecialchars(strtoupper($this->input->post('jenis_kendaraan', true))),
        );
        $this->db->insert('jenis_kendaraan', $field);
        return array(
            'result' => true,
            'message'  => 'Berhasil Input Tarif'
        );
    }
}