<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Apijatim extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mtagihan', 'tagihan');
        $this->load->model('api/Topup_model');
        $this->load->model('api/Mutasi_model');
        $this->load->model('api/Wajibretribusi_model');
        $this->load->model('api/Tagihanlain_model');
    }


    public function hookjatim()
    {
        try {
            $data = json_decode(file_get_contents("php://input"));
        
            // log
            file_put_contents('logs-jtmva-'.date('Ym').'.txt', json_encode($data).PHP_EOL , FILE_APPEND | LOCK_EX);
            
            $va = $data->VirtualAccount;
            $amount = $data->Amount;
            $reference = $data->Reference;
            $tanggal = $data->Tanggal;
            $bulanparam = date("m", strtotime($tanggal));
            $tahunparam = date("Y", strtotime($tanggal));;
    
            if ($va != '' && $amount > 0) {
                
                // apakah va tagihan lain lain
                if (substr($va, 0, 7) == '1701700') {
                    
                    // update status 'lunas'
                    $tagihan = $this->Tagihanlain_model->get_data_by_va($va);
                    
                    if (empty($tagihan)) {
                        $respon['Status']['IsError'] = 'True';
                        $respon['Status']['ResponseCode'] = '00';
                        $respon['Status']['ErrorDesc'] = 'Tagihan tidak ditemukan';
                        
                        $jsondata =  json_encode($respon, JSON_PRETTY_PRINT);
                        echo $jsondata;
                        die();
                    }
                    
                    $this->Tagihanlain_model->lunas_va($va, $reference);
                    
                    $respon['Status']['IsError'] = 'False';
                    $respon['Status']['ResponseCode'] = '00';
                    $respon['Status']['ErrorDesc'] = 'Success';
                    
                    $jsondata =  json_encode($respon, JSON_PRETTY_PRINT);
                    echo $jsondata;
                    die();
                }
    
                $respon = [];
                $field = array(
                    'tanggalbayar'  => $tanggal,
                    'status'        => 'LUNAS',
                    'amount'        => $amount
                );
    
                $cek = false;
                
                // update topup
                $wr = $this->Wajibretribusi_model->get_data_by_idva($va);
                if (!empty($wr)) {
                    $idpemilik = $wr[0]->id;
                    
                    // check reference in topup
                    $existed_topup = $this->Topup_model->get_entry_by_idpemilik_and_reference($idpemilik, $reference, $amount);
                    if (!empty($existed_topup)) {
                        $respon['Status']['IsError'] = 'False';
                        $respon['Status']['ResponseCode'] = '00';
                        $respon['Status']['ErrorDesc'] = 'Sudah terbayar';
                            
                        $jsondata =  json_encode($respon, JSON_PRETTY_PRINT);
                        
                        // log
                        file_put_contents('logs-res-jtmva-'.date('Ym').'.txt', json_encode($respon).PHP_EOL , FILE_APPEND | LOCK_EX);
                        
                        echo $jsondata;
                        die();
                    }
                    
                    $topup = $this->Topup_model->get_active_entry_by_idpemilik_and_nominal($idpemilik, $amount);
                    
                    if (!empty($topup)) {
                        
                        $id_topup = $topup[0]->id;
                        $description = $idpemilik."#".$id_topup;
                        
                        // update status topup
                        $this->Topup_model->update_entry_lunas($id_topup, $reference);
                        
                        // insert mutasi
                        if ($this->Mutasi_model->insert_entry('IN', $description, $amount, $id_topup, $idpemilik)) {
                            
                            // update saldo
                            $saldo = $this->Mutasi_model->get_saldo_by_idpemilik($idpemilik);
                            $this->Wajibretribusi_model->update_saldo_by_idpemilik($saldo, $idpemilik);
                            
                            $cek = true;
                        }
                    }
                }
    
                /* OLD
                $this->db->where('nova', $va);
                $this->db->where('status', 'BELUM');
                //$this->db->where('MONTH(periodebayar)', $bulanparam);
                //$this->db->where('YEAR(periodebayar)', $tahunparam);
                $cek = $this->db->update('tagihan', $field);
                */
    
                $respon['VirtualAccount'] = $va;
                $respon['Amount'] = $amount;
                $respon['Tanggal'] = $tanggal;
    
                if ($cek) {
                    $respon['Status']['IsError'] = 'False';
                    $respon['Status']['ResponseCode'] = '00';
                    $respon['Status']['ErrorDesc'] = 'Success';
                } else {
                    $respon['Status']['IsError'] = 'True';
                    $respon['Status']['ResponseCode'] = '00';
                    $respon['Status']['ErrorDesc'] = 'Error empty topup';
                }
            } else {
                $respon['Status']['IsError'] = 'True';
                $respon['Status']['ResponseCode'] = '00';
                $respon['Status']['ErrorDesc'] = 'Error empty va / amount';
            }
    
            $jsondata =  json_encode($respon, JSON_PRETTY_PRINT);
            
            // log
            file_put_contents('logs-res-jtmva-'.date('Ym').'.txt', json_encode($respon).PHP_EOL , FILE_APPEND | LOCK_EX);
            
            echo $jsondata;
            die();
        
        } catch (\Exception $e) {
            $respon['Status']['IsError'] = 'True';
            $respon['Status']['ResponseCode'] = '00';
            $respon['Status']['ErrorDesc'] = 'Error Unknown';
                
            $jsondata =  json_encode($respon, JSON_PRETTY_PRINT);
            
            // log
            file_put_contents('logs-res-jtmva-'.date('Ym').'.txt', json_encode($respon).PHP_EOL , FILE_APPEND | LOCK_EX);
            
            echo $jsondata;
        }
        
    }

    function registersingle()
    {
        //data array yg akan dikirim
        $request_contents = array();
        //array url
        $urls = array();
        //array jumlah curl nya
        $chs = array();

        /* API URL */
        //$url =  'https://apps.bankjatim.co.id/Api/Registrasi';
        //$url = 'https://182.23.52.28/Va/RegPen';
        $url = 'https://jatimva.bankjatim.co.id/Va/RegPen';

        /* Init cURL resource */
        $ch = curl_init($url);

        $idva = $this->input->post('idva');
        $flag = $this->input->post('flag');
        $periode = htmlspecialchars($this->input->post('periode', true));
        $expired = htmlspecialchars($this->input->post('expired', true));


        $expiredate = date("Ymd", strtotime($expired));
        $expiredatetagihan = date("Y-m-d", strtotime($expired));
        $periodefull = date("Y-m-d", strtotime('01-' . $periode));


        $this->db->select('*');
        $this->db->from('wajibretribusi');
        $this->db->where('idva', $idva);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                /* Array Parameter Data */
                $data = array(
                    'VirtualAccount' => $row->idva,
                    'Nama' => $row->namapemilik,
                    'TotalTagihan' => $row->nominal,
                    'TanggalExp' => $expiredate,
                    'Berita1' => "Pembayaran Retribusi " . $periode,
                    'Berita2' => "Pelayanan Persampahan Kebersihan",
                    'Berita3' => "",
                    'Berita4' => "",
                    'Berita5' => "",
                    'FlagProses' => $flag
                );

                $jsonDataEncoded = json_encode($data);
                $request_contents[] = $jsonDataEncoded;
                $urls[] = $url;
            }
        }

        //create the array of cURL handles and add to a multi_curl
        $mh = curl_multi_init();
        foreach ($urls as $key => $url) {
            $chs[$key] = curl_init($url);
            curl_setopt($chs[$key], CURLOPT_URL, $url);
            curl_setopt($chs[$key], CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($chs[$key], CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($chs[$key], CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($chs[$key], CURLOPT_POSTFIELDS, $request_contents[$key]);
            curl_setopt($chs[$key], CURLOPT_POST, 1);
            curl_setopt($chs[$key], CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_multi_add_handle($mh, $chs[$key]);
        }

        //running the requests
        $running = null;
        do {
            curl_multi_exec($mh, $running);
        } while ($running);

        //getting the responses
        foreach (array_keys($chs) as $key) {
            $error = curl_error($chs[$key]);
            $last_effective_URL = curl_getinfo($chs[$key], CURLINFO_EFFECTIVE_URL);
            $time = curl_getinfo($chs[$key], CURLINFO_TOTAL_TIME);
            $response = curl_multi_getcontent($chs[$key]);  // get results
            if (!empty($error)) {
                echo "The request $key return a error: $error" . "\n";
            } else {
                $content = json_decode($response, true);
                if ($content['Status']['IsError'] == false) {
                    //$content
                    $va = $content['VirtualAccount'];
                    $this->db->select('*');
                    $this->db->from('wajibretribusi');
                    $this->db->where('idva', $va);
                    $query1 = $this->db->get();
                    if ($query1->num_rows() > 0) {
                        foreach ($query1->result() as $row) {
                            $datatagihan1 = array(
                                'idwajibretribusi'  => $row->idva,
                                'periode'           => $periode,
                                'periodebayar'      => $periodefull,
                                'expiredate'        => $expiredatetagihan,
                                'nova'              => $row->idva,
                                'jumlahtagihan'     => $row->nominal,
                                'status'            => 'BELUM',
                                'namapemilik'       => $row->namapemilik,
                                'alamat'            => $row->alamat,
                                'kode'              => $row->kode,
                                'kecamatan'         => $row->kecamatan,
                            );
                            $log1 = array(
                                'tglsistem'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'tgljatim'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'nova'  => $row->idva,
                                'flag'  => $flag,
                                'response'  => $response,
                                'user'  => $this->session->userdata('username'),
                            );
                            $updatestatuswr = array(
                                'flagproses'  => '1',
                            );
                        }
                    }
                    $this->db->insert('tagihan', $datatagihan1);
                    $this->db->insert('log', $log1);

                    $this->db->where('idva', $va);
                    $this->db->update('wajibretribusi', $updatestatuswr);
                } else {
                    //$this->db->insert('tagihan', $datatagihan);
                    $va = $content['VirtualAccount'];
                    $this->db->select('*');
                    $this->db->from('wajibretribusi');
                    $this->db->where('idva', $va);
                    $query2 = $this->db->get();
                    if ($query2->num_rows() > 0) {
                        foreach ($query2->result() as $row) {
                            $tagihangagal = array(
                                'idwajibretribusi'  => $row->idva,
                                'periode'           => $periode,
                                'periodebayar'      => $periodefull,
                                'expiredate'        => $expiredatetagihan,
                                'expiredjatim'      => $expiredate,
                                'nova'              => $row->idva,
                                'jumlahtagihan'     => $row->nominal,
                                'status'            => 'BELUM',
                                'namapemilik'       => $row->namapemilik,
                                'alamat'            => $row->alamat,
                                'kode'              => $row->kode,
                                'kecamatan'         => $row->kecamatan,
                            );
                            $log1 = array(
                                'tglsistem'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'tgljatim'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'nova'  => $row->idva,
                                'flag'  => $flag,
                                'response'  => $response,
                                'user'  => $this->session->userdata('username'),
                            );
                        }
                    }
                    $this->db->insert('tagihangagal', $tagihangagal);
                    $this->db->insert('log', $log1);
                }
                //echo "The request to '$last_effective_URL' returned '$response' in $time seconds." . "\n";
                echo $response;
            }
            curl_multi_remove_handle($mh, $chs[$key]);
        }

        // close current handler
        curl_multi_close($mh);
    }

    function updatetagihan()
    {
        //data array yg akan dikirim
        $request_contents = array();
        //array url
        $urls = array();
        //array jumlah curl nya
        $chs = array();

        /* API URL */
        //$url = 'https://apps.bankjatim.co.id/Api/Registrasi';
        //$url = 'https://182.23.52.28/Va/RegPen';
        $url = 'https://jatimva.bankjatim.co.id/Va/RegPen';

        /* Init cURL resource */
        $ch = curl_init($url);

        $idva = $this->input->post('vawajib');
        $idtagihan = $this->input->post('vatagihan');
        $tagihan = $this->input->post('tagihanwajib');
        $flag = $this->input->post('flag');
        $namawajib = $this->input->post('namawajib');
        //$expiredatefull = gmdate("Y-m", time() + 60 * 60 * 7);
        //$expiredatefull1 = date("Y-m", strtotime($periodefull));


        $this->db->select('*');
        $this->db->from('tagihan');
        $this->db->where('id', $idtagihan);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                /* Array Parameter Data */
                $data = array(
                    'VirtualAccount' => $row->nova,
                    'Nama' => $namawajib,
                    'TotalTagihan' => $tagihan,
                    'TanggalExp' => date("Ymd", strtotime($row->expiredate)),
                    'Berita1' => "Pembayaran Retribusi " . $row->periode,
                    'Berita2' => "Pelayanan Persampahan Kebersihan",
                    'Berita3' => "",
                    'Berita4' => "",
                    'Berita5' => "",
                    'FlagProses' => $flag
                );

                $jsonDataEncoded = json_encode($data);
                $request_contents[] = $jsonDataEncoded;
                $urls[] = $url;
            }
        }

        //create the array of cURL handles and add to a multi_curl
        $mh = curl_multi_init();
        foreach ($urls as $key => $url) {
            $chs[$key] = curl_init($url);
            curl_setopt($chs[$key], CURLOPT_URL, $url);
            curl_setopt($chs[$key], CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($chs[$key], CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($chs[$key], CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($chs[$key], CURLOPT_POSTFIELDS, $request_contents[$key]);
            curl_setopt($chs[$key], CURLOPT_POST, 1);
            curl_setopt($chs[$key], CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_multi_add_handle($mh, $chs[$key]);
        }

        //running the requests
        $running = null;
        do {
            curl_multi_exec($mh, $running);
        } while ($running);

        //getting the responses
        foreach (array_keys($chs) as $key) {
            $error = curl_error($chs[$key]);
            $last_effective_URL = curl_getinfo($chs[$key], CURLINFO_EFFECTIVE_URL);
            $time = curl_getinfo($chs[$key], CURLINFO_TOTAL_TIME);
            $response = curl_multi_getcontent($chs[$key]);  // get results
            if (!empty($error)) {
                echo "The request $key return a error: $error" . "\n";
            } else {
                $content = json_decode($response, true);
                if ($content['Status']['IsError'] == false) {
                    //$content
                    // $this->db->insert('tagihan', $datatagihan);
                    // $log2 = array(
                    //     'response'  => $response,
                    // );
                    // $log = $log1 + $log2;
                    // $this->db->insert('log', $log);

                    $this->db->select('*');
                    $this->db->from('tagihan');
                    $this->db->where('id', $idtagihan);
                    $query1 = $this->db->get();
                    if ($query1->num_rows() > 0) {
                        foreach ($query1->result() as $row) {
                            $updatetagihan = array(
                                'namapemilik'     => $namawajib,
                                'jumlahtagihan'     => $tagihan,
                            );
                            $log1 = array(
                                'tglsistem'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'tgljatim'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'nova'  => $row->nova,
                                'flag'  => $flag,
                                'response'  => $response,
                                'user'  => $this->session->userdata('username'),
                            );
                        }
                    }
                    $this->db->insert('log', $log1);

                    $this->db->where('id', $idtagihan);
                    $this->db->update('tagihan', $updatetagihan);
                } else {
                    //$this->db->insert('tagihan', $datatagihan);
                    $this->db->select('*');
                    $this->db->from('tagihan');
                    $this->db->where('id', $idtagihan);
                    $query2 = $this->db->get();
                    if ($query2->num_rows() > 0) {
                        foreach ($query2->result() as $row) {
                            $log1 = array(
                                'tglsistem'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'tgljatim'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'nova'  => $row->nova,
                                'flag'  => $flag,
                                'response'  => $response,
                                'user'  => $this->session->userdata('username'),
                            );
                        }
                    }
                    $this->db->insert('log', $log1);
                }
                //echo "The request to '$last_effective_URL' returned '$response' in $time seconds." . "\n";
                echo $response;
            }
            curl_multi_remove_handle($mh, $chs[$key]);
        }

        // close current handler
        curl_multi_close($mh);
    }

    function deletevasingle()
    {
        //data array yg akan dikirim
        $request_contents = array();
        //array url
        $urls = array();
        //array jumlah curl nya
        $chs = array();

        /* API URL */
        //$url = 'https://apps.bankjatim.co.id/Api/Registrasi';
        //$url = 'https://182.23.52.28/Va/RegPen';
        $url = 'https://jatimva.bankjatim.co.id/Va/RegPen';

        /* Init cURL resource */
        $ch = curl_init($url);

        $idva = $this->input->post('idva');
        $flag = $this->input->post('flag');

        $this->db->select('*');
        $this->db->from('tagihan');
        $this->db->where('nova', $idva);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                /* Array Parameter Data */
                $data = array(
                    'VirtualAccount' => $row->nova,
                    'Nama' => $row->namapemilik,
                    'TotalTagihan' => $row->jumlahtagihan,
                    'TanggalExp' => date("Ymd", strtotime($row->expiredate)),
                    'Berita1' => "Penghapusan Retribusi " . $row->periode,
                    'Berita2' => "Pelayanan Persampahan Kebersihan",
                    'Berita3' => "",
                    'Berita4' => "",
                    'Berita5' => "",
                    'FlagProses' => $flag
                );

                $jsonDataEncoded = json_encode($data);
                $request_contents[] = $jsonDataEncoded;
                $urls[] = $url;
            }
        }

        //create the array of cURL handles and add to a multi_curl
        $mh = curl_multi_init();
        foreach ($urls as $key => $url) {
            $chs[$key] = curl_init($url);
            curl_setopt($chs[$key], CURLOPT_URL, $url);
            curl_setopt($chs[$key], CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($chs[$key], CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($chs[$key], CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($chs[$key], CURLOPT_POSTFIELDS, $request_contents[$key]);
            curl_setopt($chs[$key], CURLOPT_POST, 1);
            curl_setopt($chs[$key], CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_multi_add_handle($mh, $chs[$key]);
        }

        //running the requests
        $running = null;
        do {
            curl_multi_exec($mh, $running);
        } while ($running);

        //getting the responses
        foreach (array_keys($chs) as $key) {
            $error = curl_error($chs[$key]);
            $last_effective_URL = curl_getinfo($chs[$key], CURLINFO_EFFECTIVE_URL);
            $time = curl_getinfo($chs[$key], CURLINFO_TOTAL_TIME);
            $response = curl_multi_getcontent($chs[$key]);  // get results
            if (!empty($error)) {
                echo "The request $key return a error: $error" . "\n";
            } else {
                $content = json_decode($response, true);
                if ($content['Status']['IsError'] == false) {
                    //$content
                    $this->db->where('nova', $idva);
                    $this->db->delete('tagihan');
                } else {
                    //$this->db->insert('tagihan', $datatagihan);
                }
                //echo "The request to '$last_effective_URL' returned '$response' in $time seconds." . "\n";
                echo $response;
            }
            curl_multi_remove_handle($mh, $chs[$key]);
        }

        // close current handler
        curl_multi_close($mh);
    }

    function registerperumahan()
    {
        //data array yg akan dikirim
        $request_contents = array();
        //array url
        $urls = array();
        //array jumlah curl nya
        $chs = array();

        /* API URL */
        //$url = 'https://apps.bankjatim.co.id/Api/Registrasi';
        //$url = 'https://182.23.52.28/Va/RegPen';
        $url = 'https://jatimva.bankjatim.co.id/Va/RegPen';

        /* Init cURL resource */
        $ch = curl_init($url);

        //$idva = $this->input->post('idva');
        $kecamatan = $this->input->post('kecamatan');
        //$idva = $this->input->post('idva');
        $kecamatan2 = 'BALONGBENDO';
        $flag = '2';
        $kodeperumahan = '22';
        $periode = htmlspecialchars($this->input->post('periode', true));
        $expired = htmlspecialchars($this->input->post('expired', true));


        $expiredate = date("Ymd", strtotime($expired));
        $expiredatetagihan = date("Y-m-d", strtotime($expired));
        $periodefull = date("Y-m-d", strtotime('01-' . $periode));
        //$expiredatefull = gmdate("Y-m", time() + 60 * 60 * 7);
        //$expiredatefull1 = date("Y-m", strtotime($periodefull));


        $this->db->select('*');
        $this->db->from('wajibretribusi');
        $this->db->where('kecamatan', $kecamatan);
        $this->db->where('kode', $kodeperumahan);
        $this->db->where('status', 'PIUTANG');
        //$this->db->where('idva', $idva);

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                /* Array Parameter Data */
                $data = array(
                    'VirtualAccount' => $row->idva,
                    'Nama' => $row->namapemilik,
                    'TotalTagihan' => $row->nominal,
                    'TanggalExp' => $expiredate,
                    'Berita1' => "Pembayaran Retribusi " . $periode,
                    'Berita2' => "Pelayanan Persampahan Kebersihan",
                    'Berita3' => "",
                    'Berita4' => "",
                    'Berita5' => "",
                    'FlagProses' => $flag
                );

                $jsonDataEncoded = json_encode($data);
                $request_contents[] = $jsonDataEncoded;
                $urls[] = $url;
            }
        }

        //create the array of cURL handles and add to a multi_curl
        $mh = curl_multi_init();
        foreach ($urls as $key => $url) {
            $chs[$key] = curl_init($url);
            curl_setopt($chs[$key], CURLOPT_URL, $url);
            curl_setopt($chs[$key], CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($chs[$key], CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($chs[$key], CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($chs[$key], CURLOPT_POSTFIELDS, $request_contents[$key]);
            curl_setopt($chs[$key], CURLOPT_POST, 1);
            curl_setopt($chs[$key], CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_multi_add_handle($mh, $chs[$key]);
        }

        //running the requests
        $running = null;
        $response2 = array(); //mahesa
        do {
            curl_multi_exec($mh, $running);
        } while ($running);

        //getting the responses
        foreach (array_keys($chs) as $key) {
            $error = curl_error($chs[$key]);
            $last_effective_URL = curl_getinfo($chs[$key], CURLINFO_EFFECTIVE_URL);
            $time = curl_getinfo($chs[$key], CURLINFO_TOTAL_TIME);
            $response = curl_multi_getcontent($chs[$key]);  // get results
            $response2[] = json_decode($response, true);  // get results
            if (!empty($error)) {
                echo "The request $key return a error: $error" . "\n";
            } else {
                $content = json_decode($response, true);
                if ($content['Status']['IsError'] == false) {
                    //$this->db->insert_batch('tagihan', $datatagihan);
                    //$this->db->insert('log', $log);
                    $va = $content['VirtualAccount'];
                    $this->db->select('*');
                    $this->db->from('wajibretribusi');
                    $this->db->where('idva', $va);
                    $query1 = $this->db->get();
                    if ($query1->num_rows() > 0) {
                        foreach ($query1->result() as $row) {
                            $datatagihan1 = array(
                                'idwajibretribusi'  => $row->idva,
                                'periode'           => $periode,
                                'periodebayar'      => $periodefull,
                                'expiredate'        => $expiredatetagihan,
                                'nova'              => $row->idva,
                                'jumlahtagihan'     => $row->nominal,
                                'status'            => 'BELUM',
                                'namapemilik'       => $row->namapemilik,
                                'alamat'            => $row->alamat,
                                'kode'              => $row->kode,
                                'kecamatan'         => $row->kecamatan,
                            );
                            $log1 = array(
                                'tglsistem'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'tgljatim'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'nova'  => $row->idva,
                                'flag'  => $flag,
                                'response'  => $response,
                                'user'  => $this->session->userdata('username'),
                            );
                            $updatestatuswr = array(
                                'flagproses'  => '1',
                            );
                        }
                    }
                    $this->db->insert('tagihan', $datatagihan1);
                    $this->db->insert('log', $log1);

                    $this->db->where('idva', $va);
                    $this->db->update('wajibretribusi', $updatestatuswr);
                } else {
                    //$this->db->insert('tagihan', $datatagihan);
                    //$this->db->insert('tagihangagal', $tagihangagal);
                    //$this->db->insert('log', $log);
                    $va = $content['VirtualAccount'];
                    $this->db->select('*');
                    $this->db->from('wajibretribusi');
                    $this->db->where('idva', $va);
                    $query2 = $this->db->get();
                    if ($query2->num_rows() > 0) {
                        foreach ($query2->result() as $row) {
                            $tagihangagal1 = array(
                                'idwajibretribusi'  => $row->idva,
                                'periode'           => $periode,
                                'periodebayar'      => $periodefull,
                                'expiredate'        => $expiredatetagihan,
                                'expiredjatim'      => $expiredate,
                                'nova'              => $row->idva,
                                'jumlahtagihan'     => $row->nominal,
                                'status'            => 'BELUM',
                                'namapemilik'       => $row->namapemilik,
                                'alamat'            => $row->alamat,
                                'kode'              => $row->kode,
                                'kecamatan'         => $row->kecamatan,
                            );
                            $log1 = array(
                                'tglsistem'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'tgljatim'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'nova'  => $row->idva,
                                'flag'  => $flag,
                                'response'  => $response,
                                'user'  => $this->session->userdata('username'),
                            );
                        }
                    }
                    $this->db->insert('tagihangagal', $tagihangagal1);
                    $this->db->insert('log', $log1);
                }
                //echo "The request to '$last_effective_URL' returned '$response' in $time seconds." . "\n";
                //echo $response;
            }
            curl_multi_remove_handle($mh, $chs[$key]);
        }
        echo json_encode($response2);
        // close current handler
        curl_multi_close($mh);
    }

    function tagihaninsidentil()
    {
        //data array yg akan dikirim
        $request_contents = array();
        //array url
        $urls = array();
        //array jumlah curl nya
        $chs = array();

        /* API URL */
        //$url =  'https://apps.bankjatim.co.id/Api/Registrasi';
        //$url = 'https://182.23.52.28/Va/RegPen';
        $url = 'https://jatimva.bankjatim.co.id/Va/RegPen';

        /* Init cURL resource */
        $ch = curl_init($url);

        $idva = $this->input->post('vainsidentil');
        $flag = '2';
        $periode = htmlspecialchars($this->input->post('periodeinsidentil', true));
        $expired = htmlspecialchars($this->input->post('expiredinsidentil', true));


        $expiredate = date("Ymd", strtotime($expired));
        $expiredatetagihan = date("Y-m-d", strtotime($expired));
        $periodefull = date("Y-m-d", strtotime('01-' . $periode));


        $this->db->select('*');
        $this->db->from('wajibretribusi');
        $this->db->where('idva', $idva);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                /* Array Parameter Data */
                $data = array(
                    'VirtualAccount' => $row->idva,
                    'Nama' => $row->namapemilik,
                    'TotalTagihan' => $row->nominal,
                    'TanggalExp' => $expiredate,
                    'Berita1' => "Pembayaran Retribusi " . $periode,
                    'Berita2' => "Pelayanan Persampahan Kebersihan",
                    'Berita3' => "",
                    'Berita4' => "",
                    'Berita5' => "",
                    'FlagProses' => $flag
                );

                $jsonDataEncoded = json_encode($data);
                $request_contents[] = $jsonDataEncoded;
                $urls[] = $url;
            }
        }

        //create the array of cURL handles and add to a multi_curl
        $mh = curl_multi_init();
        foreach ($urls as $key => $url) {
            $chs[$key] = curl_init($url);
            curl_setopt($chs[$key], CURLOPT_URL, $url);
            curl_setopt($chs[$key], CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($chs[$key], CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($chs[$key], CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($chs[$key], CURLOPT_POSTFIELDS, $request_contents[$key]);
            curl_setopt($chs[$key], CURLOPT_POST, 1);
            curl_setopt($chs[$key], CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_multi_add_handle($mh, $chs[$key]);
        }

        //running the requests
        $running = null;
        do {
            curl_multi_exec($mh, $running);
        } while ($running);

        //getting the responses
        foreach (array_keys($chs) as $key) {
            $error = curl_error($chs[$key]);
            $last_effective_URL = curl_getinfo($chs[$key], CURLINFO_EFFECTIVE_URL);
            $time = curl_getinfo($chs[$key], CURLINFO_TOTAL_TIME);
            $response = curl_multi_getcontent($chs[$key]);  // get results
            if (!empty($error)) {
                echo "The request $key return a error: $error" . "\n";
            } else {
                $content = json_decode($response, true);
                if ($content['Status']['IsError'] == false) {
                    //$content
                    $va = $content['VirtualAccount'];
                    $this->db->select('*');
                    $this->db->from('wajibretribusi');
                    $this->db->where('idva', $va);
                    $query1 = $this->db->get();
                    if ($query1->num_rows() > 0) {
                        foreach ($query1->result() as $row) {
                            $datatagihan1 = array(
                                'idwajibretribusi'  => $row->idva,
                                'periode'           => $periode,
                                'periodebayar'      => $periodefull,
                                'expiredate'        => $expiredatetagihan,
                                'nova'              => $row->idva,
                                'jumlahtagihan'     => $row->nominal,
                                'status'            => 'BELUM',
                                'namapemilik'       => $row->namapemilik,
                                'alamat'            => $row->alamat,
                                'kode'              => $row->kode,
                                'kecamatan'         => $row->kecamatan,
                            );
                            $log1 = array(
                                'tglsistem'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'tgljatim'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'nova'  => $row->idva,
                                'flag'  => $flag,
                                'response'  => $response,
                                'user'  => $this->session->userdata('username'),
                            );
                            $updatestatuswr = array(
                                'flagproses'  => '1',
                            );
                        }
                    }
                    $this->db->insert('tagihan', $datatagihan1);
                    $this->db->insert('log', $log1);

                    $this->db->where('idva', $va);
                    $this->db->update('wajibretribusi', $updatestatuswr);
                } else {
                    //$this->db->insert('tagihan', $datatagihan);
                    $va = $content['VirtualAccount'];
                    $this->db->select('*');
                    $this->db->from('wajibretribusi');
                    $this->db->where('idva', $va);
                    $query2 = $this->db->get();
                    if ($query2->num_rows() > 0) {
                        foreach ($query2->result() as $row) {
                            $tagihangagal = array(
                                'idwajibretribusi'  => $row->idva,
                                'periode'           => $periode,
                                'periodebayar'      => $periodefull,
                                'expiredate'        => $expiredatetagihan,
                                'expiredjatim'      => $expiredate,
                                'nova'              => $row->idva,
                                'jumlahtagihan'     => $row->nominal,
                                'status'            => 'BELUM',
                                'namapemilik'       => $row->namapemilik,
                                'alamat'            => $row->alamat,
                                'kode'              => $row->kode,
                                'kecamatan'         => $row->kecamatan,
                            );
                            $log1 = array(
                                'tglsistem'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'tgljatim'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'nova'  => $row->idva,
                                'flag'  => $flag,
                                'response'  => $response,
                                'user'  => $this->session->userdata('username'),
                            );
                        }
                    }
                    $this->db->insert('tagihangagal', $tagihangagal);
                    $this->db->insert('log', $log1);
                }
                //echo "The request to '$last_effective_URL' returned '$response' in $time seconds." . "\n";
                echo $response;
            }
            curl_multi_remove_handle($mh, $chs[$key]);
        }

        // close current handler
        curl_multi_close($mh);
    }

    function tagihansingle()
    {
        //data array yg akan dikirim
        $request_contents = array();
        //array url
        $urls = array();
        //array jumlah curl nya
        $chs = array();

        /* API URL */
        //$url =  'https://apps.bankjatim.co.id/Api/Registrasi';
        //$url = 'https://182.23.52.28/Va/RegPen';
        $url = 'https://jatimva.bankjatim.co.id/Va/RegPen';

        /* Init cURL resource */
        $ch = curl_init($url);

        $idva = $this->input->post('vasingle');
        $flag = '2';
        $periode = htmlspecialchars($this->input->post('periodesingle', true));
        $expired = htmlspecialchars($this->input->post('expiredsingle', true));


        $expiredate = date("Ymd", strtotime($expired));
        $expiredatetagihan = date("Y-m-d", strtotime($expired));
        $periodefull = date("Y-m-d", strtotime('01-' . $periode));


        $this->db->select('*');
        $this->db->from('wajibretribusi');
        $this->db->where('idva', $idva);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                /* Array Parameter Data */
                $data = array(
                    'VirtualAccount' => $row->idva,
                    'Nama' => $row->namapemilik,
                    'TotalTagihan' => $row->nominal,
                    'TanggalExp' => $expiredate,
                    'Berita1' => "Pembayaran Retribusi " . $periode,
                    'Berita2' => "Pelayanan Persampahan Kebersihan",
                    'Berita3' => "",
                    'Berita4' => "",
                    'Berita5' => "",
                    'FlagProses' => $flag
                );

                $jsonDataEncoded = json_encode($data);
                $request_contents[] = $jsonDataEncoded;
                $urls[] = $url;
            }
        }

        //create the array of cURL handles and add to a multi_curl
        $mh = curl_multi_init();
        foreach ($urls as $key => $url) {
            $chs[$key] = curl_init($url);
            curl_setopt($chs[$key], CURLOPT_URL, $url);
            curl_setopt($chs[$key], CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($chs[$key], CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($chs[$key], CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($chs[$key], CURLOPT_POSTFIELDS, $request_contents[$key]);
            curl_setopt($chs[$key], CURLOPT_POST, 1);
            curl_setopt($chs[$key], CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_multi_add_handle($mh, $chs[$key]);
        }

        //running the requests
        $running = null;
        do {
            curl_multi_exec($mh, $running);
        } while ($running);

        //getting the responses
        foreach (array_keys($chs) as $key) {
            $error = curl_error($chs[$key]);
            $last_effective_URL = curl_getinfo($chs[$key], CURLINFO_EFFECTIVE_URL);
            $time = curl_getinfo($chs[$key], CURLINFO_TOTAL_TIME);
            $response = curl_multi_getcontent($chs[$key]);  // get results
            if (!empty($error)) {
                echo "The request $key return a error: $error" . "\n";
            } else {
                $content = json_decode($response, true);
                if ($content['Status']['IsError'] == false) {
                    //$content
                    $va = $content['VirtualAccount'];
                    $this->db->select('*');
                    $this->db->from('wajibretribusi');
                    $this->db->where('idva', $va);
                    $query1 = $this->db->get();
                    if ($query1->num_rows() > 0) {
                        foreach ($query1->result() as $row) {
                            $datatagihan1 = array(
                                'idwajibretribusi'  => $row->idva,
                                'periode'           => $periode,
                                'periodebayar'      => $periodefull,
                                'expiredate'        => $expiredatetagihan,
                                'nova'              => $row->idva,
                                'jumlahtagihan'     => $row->nominal,
                                'status'            => 'BELUM',
                                'namapemilik'       => $row->namapemilik,
                                'alamat'            => $row->alamat,
                                'kode'              => $row->kode,
                                'kecamatan'         => $row->kecamatan,
                            );
                            $log1 = array(
                                'tglsistem'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'tgljatim'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'nova'  => $row->idva,
                                'flag'  => $flag,
                                'response'  => $response,
                                'user'  => $this->session->userdata('username'),
                            );
                            $updatestatuswr = array(
                                'flagproses'  => '1',
                            );
                        }
                    }
                    $this->db->insert('tagihan', $datatagihan1);
                    $this->db->insert('log', $log1);

                    $this->db->where('idva', $va);
                    $this->db->update('wajibretribusi', $updatestatuswr);
                } else {
                    //$this->db->insert('tagihan', $datatagihan);
                    $va = $content['VirtualAccount'];
                    $this->db->select('*');
                    $this->db->from('wajibretribusi');
                    $this->db->where('idva', $va);
                    $query2 = $this->db->get();
                    if ($query2->num_rows() > 0) {
                        foreach ($query2->result() as $row) {
                            $tagihangagal = array(
                                'idwajibretribusi'  => $row->idva,
                                'periode'           => $periode,
                                'periodebayar'      => $periodefull,
                                'expiredate'        => $expiredatetagihan,
                                'expiredjatim'      => $expiredate,
                                'nova'              => $row->idva,
                                'jumlahtagihan'     => $row->nominal,
                                'status'            => 'BELUM',
                                'namapemilik'       => $row->namapemilik,
                                'alamat'            => $row->alamat,
                                'kode'              => $row->kode,
                                'kecamatan'         => $row->kecamatan,
                            );
                            $log1 = array(
                                'tglsistem'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'tgljatim'  => gmdate("Y-m-d H:i:s", time() + 60 * 60 * 7),
                                'nova'  => $row->idva,
                                'flag'  => $flag,
                                'response'  => $response,
                                'user'  => $this->session->userdata('username'),
                            );
                        }
                    }
                    $this->db->insert('tagihangagal', $tagihangagal);
                    $this->db->insert('log', $log1);
                }
                //echo "The request to '$last_effective_URL' returned '$response' in $time seconds." . "\n";
                echo $response;
            }
            curl_multi_remove_handle($mh, $chs[$key]);
        }

        // close current handler
        curl_multi_close($mh);
    }

    public function registermulti()
    {
        //data array yg akan dikirim
        $request_contents = array();
        //array url
        $urls = array();
        //array jumlah curl nya
        $chs = array();

        /* API URL */
        $url =  'https://apps.bankjatim.co.id/Api/Registrasi';

        /* Init cURL resource */
        $ch = curl_init($url);

        $this->db->select('*');
        $this->db->from('tagihan');
        $this->db->where('status', 'BELUM');
        $this->db->limit(10);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                /* Array Parameter Data */
                $data = array(
                    'VirtualAccount' => $row->nova,
                    'Nama' => $row->namapemilik,
                    'TotalTagihan' => $row->jumlahtagihan,
                    'TanggalExp' => "20200831",
                    'Berita1' => "Pembayaran Retribusi",
                    'Berita2' => "Pelayanan Persampahan Kebersihan",
                    'Berita3' => "",
                    'Berita4' => "",
                    'Berita5' => "",
                    'FlagProses' => "1"
                );
                $jsonDataEncoded = json_encode($data);
                $request_contents[] = $jsonDataEncoded;
                $urls[] = $url;
            }
        }

        //create the array of cURL handles and add to a multi_curl
        $mh = curl_multi_init();
        foreach ($urls as $key => $url) {
            $chs[$key] = curl_init($url);
            curl_setopt($chs[$key], CURLOPT_URL, $url);
            curl_setopt($chs[$key], CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($chs[$key], CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($chs[$key], CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($chs[$key], CURLOPT_POSTFIELDS, $request_contents[$key]);
            curl_setopt($chs[$key], CURLOPT_POST, 1);
            curl_setopt($chs[$key], CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_multi_add_handle($mh, $chs[$key]);
        }

        //running the requests
        $running = null;
        do {
            curl_multi_exec($mh, $running);
        } while ($running);

        //getting the responses
        foreach (array_keys($chs) as $key) {
            $error = curl_error($chs[$key]);
            $last_effective_URL = curl_getinfo($chs[$key], CURLINFO_EFFECTIVE_URL);
            $time = curl_getinfo($chs[$key], CURLINFO_TOTAL_TIME);
            $response = curl_multi_getcontent($chs[$key]);  // get results
            if (!empty($error)) {
                echo "The request $key return a error: $error" . "\n";
            } else {
                $content = json_decode($response, true);
                if ($content['Status']['IsError'] == 'False') {
                    //return $content;
                } else {
                    //return 'error';
                }
                echo "The request to '$last_effective_URL' returned '$response' in $time seconds." . "\n";
            }
            curl_multi_remove_handle($mh, $chs[$key]);
        }

        // close current handler
        curl_multi_close($mh);
    }


    public function registermulticoba()
    {
        //data array yg akan dikirim
        $request_contents = array();
        //array url
        $urls = array();
        //array jumlah curl nya
        $chs = array();

        /* API URL */
        $url =  'https://apps.bankjatim.co.id/Api/Registrasi';

        /* Init cURL resource */
        $ch = curl_init($url);

        $this->db->select('nova');
        $this->db->from('tagihan');
        $this->db->where('status', 'LUNAS');
        $this->db->where('periode', '08-2020');
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            //return $query->result();
            $arr = array();
            foreach ($query->result() as $d) {
                $arr[] = $d->nova;
            }
            $nova =  implode(',', $arr);
            //echo $nova;

            $this->db->select('*');
            $this->db->from('wajibretribusi');
            $this->db->where_in('idva', $nova, FALSE);
            $query1 = $this->db->get();
            $arr1 = array();
            foreach ($query1->result() as $d) {
                $arr1[] = $d->idva;
            }
            $nova1 =  implode(',', $arr1);
            echo $nova1;
        } else {
            return false;
        }

        // $this->db->select('*');
        // $this->db->from('tagihan');
        // $this->db->where('status', 'BELUM');
        // $this->db->limit(10);
        // $query = $this->db->get();

        // if ($query->num_rows() > 0) {
        //     foreach ($query->result() as $row) {
        //         /* Array Parameter Data */
        //         $data = array(
        //             'VirtualAccount' => $row->nova,
        //             'Nama' => $row->namapemilik,
        //             'TotalTagihan' => $row->jumlahtagihan,
        //             'TanggalExp' => "20200831",
        //             'Berita1' => "Pembayaran Retribusi",
        //             'Berita2' => "DLHK Kabupaten Sidoarjo",
        //             'Berita3' => "Berita 3",
        //             'Berita4' => "Berita 4",
        //             'Berita5' => "Berita 5",
        //             'FlagProses' => "1"
        //         );
        //         $jsonDataEncoded = json_encode($data);
        //         $request_contents[] = $jsonDataEncoded;
        //         $urls[] = $url;
        //     }
        // }

        // //create the array of cURL handles and add to a multi_curl
        // $mh = curl_multi_init();
        // foreach ($urls as $key => $url) {
        //     $chs[$key] = curl_init($url);
        //     curl_setopt($chs[$key], CURLOPT_URL, $url);
        //     curl_setopt($chs[$key], CURLOPT_SSL_VERIFYHOST, false);
        //     curl_setopt($chs[$key], CURLOPT_SSL_VERIFYPEER, false);
        //     curl_setopt($chs[$key], CURLOPT_RETURNTRANSFER, 1);
        //     curl_setopt($chs[$key], CURLOPT_POSTFIELDS, $request_contents[$key]);
        //     curl_setopt($chs[$key], CURLOPT_POST, 1);
        //     curl_setopt($chs[$key], CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        //     curl_multi_add_handle($mh, $chs[$key]);
        // }

        // //running the requests
        // $running = null;
        // do {
        //     curl_multi_exec($mh, $running);
        // } while ($running);

        // //getting the responses
        // foreach (array_keys($chs) as $key) {
        //     $error = curl_error($chs[$key]);
        //     $last_effective_URL = curl_getinfo($chs[$key], CURLINFO_EFFECTIVE_URL);
        //     $time = curl_getinfo($chs[$key], CURLINFO_TOTAL_TIME);
        //     $response = curl_multi_getcontent($chs[$key]);  // get results
        //     if (!empty($error)) {
        //         echo "The request $key return a error: $error" . "\n";
        //     } else {
        //         $content = json_decode($response, true);
        //         if ($content['Status']['IsError'] == 'False') {
        //             //return $content;
        //         } else {
        //             //return 'error';
        //         }
        //         echo "The request to '$last_effective_URL' returned '$response' in $time seconds." . "\n";
        //     }
        //     curl_multi_remove_handle($mh, $chs[$key]);
        // }

        // // close current handler
        // curl_multi_close($mh);
    }

    public function coba1($va, $nama, $totaltagihan, $tanggalexpired, $berita1, $berita2, $berita3, $berita4, $berita5)
    {
        /* API URL */
        $url =  'http://localhost/DLHK/testvajatim';

        /* Init cURL resource */
        $ch = curl_init($url);

        /* Array Parameter Data */
        $data = array(
            'VirtualAccount' => $va,
            'Nama' => $nama,
            'TotalTagihan' => $totaltagihan,
            'TanggalExp' => $tanggalexpired,
            'Berita1' => $berita1,
            'Berita2' => $berita2,
            'Berita3' => $berita3,
            'Berita4' => $berita4,
            'Berita5' => $berita5,
            'FlagProses' => '1'
        );

        $jsonDataEncoded = json_encode($data);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        } else {
            $content = json_decode($result, true);
            if ($content['Status']['IsError'] == 'False') {
                return $content;
            } else {
                return 'error';
            }
        }
        echo $result;
        curl_close($ch);
    }

    function deletetagihan()
    {
        //data array yg akan dikirim
        $request_contents = array();
        //array url
        $urls = array();
        //array jumlah curl nya
        $chs = array();

        /* API URL */
        //$url = 'https://apps.bankjatim.co.id/Api/Registrasi';
        //$url = 'https://182.23.52.28/Va/RegPen';
        $url = 'https://jatimva.bankjatim.co.id/Va/RegPen';

        /* Init cURL resource */
        $ch = curl_init($url);

        $id = $this->input->post('tagihanidhapus');
        $idva = $this->input->post('tagihanvahapus');
        $flag = $this->input->post('flaghapus');

        $this->db->select('*');
        $this->db->from('tagihan');
        $this->db->where('id', $id);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                /* Array Parameter Data */
                $data = array(
                    'VirtualAccount' => $row->nova,
                    'Nama' => $row->namapemilik,
                    'TotalTagihan' => $row->jumlahtagihan,
                    'TanggalExp' => date("Ymd", strtotime($row->expiredate)),
                    'Berita1' => "Penghapusan Retribusi " . $row->periode,
                    'Berita2' => "Pelayanan Persampahan Kebersihan",
                    'Berita3' => "",
                    'Berita4' => "",
                    'Berita5' => "",
                    'FlagProses' => "3"
                );

                $jsonDataEncoded = json_encode($data);
                $request_contents[] = $jsonDataEncoded;
                $urls[] = $url;
            }
        }

        //create the array of cURL handles and add to a multi_curl
        $mh = curl_multi_init();
        foreach ($urls as $key => $url) {
            $chs[$key] = curl_init($url);
            curl_setopt($chs[$key], CURLOPT_URL, $url);
            curl_setopt($chs[$key], CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($chs[$key], CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($chs[$key], CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($chs[$key], CURLOPT_POSTFIELDS, $request_contents[$key]);
            curl_setopt($chs[$key], CURLOPT_POST, 1);
            curl_setopt($chs[$key], CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_multi_add_handle($mh, $chs[$key]);
        }

        //running the requests
        $running = null;
        do {
            curl_multi_exec($mh, $running);
        } while ($running);

        //getting the responses
        foreach (array_keys($chs) as $key) {
            $error = curl_error($chs[$key]);
            $last_effective_URL = curl_getinfo($chs[$key], CURLINFO_EFFECTIVE_URL);
            $time = curl_getinfo($chs[$key], CURLINFO_TOTAL_TIME);
            $response = curl_multi_getcontent($chs[$key]);  // get results
            if (!empty($error)) {
                echo "The request $key return a error: $error" . "\n";
            } else {
                $content = json_decode($response, true);
                if ($content['Status']['IsError'] == false) {
                    //$content
                    $this->db->where('id', $id);
                    $this->db->delete('tagihan');

                    $field = array(
                        'flagproses'         => '0'
                    );
                    $this->db->where('idva', $idva);
                    $this->db->update('wajibretribusi', $field);
                } else {
                    //$this->db->insert('tagihan', $datatagihan);
                }
                //echo "The request to '$last_effective_URL' returned '$response' in $time seconds." . "\n";
                echo $response;
            }
            curl_multi_remove_handle($mh, $chs[$key]);
        }

        // close current handler
        curl_multi_close($mh);
    }
}