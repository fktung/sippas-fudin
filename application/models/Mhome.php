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

    public function filternettoharian($search)
    {
        $dateNow = gmdate("Y-m-d", time() + 60 * 60 * 7);
        $this->db->select('wajibretribusi.namapemilik ,SUM(netto) as netto');
        $this->db->from('penimbangan');
        $this->db->join('wajibretribusi', 'penimbangan.idpemilik = wajibretribusi.id');
        $this->db->where('DATE(penimbangan.tanggalmasuk)', $dateNow);
        $this->db->limit(10, 1);
        $this->db->group_by('penimbangan.idpemilik');
        $this->db->order_by('netto', 'desc');
        return $this->db->get();
    }

    public function filternettobulanan($search)
    {
        $bulanNow = gmdate("m", time() + 60 * 60 * 7);
        $tahunNow = gmdate("Y", time() + 60 * 60 * 7);
        $this->db->select('wajibretribusi.namapemilik ,SUM(netto) as netto');
        $this->db->from('penimbangan');
        $this->db->join('wajibretribusi', 'penimbangan.idpemilik = wajibretribusi.id');
        $this->db->where('MONTH(penimbangan.tanggalmasuk)', $bulanNow);
        $this->db->where('YEAR(penimbangan.tanggalmasuk)', $tahunNow);
        $this->db->limit(10, 1);
        $this->db->group_by('penimbangan.idpemilik');
        $this->db->order_by('netto', 'desc');
        return $this->db->get();
    }

    public function filternettotahunan($search)
    {
        $bulanNow = gmdate("m", time() + 60 * 60 * 7);
        $tahunNow = gmdate("Y", time() + 60 * 60 * 7);
        $this->db->select('wajibretribusi.namapemilik ,SUM(netto) as netto');
        $this->db->from('penimbangan');
        $this->db->join('wajibretribusi', 'penimbangan.idpemilik = wajibretribusi.id');
        $this->db->where('YEAR(penimbangan.tanggalmasuk)', $tahunNow);
        $this->db->limit(10, 1);
        $this->db->group_by('penimbangan.idpemilik');
        $this->db->order_by('netto', 'desc');
        return $this->db->get();
    }
    
    public function getNettoBulanan($tahun)
    {
        $this->db->select("date_format(tanggalkeluar, '%m') as month, SUM(netto) as netto");
        $this->db->from('penimbangan');
        $this->db->where("date_format(penimbangan.tanggalkeluar, '%Y') =", $tahun);
        $this->db->group_by("date_format(tanggalkeluar, '%m')");
        $this->db->order_by('month', 'asc');
        return $this->db->get()->result();;
    }
    
    public function getNettoPerTanggal($tahunbulan)
    {
        $this->db->select("date_format(tanggalkeluar, '%d') as `date`, SUM(netto) as netto");
        $this->db->from('penimbangan');
        $this->db->where("date_format(penimbangan.tanggalkeluar, '%Y%m') =", $tahunbulan);
        $this->db->group_by("date_format(tanggalkeluar, '%d')");
        $this->db->order_by('`date`', 'asc');
        return $this->db->get()->result();;
    }
    
     public function getNetto3Tahun($start)
    {
        $end = date('Y');
        
        $this->db->select("date_format(tanggalkeluar, '%Y') as `year`, SUM(netto) as netto");
        $this->db->from('penimbangan');
        $this->db->where("date_format(penimbangan.tanggalkeluar, '%Y') >=", $start);
        $this->db->where("date_format(penimbangan.tanggalkeluar, '%Y') <=", $end);
        $this->db->group_by("date_format(tanggalkeluar, '%Y')");
        $this->db->order_by('`year`', 'asc');
        return $this->db->get()->result();;
    }
}