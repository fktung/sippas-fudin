<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mpembuangan extends CI_Model
{

    public function getPembuangan()
    {
        $this->db->select('*');
        $this->db->from('tb_pembuangan');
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
        $this->db->from('tb_pembuangan');
        $this->db->like('pembuangan_id', $search);
        $this->db->or_like('pembuangan_nama', $search);
        $this->db->limit($limit, $start);
        $this->db->order_by('pembuangan_id', 'ASC');
        return $this->db->get();
    }

    public function count_all()
    {
        $this->db->select('*');
        $this->db->from('tb_pembuangan');
        $jum_query = $this->db->get();
        return $jum_query->num_rows();
    }

    public function count_filter($search)
    {
        $this->db->select('*');
        $this->db->from('tb_pembuangan');
        $this->db->like('pembuangan_id', $search);
        $this->db->or_like('pembuangan_nama', $search);
        return $this->db->get()->num_rows();
    }

    public function addpembuangan()
    {
        $field = array(
            'pembuangan_nama'    => htmlspecialchars(strtoupper($this->input->post('pembuangan_nama', true))),
        );
        $this->db->insert('tb_pembuangan', $field);
        return array(
            'result' => true,
            'message'  => 'Berhasil Input Pembuangan'
        );
    }
}
