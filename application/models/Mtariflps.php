<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Mtariflps extends CI_Model
{
  public function get()
  {
    $this->db->select('*');
    $this->db->from('tarif_lps');
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function inserttariflps()
  {
    $field = array(
      'nama' => htmlspecialchars(strtoupper($this->input->post('nama', true))),
      'id_jenis_zona' => (int)htmlspecialchars(strtoupper($this->input->post('jenis_zona', true))),
      'golongan' => (int)htmlspecialchars(strtoupper($this->input->post('golongan', true))),
      'tarif_perkg' => (int)htmlspecialchars(strtoupper($this->input->post('tarif_perkg', true))),
      'tarif_perbln' => (int)htmlspecialchars(strtoupper($this->input->post('tarif_perbln', true))),
    );
    $this->db->insert('tarif_lps', $field);
    $db_error = $this->db->error();
    if ($db_error['code'] !== 0) {
      return array(
        'result' => false,
        'message'  => $db_error['message']
      );
    }
    return array(
      'result' => true,
      'message'  => 'Berhasil Input Tarif'
    );
  }

  public function filter($search, $limit, $start)
  {
    $this->db->select('tarif_lps.*');
    $this->db->select('jenis_zona.jenis_zona');
    $this->db->select('golongan.nama as golongan, golongan.kode as kode_gol');
    $this->db->from('tarif_lps');
    $this->db->join('jenis_zona', 'tarif_lps.id_jenis_zona = jenis_zona.id');
    $this->db->join('golongan', 'tarif_lps.golongan = golongan.id');
    $this->db->like('tarif_lps.nama', $search);
    $this->db->or_like('jenis_zona.jenis_zona', $search);
    $this->db->or_like('golongan.kode', $search);
    $this->db->limit($limit, $start);
    $this->db->order_by('tarif_lps.id', 'ASC');
    $result = $this->db->get();
    $db_error = $this->db->error();
    if ($db_error['code'] !== 0) {
      return array(
        'result' => false,
        'message'  => $db_error['message']
      );
    }
    return $result;
  }

  public function count_all()
  {
    $this->db->select('*');
    $this->db->from('tarif_lps');
    $jum_query = $this->db->get();
    return $jum_query->num_rows();
  }

  public function count_filter($search)
  {
    $this->db->select('*');
    $this->db->from('tarif_lps');
    $this->db->like('nama', $search);
    return $this->db->get()->num_rows();
  }

  public function view()
  {
    $id = $this->input->get('id');
    $this->db->select('*');
    $this->db->from('tarif_lps');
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
      'nama' => htmlspecialchars(strtoupper($this->input->post('nama', true))),
      'id_jenis_zona' => (int)htmlspecialchars(strtoupper($this->input->post('jenis_zona', true))),
      'golongan' => (int)htmlspecialchars(strtoupper($this->input->post('golongan', true))),
      'tarif_perkg' => (int)htmlspecialchars(strtoupper($this->input->post('tarif_perkg', true))),
      'tarif_perbln' => (int)htmlspecialchars(strtoupper($this->input->post('tarif_perbln', true))),
    );
    $this->db->where('id', $id);
    $this->db->update('tarif_lps', $field);
    $db_error = $this->db->error();
    if ($db_error['code'] !== 0) {
      return array(
        'result' => false,
        'message'  => $db_error['message']
      );
    }
    return array(
      'result' => true,
      'message'  => 'Berhasil Update Tarif LPS'
    );
  }

  public function delete()
  {
    $id = $this->input->get('id');
    $this->db->where('id', $id);
    $this->db->delete('tarif_lps');
    $db_error = $this->db->error();
    if ($db_error['code'] !== 0) {
      return array(
        'result' => false,
        'message'  => $db_error['message']
      );
    }
    return array(
      'result' => true,
      'message'  => 'Berhasil Delete Tarif LPS'
    );
  }
}
