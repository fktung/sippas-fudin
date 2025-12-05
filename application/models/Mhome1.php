<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mhome extends CI_Model
{
    public function updatePassword()
    {
        $username = $this->input->post('username');
        $field = array(
            'passwd'                => htmlspecialchars(md5($this->input->post('password', true))),
        );
        $this->db->where('username', $username);
        $this->db->update('userlogin', $field);
        return array(
            'result'   => true,
            'message'  => 'Berhasil Ubah Password Pengguna'
        );
    }

    public function getTagihanlunas()
    {
        $now = gmdate("Y", time() + 60 * 60 * 7);
        $this->db->select('SUM(jumlahtagihan) as total');
        $this->db->from('tagihan');
        $this->db->where('SUBSTR(periode,4,4)', $now);
        $this->db->where('status', 'LUNAS');
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return array();
        }
    }

    public function getTagihanbelum()
    {
        $now = gmdate("Y", time() + 60 * 60 * 7);
        $this->db->select('SUM(jumlahtagihan) as total');
        $this->db->from('tagihan');
        $this->db->where('SUBSTR(periode,4,4)', $now);
        $this->db->where('status', 'BELUM');
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return array();
        }
    }

    public function getTagihanakhir()
    {
        $now = gmdate("Y", time() + 60 * 60 * 7);
        $this->db->select('SUM(jumlahtagihan) as total');
        $this->db->from('tagihan');
        $this->db->where('SUBSTR(periode,4,4)', $now);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return array();
        }
    }
}
