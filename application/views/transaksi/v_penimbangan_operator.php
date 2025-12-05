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
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <div class="container-fluid">

          <!-- Content Row -->
          <div class="row justify-content-center">

          </div>



          <div class="row justify-content-center">
            <div class="card-body col-lg-5">
              <div class="card p-3">
                <div class="d-flex align-items-center" style="margin-left: auto;margin-right: auto;">
                  <div>
                    <h2 class="m-0" id="indikator">
                      INDIKATOR BERAT MASUK :
                    </h2>
                  </div>

                </div>
              </div>
            </div>

          </div>
          <!-- Content Row -->

          <div class="row">
            <div class="col-lg-12">
              <div class="alert alert-success" role="alert" style="display : none;"></div>
            </div>
          </div>

          <div class="row">

            <!-- Content Column 1 -->
            <div class="col-lg-6 mb-4">
              <!-- RFID -->
              <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fa fa-address-card"></i>
                    <span> RFID / Kode</span>
                  </h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                  <div class="row justify-content-center">
                    <h2 id="uuid"></h2>
                  </div>
                </div>
              </div>

              <!-- Data Truck -->
              <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fa fa-truck"></i>
                    <span> Data Truck</span>
                  </h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                  <div class="form-group row">
                    <label for="nolambung" class="col-sm-4 col-form-label">Nomor Lambung</label>
                    <div class="col-sm-8">
                      <input type="text" readonly class="form-control-plaintext" id="nolambung" name="nolambung">
                    </div>
                  </div>
                  <hr>
                  <div class="form-group row">
                    <label for="nopol" class="col-sm-4 col-form-label">Nomor Polisi</label>
                    <div class="col-sm-8">
                      <input type="text" readonly class="form-control-plaintext" id="nopol" name="nopol">
                    </div>
                  </div>
                  <hr>
                  <div class="form-group row">
                    <label for="wajibretribusi" class="col-sm-4 col-form-label">Penerima Jasa Layanan</label>
                    <div class="col-sm-8">
                      <button id="btnAddLokasi" type="button" class="btn btn-primary btn-icon-split">
                        <span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>
                        <span class="text">Titik Lokasi</span>
                      </button>
                      <br>
                      <ul class="list-group">

                      </ul>
                    </div>
                  </div>
                  <hr>
                  <div class="form-group row">
                    <label for="nmsopir" class="col-sm-4 col-form-label">Nama Pengemudi</label>
                    <div class="col-sm-8">
                      <input type="text" readonly class="form-control-plaintext" id="nmsopir" name="nmsopir">
                    </div>
                  </div>
                  <hr>
                  <div class="form-group row">
                    <label for="sisatonase" class="col-sm-4 col-form-label">Sisa Tonase (Kg)</label>
                    <div class="col-sm-8">
                      <input type="text" readonly class="form-control-plaintext" id="sisatonase" name="sisatonase">
                      <label for="infotonase" class="col-sm-4 col-form-label classInfo"></label>
                    </div>
                  </div>
                  <hr>
                  <div class="form-group row">
                    <label for="sisatonase" class="col-sm-4 col-form-label">Sisa Ritasi</label>
                    <div class="col-sm-8">
                      <input type="text" readonly class="form-control-plaintext" id="sisaritasi" name="sisaritasi">
                      <label for="inforitasi" class="col-sm-4 col-form-label classInfoRitasi"></label>
                    </div>
                  </div>
                  <hr>
                  <div class="form-group row">
                    <label for="filterpembuangan" class="col-sm-4 col-form-label">Lokasi Pembuangan</label>
                    <div class="col-sm-8">
                      <select class="selectpicker form-control" data-live-search="true" width="100%" name="filterpembuangan" id="filterpembuangan">
                        <option selected="selected" value="">Pilih Lokasi Pembuangan</option>
                        <?php
                        foreach ($pembuangan as $data) { ?>
                          <option value="<?= $data->pembuangan_nama ?>"><?= $data->pembuangan_nama; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                  <hr>
                  <div class="form-group row">
                    <label for="keterangan" class="col-sm-4 col-form-label">Keterangan contoh : sopir-jenistruk-nolambung-plat</label>
                    <div class="col-sm-8">
                      <input type="text" class="form-control-plaintext" id="note" name="note">
                    </div>
                  </div>
                </div>
              </div>

            </div>

            <div class="col-lg-6 mb-4">

              <!-- Foto -->
              <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fa fa-camera"></i>
                    <span> Foto Truck</span>
                  </h6>
                </div>
                <!-- Card Body -->
                <center>
                  <div id="my_camera">
                    <!-- <center>
                    <img src="<?= base_url('assets/img/noimage.png'); ?>" width="40%" style="margin-top:5px;">
                  </center> -->
                  </div>
                </center>
                <center>
                  <div id="my_camera1">
                    <center>
                      <img id="gbr" name="gbr" src="" width="390px" height="290px" style="margin-top:15px;margin-bottom:10px;">
                    </center>
                  </div>
                </center>
                <button id="btn_take" type="button" class="btn btn-primary" onClick="take_snapshot()" style="margin:5px;">
                  <span class="icon text-white-50"><i class="fas fa-fw fa-camera"></i>lo</span>
                  <span class="text">AMBIL GAMBAR</span>
                </button>
                <button id="btn_remove" type="button" class="btn btn-primary" onClick="removecam()" style="margin:5px;">
                  <span class="icon text-white-50"><i class="fas fa-fw fa-trash"></i></span>
                  <span class="text">HAPUS GAMBAR</span>
                </button>

              </div>

              <!-- Timbangan -->
              <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fa fa-balance-scale"></i>
                    <span> Hasil Timbangan</span>
                  </h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                  <center>
                    <h2 id="indikatortimbangan"></h2>
                  </center>
                </div>
              </div>


            </div>


          </div>

          <div class="row">
            <div class="col-lg-12 mb-4">
              <div class="row justify-content-center">
                <form autocomplete="off" id="formsimpan" action="" method="POST" enctype="multipart/form-data">
                  <input type="hidden" class="form-control" id="image" name="image">
                  <input type="hidden" class="form-control" id="kd_pemilik" name="kd_pemilik">
                  <input type="hidden" class="form-control" id="nolambung1" name="nolambung1">
                  <input type="hidden" class="form-control" id="rfid" name="rfid">
                  <input type="hidden" class="form-control" id="idpemilik" name="idpemilik">
                  <input type="hidden" class="form-control" id="idtruck" name="idtruck">
                  <input type="hidden" class="form-control" id="tonasemasuk" name="tonasemasuk">
                  <input type="hidden" class="form-control" id="tonasekeluar" name="tonasekeluar">
                  <input type="hidden" class="form-control" id="tglmasuk" name="tglmasuk">
                  <input type="hidden" class="form-control" id="ipaddressportal" name="ipaddressportal">
                  <input type="hidden" class="form-control" id="maxberat" name="maxberat">
                  <input type="hidden" class="form-control" id="maxritasi" name="maxritasi">
                  <input type="hidden" class="form-control" id="blockportal" name="blockportal">
                  <input type="hidden" class="form-control" id="jenis" name="jenis">
                  <input type="hidden" class="form-control" id="lokasisorting" name="lokasisorting">
                  <input type="hidden" class="form-control" id="keterangan" name="keterangan">
                  <input type="button" id="btnCari" value="Cari Penimbangan" class="btn btn-success" />
                  <input type="button" id="btnSimpan" value="Simpan & Buka Portal" class="btn btn-primary" />
                </form>
              </div>
            </div>
          </div>

        </div>

      </div>
      <!-- End of Main Content -->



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
  <!-- Modal + Tagihan Insidentil-->
  <div id="modalLokasi" class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="alert alert-success" role="alert" style="display : none;"></div>
        <div class="modal-body">
          <form autocomplete="off" id="formLokasi" name="formLokasi" action="" method="POST">
            <input type="hidden" id="vapemilik" name="vapemilik">
            <input type="hidden" id="username" name="username">
            <input type="hidden" id="nolambung2" name="nolambung2">
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="titikangkut">Titik Angkut</label>
                <input type="text" class="form-control" id="titikangkut" name="titikangkut" readonly>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="checkin">Check In</label>
                <input type="text" class="form-control" id="checkin" name="checkin" data-inputmask="'alias': 'datetime', 'inputFormat': 'dd-mm-yyyy HH:MM'">
              </div>
              <div class="form-group col-md-6">
                <label for="checkout">Check Out</label>
                <input type="text" class="form-control" id="checkout" name="checkout" data-inputmask="'alias': 'datetime', 'inputFormat': 'dd-mm-yyyy HH:MM'">
              </div>
            </div>

          </form>
        </div>
        <div class="modal-footer">
          <button type="button" id="btnInsertLokasi" class="btn btn-primary">Kirim</button>
          <button id="btnLoadingLokasi" class="btn btn-primary" type="button" disabled>
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            Loading...
          </button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
        <div class="modal-body">
          <div class="table-responsive">
            <table class="table table-bordered" id="dataLokasi" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <th width="5%">No</th>
                  <th width="50%">Nama</th>
                  <th width="40%">Alamat</th>
                  <th width="5%">Pilih</th>
                </tr>
              </thead>
              <tbody id="tampildataLokasi">

              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal + Tagihan Insidentil-->

  <!--JavaScript-->
  <?php $this->load->view('template/code'); ?>
  <!--JavaScript-->
  <script type="text/javascript">
    $("#gbr").hide();
    $("#btn_remove").hide();
    $("#btnSimpan").prop('disabled', true);
    
    $('#note').keyup(function(){
       //alert($('#note').val());
       $('[name="keterangan"]').val($('#note').val());
    });

    function take_snapshot() {
      var ipcam = 'https://' + $("#ipaddressportal").val();
      $.ajax({
        url: ipcam + '/portal/camera.php',
        success: function(respon) {
          $("#gbr").attr('src', respon);
          $('[name="image"]').val(respon);
          $("#my_camera").hide();
          $("#my_camera1").show();
          $("#gbr").show();
          $("#btn_remove").show();
          $("#btn_take").hide();
        }
      });

    }

    function removecam() {
      //alert('aaa');
      $("#my_camera").show();
      $("#my_camera1").hide();
      $("#gbr").hide();
      $('[name="image"]').val('');
      $("#btn_remove").hide();
      $("#btn_take").show();
    }

    var table = $('#dataLokasi').DataTable();
    setInterval(function() {
      var ipaddress = 'https://<?php echo ($timbangan->ipaddressportal); ?>';
      $.ajax({
        url: ipaddress + '/portal/timbangan.php',
        success: function(respon) {
          document.getElementById("indikator").innerHTML = "INDIKATOR BERAT : " + respon + " Kg";
          document.getElementById("indikatortimbangan").innerHTML = respon + " Kg";
          $('[name="tonasemasuk"]').val(respon);
          var sisatonase = parseInt($('[name="sisatonase"]').val());
          var netto = parseInt(respon) - parseInt($('[name="tonasekeluar"]').val());
          if ((sisatonase < netto) && ($('#blockportal').val() == "TUTUP")) { //jika sisa tonase lebih kecil dari berat masuk

            $(".classInfo").text('Tonase melebihi kuota maksimal dalam 1 bulan');
            //$("#btnSimpan").prop("disabled", true);
            //$("#btnSimpan").hide();
          } else {
            $(".classInfo").text('');
            //$("#btnSimpan").prop("disabled", false);
            $("#btnSimpan").show();
          }
        }
      });
      /*
      $.ajax({
        url: '<?= base_url() ?>penimbangan/getindikator',
        type: 'post',
        dataType: 'json',
        success: function(respon) {
          document.getElementById("indikator").innerHTML = "INDIKATOR BERAT MASUK : " + respon.berat + " Kg";
          document.getElementById("indikatortimbangan").innerHTML = respon.berat + " Kg";
          $('[name="tonasemasuk"]').val(respon.berat);
          var sisatonase = parseInt($('[name="sisatonase"]').val());
          var netto = parseInt(respon.berat) - parseInt($('[name="tonasekeluar"]').val());console.log(sisatonase,netto);
          if ((sisatonase<netto) && ($('#blockportal').val()=="TUTUP")) { //jika sisa tonase lebih kecil dari berat masuk
            $(".classInfo").text('Tonase melebihi kuota maksimal dalam 1 bulan');
            //$("#btnSimpan").prop('disabled', true);
          }else{
            $(".classInfo").text('');
            //$("#btnSimpan").prop('disabled', false);
          }
        }
      });*/
    }, 2000);

    $('#btnCari').click(function() {
      $("#btnSimpan").prop("disabled", false);
      $("#btnCari").prop('disabled', true);
      $('.list-group').empty();
      $.ajax({
        url: '<?= base_url() ?>penimbangan/getuuid',
        type: 'post',
        dataType: 'json',
        success: function(respon) {
          var uuid = respon.uuid;
          document.getElementById("uuid").innerHTML = respon.uuid;
          $('[name="tglmasuk"]').val(respon.tgl_masuk);
          $('[name="ipaddressportal"]').val(respon.ipaddressportal);

          $.ajax({
            url: '<?= base_url() ?>penimbangan/get_detailuuid',
            type: 'get',
            dataType: 'json',
            data: {
              id: uuid
            },
            success: function(data) {
		$("#btnCari").prop('disabled', false);
              $('[name="kd_pemilik"]').val(data.idpemilik);
              $('[name="nolambung"]').val(data.nolambung);
              $('[name="nopol"]').val(data.nopol);
              $('[name="sopir"]').val(data.sopir);
              $('[name="nmsopir"]').val(data.sopir);
              $('[name="jenis"]').val(data.jenispemilik);
              $('[name="username"]').val(data.username);

              $('[name="nolambung1"]').val(data.nolambung);
              $('[name="rfid"]').val(data.uuid);
              $('[name="idpemilik"]').val(data.idpemilik);
              $('[name="idtruck"]').val(data.idtruck);
              $('[name="tonasekeluar"]').val(data.beratkosong);
              $('[name="nolambung2"]').val(data.nolambung);
              $('[name="maxberat"]').val(data.maxberat);
              $('[name="maxritasi"]').val(data.maxritasi);
              $('[name="blockportal"]').val(data.blockportal);


              getpemakaiantonase(data.uuid);
              getpemakaianritasi(data.uuid);
              listlokasi(data.nolambung || '-');

              var idtruck = data.idtruck;
              table.destroy();
              table = $('#dataLokasi').DataTable({
                processing: true,
                serverSide: true,
                'paging': true,
                'lengthChange': true,
                'ordering': false,
                'autoWidth': true,
                'ordering': false,
                "ajax": {
                  'url': '<?= base_url() ?>penimbangan/tampilTrayek',
                  "type": "POST",
                  "data": function(data) {
                    data.idtruck = idtruck;
                  }
                },
                'columns': [{
                    data: 'no'
                  },
                  {
                    data: 'nama'
                  },
                  {
                    data: 'alamat'
                  },
                  {
                    data: 'pilih',
                    className: "text-center"
                  }
                ]
              });

              $('#uuid').val("");

            },
	    error: function(err) {
		$("#btnCari").prop('disabled', false);
	    }
          });

        },
	error: function(err) {
		$("#btnCari").prop('disabled', false);
	}
      });
    });

    function getpemakaiantonase(rfid) {
      console.log(rfid);
      $.ajax({
        url: "<?php echo base_url(); ?>/penimbangan/get_pemakaiantonase?id=" + rfid,
        method: "GET",
        dataType: 'json',
        success: function(data) {
          var maxberat = $("#maxberat").val(); //maks berat per wr
          var totalnetto = data.totalnetto; //pemakaian berat netto per bln
          var sisatonase = maxberat - totalnetto;
          $("#sisatonase").val(sisatonase);
          /* diremark dulu karena menggunakan ritasi
          if(sisatonase<0){
            $(".classInfo").text('Tonase melebihi kuota maksimal dalam 1 bulan');
            $("#btnSimpan").prop('disabled', true);
          }else{
            $(".classInfo").text('');
            $("#btnSimpan").prop('disabled', false);
          }*/
        }
      });
    }

    function getpemakaianritasi(rfid) {
      console.log(rfid);
      $.ajax({
        url: "<?php echo base_url(); ?>/penimbangan/get_pemakaianritasi?id=" + rfid,
        method: "GET",
        dataType: 'json',
        success: function(data) {
          var maxritasi = $("#maxritasi").val(); //maks berat per wr
          var totalnetto = data.totalritasi; //pemakaian berat netto per bln
          var sisaritasi = maxritasi - totalnetto;
          $("#sisaritasi").val(sisaritasi);
          if (sisaritasi <= 0) {
            $(".classInfoRitasi").text('Ritasi melebihi kuota maksimal dalam 1 bulan');
            //$("#btnSimpan").prop("disabled", true);
            $("#btnSimpan").hide();
          } else {
            $(".classInfoRitasi").text('');
            //$("#btnSimpan").prop("disabled", false);
            $("#btnSimpan").show();
          }
        }
      });
    }

    function listlokasi(nolambung) {
      $.ajax({
        url: "<?php echo base_url(); ?>/penimbangan/getChecklog/" + nolambung,
        method: "POST",
        dataType: 'json',
        success: function(data) {
          var html = '';
          var i;

          for (i = 0; i < data.length; i++) {
            //html += '<option>'+data[i].namapemilik+'</option>';
            html += '<li class=list-group-item>' + data[i].hasil + '</li>';
          }
          //$('#tipe').append(html);
          //$('#tmp_tipe').html('<select class="form-control" readonly>'+html+'</select>');
          $('.list-group').append(html);
        }
      });
    }

    $('#filterpembuangan').change(function() {
      //alert(this.value);
      $('[name="lokasisorting"]').val(this.value);
      //console.log($(this).val());
    });
    
    $('#note').blur(function(){
      $('#keterangan').val($('#note').val());
    });

    //modal insert checkin checkout
    $('#btnAddLokasi').click(function() {
      $("#btnInsertLokasi").show();
      $("#btnLoadingLokasi").hide();
      $('#modalLokasi').modal('show');
      $('#modalLokasi').find('.modal-title').text('Input CheckIn dan Checkout');
      $('#formLokasi').attr('action', '<?= base_url() ?>penimbangan/addlokasi');
    });

    //Action insert checkin checkout
    $('#btnInsertLokasi').click(function() {
      var url = $('#formLokasi').attr('action');
      var data = $('#formLokasi').serialize();

      var checkin = $('input[name=checkin]');
      var checkout = $('input[name=checkout]');
      var lambung = $('input[name=nolambung2]').val();

      var result = '';
      console.log(url);

      if (checkin.val() == '') {
        alert("Tanggal dan Waktu Checkin Belum Terisi!");
        $('#checkin').focus();
        return false;
      } else {
        result += 1;
      }
      if (checkout.val() == '') {
        alert("Tanggal dan Waktu Checkin  Belum Terisi!");
        $('#checkout').focus();
        return false;
      } else {
        result += 1;
      }

      if (result == '11') {
        $("#btnInsertLokasi").hide();
        $("#btnLoadingLokasi").show();
        $.ajax({
          url: url,
          type: 'post',
          dataType: 'json',
          data: data,
          success: function(response) {
            $("#btnInsertLokasi").show();
            $("#btnLoadingLokasi").hide();
            $('input[name=checkin]').val('');
            $('input[name=checkout]').val('');
            $('.list-group').empty();
            listlokasi(lambung || '-');
          }
        });
      }
    });
  </script>

  <script>
    //BTNSIMPAN
    $('#btnSimpan').click(function() {
      var url = '<?= base_url() ?>penimbangan/inputpenimbangan';
      // Webcam.snap(function(data_uri) {
      //   //image = data_uri;
      //   $('[name="image"]').val(data_uri);
      // });

      var data = $('#formsimpan').serialize();

      var tgl = $('input[name=tglmasuk]');
      var berat = $('input[name=tonasemasuk]');
      var image = $('input[name=image]');
      var sorting = $('select[name=filterpembuangan]');
      var result = '';



      if (tgl.val() == '0000-00-00 00:00:00') {
        alert("Belum Ada Truck Masuk");
        return false;
      } else {
        result += 1;
      }
      if (image.val() == '') {
        alert("Lakukan Ambil Gambar Terlebih Dahulu");
        return false;
      } else {
        result += 1;
      }
      if (sorting.val() == '') {
        alert("Sorting Sampah Belum Dipilih");
        return false;
      } else {
        result += 1;
      }

      if (result == '111') {
        $.ajax({
          url: url,
          type: 'post',
          dataType: 'json',
          data: data,
          success: function(respon) {
            console.log(respon);
            if (respon.success == false) {
              alert(respon.pesan);
              $("#btnSimpan").prop('disabled', false);
            } else {
              $('.alert-success').html(respon.pesan).fadeIn().delay(2000).fadeOut('slow');
              $('.list-group').empty();
              $('[name="kd_pemilik"]').val("");
              $('[name="nolambung"]').val("");
              $('[name="nopol"]').val("");
              $('[name="sopir"]').val("");
              $('[name="jenis"]').val("");
              $('[name="nolambung1"]').val("");
              $('[name="rfid"]').val("0");
              $('[name="idpemilik"]').val("");
              $('[name="idtruck"]').val("");
              $('[name="tonasekeluar"]').val("");
              $('[name="sisatonase"]').val("");
              $('[name="sisaritasi"]').val("");
              $(".classInfo").text('');
              $(".classInfoRitasi").text('');
              $('[name="nmsopir"]').val("");
              $('[name="lokasisorting"]').val("");
              $('[name="tglmasuk"]').val("0000-00-00 00:00:00");
              document.getElementById("uuid").innerHTML = "";
              $("#my_camera").show();
              $("#my_camera1").hide();
              $("#gbr").hide();
              $('[name="image"]').val('');
              $("#btn_remove").hide();
              $("#btn_take").show();
              $("#btnSimpan").prop('disabled', true);
              $('#filterpembuangan').selectpicker('val', '');
              var ipaddressportal = 'https://' + $('[name="ipaddressportal"]').val();
              $.ajax({
                url: ipaddressportal + '/portal/open.php',
                success: function(data) {

                }
              });
            }
          },
	  error: function(err) {
		alert('Proses simpan error!');
              $("#btnSimpan").prop('disabled', false);
	  }
        });
      }

      return false;
    });

    //pilih trayek
    $('#tampildataLokasi').on('click', '.item-pilih', function() {
      var id = $(this).attr('data');
      $.ajax({
        url: '<?= base_url() ?>penimbangan/getwr',
        type: 'get',
        dataType: 'json',
        data: {
          id: id
        },
        success: function(data) {
          $('input[name=titikangkut]').val(data.namapemilik);
          $('input[name=vapemilik]').val(data.idva);

        }
      });
    });

    Inputmask().mask("checkin");
    Inputmask().mask("checkout");
  </script>

</body>

</html>
