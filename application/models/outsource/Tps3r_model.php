<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tps3r_model extends CI_Model{

    public function __construct()
    {
        parent::__construct();
    }

    function tampil_data($username,$tahun,$bulan,$idva){
        $this->db->select("*");
        $this->db->from('tps3r');
        $this->db->where('username',$username);
        $this->db->where('bulan',$bulan);
        $this->db->where('tahun',$tahun);
        $this->db->like('idva',$idva);
        $sql = $this->db->get_compiled_select();
        return $this->db->query($sql);
    }

    function get_data_user($username,$bulan,$tahun){
        $this->db->select("*");
        $this->db->from('tps3r');
        $this->db->where('username',$username);
        $this->db->where('idva',$idva);
        $this->db->where('bulan',$bulan);
        $this->db->where('tahun',$tahun);
        $sql = $this->db->get_compiled_select();
        return $this->db->query($sql);
    }

//     function input_data($data,$table){
//         //$this->output->enable_profiler(TRUE);
//         return $this->db->replace($table,$data);
//     }
//     function update_data($data,$table,$where){
//         $this->db->where('id',$where);
//         $this->db->update($table,$data);
//         return true;
//     }
// 	function inactive_data($data,$table,$where){
//         $this->db->where('id',$where);
//         $this->db->update($table,$data);
//         return true;
//     }
//     function get_auto_increment_id()
//     {
//         $sql = "SHOW TABLE STATUS LIKE 'userlogin'";
//         $query = $this->db->query($sql);
//         return $query->result_array();
//     }
    
    function tpstlist($form)
	{
		$id = $form['id'];
		return $this->db->query("SELECT penggunatpst.id id, wajibretribusi.namapemilik, 
                        		 wajibretribusi.alamat, wajibretribusi.kecamatan, wajibretribusi.contactperson,
                        		 penggunatpst.idva
                        		 FROM penggunatpst
                        		 JOIN wajibretribusi ON wajibretribusi.idva = penggunatpst.idva
                        		 WHERE penggunatpst.username = '$id' 
                        		 order by id DESC");

		//return $this->db->order_by('id_news', 'DESC')->get_where('tbl_news', ['id_kategori' => $id]);
	}
	
	function input_outsource($form)
	{
	    $datetime = date('Y-m-d H:i:s');
	    
	    $cek 	= $this->db->get_where('tps3r', ['bulan' => date('m'),'tahun' => date('Y'),'idva' => $form['idva']])->row();
	    
	    if(count($cek) > 0 ){
	        return array(
    			'result' => 'error',
    			'pesan'  => 'Sudah Melakukan Pendataan Pada VA'.$form['idva']
    		);
	    }else{
    		$data = array(
    			'bulan' 	=> date('m'),
    			'tahun'     => date('Y'),
    			'idva'      => $form['idva'],
    			'username'  => $form['username'],
    			'koordinat' => $form['koordinat'],
    			'jml_penduduk_desa' => $form['jml_penduduk_desa'],
    			'volume_sampah_perhari' => $form['volume_sampah_perhari'],
    			'tahun_pembangunan' => $form['tahun_pembangunan'],
    			'anggaran_pembangunan' => $form['anggaran_pembangunan'],
    			'status' => $form['status'],
    			'jml_kk' => $form['jml_kk'],
    			'jml_kk_terlayani' => $form['jml_kk_terlayani'],
    			'jml_rt' => $form['jml_rt'],
    			'jml_rw' => $form['jml_rw'],
    			'jumlah_industri' => $form['jumlah_industri'],
    			'jumlah_rmakan' => $form['jumlah_rmakan'],
    			'jumlah_komersial' => $form['jumlah_komersial'],
    			'unit_gerobak' => $form['unit_gerobak'],
    			'ritasi_per_hari_gerobak' => $form['ritasi_per_hari_gerobak'],
    			'volume_per_bulan_gerobak' => $form['volume_per_bulan_gerobak'],
    			'unit_motor_roda_tiga' => $form['unit_motor_roda_tiga'],
    			'ritas_per_hari_motor' => $form['ritas_per_hari_motor'],
    			'volume_per_bulan_motor' => $form['volume_per_bulan_motor'],
    			'unit_pickup' => $form['unit_pickup'],
    			'ritas_per_hari_pickup' => $form['ritas_per_hari_pickup'],
    			'volume_per_bulan_pickup' => $form['volume_per_bulan_pickup'],
    			'an_organik' => $form['an_organik'],
    			'organik' => $form['organik'],
    			'dumptruck_ritasi' => $form['dumptruck_ritasi'],
    			'armroll_ritasi' => $form['armroll_ritasi'],
    			'keterangan' => $form['keterangan']
    		);
    
    		$this->db->insert('tps3r', $data);
    			
    	    return array(
    			'result' => 'oke',
    			'pesan'  => 'Berhasil Mengirim Pendataan'
    		);
	    }
	    
	    
	}
	
	function cek_outsource($form)
	{
	    $cek 	= $this->db->get_where('tps3r', ['bulan' => date('m'),'tahun' => date('Y'),'idva' => $form['idva']])->row(); 
	    if(count($cek) > 0 ){
	        return array(
    			'result' => 'error',
    			'pesan'  => 'Sudah Melakukan Pendataan Pada VA'.$form['idva']
    		);
	    }else{
	        return array(
    			'result' => 'oke',
    			'pesan'  => 'Belum Melakukan Pendataan'
    		);
	    }
	}

}
?>