<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mjeniszona extends CI_Model
{

    public function get()
    {
        $this->db->select('*');
        $this->db->from('jenis_zona');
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
        $this->db->from('jenis_zona');
        $this->db->like('jenis_zona', $search);
        $this->db->limit($limit, $start);
        $this->db->order_by('id', 'ASC');
        return $this->db->get();
    }

    public function count_all()
    {
        $this->db->select('*');
        $this->db->from('jenis_zona');
        $jum_query = $this->db->get();
        return $jum_query->num_rows();
    }

    public function count_filter($search)
    {
        $this->db->select('*');
        $this->db->from('jenis_zona');
        $this->db->like('jenis_zona', $search);
        return $this->db->get()->num_rows();
    }
    
    public function view()
	{
		$id = $this->input->get('id');
		$this->db->select('*');
		$this->db->from('jenis_zona');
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
			'jenis_zona'		=> htmlspecialchars($this->input->post('jenis_zona', true))
		);
		$this->db->where('id', $id);
		$this->db->update('jenis_zona', $field);
		return true;
	}

	public function delete()
	{
		$id = $this->input->get('id');
		$this->db->where('id', $id);
		$this->db->delete('jenis_zona');
	}

    public function add()
    {
        $field = array(
            'jenis_zona'    => htmlspecialchars(strtoupper($this->input->post('jenis_zona', true))),
        );
        $this->db->insert('jenis_zona', $field);
        return array(
            'result' => true,
            'message'  => 'Berhasil Input Tarif'
        );
    }
}