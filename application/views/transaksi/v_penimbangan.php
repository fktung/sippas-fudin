<!DOCTYPE html>
<html lang="en">

<?php $this->load->view('template/head'); ?>
<style>
  input[type=number]::-webkit-inner-spin-button,
  input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  .image-preview {
    max-width: 100%;
    max-height: 300px;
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

          <div class="alert alert-success" role="alert" style="display : none;"></div>

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary"><?= $headtable ?></h6>
            </div>
            <div class="card-header py-3">
              <form id="formcari" name="formcari" action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="vawr" id="vawr" value="0">
                <div class="row">
                  <div class="col-md-4">
                    <button id="btnAdd" type="button" class="btn btn-primary btn-icon-split">
                      <span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>
                      <span class="text">Tambah Penimbangan</span>
                    </button>
                  </div>
                </div>

                <br>

                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="tglawal">Tanggal Awal</label>
                    <input type="date" class="form-control" id="tglawal" name="tglawal">
                  </div>
                  <div class="form-group col-md-6">
                    <label for="tglakhir">Tanggal Akhir</label>
                    <input type="date" class="form-control" id="tglakhir" name="tglakhir">
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md">
                    <button type="button" id="btnCari" class="btn btn-primary"><i class="fa fa-search"></i> Cari</button>
                    <!-- <button type="button" id="btnCetak" class="btn btn-success" target="_blank"><i class="fa fa-print"></i> Cetak</button> -->
                  </div>
                </div>
              </form>
            </div>
            <div class="card-body">
              <div class="table-responsive" >
                <table class="table table-bordered" id="datapemilik" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th width="5%">No</th>
                      <th width="25%">No Polisi</th>
                      <th width="25%">No Lambung</th>
                      <th width="30%">Penerima Jasa</th>
                      <th width="30%">Alamat Penerima Jasa</th>
                      <th width="30%">Lokasi Sorting</th>
                      <th width="30%">Zona</th>
                      <th width="30%">Jenis Pemilik</th>
                      <th width="30%">Sopir</th>
                      <th width="20%">Tanggal Masuk</th>
                      <th width="20%">Tanggal Keluar</th>
                      <th width="20%">Jam Masuk</th>
                      <th width="20%">Jam Keluar</th>
                      <th width="15%">Berat Masuk (Kg)</th>
                      <th width="15%">Berat Keluar (Kg)</th>
                      <th width="15%">Netto (Kg)</th>
                      <!--<th width="15%">Keterangan</th>-->
                      <th width="15%">Operator</th>
                      <th width="15%">Verifikator</th>
                      <th width="15%">Tanggal Verifikasi</th>
                      <th width="15%">Verifikasi Jenis Sampah</th>
                      <th width="15%">Tarif Jenis Sampah</th>
                      <th width="15%">Jenis Tarif</th>
                      <th width="15%">Tarif</th>
                      <th width="15%">Tagihan</th>
                      <th width="15%">Status</th>
                      <th width="15%">Tanggal Bayar</th>
                      <th width="15%">Review Data Penimbangan</th>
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

  <!-- Modal + Truck-->
  <div id="modalPenimbangan" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form autocomplete="off" id="formPenimbangan" name="formPenimbangan" action="" method="POST" enctype="multipart/form-data">
             <input type="hidden" name="id_penimbangan" id="id_penimbangan" value=""> 
            <!-- <input type="hidden" name="kd_truck" id="kd_truck" value="0"> -->
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="truck">Truk Pengangkut</label>
                <select name="truck" id="truck" class="form-control">
                  <option value="">Pilih Truk</option>
                </select>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="tanggal_masuk">Tanggal Masuk</label>
                <input type="datetime-local" class="form-control" id="tanggal_masuk" name="tanggal_masuk" />
              </div>
              <div class="form-group col-md-4">
                <label for="tanggal_keluar">Tanggal Keluar</label>
                <input type="datetime-local" class="form-control" id="tanggal_keluar" name="tanggal_keluar" />
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="tonase_masuk">Tonase Masuk</label>
                <input type="number" class="form-control" id="tonase_masuk" name="tonase_masuk" style="text-align: right;">
              </div>
              <div class="form-group col-md-4">
                <label for="tonase_keluar">Tonase Keluar</label>
                <input type="number" class="form-control" id="tonase_keluar" name="tonase_keluar" style="text-align: right;">
              </div>
              <div class="form-group col-md-4">
                <label for="netto">Netto</label>
                <input type="text" class="form-control" id="netto" name="netto" style="text-align: right;" readonly>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="jenis_sampah">Jenis Sampah</label>
                <select name="jenis_sampah" id="jenis_sampah" class="form-control">
                  <option value="">Pilih Jenis</option>
                </select>
              </div>
              <div class="form-group col-md-6">
                <label for="lokasi_pembuangan">Lokasi Pembuangan</label>
                <select name="lokasi_pembuangan" id="lokasi_pembuangan" class="form-control">
                  <option value="">Pilih Lokasi</option>
                </select>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="foto_jenis_sampah">Foto Jenis Sampah</label>
                <input type="file" class="form-control" id="foto_jenis_sampah" name="foto_jenis_sampah" />
              </div>
              <div class="col-md-6">
                <div id="foto_jenis_sampah-preview" class="image-preview"></div>
                <br>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="foto_masuk">Foto Masuk</label>
                <input type="file" class="form-control" id="foto_masuk" name="foto_masuk" />
                <br>
                <div id="foto_masuk-preview" class="image-preview"></div>
              </div>
              <div class="form-group col-md-6">
                <label for="foto_keluar">Foto Keluar</label>
                <input type="file" class="form-control" id="foto_keluar" name="foto_keluar" />
                <br>
                <div id="foto_keluar-preview" class="image-preview"></div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                
              </div>
              <div class="col-md-6">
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

  <!--JavaScript-->
  <?php $this->load->view('template/code'); ?>
  <!--JavaScript-->

  <script>
    $('#btnAdd').click(function() {
      $("#btnInsert").show();
      $("#btnLoading").hide();
      $('#modalPenimbangan').modal('show');
      $('#modalPenimbangan').find('.modal-title').text('Tambah Data Penimbangan');
      $('#formPenimbangan').attr('action', '<?= base_url() ?>penimbangan/inputpenimbanganmanual');
      $('#formPenimbangan')[0].reset();
      $('#truck').trigger('change');
      $('#jenis_sampah').trigger('change');
      $('#lokasi_pembuangan').trigger('change');
      $('#tanggal_masuk').attr('readonly', false);
      $('#tanggal_keluar').attr('readonly', false);
      $('#foto_jenis_sampah').attr('disabled', false);
        $('#foto_masuk').attr('disabled', false);
        $('#foto_keluar').attr('disabled', false);
    });

    $.ajax({
      url: '<?= base_url() ?>truck/alltruck',
      dataType: 'json',
      success: (res) => {
        res.forEach((d) => {
          const opt = `<option value="${ d.kode }">${ d.label } ${ d.tpst } ${ d.alamat }</option>`;
          $('#truck').append(opt);
        });
      },
    });

    $.ajax({
      url: '<?= base_url() ?>jenissampah/alljenissampah',
      dataType: 'json',
      success: (res) => {
        res.forEach((d) => {
          const opt = `<option value="${ d.kode }">${ d.label }</option>`;
          $('#jenis_sampah').append(opt);
        });
      },
    });

    $.ajax({
      url: '<?= base_url() ?>pembuangan/allpembuangan',
      dataType: 'json',
      success: (res) => {
        res.forEach((d) => {
          const opt = `<option value="${ d.label }">${ d.label }</option>`;
          $('#lokasi_pembuangan').append(opt);
        });
      },
    });

    $('#truck').select2({
      dropdownParent: $('#modalPenimbangan'),
      theme: "bootstrap"
    });

    $('#tonase_masuk').on('blur', () => {
      const tonase_masuk = Number($('#tonase_masuk').val());
      const tonase_keluar = Number($('#tonase_keluar').val());
      const netto = tonase_masuk - tonase_keluar;

      $('#netto').val(netto);
    });

    $('#tonase_keluar').on('blur', () => {
      const tonase_keluar = Number($('#tonase_keluar').val());
      const tonase_masuk = Number($('#tonase_masuk').val());
      const netto = tonase_masuk - tonase_keluar;

      $('#netto').val(netto);
    });

    $('#foto_jenis_sampah').on('change', (e) => {
      // Get the selected file
      const file = e.target.files[0];

      if (file) {
        // Create a FileReader
        var reader = new FileReader();

        // Set up the FileReader to display the image when loaded
        reader.onload = function(e) {
          var imagePreview = document.getElementById('foto_jenis_sampah-preview');
          // Create an image element
          var img = new Image();
          img.src = e.target.result;

          img.style.width = '50%';
          // Set the image source to the result of the FileReader
          imagePreview.innerHTML = '';
          imagePreview.appendChild(img);
        };

        // Read the selected file as a data URL
        reader.readAsDataURL(file);
      }
    });

    $('#foto_masuk').on('change', (e) => {
      // Get the selected file
      const file = e.target.files[0];

      if (file) {
        // Create a FileReader
        var reader = new FileReader();

        // Set up the FileReader to display the image when loaded
        reader.onload = function(e) {
          var imagePreview = document.getElementById('foto_masuk-preview');
          // Create an image element
          var img = new Image();
          img.src = e.target.result;

          img.style.width = '50%';
          // Set the image source to the result of the FileReader
          imagePreview.innerHTML = '';
          imagePreview.appendChild(img);
        };

        // Read the selected file as a data URL
        reader.readAsDataURL(file);
      }
    });

    $('#foto_keluar').on('change', (e) => {
      // Get the selected file
      const file = e.target.files[0];

      if (file) {
        // Create a FileReader
        var reader = new FileReader();

        // Set up the FileReader to display the image when loaded
        reader.onload = function(e) {
          var imagePreview = document.getElementById('foto_keluar-preview');
          // Create an image element
          var img = new Image();
          img.src = e.target.result;

          img.style.width = '50%';
          // Set the image source to the result of the FileReader
          imagePreview.innerHTML = '';
          imagePreview.appendChild(img);
        };

        // Read the selected file as a data URL
        reader.readAsDataURL(file);
      }
    });

    //Action Insert/Update Pemilik
    $('#btnInsert').click(function() {
      var url = $('#formPenimbangan').attr('action');
      var form = $('#formPenimbangan');
      var formData = new FormData(form[0]);

      var truck = $('input[name=truck]');
      var tanggal_masuk = $('input[name=tanggal_masuk]');
      var tanggal_keluar = $('input[name=tanggal_keluar]');
      var tonase_masuk = $('input[name=tonase_masuk]');      
      var tonase_keluar = $('input[name=tonase_keluar]');      
      var jenis_sampah = $('input[name=jenis_sampah]');      
      
      if (truck.val() == '') {
        alert("Truk Belum Terisi!");
        $('#truck').focus();
        return false;
      }

      if (tanggal_masuk.val() == '') {
        alert("Tanggal Masuk Belum Terisi!");
        $('#tanggal_masuk').focus();
        return false;
      }

      if (tanggal_keluar.val() == '') {
        alert("Tanggal Keluar Belum Terisi!");
        $('#tanggal_keluar').focus();
        return false;
      }

      if (tonase_masuk.val() == '') {
        alert("Tonase Masuk Belum Terisi!");
        $('#tonase_masuk').focus();
        return false;
      }

      if (tonase_keluar.val() == '') {
        alert("Tonase Keluar Belum Terisi!");
        $('#tonase_keluar').focus();
        return false;
      }

      $("#btnInsert").hide();
      $("#btnLoading").show();
      $.ajax({
        url: url,
        type: 'post',
        processData: false,
        contentType: false,
        data: formData,
        dataType: 'json',
        success: function(respon) {
          // console.log(respon);
          if (respon.success == false) {
            alert(respon.pesan);
            return false;
          }

          $('#modalPenimbangan').modal('hide');
          $('#formPenimbangan')[0].reset();
          if (respon.type == 'add') {
            var type = "Input";
          } else if (respon.type == 'update') {
            var type = "Ubah";
          }
          $('.alert-success').html('Berhasil ' + type + ' Data Penimbangan').fadeIn().delay(2000).fadeOut('slow');

          if (table.data().length > 0) {
            table.ajax.reload();
          }
        }
      });
    });

    var oldExportAction = function(self, e, dt, button, config) {
      if (button[0].className.indexOf('buttons-excel') >= 0) {
        if ($.fn.dataTable.ext.buttons.excelHtml5.available(dt, config)) {
          $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt, button, config);
        } else {
          $.fn.dataTable.ext.buttons.excelFlash.action.call(self, e, dt, button, config);
        }
      } else if (button[0].className.indexOf('buttons-print') >= 0) {
        $.fn.dataTable.ext.buttons.print.action(e, dt, button, config);
      }
    };

    var newExportAction = function(e, dt, button, config) {
      var self = this;
      var oldStart = dt.settings()[0]._iDisplayStart;

      dt.one('preXhr', function(e, s, data) {
        // Just this once, load all data from the server...
        data.start = 0;
        data.length = 2147483647;

        dt.one('preDraw', function(e, settings) {
          // Call the original action function 
          oldExportAction(self, e, dt, button, config);

          dt.one('preXhr', function(e, s, data) {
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
          body: function(data, row, column, node) {
            let value = data;
            // Strip $ from salary column to make it numeric
            // return just numeric
            if (column === 20 || column === 22 || column === 23) {
                value = data.replace(/[^0-9,]/g, '');
            }
            
            return value;
          }
        }
      }
    };

    var table = $('#datapemilik').DataTable();

    document.getElementById('tglawal').valueAsDate = new Date();
    document.getElementById('tglakhir').valueAsDate = new Date();

    $('#btnCari').click(function() {

      table.destroy();
      table = $('#datapemilik').DataTable({
        processing: true,
        serverSide: true,
        'lengthMenu': [5, 10, 20, 50, 100, 200, 300, 500, 1000],
        'paging': true,
        'lengthChange': true,
        'autoWidth': true,
        'ordering': true,
        'dom': 'lBfrtip',
        buttons: [
          'copy', 'csv', 'excel', 'pdf', 'print'
        ],
        buttons: [
          $.extend(true, {}, buttonCommon, {
            extend: 'copyHtml5'
          }),
          $.extend(true, {}, buttonCommon, {
            extend: 'excelHtml5',
            action: newExportAction
          }),
          $.extend(true, {}, buttonCommon, {
            extend: 'pdfHtml5'
          })
        ],
        "ajax": {
          'url': '<?= base_url() ?>penimbangan/tampilPenimbangan',
          "type": "POST",
          "data": function(data) {
            data.tanggalawal = document.getElementById("tglawal").value;
            data.tanggalakhir = document.getElementById("tglakhir").value;
          }
        },
        'columns': [{
            data: 'no'
          },
          {
            data: 'nopol'
          },
          {
            data: 'nolambung'
          },
          {
            data: 'nama'
          },
          {
            data: 'alamat'
          },
          {
            data: 'lokasisorting'
          },
          {
            data: 'jenis_zona'
          },
          {
            data: 'jenispemilik'
          },
          {
            data: 'sopir'
          },
          {
            data: 'tanggalmasuk',
            type: 'datetime',
            format: 'date'
          },
          {
            data: 'tanggalkeluar',
            type: 'datetime',
            format: 'date'
          },
          {
            data: 'jammasuk'
          },
          {
            data: 'jamkeluar'
          },
          {
            data: 'tonmasuk',
            className: "text-right"
          },
          {
            data: 'tonkeluar',
            className: "text-right"
          },
          {
            data: 'netto',
            className: "text-right"
          },
          //{data: 'keterangan'},
          {
            data: 'operator'
          },
          {
            data: 'verifikator'
          },
          {
            data: 'tanggalverifikator'
          },
          {
            data: 'jenissampah'
          },
          {
    		    data: 'tarif_jenis_sampah',
    		    render: function(data) {
    		        return 'Rp.' + Number(data).toLocaleString('id-ID');
    		    },
    		    className:"text-right"
    		},
    		{data: 'namatarif_angkutan'},
    		{
    		    data: 'tarif_angkutan',
    		    render: function(data) {
    		        return 'Rp.' + Number(data).toLocaleString('id-ID');
    		    },
    		    className:"text-right"
    		},
    		{
    		    data: 'tagihan',
    		    render: function(data) {
    		        return 'Rp.' + Number(data).toLocaleString('id-ID');
    		    },
    		    className:"text-right"
    		},
    		{
    		    data: 'terbayar',
    		    render: function(data) {
    		        return (Number(data) == 1) ? 'Terbayar' : 'Belum Terbayar';
    		    }
    		    
    		},
    		{ data: 'tanggal_bayar' },
    		{
    		    data: 'edit',
    		}
        ]
      })
    });
    
        //edit
    $('#datapemilik').on('click', '.item-edit', function() {
        var id = $(this).attr('data');
        
        $("#btnInsert").show();
        $("#btnLoading").hide();
        $('#modalPenimbangan').modal('show');
        $('#modalPenimbangan').find('.modal-title').text('Data Penimbangan');
        $('#formPenimbangan').attr('action', '<?= base_url() ?>penimbangan/updatePenimbangan');
        $('#formPenimbangan')[0].reset();
    
        $.ajax({    
            url: '<?= base_url() ?>penimbangan/detailPenimbangan',
            type: 'get',
            dataType: 'json',
            data: {
              id: id
            },
            success: function(data) {
                // console.log(data);
              $('#id_penimbangan').val(data.id);
              $('#truck').val(data.idtruck);
              $('#truck').trigger('change');
              $('#tanggal_masuk').val(data.tanggalmasuk);
              $('#tanggal_keluar').val(data.tanggalkeluar);
              $('#tonase_masuk').val(data.tonasemasuk);
              $('#tonase_keluar').val(data.tonasekeluar);
              $('#tonase_keluar').blur();
              
              $('#jenis_sampah').val(data.idjenissampah);
              $('#jenis_sampah').trigger('change');
              
              $('#lokasi_pembuangan').val(data.lokasisorting);
              $('#lokasi_pembuangan').trigger('change');
            
                $('#tanggal_masuk').attr('readonly', true);
                $('#tanggal_keluar').attr('readonly', true);
                $('#foto_jenis_sampah').attr('disabled', true);
                $('#foto_masuk').attr('disabled', true);
                $('#foto_keluar').attr('disabled', true);
            }
          });
    });
  </script>
  <script>
    //Inputmask().mask("tanggalawal");
    //Inputmask().mask("tanggalakhir");
    $('#tanggalawal').datepicker({
      format: 'dd-mm-yyyy',
      autoclose: true,
      todayHighlight: true,
    });
    $('#tanggalakhir').datepicker({
      format: 'dd-mm-yyyy',
      autoclose: true,
      todayHighlight: true,
    });
  </script>
</body>

</html>