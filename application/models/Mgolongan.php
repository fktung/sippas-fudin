<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Mgolongan extends CI_Model
{
  public function get()
  {
    $this->db->select('*');
    $this->db->from('golongan');
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
}
