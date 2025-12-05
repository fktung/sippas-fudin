<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mtarif extends CI_Model
{

    public function getTarif()
    {
        $this->db->select('tarif.*');        
        $this->db->from('tarif');
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }


    public function filter($search, $limit, $start)
    {
        $this->db->select('tarif.*');
        $this->db->select('jenis_zona.jenis_zona');
        $this->db->select('jenis_kendaraan.jenis_kendaraan');
        $this->db->from('tarif');        
        $this->db->join('jenis_zona', 'tarif.id_jenis_zona = jenis_zona.id');
        $this->db->join('jenis_kendaraan', 'tarif.id_jenis_kendaraan = jenis_kendaraan.id');
        $this->db->like('namatarif', $search);
        $this->db->or_like('jenis_zona.jenis_zona', $search);
        $this->db->or_like('jenis_kendaraan.jenis_kendaraan', $search);
        $this->db->limit($limit, $start);
        $this->db->order_by('tarif.id', 'ASC');
        return $this->db->get();
    }

    public function count_all()
    {
        $this->db->select('*');
        $this->db->from('tarif');
        $jum_query = $this->db->get();
        return $jum_query->num_rows();
    }

    public function count_filter($search)
    {
        $this->db->select('*');
        $this->db->from('tarif');
        $this->db->like('namatarif', $search);
        return $this->db->get()->num_rows();
    }
    
    
    public function view()
	{
		$id = $this->input->get('id');
		$this->db->select('*');
		$this->db->from('tarif');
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
			'namatarif'		=> htmlspecialchars($this->input->post('namatarif', true)),
			'id_jenis_zona'		=> htmlspecialchars($this->input->post('jenis_zona', true)),
			'id_jenis_kendaraan'		=> htmlspecialchars($this->input->post('jenis_kendaraan', true)),
			'tarif'		=> htmlspecialchars($this->input->post('tarif', true)),
		);
		$this->db->where('id', $id);
		$this->db->update('tarif', $field);
		
        return array(
            'result' => true,
            'message'  => 'Berhasil Input Tarif'
        );
	}

	public function delete()
	{
		$id = $this->input->get('id');
		$this->db->where('id', $id);
		$this->db->delete('tarif');
	}

    public function addtarif()
    {
        $field = array(
            'namatarif'    => htmlspecialchars(strtoupper($this->input->post('namatarif', true))),
            'id_jenis_zona'		=> htmlspecialchars($this->input->post('jenis_zona', true)),
			'id_jenis_kendaraan'		=> htmlspecialchars($this->input->post('jenis_kendaraan', true)),
        );
        $this->db->insert('tarif', $field);
        return array(
            'result' => true,
            'message'  => 'Berhasil Input Tarif'
        );
    }
}