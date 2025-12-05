<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Backup extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
    }

    public function index()
    {
        $this->load->dbutil();
        $aturan = array(
            'format' => 'zip',
            'filename' => 'u8131893_tpa'
        );

        $backup = $this->dbutil->backup($aturan);
        $nama_database = 'backup-on-' . date("Y-m-d-H-i-s") . '.zip';
        $simpan = '/backup' . $nama_database;

        $this->load->helper('file');
        write_file($simpan, $backup);


        $this->load->helper('download');
        force_download($nama_database, $backup);
    }
}
