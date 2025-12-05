<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checklog_model extends CI_Model {
    
    public function list_entry($id, $date)
    {
        $query = $this->db
            ->select('*')
            ->from('checklog')
            ->where('idpemilik', $id)
            ->where('date_format(tanggal, \'%Y%m%d\')=', $date)
            ->get();
            
        return $query->result();
    }

}
?>