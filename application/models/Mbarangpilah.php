<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mbarangpilah extends CI_Model
{

    public function getTarif()
    {
        $this->db->select('*');
        $this->db->from('barang_pilahan');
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
		
		return $this->db->get('barang_pilahan')->result();
	}

    public function filter($search, $limit, $start)
    {
        $this->db->select('*');
        $this->db->from('barang_pilahan');
        $this->db->like('nama', $search);
        $this->db->limit($limit, $start);
        $this->db->order_by('id', 'ASC');
        return $this->db->get();
    }

    public function count_all()
    {
        $this->db->select('*');
        $this->db->from('barang_pilahan');
        $jum_query = $this->db->get();
        return $jum_query->num_rows();
    }

    public function count_filter($search)
    {
        $this->db->select('*');
        $this->db->from('barang_pilahan');
        $this->db->like('nama', $search);
        return $this->db->get()->num_rows();
    }
    
    public function view()
	{
		$id = $this->input->get('id');
		$this->db->select('*');
		$this->db->from('barang_pilahan');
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
			'nama'		=> htmlspecialchars($this->input->post('nama', true)),
			'tarif'		=> htmlspecialchars($this->input->post('tarif', true)),
		);
		$this->db->where('id', $id);
		$this->db->update('barang_pilahan', $field);
		return true;
	}

	public function delete()
	{
		$id = $this->input->get('id');
		$this->db->where('id', $id);
		$this->db->delete('barang_pilahan');
	}

    public function add()
    {
        $field = array(
            'nama'    => htmlspecialchars(strtoupper($this->input->post('nama', true))),
        );
        $this->db->insert('barang_pilahan', $field);
        return array(
            'result' => true,
            'message'  => 'Berhasil Input Barang'
        );
    }
}