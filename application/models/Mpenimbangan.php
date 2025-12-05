<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mpenimbangan extends CI_Model
{
	function cariNolambung1($kode)
	{
		$this->db->select('*');
		$this->db->from('sumbersampah');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = sumbersampah.idpemilik');
		$this->db->like('idtruck', $kode, 'both');
		$this->db->order_by('idsumber', 'ASC');
		$this->db->limit(10);
		return $this->db->get()->result();
	}

	function cariNolambung($kode)
	{
		$this->db->select('*');
		$this->db->from('truck');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = truck.idpemilik');
		$this->db->like('truck.idtruck', $kode, 'both');
		$this->db->order_by('nolambung', 'ASC');
		$this->db->limit(10);
		return $this->db->get()->result();
	}

	public function viewUUID()
	{
		$id = $this->input->get('id');
		
		function sanitizeRFID($rfid) {
            // Match the first repeating pattern using regex
            if (preg_match('/^(.+?)\1+$/', $rfid, $matches)) {
                return $matches[1]; // Return the unique substring
            }
            return $rfid;
        }
        
        $id = sanitizeRFID(trim($id));

		$this->db->select('truck.*,wajibretribusi.*'); //ambil beratmax per wr untuk batasan 1 bln
		$this->db->from('truck');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = truck.idpemilik');
		//$this->db->join('userlogin', 'userlogin.idtruck = truck.idtruck');
		$this->db->where('truck.uuid', $id);
		$this->db->where('truck.statustruck', 'SETUJU');
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return false;
		}
	}

	public function viewUUIDkeluar()
	{
		$id = $this->input->get('id');
		
		function sanitizeRFID($rfid) {
            // Match the first repeating pattern using regex
            if (preg_match('/^(.+?)\1+$/', $rfid, $matches)) {
                return $matches[1]; // Return the unique substring
            }
            return $rfid;
        }
        
        $id = sanitizeRFID(trim($id));
        
		$this->db->select('truck.*,wajibretribusi.*, 
		(select lokasisorting from penimbangan where rfid = truck.uuid order by id desc limit 1) lokasisorting,
		(select tonasemasuk from penimbangan where rfid = truck.uuid order by id desc limit 1) beratmasuk'); //ambil beratmasuk terakhir 
		$this->db->from('truck');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = truck.idpemilik');
		//$this->db->join('userlogin', 'userlogin.idtruck = truck.idtruck');
		$this->db->where('truck.uuid', $id);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return false;
		}
	}

	public function getBeratKosong()
	{
		//pemakaian tonase penimbangan dalam 1 bln per 
		$id = $this->input->get('id');
		$this->db->select('tonasekeluar');
		$this->db->from('penimbangan');
		$currmonth = gmdate("Y-m", time() + 60 * 60 * 7);
		$this->db->where("DATE_FORMAT(penimbangan.tanggalmasuk,'%Y-%m')", $currmonth);
		$this->db->order_by('id', 'DESC');
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return 0;
		}
	}

	public function getPemakaianTonase()
	{
		//pemakaian tonase penimbangan dalam 1 bln per 
		$id = $this->input->get('id');
		
		function sanitizeRFID($rfid) {
            // Match the first repeating pattern using regex
            if (preg_match('/^(.+?)\1+$/', $rfid, $matches)) {
                return $matches[1]; // Return the unique substring
            }
            return $rfid;
        }
        
        $id = sanitizeRFID(trim($id));
        
		$this->db->select('COALESCE(sum(netto),0) totalnetto');
		$this->db->from('penimbangan');
		$this->db->where("penimbangan.idpemilik IN (select idpemilik from truck where uuid = '" . $id . "')", NULL, FALSE);
		$currmonth = gmdate("Y-m", time() + 60 * 60 * 7);
		$this->db->where("DATE_FORMAT(penimbangan.tanggalmasuk,'%Y-%m')", $currmonth);
		$query = $this->db->get();
		//print_r($this->db->last_query());die();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return 0;
		}
	}

	public function getPemakaianRitasi()
	{
		//pemakaian tonase penimbangan dalam 1 bln per 
		$id = $this->input->get('id');
		
		function sanitizeRFID($rfid) {
            // Match the first repeating pattern using regex
            if (preg_match('/^(.+?)\1+$/', $rfid, $matches)) {
                return $matches[1]; // Return the unique substring
            }
            return $rfid;
        }
        
        $id = sanitizeRFID(trim($id));
        
		$this->db->select('COALESCE(count(*),0) totalritasi');
		$this->db->from('penimbangan');
		$this->db->where("penimbangan.idpemilik IN (select idpemilik from truck where uuid = '" . $id . "')", NULL, FALSE);
		$currmonth = gmdate("Y-m", time() + 60 * 60 * 7);
		$this->db->where("DATE_FORMAT(penimbangan.tanggalmasuk,'%Y-%m')", $currmonth);
		$query = $this->db->get();
		//print_r($this->db->last_query());die();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return 0;
		}
	}

	public function getRitasiInfo($idva)
	{
		//pemakaian tonase penimbangan dalam 1 bln per 
		$query = $this->db->query("select w.maxritasi, 
					(select count(*) from penimbangan p 
					where p.idpemilik=w.id AND 
					DATE_FORMAT(p.tanggalmasuk,'%m-%Y')=DATE_FORMAT(NOW(),'%m-%Y') ) pemakaianritasi,
					w.maxritasi - (select count(*) from penimbangan p 
					where p.idpemilik=w.id AND 
					DATE_FORMAT(p.tanggalmasuk,'%m-%Y')=DATE_FORMAT(NOW(),'%m-%Y') ) sisaritasi
		FROM wajibretribusi w
		WHERE w.idva = '".$idva."'");
		
		//print_r($this->db->last_query());die();

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return 0;
		}
	}

	public function getSumbersampah($id)
	{
		//$this->db->select('GROUP_CONCAT(wajibretribusi.namapemilik SEPARATOR "," ) AS namapemilik');
		$this->db->select('CONCAT(wajibretribusi.namapemilik,"(", checklog.tanggal,")") as hasil');
		//$this->db->select('wajibretribusi.namapemilik');
		$this->db->from('wajibretribusi');
		$this->db->join('checklog', 'checklog.idpemilik = wajibretribusi.id');
		$this->db->where('sumbersampah.idtruck', $id);
		return $this->db->get()->result();
		//return $berat;
	}

	public function getChecklog($id)
	{
		$now = gmdate("Y-m-d", time() + 60 * 60 * 7);
		$this->db->select('CONCAT(wajibretribusi.namapemilik," (", checklog.tanggal,")") as hasil');
		$this->db->from('wajibretribusi');
		$this->db->join('checklog', 'checklog.idpemilik = wajibretribusi.idva');
		$this->db->join('sumbersampah', 'sumbersampah.idpemilik = wajibretribusi.idva');
		$this->db->join('truck', 'truck.idtruck = sumbersampah.idtruck');
		$this->db->where('truck.nolambung', $id);
		$this->db->where('date(checklog.tanggal)', $now);
		$this->db->where('checklog.status', 'Masuk');
		$this->db->order_by('checklog.tanggal', 'DESC');
		return $this->db->get()->result();
		//return $berat;
	}

	public function getIndikator()
	{
		$this->db->select('berat');
		$this->db->from('indikator');
		$this->db->where('idtimbangan', 1);
		$berat = $this->db->get()->row();
		return $berat;
	}

	public function getIndikatorkeluar()
	{
		$this->db->select('berat');
		$this->db->from('indikator');
		$this->db->where('idtimbangan', 2);
		$berat = $this->db->get()->row();
		return $berat;
	}

	public function getUUID()
	{
		$this->db->select('*');
		$this->db->from('indikator');
		$this->db->where('idtimbangan', 1);
		$uuid = $this->db->get()->row();
		return $uuid;
	}

	public function getUUIDkeluar()
	{
		$this->db->select('*');
		$this->db->from('indikator');
		$this->db->where('idtimbangan', 2); //idtimbangan indikator keluar rusak
		$uuid = $this->db->get()->row();
		return $uuid;
	}

	public function getDateTime()
	{
		$tanggal = gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7);
		return array(
			'result' => true,
			'tanggal'  => $tanggal
		);
	}

	public function updateUUIDindikator($uuid)
	{
	    function sanitizeRFID($rfid) {
            // Match the first repeating pattern using regex
            if (preg_match('/^(.+?)\1+$/', $rfid, $matches)) {
                return $matches[1]; // Return the unique substring
            }
            return $rfid;
        }
        
        $uuid = sanitizeRFID(trim($uuid));
        
		$id = '1';
		$field = array(
			'uuid'			=> $uuid,
			'tgl_masuk'		=> gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7)
		);
		$this->db->where('idtimbangan', $id);
		$this->db->update('indikator', $field);
		return true;
	}

	public function updateUUIDindikatorkeluar($uuid)
	{
	    function sanitizeRFID($rfid) {
            // Match the first repeating pattern using regex
            if (preg_match('/^(.+?)\1+$/', $rfid, $matches)) {
                return $matches[1]; // Return the unique substring
            }
            return $rfid;
        }
        
        $uuid = sanitizeRFID(trim($uuid));
        
		$id = '2';
		$field = array(
			'uuid'			=> $uuid,
			'tgl_masuk'		=> gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7)
		);
		$this->db->where('idtimbangan', $id);
		$this->db->update('indikator', $field);
		return true;
	}


	public function filter($search, $limit, $start)
	{
		$tglawal  = $this->input->post('tanggalawal');
		$tglakhir  = $this->input->post('tanggalakhir');

		$this->db->select("penimbangan.*, 
		DATE_FORMAT(penimbangan.tanggalmasuk,'%d/%m/%Y')tanggalmasuk,
		DATE_FORMAT(penimbangan.tanggalkeluar,'%d/%m/%Y')tanggalkeluar,
		DATE_FORMAT(penimbangan.tanggalmasuk,'%H:%i:%s')jammasuk,
		DATE_FORMAT(penimbangan.tanggalkeluar,'%H:%i:%s')jamkeluar,
		penimbangan.keterangan as keterangan_penimbangan,
		jenis_sampah.jenissampah as jenissampah,
		jenis_sampah.tarif as tarif_jenis_sampah,
		jenis_kendaraan.jenis_kendaraan as jenis_kendaraan,
		tarif.namatarif as namatarif_angkutan,
		tarif.tarif as tarif_angkutan,
		gettotaltarif(penimbangan.id) as total_tarif,
		getkeringanan(penimbangan.id) as keringanan_tarif,
		pembayaran.created_at as tanggal_bayar,
		'' as foto_verifikasi");
		$this->db->select('wajibretribusi.namapemilik, wajibretribusi.alamat, wajibretribusi.jenispemilik');
		$this->db->select('truck.nolambung, truck.nopol, truck.sopir');
		$this->db->select('jenis_zona.jenis_zona');
		$this->db->select('userlogin.nama as nama_sopir');
		//$this->db->select('foto_jenis_sampah.namafile as foto_verifikasi');
		$this->db->from('penimbangan');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck', 'truck.idtruck = penimbangan.idtruck');
		$this->db->join('jenis_zona', 'wajibretribusi.id_jenis_zona = jenis_zona.id', 'left');
		$this->db->join('tarif', 'wajibretribusi.id_jenis_zona = tarif.id_jenis_zona and truck.id_jenis_kendaraan = tarif.id_jenis_kendaraan', 'left');
		$this->db->join('jenis_sampah', 'penimbangan.idjenissampah = jenis_sampah.id', 'left');
		$this->db->join('jenis_kendaraan', 'truck.id_jenis_kendaraan = jenis_kendaraan.id', 'left');
		$this->db->join('userlogin', 'truck.username = userlogin.username', 'left');
// 		$this->db->join('pembayaran_detail', 'penimbangan.id = pembayaran_detail.idpenimbangan', 'left');
		$this->db->join('(select max(idpembayaran) as idpembayaran, idpenimbangan from pembayaran_detail group by idpenimbangan) pembayaran_detail', 'penimbangan.id = pembayaran_detail.idpenimbangan', 'left');
		$this->db->join('pembayaran', 'pembayaran_detail.idpembayaran = pembayaran.id', 'left');
		//$this->db->join('foto_jenis_sampah', 'penimbangan.id = foto_jenis_sampah.idpenimbangan', 'left');
		$this->db->where('penimbangan.tanggalmasuk >=', $tglawal." 00:00:01");
		$this->db->where('penimbangan.tanggalmasuk <=', $tglakhir." 23:59:59");
		$this->db->group_start();
		$this->db->or_like('wajibretribusi.namapemilik', $search);
		$this->db->or_like('wajibretribusi.jenispemilik', $search);
		$this->db->or_like('truck.sopir', $search);
		$this->db->or_like('truck.nopol', $search);
		$this->db->group_end();
		$this->db->order_by('penimbangan.id', 'DESC');
		$this->db->limit($limit, $start);
		return $this->db->get();
	}

	public function count_all($search)
	{
		$tglawal  = $this->input->post('tanggalawal');
		$tglakhir  = $this->input->post('tanggalakhir');
		$this->db->select('*');
		$this->db->from('penimbangan');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck', 'truck.idtruck = penimbangan.idtruck');
		$this->db->where('penimbangan.tanggalmasuk >=', $tglawal." 00:00:01");
		$this->db->where('penimbangan.tanggalmasuk <=', $tglakhir." 23:59:59");
		$this->db->group_start();
		$this->db->or_like('wajibretribusi.namapemilik', $search);
		$this->db->or_like('wajibretribusi.jenispemilik', $search);
		$this->db->or_like('truck.sopir', $search);
		$this->db->or_like('truck.nopol', $search);
		$this->db->group_end();
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter($search)
	{
		$tglawal  = $this->input->post('tanggalawal');
		$tglakhir  = $this->input->post('tanggalakhir');
		$this->db->select('*');
		$this->db->from('penimbangan');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck', 'truck.idtruck = penimbangan.idtruck');
		$this->db->where('penimbangan.tanggalmasuk >=', $tglawal." 00:00:01");
		$this->db->where('penimbangan.tanggalmasuk <=', $tglakhir." 23:59:59");
		$this->db->group_start();
		$this->db->or_like('wajibretribusi.namapemilik', $search);
		$this->db->or_like('wajibretribusi.jenispemilik', $search);
		$this->db->or_like('truck.sopir', $search);
		$this->db->or_like('truck.nopol', $search);
		$this->db->group_end();
		return $this->db->get()->num_rows();
	}

	public function filter_trayek($search, $limit, $start)
	{
		$idtruk = $this->input->post('idtruck');
		$this->db->select('*');
		$this->db->from('sumbersampah');
		$this->db->group_start();
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = sumbersampah.idpemilik');
		$this->db->like('wajibretribusi.namapemilik', $search);
		$this->db->group_end();
		$this->db->where('idtruck', $idtruk);
		$this->db->limit($limit, $start);
		$this->db->order_by('sumbersampah.idsumber', 'ASC');
		return $this->db->get();
	}

	public function count_all_trayek()
	{
		$idtruk = $this->input->post('idtruck');
		$this->db->select('*');
		$this->db->from('sumbersampah');
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = sumbersampah.idpemilik');
		$this->db->where('idtruck', $idtruk);
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter_trayek($search)
	{
		$idtruk = $this->input->post('idtruck');
		$this->db->select('*');
		$this->db->from('sumbersampah');
		$this->db->group_start();
		$this->db->join('wajibretribusi', 'wajibretribusi.idva = sumbersampah.idpemilik');
		$this->db->like('wajibretribusi.namapemilik', $search);
		$this->db->group_end();
		$this->db->where('idtruck', $idtruk);
		return $this->db->get()->num_rows();
	}

	public function addPenimbangan()
	{
		$image 		= $this->input->post('image');
		$image		= str_replace('data:image/jpg;base64,', '', $image);
		$image		= base64_decode($image);
		$directory  = 'assets/img/penimbangan/'. date('Ymd') .'/';
		$filename	= 'PENIMBANGAN_' . time() . '.jpg';
		
		if (!file_exists($directory)) { // penambahan folder utk meringankan pencarian file
            // Create the directory and any necessary parent directories
            mkdir($directory, 0777, true);
        }
        
		file_put_contents(FCPATH . $directory . $filename, $image, LOCK_EX);
		
		$idpemilik	= htmlspecialchars($this->input->post('kd_pemilik', true));
		$jenis		= htmlspecialchars($this->input->post('jenis', true));
		$masuk 		= htmlspecialchars($this->input->post('tonasemasuk', true));
		$berat 		= htmlspecialchars($this->input->post('tonasekeluar', true));
		$netto 		= $masuk - $berat;

		$field = array(
			'nolambung'		=> (integer) htmlspecialchars($this->input->post('nolambung1', true)),
			'rfid'			=> htmlspecialchars($this->input->post('rfid', true)),
			'idpemilik'		=> (integer) $this->input->post('idpemilik', true),
			'idtruck'		=> (integer) $this->input->post('idtruck', true),
			'tanggalmasuk'	=> htmlspecialchars($this->input->post('tglmasuk', true)),
			'tanggalkeluar'	=> htmlspecialchars($this->input->post('tglmasuk', true)),
			'tonasemasuk'	=> (integer) $this->input->post('tonasemasuk', true),
			'tonasekeluar'	=> (integer) $this->input->post('tonasekeluar', true),
			'keterangan'	=> htmlspecialchars($this->input->post('keterangan', true)),
			'netto'			=> $netto,
			'rupiah'		=> '0',
			'status'		=> '1',
			'operator'		=> $this->session->userdata('username'),
			'image'			=> $filename,
			'imagekeluar'	=> '',
			'lokasisorting'	=> htmlspecialchars($this->input->post('lokasisorting', true)),
		);
		$this->db->insert('penimbangan', $field);

		$id = '1';
		$indikator = array(
			'uuid'			=> "0",
			'berat'			=> "0",
// 			'tgl_masuk'		=> ""
		);
		$this->db->where('idtimbangan', $id);
		$this->db->update('indikator', $indikator);

		return array(
			'result'   => true,
			'message'  => 'Berhasil input penimbangan'
		);
	}

	public function addPenimbanganKeluar()
	{
		$image 		= $this->input->post('image');
		$image		= str_replace('data:image/jpg;base64,', '', $image);
		$image		= base64_decode($image);
		$directory  = 'assets/img/penimbangan/'. date('Ymd') .'/';
		$filename	= 'PENIMBANGAN_' . time() . '.jpg';
		
		if (!file_exists($directory)) { // penambahan folder utk meringankan pencarian file
            // Create the directory and any necessary parent directories
            mkdir($directory, 0777, true);
        }
		
		$idpemilik	= htmlspecialchars($this->input->post('kd_pemilik', true));
		$jenis		= htmlspecialchars($this->input->post('jenis', true));
		$masuk 		= htmlspecialchars($this->input->post('tonasemasuk', true));
		$keluar		= htmlspecialchars($this->input->post('tonasekeluar', true));
		$netto      = $masuk - $keluar;

		$field = array(
			'tanggalkeluar'	=> gmdate("Y-m-d H:i", time() + 60 * 60 * 7),
			'status'		=> "2",
			'imagekeluar'	=> $filename,
			'tonasekeluar'  => (integer) $this->input->post('tonasekeluar', true),
			'lokasisorting'	=> htmlspecialchars($this->input->post('lokasisorting', true)),
			'netto'         => $netto
		);
		$this->db->where('rfid', htmlspecialchars($this->input->post('rfid', true)));
		$this->db->where("DATE_FORMAT(tanggalmasuk,'%Y-%m-%d') = DATE_FORMAT(now(),'%Y-%m-%d')"); // enable menghindari anomali data
		//$this->db->where("DATE_FORMAT(tanggalmasuk,'%Y-%m-%d') = DATE_FORMAT(now(),'%Y-%m-%d')"); disable dulu biar bisa tap keluar beda hari
		$this->db->where('status', "1");
		$this->db->order_by("penimbangan.id", "desc");
		$this->db->limit(1);
		$this->db->update('penimbangan', $field);

		$id = '2'; //indikator 2 untuk timbangan keluar
		$indikator = array(
			'uuid'			=> "0",
			'berat'			=> "0",
// 			'tgl_masuk'		=> ""
		);
		$this->db->where('idtimbangan', $id);
		$this->db->update('indikator', $indikator);

        file_put_contents(FCPATH . $directory . $filename, $image, LOCK_EX);//upload belakangan setelah berhasil simpan

		return array(
			'result'   => true,
			'message'  => 'Berhasil input penimbangan'
		);
	}

	public function addPenimbanganManual()
	{
	    if (empty($this->session->userdata('username'))) {
	        return array(
				'result'   => false,
				'message'  => 'Session user habis, silahkan login terlebih dahulu'
			);
	    }
	    
		$config['upload_path'] = FCPATH . 'assets/img/penimbangan/'. date('Ymd') .'/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        // $config['max_size'] = 100;
        // $config['max_width'] = 1024;
        // $config['max_height'] = 768;
        
        if (!file_exists($config['upload_path'])) { // penambahan folder utk meringankan pencarian file
            // Create the directory and any necessary parent directories
            mkdir($config['upload_path'], 0777, true);
        }

        $this->load->library('upload', $config);

		$foto_jenis_sampah = '';
		$foto_masuk = '';
		$foto_keluar = '';

		if (!$this->upload->do_upload('foto_jenis_sampah')) {
			return array(
				'result'   => false,
				'message'  => 'Gagal upload file foto jenis sampah'
			);
        } else {
            $upload_data = $this->upload->data();

			$file_extension = $upload_data['file_ext'];

			$new_filename = date("YmdHis") . str_replace(" ", "", strtolower($upload_data['file_name']));

			$upload_path = FCPATH . 'assets/img/verifikasi/';
            $new_path = $upload_path . $new_filename;
            rename($upload_data['full_path'], $new_path);
            
			$foto_jenis_sampah = $new_filename;
        }

        if (!$this->upload->do_upload('foto_masuk')) {
			return array(
				'result'   => false,
				'message'  => 'Gagal upload file foto masuk'
			);
        } else {
            $upload_data = $this->upload->data();

			$file_extension = $upload_data['file_ext'];

			$new_filename	= 'PENIMBANGAN_' . time() . $file_extension;

            $new_path = $config['upload_path'] . $new_filename;
            rename($upload_data['full_path'], $new_path);
            
			$foto_masuk = $new_filename;
        }

		if (!$this->upload->do_upload('foto_keluar')) {
			return array(
				'result'   => false,
				'message'  => 'Gagal upload file foto keluar'
			);
        } else {
            $upload_data = $this->upload->data();

			$file_extension = $upload_data['file_ext'];

			$new_filename	= 'PENIMBANGAN_' . time() . $file_extension;

            $new_path = $config['upload_path'] . $new_filename;
            rename($upload_data['full_path'], $new_path);
            
			$foto_keluar = $new_filename;
        }

		$idtruck = $this->input->post('truck', true);
		// get data truck
		$data_truck = $this->db->get_where('truck', ['idtruck' => $idtruck])->row();

		$nolambung = $data_truck->nolambung;
		$rfid = $data_truck->uuid;
		$idpemilik = $data_truck->idpemilik;

		$tanggalmasuk = $this->input->post('tanggal_masuk', true);
		$tanggalkeluar = $this->input->post('tanggal_keluar', true);
		$tonasemasuk = $this->input->post('tonase_masuk', true);
		$tonasekeluar = $this->input->post('tonase_keluar', true);
		$idjenissampah = $this->input->post('jenis_sampah', true);
		$lokasi_pembuangan = $this->input->post('lokasi_pembuangan', true);
		$netto = $tonasemasuk - $tonasekeluar;		

		$field = array(
			'nolambung'				=> (integer) $nolambung,
			'rfid'					=> $rfid,
			'idpemilik'				=> $idpemilik,
			'idtruck'				=> $idtruck,
			'tanggalmasuk'			=> $tanggalmasuk,
			'tanggalkeluar'			=> $tanggalkeluar,
			'tonasemasuk'			=> (integer) $tonasemasuk,
			'tonasekeluar'			=> (integer) $tonasekeluar,
			'keterangan'			=> 'manual',
			'netto'					=> $netto,
			'rupiah'				=> '0',
			'status'				=> '1',
			'operator'				=> $this->session->userdata('username'),
			'verifikator'			=> $this->session->userdata('username'),
			'tanggalverifikator'	=> date("Y-m-d H:i:s"),
			'idjenissampah'			=> $idjenissampah,
			'image'					=> $foto_masuk,
			'imagekeluar'			=> $foto_keluar,
			'lokasisorting'			=> $lokasi_pembuangan,
		);
		$this->db->insert('penimbangan', $field);
		$id_penimbangan = $this->db->insert_id();

		if (!empty($foto_jenis_sampah)) {
			$field = [
				'idpenimbangan' => $id_penimbangan,
				'namafile' => $foto_jenis_sampah,
			];
			$this->db->insert('foto_jenis_sampah', $field);
		}

// 		$id = '1';
// 		$indikator = array(
// 			'uuid'			=> "0",
// 			'berat'			=> "0",
// // 			'tgl_masuk'		=> ""
// 		);
// 		$this->db->where('idtimbangan', $id);
// 		$this->db->update('indikator', $indikator);

		return array(
			'result'   => true,
			'message'  => 'Berhasil input penimbangan'
		);
	}
	
	public function updatePenimbanganManual()
	{
	    $id = $this->input->post('id_penimbangan');
	    
		$idtruck = $this->input->post('truck', true);
		// get data truck
		$data_truck = $this->db->get_where('truck', ['idtruck' => $idtruck])->row();

		$nolambung = $data_truck->nolambung;
		$rfid = $data_truck->uuid;
		$idpemilik = $data_truck->idpemilik;

		$tanggalmasuk = $this->input->post('tanggal_masuk', true);
		$tanggalkeluar = $this->input->post('tanggal_keluar', true);
		$tonasemasuk = $this->input->post('tonase_masuk', true);
		$tonasekeluar = $this->input->post('tonase_keluar', true);
		$idjenissampah = $this->input->post('jenis_sampah', true);
		$lokasi_pembuangan = $this->input->post('lokasi_pembuangan', true);
		$netto = $tonasemasuk - $tonasekeluar;		

		$field = array(
			'nolambung'				=> (integer) $nolambung,
			'rfid'					=> $rfid,
			'idpemilik'				=> $idpemilik,
			'idtruck'				=> $idtruck,
			'tanggalmasuk'			=> $tanggalmasuk,
			'tanggalkeluar'			=> $tanggalkeluar,
			'tonasemasuk'			=> (integer) $tonasemasuk,
			'tonasekeluar'			=> (integer) $tonasekeluar,
			'keterangan'			=> 'manual',
			'netto'					=> $netto,
			'rupiah'				=> '0',
			'status'				=> '1',
			'operator'				=> $this->session->userdata('username'),
			'verifikator'			=> $this->session->userdata('username'),
			'tanggalverifikator'	=> date("Y-m-d H:i:s"),
			'idjenissampah'			=> $idjenissampah,
// 			'image'					=> $foto_masuk,
// 			'imagekeluar'			=> $foto_keluar,
			'lokasisorting'			=> $lokasi_pembuangan,
		);
		$this->db->where('id', $id);
		$this->db->update('penimbangan', $field);
		
		return array(
			'result'   => true,
			'message'  => 'Berhasil Ubah Data Penimbangan'
		);
	}

	public function addLokasi()
	{

		$fieldmasuk = array(
			'idpemilik'		=> htmlspecialchars($this->input->post('vapemilik', true)),
			'username'		=> htmlspecialchars($this->input->post('username', true)),
			'tanggal'		=> date("Y-m-d H:i:s", strtotime(htmlspecialchars($this->input->post('checkin', true)))),
			'koordinat'		=> '',
			'status'		=> 'Masuk',
			'keterangan'	=> '',
			'berat'			=> '',
		);
		$this->db->insert('checklog', $fieldmasuk);
		$fieldkeluar = array(
			'idpemilik'		=> htmlspecialchars($this->input->post('vapemilik', true)),
			'username'		=> htmlspecialchars($this->input->post('username', true)),
			'tanggal'		=> date("Y-m-d H:i:s", strtotime(htmlspecialchars($this->input->post('checkout', true)))),
			'koordinat'		=> '',
			'status'		=> 'Keluar',
			'keterangan'	=> '',
			'berat'			=> '',
		);
		$this->db->insert('checklog', $fieldkeluar);

		return array(
			'result' => true,
			'message'  => 'Berhasil Checkin dan Checkout Lokasi'
		);
	}

	public function filter_laporan($search, $limit, $start)
	{
		$tglawal  = $this->input->post('tanggalawal');
		$tglakhir  = $this->input->post('tanggalakhir');
		$this->db->select("penimbangan.*,penimbangan.id idstruk,wajibretribusi.*,truck.*,
		penimbangan.checkin,
		penimbangan.checkout,
		penimbangan.keterangan,
		wajibretribusi.*,
		jenis_sampah.jenissampah as jenissampah,
		jenis_sampah.tarif as tarif_jenis_sampah,
		jenis_kendaraan.jenis_kendaraan as jenis_kendaraan,
		tarif.namatarif as namatarif_angkutan,
		tarif.tarif as tarif_angkutan,
		gettotaltarif(penimbangan.id) as total_tarif,
		getkeringanan(penimbangan.id) as keringanan_tarif,
		pembayaran.created_at tanggal_bayar
		");
		$this->db->select('userlogin.nama as nama_sopir');
		$this->db->from('penimbangan');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck', 'truck.idtruck = penimbangan.idtruck');
		$this->db->join('tarif', 'wajibretribusi.id_jenis_zona = tarif.id_jenis_zona and truck.id_jenis_kendaraan = tarif.id_jenis_kendaraan', 'left');
		$this->db->join('jenis_sampah', 'penimbangan.idjenissampah = jenis_sampah.id', 'left');
		$this->db->join('jenis_kendaraan', 'truck.id_jenis_kendaraan = jenis_kendaraan.id', 'left');
		$this->db->join('userlogin', 'truck.username = userlogin.username', 'left');
// 		$this->db->join('pembayaran_detail', 'penimbangan.id = pembayaran_detail.idpenimbangan', 'left');
        $this->db->join('(select max(idpembayaran) as idpembayaran, idpenimbangan from pembayaran_detail group by idpenimbangan) pembayaran_detail', 'penimbangan.id = pembayaran_detail.idpenimbangan', 'left');
		$this->db->join('pembayaran', 'pembayaran_detail.idpembayaran = pembayaran.id', 'left');
		$this->db->group_start();
		$this->db->like('wajibretribusi.namapemilik', $search);
		$this->db->or_like('truck.sopir', $search);
		$this->db->or_like('truck.nopol', $search);
		$this->db->group_end();
		$this->db->where('penimbangan.tanggalmasuk >=', $tglawal." 00:00:01");
		$this->db->where('penimbangan.tanggalmasuk <=', $tglakhir." 23:59:59");
		$this->db->limit($limit, $start);
		$this->db->order_by('tanggalmasuk', 'DESC');
		
		return $this->db->get();
	}

	public function count_all_laporan()
	{
		$tglawal  = $this->input->post('tanggalawal');
		$tglakhir  = $this->input->post('tanggalakhir');
		$this->db->select('*');
		$this->db->from('penimbangan');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck', 'truck.idtruck = penimbangan.idtruck');
		$this->db->where('penimbangan.tanggalmasuk >=', $tglawal." 00:00:01");
		$this->db->where('penimbangan.tanggalmasuk <=', $tglakhir." 23:59:59");
		$jum_query = $this->db->get();
		return $jum_query->num_rows();
	}

	public function count_filter_laporan($search)
	{
		$tglawal  = $this->input->post('tanggalawal');
		$tglakhir  = $this->input->post('tanggalakhir');
		
		$this->db->select('penimbangan.*,penimbangan.id idstruk');
		$this->db->from('penimbangan');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck', 'truck.idtruck = penimbangan.idtruck');
		$this->db->group_start();
		$this->db->like('wajibretribusi.namapemilik', $search);
		$this->db->or_like('truck.sopir', $search);
		$this->db->or_like('truck.nopol', $search);
		$this->db->group_end();
		$this->db->where('penimbangan.tanggalmasuk >=', $tglawal." 00:00:01");
		$this->db->where('penimbangan.tanggalmasuk <=', $tglakhir." 23:59:59");
		return $this->db->get()->num_rows();
	}

	public function report($tglawal, $tglakhir)
	{
		$this->db->select('*');
		$this->db->from('penimbangan');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck', 'truck.idtruck = penimbangan.idtruck');
		$this->db->where('penimbangan.tanggalmasuk >=', $tglawal." 00:00:01");
		$this->db->where('penimbangan.tanggalmasuk <=', $tglakhir." 23:59:59");
		$this->db->order_by('penimbangan.tanggalmasuk', 'ASC');

		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}

	public function getDataPenimbangan($id)
	{
		$this->db->select('penimbangan.*,penimbangan.id idstruk,wajibretribusi.*,truck.*');
		$this->db->select('userlogin.nama as nama_sopir');
		$this->db->from('penimbangan');
		$this->db->join('wajibretribusi', 'wajibretribusi.id = penimbangan.idpemilik');
		$this->db->join('truck', 'truck.idtruck = penimbangan.idtruck');
		$this->db->join('userlogin', 'truck.username = userlogin.username', 'left');
		$this->db->where('penimbangan.id', $id);
		return $query = $this->db->get()->first_row(); //print_r($this->db->last_query());die();
	}
	
	public function getDetailPenimbangan($id)
	{
		$this->db->select('penimbangan.*');
		$this->db->from('penimbangan');
		$this->db->where('penimbangan.id', $id);
		return $query = $this->db->get()->first_row(); //print_r($this->db->last_query());die();
	}
}