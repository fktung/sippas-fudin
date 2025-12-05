<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fotojenissampah_model extends CI_Model {

    public $idpenimbangan;
    public $namafile;
    public $created_at;
    
    public function list_entry($id)
    {
        $query = $this->db
            ->select('*')
            ->from('foto_jenis_sampah')
            ->where('idpenimbangan', $id)
            ->get();
            
        return $query->result();
    }
    
    public function insert_entry($idpenimbangan, $filename)
    {
        $this->idpenimbangan = $idpenimbangan;
        $this->namafile  = $filename;
        $this->created_at  = date('Y-m-d H:i:s');

        return $this->db->insert('foto_jenis_sampah', $this);
    }

}
?>