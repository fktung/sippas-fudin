<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mjenissampah extends CI_Model
{

    public function getTarif()
    {
        $this->db->select('*');
        $this->db->from('jenis_sampah');
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    public function getAll()
	{
		$this->db->order_by('id', 'ASC');
		
		return $this->db->get('jenis_sampah')->result();
	}

    public function filter($search, $limit, $start)
    {
        $this->db->select('*');
        $this->db->from('jenis_sampah');
        $this->db->like('jenissampah', $search);
        $this->db->limit($limit, $start);
        $this->db->order_by('id', 'ASC');
        return $this->db->get();
    }

    public function count_all()
    {
        $this->db->select('*');
        $this->db->from('jenis_sampah');
        $jum_query = $this->db->get();
        return $jum_query->num_rows();
    }

    public function count_filter($search)
    {
        $this->db->select('*');
        $this->db->from('jenis_sampah');
        $this->db->like('jenissampah', $search);
        return $this->db->get()->num_rows();
    }
    
    public function view()
	{
		$id = $this->input->get('id');
		$this->db->select('*');
		$this->db->from('jenis_sampah');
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
			'jenissampah'		=> htmlspecialchars($this->input->post('jenissampah', true)),
			'tarif'		=> htmlspecialchars($this->input->post('tarif', true)),
		);
		$this->db->where('id', $id);
		$this->db->update('jenis_sampah', $field);
		return true;
	}

	public function delete()
	{
		$id = $this->input->get('id');
		$this->db->where('id', $id);
		$this->db->delete('jenis_sampah');
	}

    public function addtarif()
    {
        $field = array(
            'jenissampah'    => htmlspecialchars(strtoupper($this->input->post('jenissampah', true))),
        );
        $this->db->insert('jenis_sampah', $field);
        return array(
            'result' => true,
            'message'  => 'Berhasil Input Tarif'
        );
    }
}