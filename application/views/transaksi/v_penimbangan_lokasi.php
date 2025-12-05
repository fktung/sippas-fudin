<!DOCTYPE html>
<html lang="en">
<?php $this->load->view('template/head'); ?>
<style>
  input[type=number]::-webkit-inner-spin-button,
  input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  #wrapper {
    min-height: 100vh;
  }

  #wrapper #content-wrapper {
    background-color: #70706e
  }

  .form-control-plaintext {
    padding-top: unset;
    /* padding-bottom: unset; */
    font-size: 30px;
    text-align: center;
    font-weight: bold;
    color: #fff
  }

  .list-group-item {
    border: unset;
    /* margin-bottom: unset; */
    text-align: center;
    font-weight: bold;
    font-size: 20px;
    text-transform: capitalize;
    padding: unset;
    background-color: unset;
  }

  .card {
    background-color: #70706e;
    color: #fff !important
  }

  .card-header {
    background-color: #70706e;
  }

  .card-body label {
    font-size: 27px;
    font-weight: 700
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
        <!-- RFID -->
        <div class="card shadow mb-4" style="    position: absolute;
    bottom: 0;
    right: 0;
    left: 35%;
    width:30%">
          <!-- Card Header - Dropdown -->
          <!-- <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fa fa-address-card"></i>
                    <span> RFID / Kode</span>
                  </h6>
                </div> -->
          <!-- Card Body -->
          <div class="card-body">
            <div class="row justify-content-center">
              <input type="number" class="form-control" id="uuid" name="uuid" placeholder="Tap RFID...." autofocus>
            </div>
          </div>
        </div>
        <div class="container-fluid">

          <!-- Content Row -->
          <div class="row justify-content-center">

          </div>

          <div class="row justify-content-center">
            <div class="card-body col-lg-5">
              <div class="card p-3">
                <div class="d-flex align-items-center" style="margin-left: auto;margin-right: auto;">
                  <div>
                    <h2 class="m-0 text-warning" id="indikator" style="font-weight: 800;">
                      INDIKATOR BERAT :
                      <!--g-->

                    </h2>
                  </div>

                </div>
              </div>
            </div>

          </div>
          <!-- Content Row -->


          <div class="row">

            <!-- Content Column 1 -->
            <div class="col-lg-5 mb-4">

              <!-- Data Truck -->
              <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-warning">
                    <i class="fa fa-truck"></i>
                    <span> DATA TRUCK</span>
                  </h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                  <div class="row">
                    <div class="col-12 mb-3" style="border: 1px solid #fff;border-radius:5px">
                      <div class="row">
                        <label class="col-4 mb-0 text-warning"><b>NOMOR LAMBUNG</b></label>
                        <div class="col">
                          <input type="text" readonly class="form-control-plaintext text-warning" id="nolambung" name="nolambung">
                        </div>
                      </div>
                    </div>
                    <div class="col-12 mb-3" style="border: 1px solid #fff;border-radius:5px">
                      <div class="row">
                        <label class="col-4 mb-0 text-warning"><b>NOMOR POLISI</b></label>
                        <div class="col">
                          <input type="text" readonly class="form-control-plaintext text-warning" id="nopol" name="nopol">
                        </div>
                      </div>
                    </div>
                    <div class="col-12 mb-3" style="border: 1px solid #fff;border-radius:5px;">
                      <div class="row">
                        <label class="col-4 mb-0 text-warning"><b>PENERIMA JASA LAYANAN</b></label>
                        <div class="col">
                        <marquee width="60%" direction="left" height="50px" class="form-control-plaintext text-warning" id="namapemilik" name="namapemilik"></marquee>
                        </div>
                      </div>
                    </div>
                    <div class="col-12 mb-3" style="border: 1px solid #fff;border-radius:5px;">
                      <div class="row">
                        <label class="col-4 mb-0 text-warning"><b>ALAMAT</b></label>
                        <div class="col">
                        <marquee width="60%" direction="left" height="50px" class="form-control-plaintext text-warning" id="alamat" name="alamat"></marquee>
                        </div>
                      </div>
                    </div>
                    <div class="col-12 mb-3" style="border: 1px solid #fff;border-radius:5px;">
                      <div class="row">
                        <label class="col-4 mb-0 text-warning"><b>CHECKLOG</b></label>
                        <div class="col">
                          <ul class="list-group text-warning" style="margin-bottom:5px ;">
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-12 mb-3" style="border: 1px solid #fff;border-radius:5px">
                      <div class="row">
                        <label class="col-4 mb-0 text-warning"><b>NAMA PENGEMUDI</b></label>
                        <div class="col">
                          <input type="text" readonly class="form-control-plaintext text-warning" id="nmsopir" name="nmsopir">
                          <div class="col">
                          </div>
                        </div>
                      </div>
                    </div><!--
                    <div class="col-12" style="border: 1px solid #fff;border-radius:5px">
                      <div class="row">
                        <label class="col-4 mb-0 text-warning"><b>MAX RITASI</b></label>
                        <div class="col">
                          <input type="text" readonly class="form-control-plaintext text-warning" id="maxritasi" name="maxritasi">
                        </div>
                      </div>
                    </div>
                    <div class="col-12" style="border: 1px solid #fff;border-radius:5px">
                      <div class="row">
                        <label class="col-4 mb-0 text-warning"><b>PEMAKAIAN RITASI</b></label>
                        <div class="col">
                          <input type="text" readonly class="form-control-plaintext text-warning" id="pemakaianritasi" name="pemakaianritasi">
                        </div>
                      </div>
                    </div>
                    <div class="col-12" style="border: 1px solid #fff;border-radius:5px">
                      <div class="row">
                        <label class="col-4 mb-0 text-warning"><b>SISA RITASI</b></label>
                        <div class="col">
                          <input type="text" readonly class="form-control-plaintext text-warning" id="sisaritasi" name="sisaritasi">
                        </div>
                      </div>
                    </div>-->
                  </div>
                  <!-- <div class="form-group row">
                    <label for="nolambung" class="col-sm-4 col-form-label">Nomor Lambung</label>
                    <div class="col-sm-8">
                      <input type="text" readonly class="form-control-plaintext" id="nopol" value="W 8283 NP" name="nopol">
                    </div>
                  </div>
                  <div class="form-group row">
                    <label for="nolambung" class="col-sm-4 col-form-label">Nomor Lambung</label>
                    <div class="col-sm-8">
                      <input type="text" readonly class="form-control-plaintext" id="nolambung" value="62.1" name="nolambung">
                    </div>
                  </div>
                  <hr> -->
                  <!-- <div class="form-group row">
                    <label for="nopol" class="col-sm-4 col-form-label">Nomor Polisi</label>
                    <div class="col-sm-8">
                      <input type="text" readonly class="form-control-plaintext" id="nopol" value="W 8283 NP" name="nopol">
                    </div>
                  </div>
                  <hr> -->
                  <!-- <div class="form-group row">
                    <label for="wajibretribusi" class="col-sm-4 col-form-label">Wajib Retribusi</label>
                    <div class="col-sm-8">
                      <ul class="list-group">
                        <li class=list-group-item>nama 1</li>
                        <li class=list-group-item>nama 2</li>
                      </ul>
                    </div>
                  </div>
                  <hr> -->
                  <!-- <div class="form-group row">
                    <label for="nmsopir" class="col-sm-4 col-form-label">Nama Pengemudi</label>
                    <div class="col-sm-8">
                      <input type="text" readonly class="form-control-plaintext" id="nmsopir" value="SUPARDI" name="nmsopir">
                </div>
              </div>
              <hr> -->
                  <!-- <div class="form-group row">
                    <label for="sisatonase" class="col-sm-4 col-form-label">Sisa Tonase</label>
                    <div class="col-sm-8">
                      <input type="text" readonly class="form-control-plaintext" id="sisatonase" value="500 KG" name="sisatonase">
                    </div>
                  </div>
                  <hr> -->
                </div>
              </div>


            </div>

            <div class="col-lg-7 mb-4">
                
              <!-- Saldo -->
              <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-warning">
                    <i class="fa fa-saldo"></i>
                    <span> SALDO (Rp)</span>
                  </h6>
                </div>
                
                <!-- Card Body -->
                <div class="card-body">
                  <center>
                         <input type="text" class="form-control-plaintext text-warning" id="saldorupiah" name="saldorupiah" value="0">
                  </center>
                </div>
              </div>
              <!-- Saldo -->

              <!-- Foto -->
              <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-warning">
                    <i class="fa fa-camera"></i>
                    <span> FOTO TRUCK</span>
                  </h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                  <center>
                    <img id="gbr" src="" class="img-fluid" width="auto" height="400px">
                  </center>
                </div>
              </div>

              <!-- Timbangan -->
              <!-- <div class="card shadow mb-4"> -->
              <!-- Card Header - Dropdown -->
              <!-- <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fa fa-balance-scale"></i>
                    <span> Indikator Timbangan</span>
                  </h6>
                </div> -->
              <!-- Card Body -->
              <!-- <div class="card-body">
                  <center>
                    <h2 id="indikatortimbangan">5000</h2>
                  </center>
                </div>
              </div> -->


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

  <!--JavaScript-->
  <?php $this->load->view('template/code'); ?>
  <!--JavaScript-->
  <script type="text/javascript">
    var ipaddress = 'https://<?php echo ($timbangan->ipaddressportal); ?>';

    function bukaportal() {
      $.ajax({
        url: ipaddress + '/portal/open.php',
        success: function(data) {
          console.log('buka portal');
        }
      });
    }

    setInterval(function() {

      $.ajax({
        url: ipaddress + '/portal/timbangan.php',
        success: function(respon) {
          document.getElementById("indikator").innerHTML = "INDIKATOR BERAT : " + respon + " Kg";
          document.getElementById("indikatortimbangan").innerHTML = respon + " Kg";
        }
      });

      $.ajax({
        url: '<?= base_url() ?>indikator/getportal/1',
        success: function(respon) {
          var json = JSON.parse(respon);
          if (json.portal == "BUKA") {
            console.log('bukaportal')
            bukaportal();
          }
        }
      });

    }, 2000);


    $('select').selectpicker();
    $(document).ready(function() {
      $('#uuid').keypress(function(e) {
        if (e.which == '13') {
          $('.list-group').empty();
          var uuid = $('#uuid').val();
          //alert(uuid);
          $.ajax({
            url: '<?= base_url() ?>penimbangan/get_detailuuid',
            type: 'get',
            dataType: 'json',
            data: {
              id: uuid
            },
            success: function(data) {
              $('[name="kd_pemilik"]').val(data.idpemilik);
              $('[name="nolambung"]').val(data.nolambung);
              $('[name="nopol"]').val(data.nopol);
              $('[name="nmsopir"]').val(data.sopir);
              $('[name="berat"]').val(data.berat);
              $('[name="jenis"]').val(data.jenis);
              $('#namapemilik').text(data.namapemilik);
              $('#alamat').text(data.alamat);
              $('#saldorupiah').val(data.saldorupiah);

              $.ajax({
                url: "<?php echo base_url(); ?>/penimbangan/getChecklog/" + data.nolambung,
                method: "POST",
                dataType: 'json',
                success: function(data) {
                  var html = '';
                  var i;

                  for (i = 0; i < data.length; i++) {
                    //html += '<option>'+data[i].namapemilik+'</option>';
                    html += '<li class=list-group-item text-warning><b>' + data[i].hasil + '</b></li>';
                  }
                  //$('#tipe').append(html);
                  //$('#tmp_tipe').html('<select class="form-control" readonly>'+html+'</select>');
                  $('.list-group').append(html);
                }
              });

              $.ajax({
                url: "<?php echo base_url(); ?>/penimbangan/updateuuidindikator/" + uuid,
                type: 'post',
                dataType: 'json',
                success: function(respon) {

                }
              });

              $('#uuid').val("");
              take_snapshot();

            }
          });

        }
      });
    });

    function take_snapshot() {
      var ipcam = 'https://<?php echo ($timbangan->ipaddressportal); ?>';
      $.ajax({
        url: ipcam+'/portal/camera.php',
        success: function(respon) {
          $("#gbr").attr('src', respon);
        }
      });
      
    }

    function get_ritasi(idva){
      $.ajax({
              url: "<?php echo base_url(); ?>/penimbangan/get_ritasi_info/" + idva,
              type: 'get',
              dataType: 'json',
              success: function(respon) {
                $("#maxritasi").val(respon.maxritasi);
                $("#pemakaianritasi").val(respon.pemakaianritasi);
                $("#sisaritasi").val(respon.sisaritasi);
              }
            });
    }
  </script>

</body>

</html>