<!DOCTYPE html>
<html lang="en">

<?php $this->load->view('template/head'); ?>
<style>
  input[type=number]::-webkit-inner-spin-button,
  input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }
</style>

<body id="page-top">

  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <?php $this->load->view('template/menu'); ?>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar -->
        <?php $this->load->view('template/topbar'); ?>
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-2 text-gray-800"><?= $dashboard ?></h1>
          <div class="mb-4">
            <button id="btnAdd" type="button" class="btn btn-primary btn-icon-split">
              <span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>
              <span class="text">Penerima Jasa Layanan</span>
            </button>
          </div>
          <div class="alert alert-success" role="alert" style="display : none;"></div>

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary"><?= $headtable ?></h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="datapemilik" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th width="5%">No</th>
                      <th width="10%">Virtual Account</th>
                      <th width="20%">Nama</th>
                      <th width="20%">Alamat</th>
                      <th width="10%">Jenis</th>
                      <th width="15%">Saldo</th>
                      <th width="5%">Status</th>
                      <th width="5%">Edit</th>
                      <th width="5%">Hapus</th>
                      <th width="5%">Kalkulator</th>
                      <th width="5%">Print Kartu</th>
                    </tr>
                  </thead>
                  <tbody id="tampildata">

                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
        <!-- /.container-fluid -->

      </div>
      <!-- End of Main Content -->

      <!-- Footer -->
      <?php $this->load->view('template/footer'); ?>
      <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

  </div>
  <!-- End of Page Wrapper -->

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-fw fa-angle-up"></i>
  </a>

  <!-- Logout Modal-->
  <?php $this->load->view('template/logout'); ?>
  <!-- Logout Modal-->
  <!-- Modal + Pemilik-->
  <div id="modalPemilik" class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form autocomplete="off" id="formPemilik" name="formPemilik" action="" method="POST">
            <input type="hidden" name="kd_pemilik" id="kd_pemilik" value="0">
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="virtual">Virtual Account</label>
                <input type="number" class="form-control" id="virtual" name="virtual" readonly>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="nama">Nama Penerima Jasa Layanan</label>
                <input type="text" class="form-control" id="nama" name="nama" style="text-transform:uppercase">
              </div>
              <div class="form-group col-md-6">
                <label for="alamat">Alamat</label>
                <input type="text" class="form-control" id="alamat" name="alamat" style="text-transform:uppercase">
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email">
              </div>
              <div class="form-group col-md-6">
                <label for="telpon">No Telp</label>
                <input type="number" class="form-control" id="telpon" name="telpon">
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="layanan_kk">Pelaporan Layanan KK</label>
                <input type="text" class="form-control" id="layanan_kk" name="layanan_kk">
              </div>
              <div class="form-group col-md-6">
                <label for="layanan_lain">Pelaporan Layanan Lainnya</label>
                <input type="text" class="form-control" id="layanan_lain" name="layanan_lain">
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="cp">Nama Penanggung Jawab</label>
                <input type="text" class="form-control" id="cp" name="cp" style="text-transform:uppercase">
              </div>
              <div class="form-group col-md-4">
                <label for="jabatan_cp">Jabatan Penanggung Jawab</label>
                <input type="text" class="form-control" id="jabatan_cp" name="jabatan_cp" style="text-transform:uppercase">
              </div>
              <div class="form-group col-md-4">
                <label for="jenispemilik">Jenis Penerima Jasa Layanan</label>
                <select name="jenispemilik" id="jenispemilik" class="form-control">
                  <option value="" selected>PILIH JENIS PENERIMA JASA LAYANAN</option>
                  <option value="DLHK">DLHK</option>
                  <option value="SWASTA">SWASTA</option>
                  <option value="PEMBEBASAN TARIF">PEMBEBASAN TARIF</option>
                  <option value="OPERASIONAL TPA (RESIDU TPA)">OPERASIONAL TPA (RESIDU TPA)</option>
                  <option value="LAINNYA">LAINNYA</option>
                </select>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="kecamatan">Kecamatan</label>
                <select class="selectpicker form-control" data-live-search="true" width="100%" name="kecamatan" id="kecamatan">
                  <option selected="selected" value="">Pilih Kecamatan</option>
                  <?php
                  foreach ($kecamatan as $data) { ?>
                    <option value="<?= $data->kecamatan ?>"><?= $data->kecamatan; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-md-4">
                <label for="jenis_kelembagaan">Jenis Kelembagaan</label>
                <select name="jenis_kelembagaan" id="jenis_kelembagaan" class="selectpicker form-control" data-live-search="true">
                  <option value="" selected>PILIH JENIS KELEMBAGAAN</option>
                  <option value="KELOMPOK SWADAYA MASYARAKAT (KSM)">KELOMPOK SWADAYA MASYARAKAT (KSM)</option>
                  <option value="BADAN USAHA MILIK DESA (BUMDES)">BADAN USAHA MILIK DESA (BUMDES)</option>
                  <option value="SWASTA">SWASTA</option>
                  <option value="LAINNYA">LAINNYA</option>
                </select>
              </div>
              <div class="form-group col-md-4">
                <label for="nama_kelembagaan">Nama Kelembagaan</label>
                <input type="text" class="form-control" id="nama_kelembagaan" name="nama_kelembagaan" style="text-transform:uppercase">
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-4" style="display:none">
                <label for="kode-hiddden">Kode</label>
                <select name="kode-hiddden" id="kode-hiddden" class="selectpicker form-control" data-live-search="true">
                  <option value="" selected>PILIH KODE LAYANAN</option>
                  <option value="01">01</option>
                  <option value="02">02</option>
                  <option value="03">03</option>
                  <option value="05">05</option>
                  <option value="06">06</option>
                  <option value="07">07</option>
                  <option value="08">08</option>
                  <option value="09">09</option>
                  <option value="10">10</option>
                  <option value="11">11</option>
                  <option value="12">12</option>
                  <option value="13">13</option>
                  <option value="14">14</option>
                  <option value="16">16</option>
                  <option value="17">17</option>
                  <option value="22">22</option>
                  <option value="23">23</option>
                  <option value="24">24</option>
                  <option value="25">25</option>
                  <option value="27">27</option>
                  <option value="28">28</option>
                  <option value="29">29</option>
                  <option value="30">30</option>
                  <option value="31">31</option>
                  <option value="32">32</option>
                  <option value="33">33</option>
                </select>
              </div>
              <div class="form-group col-md-4" style="display:none">
                <label for="bidang">Bidang</label>
                <select name="bidang" id="bidang" class="selectpicker form-control" data-live-search="true">
                  <option value="" selected>PILIH BIDANG LAYANAN</option>
                  <option value="Industri">Industri</option>
                  <option value="Industri Kecil">Industri Kecil</option>
                  <option value="Industri Besar">Industri Besar</option>
                  <option value="Niaga Kecil">Niaga Kecil</option>
                  <option value="Niaga Besar">Niaga Besar</option>
                  <option value="Perdagangan">Perdagangan</option>
                  <option value="Sosial Kelas A">Sosial Kelas A</option>
                  <option value="Sosial Kelas B">Sosial Kelas B</option>
                  <option value="Sosial Kelas C">Sosial Kelas C</option>
                  <option value="Niaga Kecil Kelas B">Niaga Kecil Kelas B</option>
                  <option value="Kantor">Kantor</option>
                  <option value="Restaurant">Restaurant</option>
                  <option value="Cafe">Cafe</option>
                  <option value="Rumah Makan">Rumah Makan</option>
                  <option value="Mall">Mall</option>
                  <option value="Supermarket">Supermarket</option>
                  <option value="Melati II">Melati II</option>
                  <option value="Melati III">Melati III</option>
                  <option value="Perumahan A4">Perumahan A4</option>
                  <option value="Depot">Depot</option>
                  <option value="Warung">Warung</option>
                  <option value="Hotel Berbintang I">Hotel Berbintang I</option>
                  <option value="Hotel Berbintang II">Hotel Berbintang II</option>
                  <option value="Hotel Berbintang III">Hotel Berbintang III</option>
                  <option value="Pedagang Kaki Lima">Pedagang Kaki Lima</option>
                  <option value="Buang Sampah Langsung TPA">Buang Sampah Langsung TPA</option>
                  <option value="Insidentil">Insidentil</option>
                </select>
              </div>
              <div class="form-group col-md-4" style="display:none">
                <label for="nominal">Nominal</label>
                <input type="number" class="form-control" id="nominal" name="nominal" value="0">
              </div>
              <div class="form-group col-md-4">
                <label for="kode_layanan">Kode Penerima Jasa Layanan</label>
                <select name="kode_layanan" id="kode_layanan" class="selectpicker form-control" data-live-search="true">
                  <option value="" selected>PILIH KODE PENERIMA JASA LAYANAN</option>
                  <option value="01">01</option>
                  <option value="02">02</option>
                  <option value="03">03</option>
                  <!--<option value="05">05</option>-->
                  <!--<option value="06">06</option>-->
                  <!--<option value="07">07</option>-->
                  <!--<option value="08">08</option>-->
                  <!--<option value="09">09</option>-->
                  <!--<option value="10">10</option>-->
                  <!--<option value="11">11</option>-->
                  <!--<option value="12">12</option>-->
                </select>
              </div>
              <div class="form-group col-md-4">
                <label for="layanan_blud">Layanan BLUD</label>
                <select name="layanan_blud" id="layanan_blud" class="selectpicker form-control" data-live-search="true">
                  <option value="" selected>PILIH LAYANAN BLUD</option>
                  <option value="ANGKUTAN DAN PEMROSESAN AKHIR">ANGKUTAN DAN PEMROSESAN AKHIR</option>
                  <option value="PEMROSESAN AKHIR">PEMROSESAN AKHIR</option>
                  <option value="PENJUALAN HASIL PRODUKSI USAHA PEMERINTAH DAERAH">PENJUALAN HASIL PRODUKSI USAHA PEMERINTAH DAERAH</option>
                  <!--<option value="STUDI BANDING SEKOLAH DAN PERGURUAN TINGGI">STUDI BANDING SEKOLAH DAN PERGURUAN TINGGI</option>-->
                  <!--<option value="STUDI BANDING INSTANSI PEMERINTAH / SWASTA">STUDI BANDING INSTANSI PEMERINTAH / SWASTA</option>-->
                  <!--<option value="STUDI BANDING UMUM">STUDI BANDING UMUM</option>-->
                  <!--<option value="SEWA BAK KONTAINER">SEWA BAK KONTAINER</option>-->
                  <!--<option value="SEWA EXCAVATOR HITACHI ZAXIS 40- ZAXIS 48">SEWA EXCAVATOR HITACHI ZAXIS 40- ZAXIS 48</option>-->
                  <!--<option value="SEWA KENDARAAN TOWING EXCAVATOR">SEWA KENDARAAN TOWING EXCAVATOR</option>-->
                  <!--<option value="PENJUALAN KOMPOS">PENJUALAN KOMPOS</option>-->
                  <!--<option value="PEMBERIAN KERINGANAN TARIF LAYANAN">PEMBERIAN KERINGANAN TARIF LAYANAN</option>-->
                  <!--<option value="PEMBEBASAN TARIF LAYANAN">PEMBEBASAN TARIF LAYANAN</option>-->
                </select>
              </div>
              <div class="form-group col-md-4">
                <label for="statuswr">Status Jasa Layanan</label>
                <select name="statuswr" id="statuswr" class="selectpicker form-control" data-live-search="true">
                  <option value="" selected>PILIH STATUS LAYANAN</option>
                  <option value="AKTIF">AKTIF</option>
                  <option value="NONAKTIF">NON AKTIF</option>
                </select>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="koordinat">Koordinat</label>
                <input type="text" class="form-control" id="koordinat" name="koordinat" oninput="distance()">
              </div>
              <div class="form-group col-md-6">
                <label for="jarak_tpa">Jarak Ke TPA</label>
                <input type="text" class="form-control" id="jarak_tpa" name="jarak_tpa" readonly>
              </div>
              <div class="form-group col-md-6">
                <label for="koordinat">Berat Maks dalam 1 bulan</label>
                <div class="input-group">
                  <input type="number" class="form-control" id="maxberat" name="maxberat">
                  <div class="input-group-prepend">
                    <div class="input-group-text">Kg</div>
                  </div>
                </div>
              </div>
              <div class="form-group col-md-4" style="display:none">
                <label for="koordinat">Portal Timbangan</label>
                <div class="input-group">
                  <select name="blockportal" id="blockportal" class="form-control">
                    <option value="TUTUP">TUTUP</option>
                    <option value="BUKA">BUKA</option>
                  </select>
                </div>
              </div>
              <div class="form-group col-md-6">
                <label for="koordinat">Maks Ritasi dalam 1 bulan</label>
                <div class="input-group">
                  <input type="number" class="form-control" id="maxritasi" name="maxritasi">
                  <div class="input-group-prepend">
                    <div class="input-group-text">Ritasi</div>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="jenis_zona">Jenis Zona</label>
                <input type="text" class="form-control" id="txt_jenis_zona" disabled>
                <input type="hidden" class="form-control" id="id_jenis_zona" name="id_jenis_zona">
                <select name="jenis_zona" id="jenis_zona" class="form-control" disabled>
                  <option value="">PILIH JENIS ZONA</option>
                  <?php
                  foreach ($jenis_zona as $item) { ?>
                    <option value="<?= $item->id; ?>"><?= $item->jenis_zona ?></option>
                  <?php } ?>
                </select>
              </div>
              <!-- <div class="form-group col-md-6">
                <label for="koordinat">Tarif Angkutan</label>
                <input type="hidden" class="form-control" id="idtarif" name="idtarif">
                <select name="idtarifselect" id="idtarifselect" class="form-control" disabled>
                    <?php
                    foreach ($tarif as $tar) { ?>
                      <option value="<?= $tar->id; ?>"><?= $tar->namatarif ?> Rp <?= $tar->tarif ?></option>
                    <?php } ?>
                </select>
              </div> -->
              <div class="form-group col-md-6">
                <label for="koordinat">Keringanan Tarif</label>
                <div class="input-group">
                  <input type="number" class="form-control" id="keringanantarif" name="keringanantarif">
                  <div class="input-group-prepend">
                    <div class="input-group-text">%</div>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" id="btnInsert" class="btn btn-primary">Simpan</button>
          <button id="btnLoading" class="btn btn-primary" type="button" disabled>
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            Loading...
          </button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal + Pemilik-->
  <!-- Modal + Tagihan-->
  <div id="modalTagihan" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form autocomplete="off" id="formTagihan" name="formTagihan" action="" method="POST">
            <input type="hidden" name="idva" id="idva" value="0">
            <input type="hidden" name="flag" id="flag" value="1">
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="va">Virtual Account</label>
                <input type="number" class="form-control" id="va" name="va" readonly>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="namava">Penerima Jasa Layanan</label>
                <input type="text" class="form-control" id="namava" name="namava" style="text-transform:uppercase" readonly>
              </div>
              <div class="form-group col-md-6">
                <label for="alamatva">Alamat</label>
                <input type="text" class="form-control" id="alamatva" name="alamatva" style="text-transform:uppercase" readonly>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="periode">Periode</label>
                <input type="text" class="form-control" id="periode" name="periode" data-inputmask="'alias': 'datetime', 'inputFormat': 'mm-yyyy'">
              </div>
              <div class="form-group col-md-6">
                <label for="expired">Tanggal Maksimal Pembayaran</label>
                <input type="text" class="form-control" id="expired" name="expired" data-inputmask="'alias': 'datetime', 'inputFormat': 'dd-mm-yyyy'">
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="jumlahtagihan">Jumlah Tagihan</label>
                <input type="number" class="form-control" id="jumlahtagihan" name="jumlahtagihan" readonly>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" id="btnInsertTagihan" class="btn btn-primary">Simpan</button>
          <button id="btnLoadingTagihan" class="btn btn-primary" type="button" disabled>
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            Loading...
          </button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal + Tagihan-->
  <!-- Modal Hapus Pemilik-->
  <div id="modalHapus" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p class="modal-isi">Yakin Menghapus</p>
        </div>
        <div class="modal-footer">
          <button type="button" id="btnDelete" class="btn btn-danger">Hapus</button>
          <button id="btnLoadingDelete" class="btn btn-primary" type="button" disabled>
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            Loading...
          </button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal Hapus Pemilik-->
  <!-- Modal + Pemilik-->
  <div id="modalKalkulator" class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p class="legend"><strong>Note:</strong> Setelah Input Form Tekan Enter Untuk Menghitung Lalu Simpan (<em>*</em>)</p>
          <form autocomplete="off" id="formKalkulator" name="formKalkulator" action="" method="POST">
            <input type="hidden" name="id" id="id" value="0">
            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="virtual">Virtual Account</label>
                <input type="number" class="form-control" id="virtual" name="virtual" readonly>
              </div>
              <div class="form-group col-md-8">
                <label for="nama">Penerima Jasa Layanan</label>
                <input type="text" class="form-control" id="nama" name="nama" style="text-transform:uppercase" readonly>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="alamat">Alamat</label>
                <input type="text" class="form-control" id="alamat" name="alamat" style="text-transform:uppercase" readonly>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="tarif_kk">Tarif Per KK<em>*</em></label>
                <input type="number" class="form-control" id="tarif_kk" name="tarif_kk" required>
              </div>
              <div class="form-group col-md-4">
                <label for="jml_kk">Jumlah KK<em>*</em></label>
                <input type="number" class="form-control" id="jml_kk" name="jml_kk" required>
              </div>
              <div class="form-group col-md-4">
                <label for="retribusi">RETRIBUSI</label>
                <input type="number" class="form-control" id="retribusi" name="retribusi" readonly>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="jml_jiwa_kk">Asumsi Jumlah Jiwa/KK<em>*</em></label>
                <input type="number" class="form-control" id="jml_jiwa_kk" name="jml_jiwa_kk" required>
              </div>
              <div class="form-group col-md-4">
                <label for="jml_seluruh_jiwa">Keseluruhan Jumlah Jiwa</label>
                <input type="number" class="form-control" id="jml_seluruh_jiwa" name="jml_seluruh_jiwa" readonly>
              </div>
              <div class="form-group col-md-4">
                <label for="timbulan_sampah_jiwa">Timbulan Sampah/Jiwa (0,54Kg)</label>
                <input type="tel" class="form-control" id="timbulan_sampah_jiwa" name="timbulan_sampah_jiwa" readonly>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="timbulan_sampah_hari">Timbulan Sampah/Hari (Kg)</label>
                <input type="number" class="form-control" id="timbulan_sampah_hari" name="timbulan_sampah_hari" readonly>
              </div>
              <div class="form-group col-md-4">
                <label for="kewajiban_pengelolaan">Kewajiban Pengelolaan 30%</label>
                <input type="number" class="form-control" id="kewajiban_pengelolaan" name="kewajiban_pengelolaan" readonly>
              </div>
              <div class="form-group col-md-4">
                <label for="jml_kewajiban_pengelolaan">Jumlah Kewajiban Pengelolaan (Kg)</label>
                <input type="tel" class="form-control" id="jml_kewajiban_pengelolaan" name="jml_kewajiban_pengelolaan" readonly>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="jml_timbulan_sampah">Jumlah Timbulan Sampah/Hari Setelah 30%</label>
                <input type="number" class="form-control" id="jml_timbulan_sampah" name="jml_timbulan_sampah" readonly>
              </div>
              <div class="form-group col-md-4">
                <label for="jml_hari">Jumlah Hari Dalam Satu Bulan</label>
                <input type="number" class="form-control" id="jml_hari" name="jml_hari" readonly>
              </div>
              <div class="form-group col-md-4">
                <label for="jml_timbulan_sampah_pengelolaan">Jumlah Timbulan Sampah/Bulan Setelah 30%</label>
                <input type="tel" class="form-control" id="jml_timbulan_sampah_pengelolaan" name="jml_timbulan_sampah_pengelolaan" readonly>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="konversi">Konversi Kg Kedalam Kubikasi</label>
                <input type="number" class="form-control" id="konversi" name="konversi" readonly>
              </div>
              <div class="form-group col-md-4">
                <label for="jml_kubikasi">Jumlah Kubikasi/Bulan</label>
                <input type="number" class="form-control" id="jml_kubikasi" name="jml_kubikasi" readonly>
              </div>
              <div class="form-group col-md-4">
                <label for="ambang_kubikasi">Ambang Batas Kubikasi Pengisian Truk</label>
                <input type="tel" class="form-control" id="ambang_kubikasi" name="ambang_kubikasi" readonly>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="asumsi_pengangkutan">Asumsi Jumlah Pelayanan Pengangkutan /Bulan</label>
                <input type="number" class="form-control" id="asumsi_pengangkutan" name="asumsi_pengangkutan" readonly>
              </div>
              <div class="form-group col-md-4">
                <label for="asumsi_jml_minggu">Asumsi Jumlah Minggu Dalam Satu Bulan</label>
                <input type="number" class="form-control" id="asumsi_jml_minggu" name="asumsi_jml_minggu" readonly>
              </div>
              <div class="form-group col-md-4">
                <label for="asumsi_jml_pelayanan">Asumsi Jumlah Pelayanan/Minggu</label>
                <input type="tel" class="form-control" id="asumsi_jml_pelayanan" name="asumsi_jml_pelayanan" readonly>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="ritasi">Ritasi/Hari</label>
                <input type="number" class="form-control" id="ritasi" name="ritasi" required>
              </div>
            </div>

          </form>
        </div>
        <div class="modal-footer">
          <button type="button" id="btnInsertKalkulator" class="btn btn-primary">Simpan</button>
          <button id="btnLoadingKalkulator" class="btn btn-primary" type="button" disabled>
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            Loading...
          </button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal + Pemilik-->
  <!-- Modal Kartu Pemilik-->
  <div id="modalKartu" class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12">
              <img src="assets/img/template-card.png" id="template" style="width: 90%; display: none" />
              <canvas id="background" width="1100" height="330" style="display: none;"></canvas>
              <canvas id="barcode" width="100" height="40" style="display: none;"></canvas>
              <canvas id="card" width="1100" height="330" style="display: block;"></canvas>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <input type="hidden" id="id_va_kartu">
          <button type="button" id="btnUnduhKartu" class="btn btn-danger">Unduh</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal Kartu Pemilik-->
  <!-- Modal Detail Kalkulator-->
  <div id="modalListKalkulator" class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" class="form-control" id="idpemilikkalkulator" name="idpemilikkalkulator">
          <div class="form-row">
            <div class="form-group col-md-12">
              <label for="virtual">Virtual Account</label>
              <input type="number" class="form-control" id="virtual" name="virtual" readonly>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label for="nama">Nama Penerima Jasa Layanan</label>
              <input type="text" class="form-control" id="nama" name="nama" style="text-transform:uppercase" readonly>
            </div>
            <div class="form-group col-md-6">
              <label for="alamat">Alamat</label>
              <input type="text" class="form-control" id="alamat" name="alamat" style="text-transform:uppercase" readonly>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-bordered" id="datakalkulator" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <th width="5%">No</th>
                  <th width="5%">Tarif/KK</th>
                  <th width="5%">Jumlah KK</th>
                  <th width="5%">Asumsi Jumlah Jiwa</th>
                  <th width="5%">Timbulan Sampah/Hari (Kg)</th>
                  <th width="5%">Jumlah Timbulan Sampah/Bulan Setelah 30%</th>
                  <th width="5%">Asumsi Jumlah Pelayanan Pengangkutan /Bulan</th>
                  <th width="5%">Tanggal</th>
                </tr>
              </thead>
              <tbody id="tampildata-kalkulator">

              </tbody>
            </table>
            </br>
            <div class="form-group col-md-4">
              <label for="tahunlayanan">Tahun Layanan</label>
              <select name="tahunlayanan" id="tahunlayanan" class="selectpicker form-control" onchange="handleSelectChange()">
                <option value="" selected>PILIH TAHUN LAYANAN</option>
                <option value="2020">2020</option>
                <option value="2021">2021</option>
                <option value="2022">2022</option>
                <option value="2023">2023</option>
                <option value="2024">2024</option>
                <option value="2025">2025</option>
              </select>
            </div>
            <div class="table-responsive">
              <table class="table table-bordered" id="dataPenimbangan" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th width="20%">Bulan</th>
                    <th width="80%">Jumlah Netto (Kg)</th>
                  </tr>
                </thead>
                <tbody id="tampildata-penimbangan">

                </tbody>
              </table>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal Detail Kalkulator-->
  <!--JavaScript-->
  <?php $this->load->view('template/code'); ?>
  <!--JavaScript-->

  <script src="https://unpkg.com/jsbarcode@latest/dist/JsBarcode.all.min.js"></script>

  <script>
    var oldExportAction = function (self, e, dt, button, config) {
        if (button[0].className.indexOf('buttons-excel') >= 0) {
            if ($.fn.dataTable.ext.buttons.excelHtml5.available(dt, config)) {
                $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt, button, config);
            }
            else {
                $.fn.dataTable.ext.buttons.excelFlash.action.call(self, e, dt, button, config);
            }
        } else if (button[0].className.indexOf('buttons-print') >= 0) {
            $.fn.dataTable.ext.buttons.print.action(e, dt, button, config);
        }
    };
    
    var newExportAction = function (e, dt, button, config) {
        var self = this;
        var oldStart = dt.settings()[0]._iDisplayStart;
    
        dt.one('preXhr', function (e, s, data) {
            // Just this once, load all data from the server...
            data.start = 0;
            data.length = 2147483647;
    
            dt.one('preDraw', function (e, settings) {
                // Call the original action function 
                oldExportAction(self, e, dt, button, config);
    
                dt.one('preXhr', function (e, s, data) {
                    // DataTables thinks the first item displayed is index 0, but we're not drawing that.
                    // Set the property to what it was before exporting.
                    settings._iDisplayStart = oldStart;
                    data.start = oldStart;
                });
    
                // Reload the grid with the original page. Otherwise, API functions like table.cell(this) don't work properly.
                setTimeout(dt.ajax.reload, 0);
    
                // Prevent rendering of the full data to the DOM
                return false;
            });
        });
    
        // Requery the server with the new one-time export settings
        dt.ajax.reload();
    };
    
    var buttonCommon = {
        exportOptions: {
            format: {
                body: function ( data, row, column, node ) {
                    let value = data;
                    
                    // skip html
                    // if (column === 16 || column === 17) value = '';
                    
                    // return just numeric
                    if (column === 5 ) {
                        value = data.replace(/[^0-9,]/g, '');
                    }
                    
                    if (column > 5 ) {
                        value = '';
                    }
                    
                    return value;
                }
            }
        }
    };
    
    var table;
    var tablekalkulator;
    var tablenetto;
    $(function() {
      table = $('#datapemilik').DataTable({
        processing: true,
        serverSide: true,
        'paging': true,
        'lengthChange': true,
        'ordering': false,
        'autoWidth': true,
        'ordering': false,
        "lengthMenu": [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, "All"] // change per page values here
        ],
        "pageLength": 10,
        pagingType: 'full_numbers',
        'dom': 'lBfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ],
        buttons: [
            $.extend( true, {}, buttonCommon, {
                extend: 'copyHtml5'
            } ),
            $.extend( true, {}, buttonCommon, {
                extend: 'excelHtml5',
                action: newExportAction
            } ),
            $.extend( true, {}, buttonCommon, {
                extend: 'pdfHtml5'
            } )
        ],
        "ajax": {
          'url': '<?= base_url() ?>wajibretribusi/tampilwr',
          "type": "POST"
        },
        'columns': [{
            data: 'no'
          },
          {
            data: 'virtual'
          },
          {
            data: 'nama'
          },
          {
            data: 'alamat'
          },
          {
            data: 'jenis'
          },
          {
            data: 'nominal',
            className: "text-right"
          },
          {
            data: 'tagihan',
            className: "text-center"
          },
          {
            data: 'edit',
            className: "text-center"
          },
          {
            data: 'delete',
            className: "text-center"
          },
          {
            data: 'cal',
            className: "text-center"
          },
          {
            data: 'kartu',
            className: "text-center"
          }
        ]
      })
    });
  </script>
  <script>
    // Mendapatkan elemen select
    var selectTahun = document.getElementById("tahunlayanan");

    function handleSelectChange() {
      var modalidpemilik = document.getElementById("idpemilikkalkulator").value;
      var selectedYear = selectTahun.value;
      console.log("Tahun yang dipilih: " + selectedYear + "-" + modalidpemilik);
      $('#dataPenimbangan').dataTable().fnDestroy();
      tablenetto = $('#dataPenimbangan').DataTable({
        processing: true,
        serverSide: true,
        searching: false,
        'paging': false,
        'lengthChange': false,
        'ordering': false,
        'autoWidth': false,
        'info': false,
        "ajax": {
          'url': '<?= base_url() ?>wajibretribusi/tampilnetto',
          "type": "POST",
          "data": function(data) {
            data.tahunlayanan = selectedYear;
            data.idpemilik = modalidpemilik;
          }
        },
        'columns': [{
            data: 'bulan'
          },
          {
            data: 'netto'
          },
        ]
      })
    }
  </script>
  <script>
    //modalinsertpemilik
    $('#btnAdd').click(function() {
      $("#btnInsert").show();
      $("#btnLoading").hide();
      $('#modalPemilik').modal('show');
      $('#modalPemilik').find('.modal-title').text('Tambah Data Penerima Jasa Layanan');
      $('#formPemilik').attr('action', '<?= base_url() ?>wajibretribusi/inputwr');
      $('#formPemilik')[0].reset();
    });
    //Action Insert/Update Pemilik
    $('#btnInsert').click(function() {
      var url = $('#formPemilik').attr('action');
      var data = $('#formPemilik').serialize();

      var nama = $('input[name=nama]');
      var alamat = $('input[name=alamat]');
      var email = $('input[name=email]');
      var telp = $('input[name=telpon]');
      var contact = $('input[name=cp]');
      var jabatan_cp = $('input[name=jabatan_cp]');
      var jenis = $('select[name=jenispemilik]');
      var namalembaga = $('input[name=nama_kelembagaan]');
      //var koordinat = $('input[name=koordinat]');
      var kecamatan = $('select[name=kecamatan]');
      var kelembagaan = $('select[name=jenis_kelembagaan]');
      var kode_layanan = $('select[name=kode_layanan]');
      var layanan_blud = $('select[name=layanan_blud]');
      var nominal = $('input[name=nominal]');
      var statuswr = $('select[name=statuswr]');

      var result = '';

      if (nama.val() == '') {
        alert("Nama Pemilik Belum Terisi!");
        $('#nama').focus();
        return false;
      } else {
        result += 1;
      }
      if (alamat.val() == '') {
        alert("Alamat Pemilik Belum Terisi!");
        $('#alamat').focus();
        return false;
      } else {
        result += 1;
      }
      if (email.val() == '') {
        alert("Email Pemilik Belum Terisi!");
        $('#email').focus();
        return false;
      } else {
        result += 1;
      }
      if (telp.val() == '') {
        alert("Telpon Pemilik Belum Terisi!");
        $('#telpon').focus();
        return false;
      } else {
        result += 1;
      }
      if (contact.val() == '') {
        alert("Nama Penanggung Jawab Belum Terisi!");
        $('#cp').focus();
        return false;
      } else {
        result += 1;
      }
      if (jabatan_cp.val() == '') {
        alert("Jabatan Penanggung Jawab Belum Terisi!");
        $('#jabatan_cp').focus();
        return false;
      } else {
        result += 1;
      }
      if (jenis.val() == '') {
        alert("Jenis Penerima Jasa Layanan Belum Dipilih!");
        $('#jenispemilik').focus();
        return false;
      } else {
        result += 1;
      }
      if (kecamatan.val() == '') {
        alert("Kecamatan Belum Dipilih!");
        $('#kecamatan').focus();
        return false;
      } else {
        result += 1;
      }
      if (kelembagaan.val() == '') {
        alert("Jenis Kelembagaan Belum Dipilih!");
        $('#jenis_kelembagaan').focus();
        return false;
      } else {
        result += 1;
      }
      if (namalembaga.val() == '') {
        alert("Nama Kelembagaan Belum Terisi!");
        $('#nama_kelembagaan').focus();
        return false;
      } else {
        result += 1;
      }
      if (kode_layanan.val() == '') {
        alert("Kode Layanan Belum Dipilih!");
        $('#kode_layanan').focus();
        return false;
      } else {
        result += 1;
      }
      if (layanan_blud.val() == '') {
        alert("Layanan BLUD Belum Dipilih!");
        $('#layanan_blud').focus();
        return false;
      } else {
        result += 1;
      }
      if (statuswr.val() == '') {
        alert("Status Penerima Jasa Layanan Belum Dipilih!");
        $('#statuswr').focus();
        return false;
      } else {
        result += 1;
      }

      if (result == '1111111111111') {
        $("#btnInsert").hide();
        $("#btnLoading").show();
        $.ajax({
          url: url,
          type: 'post',
          dataType: 'json',
          data: data,
          success: function(respon) {
            if (respon.success == false) {
              alert(respon.pesan);
              $("#btnInsert").show();
              $("#btnLoading").hide();
            } else {
              $('#modalPemilik').modal('hide');
              $('#formPemilik')[0].reset();
              $('.alert-success').html(respon.pesan).fadeIn().delay(2000).fadeOut('slow');
              table.ajax.reload();
            }
          }
        });
      }
    });
    //edit
    $('#tampildata').on('click', '.item-edit', function() {
      $("#btnInsert").show();
      $("#btnLoading").hide();
      $('#formPemilik')[0].reset();
      var id = $(this).attr('data');
      $('#modalPemilik').modal('show');
      $('#modalPemilik').find('.modal-title').text('Edit Data Penerima Jasa Layanan');
      $('#formPemilik').attr('action', '<?php echo base_url() ?>wajibretribusi/updatewr');
      $.ajax({
        url: '<?= base_url() ?>wajibretribusi/viewwr',
        type: 'get',
        dataType: 'json',
        data: {
          id: id
        },
        success: function(data) {
          $('input[name=kd_pemilik]').val(data.id);
          $('input[name=virtual]').val(data.idva);
          $('input[name=nama]').val(data.namapemilik);
          $('input[name=alamat]').val(data.alamat);
          $('input[name=email]').val(data.email);
          $('input[name=telpon]').val(data.telp);
          $('input[name=layanan_kk]').val(data.layanan_kk);
          $('input[name=layanan_lain]').val(data.layanan_lain);
          $('input[name=cp]').val(data.contactperson);
          $('input[name=jabatan_cp]').val(data.jabatan_cp);
          $('select[name=jenispemilik]').val(data.jenispemilik);
          $('input[name=koordinat]').val(data.koordinat);
          $('select[name=kode_layanan]').val(data.kode_layanan).trigger('change');
          $('select[name=layanan_blud]').val(data.layanan_blud).trigger('change');
          $('select[name=kecamatan]').val(data.kecamatan).trigger('change');
          $('select[name=jenis_kelembagaan]').val(data.jenis_kelembagaan).trigger('change');
          $('input[name=nama_kelembagaan]').val(data.nama_kelembagaan);
          $('input[name=nominal]').val(data.nominal);
          $('input[name=maxberat]').val(data.maxberat);
          $('input[name=maxritasi]').val(data.maxritasi);
          $('input[name=keringanantarif]').val(data.keringanantarif);
          $('select[name=blockportal]').val(data.blockportal).trigger('change');
          $('select[name=statuswr]').val(data.status).trigger('change');
          $('select[name=jenis_zona]').val(data.id_jenis_zona).trigger('change');
          $('input[name=id_jenis_zona]').val(data.id_jenis_zona);

          // jika jenis pemilik selain dlhk
          if (data.jenispemilik != 'DLHK') {
            $('#txt_jenis_zona').val(data.jenispemilik);
            $('#txt_jenis_zona').show();
            $('#jenis_zona').hide();
          } else {
            $('#txt_jenis_zona').val('');
            $('#txt_jenis_zona').hide();
            $('#jenis_zona').show();
          }
          // $('select[name=idtarifselect]').val(data.idtarif).trigger('change');
          // $('input[name=idtarif]').val(data.idtarif);
          $('input[name=jarak_tpa]').val(data.jarak);
        }
      });
    });
    //tagihan
    $('#tampildata').on('click', '.item-tagihan', function() {
      $("#btnInsertTagihan").show();
      $("#btnLoadingTagihan").hide();
      $('#formTagihan')[0].reset();
      var id = $(this).attr('data');
      $('#modalTagihan').modal('show');
      $('#modalTagihan').find('.modal-title').text('Register Pembayaran');
      $('#formTagihan').attr('action', '<?php echo base_url() ?>apijatim/registersingle');
      $.ajax({
        url: '<?= base_url() ?>wajibretribusi/viewwr',
        type: 'get',
        dataType: 'json',
        data: {
          id: id
        },
        success: function(data) {
          $('input[name=idva]').val(data.idva);
          $('input[name=va]').val(data.idva);
          $('input[name=namava]').val(data.namapemilik);
          $('input[name=alamatva]').val(data.alamat);
          $('input[name=jumlahtagihan]').val(data.nominal);
        }
      });
    });
    //Action Tagihan
    $('#btnInsertTagihan').click(function() {
      var url = $('#formTagihan').attr('action');
      var data = $('#formTagihan').serialize();

      var periode = $('input[name=periode]');
      var expired = $('input[name=expired]');

      var result = '';

      if (periode.val() == '') {
        alert("Periode Belum Terisi!");
        $('#periode').focus();
        return false;
      } else {
        result += 1;
      }
      if (expired.val() == '') {
        alert("Tanggal Maksimal Pembayaran Belum Terisi!");
        $('#expired').focus();
        return false;
      } else {
        result += 1;
      }

      if (result == '11') {
        $("#btnInsertTagihan").hide();
        $("#btnLoadingTagihan").show();
        $.ajax({
          url: url,
          type: 'post',
          dataType: 'json',
          data: data,
          success: function(respon) {
            if (respon.Status.IsError == false) {
              $('#modalTagihan').modal('hide');
              $('#formTagihan')[0].reset();
              $('.alert-success').html(respon.Status.ErrorDesc + ' Kirim Tagihan').fadeIn().delay(2000).fadeOut('slow');
              table.ajax.reload();

            } else {
              alert(respon.Status.ErrorDesc);
              $("#btnInsertTagihan").show();
              $("#btnLoadingTagihan").hide();
              //table.ajax.reload();
            }
          }
        });
      }
    });
    //hapus
    $('#tampildata').on('click', '.item-delete', function() {
      $("#btnDelete").show();
      $("#btnLoadingDelete").hide();
      var id = $(this).attr('data');
      $('#modalHapus').modal('show');
      $('#modalHapus').find('.modal-title').text('Konfirmasi Hapus Data Penerima Jasa Layanan');
      $('#modalHapus').find('.modal-isi').text('Yakin Menghapus Data Penerima Jasa Layanan Ini??');
      $('#btnDelete').unbind().click(function() {
        $.ajax({
          url: '<?php echo base_url() ?>wajibretribusi/deletewr',
          type: 'get',
          dataType: 'json',
          data: {
            id: id
          },
          success: function(respon) {
            $("#btnDelete").hide();
            $("#btnLoadingDelete").show();
            $('#modalHapus').modal('hide');
            $('.alert-success').html(respon.pesan).fadeIn().delay(2000).fadeOut('slow');
            table.ajax.reload();
          }
        });
      });
    });
    //kalkulator
    $('#tampildata').on('click', '.item-calculator', function() {
      $("#btnInsertKalkulator").show();
      $("#btnLoadingKalkulator").hide();
      $('#formKalkulator')[0].reset();
      var id = $(this).attr('data');
      $('#modalKalkulator').modal('show');
      $('#modalKalkulator').find('.modal-title').text('Kalkulator Penerima Jasa Layanan');
      $('#formKalkulator').attr('action', '<?php echo base_url() ?>wajibretribusi/updatekalkulator');
      $.ajax({
        url: '<?= base_url() ?>wajibretribusi/viewkalkulator',
        type: 'get',
        dataType: 'json',
        data: {
          id: id
        },
        success: function(data) {
          $('#modalKalkulator input[name=id]').val(data.id);
          $('#modalKalkulator input[name=virtual]').val(data.idva);
          $('#modalKalkulator input[name=nama]').val(data.namapemilik);
          $('#modalKalkulator input[name=alamat]').val(data.alamat);
          $('#modalKalkulator input[name=tarif_kk]').val(data.tarif_kk);
          $('#modalKalkulator input[name=jml_kk]').val(data.jml_kk);
          $('#modalKalkulator input[name=retribusi]').val(data.retribusi);
          $('#modalKalkulator input[name=jml_jiwa_kk]').val(data.jml_jiwa_kk);
          $('#modalKalkulator input[name=jml_seluruh_jiwa]').val(data.jml_seluruh_jiwa);
          $('#modalKalkulator input[name=timbulan_sampah_jiwa]').val(data.timbulan_sampah_jiwa);
          $('#modalKalkulator input[name=timbulan_sampah_hari]').val(data.timbulan_sampah_hari);
          $('#modalKalkulator input[name=kewajiban_pengelolaan]').val(data.kewajiban_pengelolaan);
          $('#modalKalkulator input[name=jml_kewajiban_pengelolaan]').val(data.jml_kewajiban_pengelolaan);
          $('#modalKalkulator input[name=jml_timbulan_sampah]').val(data.jml_timbulan_sampah);
          $('#modalKalkulator input[name=jml_hari]').val(data.jml_hari);
          $('#modalKalkulator input[name=jml_timbulan_sampah_pengelolaan]').val(data.jml_timbulan_sampah_pengelolaan);
          $('#modalKalkulator input[name=konversi]').val(data.konversi);
          $('#modalKalkulator input[name=jml_kubikasi]').val(data.jml_kubikasi);
          $('#modalKalkulator input[name=ambang_kubikasi]').val(data.ambang_kubikasi);
          $('#modalKalkulator input[name=asumsi_pengangkutan]').val(data.asumsi_pengangkutan);
          $('#modalKalkulator input[name=asumsi_jml_minggu]').val(data.asumsi_jml_minggu);
          $('#modalKalkulator input[name=asumsi_jml_pelayanan]').val(data.asumsi_jml_pelayanan);
          $('#modalKalkulator input[name=ritasi]').val(data.ritasi);
          //$('select[name=kode]').val(data.kode).trigger('change');

        }
      });
    });
    //update kalkulator
    $('#btnInsertKalkulator').click(function() {
      var url = $('#formKalkulator').attr('action');
      var data = $('#formKalkulator').serialize();

      var form = $("#formKalkulator")[0];
      var isValid = form.checkValidity();

      if (!isValid) {
        form.classList.add("was-validated");
      } else {
        $("#btnInsertKalkulator").hide();
        $("#btnLoadingKalkulator").show();
        $.ajax({
          url: url,
          type: 'post',
          dataType: 'json',
          data: data,
          success: function(respon) {
            if (respon.success == false) {
              alert(respon.pesan);
              $("#btnInsertKalkulator").show();
              $("#btnLoadingKalkulator").hide();
            } else {
              $('#modalKalkulator').modal('hide');
              $('#formKalkulator')[0].reset();
              $('.alert-success').html(respon.pesan).fadeIn().delay(2000).fadeOut('slow');
              table.ajax.reload();
            }
          }
        });
      }
    });

    function resetDataTable() {
      $('#tahunlayanan').selectpicker('val', '');
      $('#tahunlayanan').selectpicker('refresh');

      // Reset DataTable for dataPenimbangan
      if ($.fn.DataTable.isDataTable('#dataPenimbangan')) {
        $('#dataPenimbangan').DataTable().clear().destroy();
      }

      // Reset DataTable for datakalkulator
      if ($.fn.DataTable.isDataTable('#datakalkulator')) {
        $('#datakalkulator').DataTable().clear().destroy();
      }
    }

    //kalkulator list
    $('#tampildata').on('click', '.item-calculator-list', function() {


      $('#tahunlayanan').selectpicker('val', '');
      $('#tahunlayanan').selectpicker('refresh');

      var id = $(this).attr('data');
      var idpemilik = $(this).attr('dataidpemilik');
      var nama = $(this).attr('datanama');
      var alamat = $(this).attr('dataalamat');

      //$('#datakalkulator').dataTable().fnDestroy();
      resetDataTable()

      $('#modalListKalkulator').modal('show');
      $('#modalListKalkulator').find('.modal-title').text('List Perhitungan');

      $('#modalListKalkulator input[name=virtual]').val(id);
      $('#modalListKalkulator input[name=nama]').val(nama);
      $('#modalListKalkulator input[name=alamat]').val(alamat);
      $('#modalListKalkulator input[name=idpemilikkalkulator]').val(idpemilik);

      tablekalkulator = $('#datakalkulator').DataTable({
        processing: true,
        serverSide: true,
        'paging': true,
        'lengthChange': true,
        'ordering': false,
        'autoWidth': true,
        "ajax": {
          'url': '<?= base_url() ?>wajibretribusi/tampillistkalkulator',
          "type": "POST",
          "data": function(data) {
            data.idva = id;
          }
        },
        'columns': [{
            data: 'no'
          },
          {
            data: 'tarifkk'
          },
          {
            data: 'jml_kk'
          },
          {
            data: 'jml_jiwa_kk'
          },
          {
            data: 'timbulanhari'
          },
          {
            data: 'timbulanbulan'
          },
          {
            data: 'pelayananbulan'
          },
          {
            data: 'tgl',
            className: "text-center"
          }
        ]
      })
    });

    //print kartu
    $('#tampildata').on('click', '.item-kartu', function() {
      var id = $(this).attr('data');
      $('#modalKartu').modal('show');
      $('#modalKartu').find('.modal-title').text('Kartu');
      $.ajax({
        url: '<?= base_url() ?>wajibretribusi/viewwr',
        type: 'get',
        dataType: 'json',
        data: {
          id: id
        },
        success: function(data) {
          // console.log(data);                    
          $("#barcode").JsBarcode(data.idva, {
            width: 2,
            height: 70
          });
          $("#id_va_kartu").val(data.idva);

          const bg = document.getElementById('background');
          const bgctx = bg.getContext('2d');
          bgctx.drawImage(document.getElementById('template'), 20, 20, 1000, 300);

          const barcode = document.getElementById('barcode');
          const barcode_ctx = barcode.getContext('2d');

          const card = document.getElementById('card');
          const card_ctx = card.getContext('2d');

          card_ctx.drawImage(bg, 0, 0);
          card_ctx.drawImage(barcode, 650, 100);

          // Text Nama Pemilik
          let name_txt = data.namapemilik;
          let size_font = '27px';
          if (name_txt.length > 25) size_font = '15px';
          card_ctx.font = `bold ${size_font} Arial`;
          card_ctx.fillText(data.namapemilik, 120, 110);

          // Text VA
          card_ctx.font = `bold 20px Arial`;
          card_ctx.fillText(data.idva, 160, 193);

          // Text Alamat
          let size_font_alamat = '16px';
          if (data.alamat.length > 25) size_font_alamat = '11px';
          card_ctx.font = `bold ${size_font_alamat} Arial`;
          card_ctx.fillText(data.alamat, 95, 240);
        }
      });
    });

    $('#btnUnduhKartu').click(function() {
      let idva = $("#id_va_kartu").val();
      let barcode = document.getElementById('card');
      let image = barcode.toDataURL();

      // create temporary link  
      var tmpLink = document.createElement('a');
      tmpLink.download = idva + '.png'; // set the name of the download file 
      tmpLink.href = image;

      // temporarily add link to body and initiate the download  
      document.body.appendChild(tmpLink);
      tmpLink.click();
      document.body.removeChild(tmpLink);
    });

    Inputmask().mask("periode");
    Inputmask().mask("expired");

    function myFunction() {
      let text = document.getElementById("koordinat").value;
      var nameArr = text.split(',');
      alert(nameArr[0]);
      //document.getElementById("demo").innerHTML = "You wrote: " + text;
    }

    function distancea() {
      let text = document.getElementById("koordinat").value;
      var split = text.split(',');
      var lat1 = -7.548979;
      var lon1 = 112.763549;
      var lat2 = split[0];
      var lon2 = split[1];
      var R = 6371; // km (change this constant to get miles)
      var dLat = (lat2 - lat1) * Math.PI / 180;
      var dLon = (lon2 - lon1) * Math.PI / 180;
      var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
        Math.sin(dLon / 2) * Math.sin(dLon / 2);
      var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
      var d = R * c;
      if (d > 1) return Math.round(d) + "km";
      else if (d <= 1) return Math.round(d * 1000) + "m";
      alert(text);
      //return d;
    }

    function distance() {
      let text = document.getElementById("koordinat").value;
      var split = text.split(',');
      var lat1 = -7.548979;
      var lon1 = 112.763549;
      var lat2 = split[0];
      var lon2 = split[1];
      var unit = 'K';
      if ((lat1 == lat2) && (lon1 == lon2)) {
        return 0;
      } else {
        var radlat1 = Math.PI * lat1 / 180;
        var radlat2 = Math.PI * lat2 / 180;
        var theta = lon1 - lon2;
        var radtheta = Math.PI * theta / 180;
        var dist = Math.sin(radlat1) * Math.sin(radlat2) + Math.cos(radlat1) * Math.cos(radlat2) * Math.cos(radtheta);
        if (dist > 1) {
          dist = 1;
        }
        dist = Math.acos(dist);
        dist = dist * 180 / Math.PI;
        dist = dist * 60 * 1.1515;
        if (unit == "K") {
          dist = dist * 1.609344
        }
        if (unit == "N") {
          dist = dist * 0.8684
        }
        if (dist <= 10) {
          $('select[name="jenis_zona"]').val("1");
          $('input[name="id_jenis_zona"]').val("1");
        } else if (dist <= 20) {
          $('select[name="jenis_zona"]').val("2");
          $('input[name="id_jenis_zona"]').val("2");
        } else if (dist >= 20) {
          $('select[name="jenis_zona"]').val("3");
          $('input[name="id_jenis_zona"]').val("3");
        } else {
          $('select[name="jenis_zona"]').val("0");
          $('input[name="id_jenis_zona"]').val("0");
        }
        //alert(dist.toFixed(2));
        $('input[name="jarak_tpa"]').val(dist.toFixed(2));
      }
    }
  </script>
  <script>
    $(document).ready(function() {

      $("#jenispemilik").change(function() {
        let jenispemilik = $(this).val();

        // jika jenis pemilik selain dlhk
        if (jenispemilik != 'DLHK') {
          $('#txt_jenis_zona').val(jenispemilik);
          $('#txt_jenis_zona').show();
          $('#jenis_zona').hide();
        } else {
          $('#txt_jenis_zona').val('');
          $('#txt_jenis_zona').hide();
          $('#jenis_zona').show();
        }

      });

      $("#tarif_kk").change(function() {
        var tarifkk = parseFloat($("#tarif_kk").val());
        var jmlkk = parseFloat($("#jml_kk").val());
        var retribusi = (tarifkk * jmlkk);
        $('#modalKalkulator input[name=retribusi]').val(retribusi);
      });

      $("#jml_kk").change(function() {
        var tarifkk = parseFloat($("#tarif_kk").val());
        var jmlkk = parseFloat($("#jml_kk").val());
        var retribusi = (tarifkk * jmlkk);
        $('#modalKalkulator input[name=retribusi]').val(retribusi);

        var asumsijiwakk = parseFloat($("#jml_jiwa_kk").val());
        var seluruhjiwa = (asumsijiwakk * jmlkk);
        $('#modalKalkulator input[name=jml_seluruh_jiwa]').val(seluruhjiwa);

        var asumsijiwatimbulanjiwakk = parseFloat($("#timbulan_sampah_jiwa").val());
        var timbulansampahhari = (seluruhjiwa * asumsijiwatimbulanjiwakk);
        $('#modalKalkulator input[name=timbulan_sampah_hari]').val(timbulansampahhari);

        var kewajiban30 = parseFloat($("#kewajiban_pengelolaan").val());
        var jmlkewajibanpengelolaan = (kewajiban30 * timbulansampahhari);
        $('#modalKalkulator input[name=jml_kewajiban_pengelolaan]').val(jmlkewajibanpengelolaan);

        var timbulansampahhari30 = (timbulansampahhari - jmlkewajibanpengelolaan);
        $('#modalKalkulator input[name=jml_timbulan_sampah]').val(timbulansampahhari30);

        var jmlhari = parseFloat($("#jml_hari").val());
        var timbulansampahbulan30 = (timbulansampahhari30 * jmlhari);
        $('#modalKalkulator input[name=jml_timbulan_sampah_pengelolaan]').val(timbulansampahbulan30);

        var konversi = parseFloat($("#konversi").val());
        var jmlkubikasibulan = (timbulansampahbulan30 / konversi);
        $('#modalKalkulator input[name=jml_kubikasi]').val(jmlkubikasibulan);

        var ambangkubikasi = parseFloat($("#ambang_kubikasi").val());
        var jmlangkutbulan = (jmlkubikasibulan / ambangkubikasi);
        $('#modalKalkulator input[name=asumsi_pengangkutan]').val(jmlangkutbulan);

        var jmlminggu = parseFloat($("#asumsi_jml_minggu").val());
        var jmlpengangkutanminggu = (jmlangkutbulan / jmlminggu);
        $('#modalKalkulator input[name=asumsi_jml_pelayanan]').val(jmlpengangkutanminggu);

      });

      $("#jml_jiwa_kk").change(function() {
        var jmlkk = parseFloat($("#jml_kk").val());
        var asumsijiwakk = parseFloat($("#jml_jiwa_kk").val());
        var seluruhjiwa = (asumsijiwakk * jmlkk);
        $('#modalKalkulator input[name=jml_seluruh_jiwa]').val(seluruhjiwa);

        var asumsijiwatimbulanjiwakk = parseFloat($("#timbulan_sampah_jiwa").val());
        var timbulansampahhari = (seluruhjiwa * asumsijiwatimbulanjiwakk);
        $('#modalKalkulator input[name=timbulan_sampah_hari]').val(timbulansampahhari);


        var kewajiban30 = parseFloat($("#kewajiban_pengelolaan").val());
        var jmlkewajibanpengelolaan = (kewajiban30 * timbulansampahhari);
        $('#modalKalkulator input[name=jml_kewajiban_pengelolaan]').val(jmlkewajibanpengelolaan);

        var timbulansampahhari30 = (timbulansampahhari - jmlkewajibanpengelolaan);
        $('#modalKalkulator input[name=jml_timbulan_sampah]').val(timbulansampahhari30);

        var jmlhari = parseFloat($("#jml_hari").val());
        var timbulansampahbulan30 = (timbulansampahhari30 * jmlhari);
        $('#modalKalkulator input[name=jml_timbulan_sampah_pengelolaan]').val(timbulansampahbulan30);

        var konversi = parseFloat($("#konversi").val());
        var jmlkubikasibulan = (timbulansampahbulan30 / konversi);
        $('#modalKalkulator input[name=jml_kubikasi]').val(jmlkubikasibulan);

        var ambangkubikasi = parseFloat($("#ambang_kubikasi").val());
        var jmlangkutbulan = (jmlkubikasibulan / ambangkubikasi);
        $('#modalKalkulator input[name=asumsi_pengangkutan]').val(jmlangkutbulan);

        var jmlminggu = parseFloat($("#asumsi_jml_minggu").val());
        var jmlpengangkutanminggu = (jmlangkutbulan / jmlminggu);
        $('#modalKalkulator input[name=asumsi_jml_pelayanan]').val(jmlpengangkutanminggu);
      });

    });
  </script>

</body>

</html>