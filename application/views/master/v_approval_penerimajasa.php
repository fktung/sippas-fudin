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
          <!--<div class="mb-4">-->
          <!--  <button id="btnAdd" type="button" class="btn btn-primary btn-icon-split">-->
          <!--    <span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>-->
          <!--    <span class="text">Penerima Jasa Layanan</span>-->
          <!--  </button>-->
          <!--</div>-->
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
                      <th width="5%">Approval</th>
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
              <div class="form-group col-md-4">
                <label for="cp">Contact Person</label>
                <input type="text" class="form-control" id="cp" name="cp" style="text-transform:uppercase">
              </div>
              <div class="form-group col-md-4">
                <label for="jenispemilik">Jenis Penerima Jasa Layanan</label>
                <select name="jenispemilik" id="jenispemilik" class="form-control">
                  <option value="" selected>PILIH JENIS PENERIMA JASA LAYANAN</option>
                  <option value="DLHK">DLHK</option>
                  <option value="SWASTA">SWASTA</option>
                  <option value="PEMBEBASAN TARIF">Pembebasan Tarif</option>
                  <option value="OPERASIONAL TPA (RESIDU TPA)">Operasional TPA (Residu TPA)</option>
                </select>
              </div>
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
            </div>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="kode">Kode</label>
                <select name="kode" id="kode" class="selectpicker form-control" data-live-search="true">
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
              <div class="form-group col-md-4">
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
                <label for="statuswr">Status Jasa Layanan</label>
                <select name="statuswr" id="statuswr" class="selectpicker form-control" data-live-search="true">
                  <option value="" selected>PILIH STATUS LAYANAN</option>
                  <option value="NONTITIKANGKUT">NON TITIK ANGKUT</option>
                  <option value="TITIKANGKUT">TITIK ANGKUT</option>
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
              <div class="form-group col-md-4">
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
              <div class="form-group col-md-4">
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
                <label for="koordinat">Tarif Angkutan</label>
                <input type="hidden" class="form-control" id="idtarif" name="idtarif">
                <select name="idtarifselect" id="idtarifselect" class="form-control" disabled>
                    <?php
                    foreach ($tarif as $tar) { ?>
                      <option value="<?= $tar->id; ?>"><?= $tar->namatarif ?> Rp <?= $tar->tarif ?></option>
                    <?php } ?>
                </select>
              </div>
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
    <!-- Modal Approval-->
  <div id="modalApproval" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Approval Penerima Jasa Layanan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form autocomplete="off" id="formApproval" name="formApproval" action="" method="POST">
            <input type="hidden" name="id_approval" id="id_approval" value="0">
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="flagproses">PERSETUJUAN</label>
                <select name="flagproses" id="flagproses" class="form-control">
                  <option value="0">PENDING</option>
                  <option value="1">SETUJU</option>
                </select>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" id="btnInsertApproval" class="btn btn-primary">Simpan</button>
          <button id="btnLoadingApproval" class="btn btn-primary" type="button" disabled>
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            Loading...
          </button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal Approval-->
  <!--JavaScript-->
  <?php $this->load->view('template/code'); ?>
  <!--JavaScript-->
  <script>
    var table;
    $(function() {
      table = $('#datapemilik').DataTable({
        processing: true,
        serverSide: true,
        'paging': true,
        'lengthChange': true,
        'ordering': false,
        'autoWidth': true,
        'ordering': false,
        "ajax": {
          'url': '<?= base_url() ?>approvaljasalayanan/tampilwr',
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
            data: 'approval',
            className: "text-center"
          }
        ]
      })
    });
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
      var jenis = $('select[name=jenispemilik]');
      //var koordinat = $('input[name=koordinat]');
      var kecamatan = $('select[name=kecamatan]');
      var kode = $('select[name=kode]');
      var bidang = $('select[name=bidang]');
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
        alert("Contact Person Belum Terisi!");
        $('#cp').focus();
        return false;
      } else {
        result += 1;
      }
      if (jenis.val() == '') {
        alert("Jenis Pemilik Belum Dipilih!");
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
      if (kode.val() == '') {
        alert("Kode Belum Dipilih!");
        $('#kode').focus();
        return false;
      } else {
        result += 1;
      }
      if (bidang.val() == '') {
        alert("Bidang Belum Dipilih!");
        $('#bidang').focus();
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

      if (result == '1111111111') {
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
          $('input[name=cp]').val(data.contactperson);
          $('select[name=jenispemilik]').val(data.jenispemilik);
          $('input[name=koordinat]').val(data.koordinat);
          $('select[name=kode]').val(data.kode).trigger('change');
          $('select[name=bidang]').val(data.bidang).trigger('change');
          $('select[name=kecamatan]').val(data.kecamatan).trigger('change');
          $('input[name=nominal]').val(data.nominal);
          $('input[name=maxberat]').val(data.maxberat);
          $('input[name=maxritasi]').val(data.maxritasi);
          $('input[name=keringanantarif]').val(data.keringanantarif);
          $('select[name=blockportal]').val(data.blockportal).trigger('change');
          $('select[name=statuswr]').val(data.status).trigger('change');
          $('select[name=idtarifselect]').val(data.idtarif).trigger('change');
          $('input[name=idtarif]').val(data.idtarif);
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
    //approval
    $('#tampildata').on('click', '.item-approval', function() {
      $("#btnInsertApproval").show();
      $("#btnLoadingApproval").hide();
      $('#formApproval')[0].reset();
      var id = $(this).attr('data');
      $('#modalApproval').modal('show');
      $('#formApproval').find('.modal-title').text('Approval Penerima Jasa Layanan');
      $('#formApproval').attr('action', '<?php echo base_url() ?>approvaljasalayanan/updatestatus');
      $('#modalApproval input[name=id_approval]').val(id);
    //   $.ajax({
    //     url: '<?= base_url() ?>Approvaltruck/viewtruck',
    //     type: 'get',
    //     dataType: 'json',
    //     data: {
    //       id: id
    //     },
    //     success: function(data) {
    //       $('input[name=id_truck]').val(data.idtruck);
    //       $('select[name=statustruck]').val(data.statustruck);

    //     }
    //   });
    });
    //Action Approval
    $('#btnInsertApproval').click(function() {
      var url = $('#formApproval').attr('action');
      var data = $('#formApproval').serialize();

      var status = $('select[name=flagproses]');

      var result = '';

      if (status.val() == '') {
        alert("Status Belum Dipilih!");
        $('#flagproses').focus();
        return false;
      } else {
        result += 1;
      }

      if (result == '1') {
        $("#btnInsertApproval").hide();
        $("#btnLoadingApproval").show();
        $.ajax({
          url: url,
          type: 'post',
          dataType: 'json',
          data: data,
          success: function(respon) {
            $('#modalApproval').modal('hide');
            $('#formApproval')[0].reset();
            if (respon.type == 'add') {
              var type = "Input";
            } else if (respon.type == 'update') {
              var type = "Ubah";
            }
            $('.alert-success').html('Berhasil ' + type + ' Status Penerima Jasa Layanan').fadeIn().delay(2000).fadeOut('slow');
            table.ajax.reload();
          }
        });
      }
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
    	var dLat = (lat2-lat1) * Math.PI / 180;
    	var dLon = (lon2-lon1) * Math.PI / 180;
    	var a = Math.sin(dLat/2) * Math.sin(dLat/2) +
    		Math.cos(lat1 * Math.PI / 180 ) * Math.cos(lat2 * Math.PI / 180 ) *
    		Math.sin(dLon/2) * Math.sin(dLon/2);
    	var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    	var d = R * c;
    	if (d>1) return Math.round(d)+"km";
    	else if (d<=1) return Math.round(d*1000)+"m";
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
    }
    else {
        var radlat1 = Math.PI * lat1/180;
        var radlat2 = Math.PI * lat2/180;
        var theta = lon1-lon2;
        var radtheta = Math.PI * theta/180;
        var dist = Math.sin(radlat1) * Math.sin(radlat2) + Math.cos(radlat1) * Math.cos(radlat2) * Math.cos(radtheta);
        if (dist > 1) {
            dist = 1;
        }
        dist = Math.acos(dist);
        dist = dist * 180/Math.PI;
        dist = dist * 60 * 1.1515;
        if (unit=="K") { dist = dist * 1.609344 }
        if (unit=="N") { dist = dist * 0.8684 }
        if(dist<=10){
            $('select[name="idtarifselect"]').val("1");
            $('input[name="idtarif"]').val("1");
        }else if(dist<=20){
            $('select[name="idtarifselect"]').val("2");
            $('input[name="idtarif"]').val("2");
        }else if(dist>=20){
            $('select[name="idtarifselect"]').val("3");
            $('input[name="idtarif"]').val("3");
        }else{
            $('select[name="idtarifselect"]').val("0");
            $('input[name="idtarif"]').val("0");
        }
        //alert(dist.toFixed(2));
        $('input[name="jarak_tpa"]').val(dist.toFixed(2));
    }
}
    
    
  </script>
  <script>
    $(document).ready(function() {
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