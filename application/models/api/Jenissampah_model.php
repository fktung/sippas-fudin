<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jenissampah_model extends CI_Model {
    
    public function list_entry()
    {
        $query = $this->db
            ->select('*')
            ->from('jenis_sampah')
            ->get();
            
        return $query->result();
    }

}
?>