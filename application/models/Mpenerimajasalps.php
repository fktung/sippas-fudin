<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Mpenerimajasalps extends CI_Model
{
  public function get()
  {
    $this->db->select('*');
    $this->db->from('	penerima_jasa_lps');
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function insert()
  {
    $field = array(
      'id_wajibretribusi' => (int)htmlspecialchars(strtoupper($this->input->post('kd_kordinator', true))),
      'nama' => htmlspecialchars(strtoupper($this->input->post('nama', true))),
      'nik' => htmlspecialchars(strtoupper($this->input->post('nik', true))),
      'email' => htmlspecialchars(strtoupper($this->input->post('email', true))),
      'telp' => htmlspecialchars(strtoupper($this->input->post('telp', true))),
      'golongan' => (int)htmlspecialchars(strtoupper($this->input->post('golongan', true))),
      'daya_listrik' => htmlspecialchars(strtoupper($this->input->post('daya_listrik', true))),
      'id_tarif_lps' => (int)htmlspecialchars(strtoupper($this->input->post('tarif_lps', true))),
      'status' => '1',
      'jenis_harga' => htmlspecialchars(strtoupper($this->input->post('jenis_harga', true))),
    );
    $this->db->insert('penerima_jasa_lps', $field);
    $db_error = $this->db->error();
    if ($db_error['code'] !== 0) {
      return array(
        'result' => false,
        'message'  => $db_error['message']
      );
    }
    return array(
      'result' => true,
      'message'  => 'Berhasil Input Penerima Jasa'
    );
  }

  public function filter($search, $limit, $start)
  {
    $this->db->select('penerima_jasa_lps.*');
    $this->db->select('wajibretribusi.namapemilik as wajibretribusi');
    $this->db->select('tarif_lps.nama as tarif_lps');
    $this->db->select('golongan.nama as golongan, golongan.kode as kode_gol');
    $this->db->from('penerima_jasa_lps');
    $this->db->join('wajibretribusi', 'penerima_jasa_lps.id_wajibretribusi = wajibretribusi.id');
    $this->db->join('tarif_lps', 'penerima_jasa_lps.id_tarif_lps = tarif_lps.id');
    $this->db->join('golongan', 'penerima_jasa_lps.golongan = golongan.id');
    $this->db->like('penerima_jasa_lps.nama', $search);
    $this->db->or_like('wajibretribusi.namapemilik', $search);
    $this->db->or_like('tarif_lps.nama', $search);
    $this->db->or_like('golongan.kode', $search);
    $this->db->where('penerima_jasa_lps.nama', $search);
    $this->db->limit($limit, $start);
    $this->db->order_by('tarif_lps.id', 'DESC');
    $query = $this->db->get();
    $db_error = $this->db->error();
    if ($db_error['code'] !== 0) {
      return array(
        'result' => false,
        'message'  => $db_error['message']
      );
    }
    return $query;
  }

  public function count_all()
  {
    $this->db->select('*');
    $this->db->from('penerima_jasa_lps');
    $jum_query = $this->db->get();
    return $jum_query->num_rows();
  }

  public function count_filter($search)
  {
    $this->db->select('*');
    $this->db->from('penerima_jasa_lps');
    $this->db->like('nama', $search);
    return $this->db->get()->num_rows();
  }
}
