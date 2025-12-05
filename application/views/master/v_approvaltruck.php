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
          </div>
          <div class="alert alert-success" role="alert" style="display : none;"></div>

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary"><?= $headtable ?></h6>
            </div>
            <div class="card-body">
            <form id="formcari" name="formcari" action="" method="POST" enctype="multipart/form-data">
							<input type="hidden" name="vawr" id="vawr" value="0">
							<div class="form-row">
								<div class="form-group col-md-4">
									<select name="jenispemilik" id="jenispemilik" class="form-control">
										<option value="" selected>PILIH JENIS PEMILIK</option>
										<option value="DLHK">DLHK</option>
										<option value="SWASTA">SWASTA</option>
										<option value="PEMBEBASAN TARIF">Pembebasan Tarif</option>
                                        <option value="OPERASIONAL TPA (RESIDU TPA)">Operasional TPA (Residu TPA)</option>
									</select>
								</div>
								<div class="form-group col-md-4">
								<button type="button" id="btnCari" class="btn btn-primary"><i class="fa fa-search"></i> Cari</button>
								</div>
							</div>			
							</form>
              <div class="table-responsive">
                <table class="table table-bordered" id="datatruck" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th width="5%">No</th>
                      <th width="20%">Wajib Retribusi</th>
                      <th width="20%">Nama Sopir</th>
                      <th width="15%">No Polisi</th>
                      <th width="15%">Berat Kosong</th>
                      <th width="10%">Status</th>
                      <th width="5%">UUID / RFID</th>
                      <th width="10%">Approval</th>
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
  <div id="modalTruck" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form autocomplete="off" id="formTruck" name="formTruck" action="" method="POST">
            <input type="hidden" name="id_truck" id="id_truck" value="0">
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="statustruck">PERSETUJUAN</label>
                <select name="statustruck" id="statustruck" class="form-control">
                  <option value="PENDING">PENDING</option>
                  <option value="SETUJU">SETUJU</option>
                </select>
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
  <!-- Modal + Truck-->
  <!-- Modal UUID-->
  <div id="modalUUID" class="modal fade bd-example-modal-lg" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form autocomplete="off" id="formUUID" name="formUUID" action="" method="POST">
            <input type="hidden" name="kd_pemilik1" id="kd_pemilik1" value="0">
            <input type="hidden" name="kd_truck1" id="kd_truck1" value="0">
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="uuid">UUID / RFID</label>
                <input type="number" class="form-control" id="uuid" name="uuid" autofocus readonly>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal UUID-->
  <!--JavaScript-->
  <?php $this->load->view('template/code'); ?>
  <!--JavaScript-->

  <script>
    var table;
    $(function() {
      var table = $('#datatruck').DataTable();
      $('#btnCari').click(function() {

      var jenispemilik	= $('select[name=jenispemilik]');
      var result = '';

      if (jenispemilik.val() == '') {
        alert("Jenis Pemilik Belum Dipilih!");
        $('#jenispemilik').focus(); 
        return false;
      } else {
        result += 1;
      }


      if(result == '1'){
        table.destroy();
        table = $('#datatruck').DataTable({
        processing: true,
        serverSide: true,
        'paging': true,
        'lengthChange': true,
        'ordering': false,
        'autoWidth': true,
        'ordering': false,
        "ajax": {
          'url': '<?= base_url() ?>Approvaltruck/tampilTruck',
          "type": "POST",
          "data": function ( data ) {
            data.jenispemilik = jenispemilik.val();
          }
        },
        'columns': [{
            data: 'no'
          },
          {
            data: 'nama'
          },
          {
            data: 'sopir'
          },
          {
            data: 'nopol'
          },
          {
            data: 'beratkosong',
            className: "text-right"
          },
          {
            data: 'status',
            className: "text-center"
          },
          {
            data: 'uuid',
            className: "text-center"
          },
          {
            data: 'edit',
            className: "text-center"
          }
        ]
        });
        }
      });
    });
  </script>
  <script>
    //Action Insert/Update Pemilik
    $('#btnInsert').click(function() {
      var url = $('#formTruck').attr('action');
      var data = $('#formTruck').serialize();

      var status = $('select[name=statustruck]');

      var result = '';

      if (status.val() == '') {
        alert("Status Truck Belum Dipilih!");
        $('#statustruck').focus();
        return false;
      } else {
        result += 1;
      }

      if (result == '1') {
        $("#btnInsert").hide();
        $("#btnLoading").show();
        $.ajax({
          url: url,
          type: 'post',
          dataType: 'json',
          data: data,
          success: function(respon) {
            $('#modalTruck').modal('hide');
            $('#formTruck')[0].reset();
            if (respon.type == 'add') {
              var type = "Input";
            } else if (respon.type == 'update') {
              var type = "Ubah";
            }
            $('.alert-success').html('Berhasil ' + type + ' Status Truck').fadeIn().delay(2000).fadeOut('slow');
            table.ajax.reload();
          }
        });
      }
    });
    //edit
    $('#tampildata').on('click', '.item-edit', function() {
      $("#btnInsert").show();
      $("#btnLoading").hide();
      $('#formTruck')[0].reset();
      var id = $(this).attr('data');
      $('#modalTruck').modal('show');
      $('#formTruck').find('.modal-title').text('Edit Data Truck');
      $('#formTruck').attr('action', '<?php echo base_url() ?>Approvaltruck/updatestatus');
      $.ajax({
        url: '<?= base_url() ?>Approvaltruck/viewtruck',
        type: 'get',
        dataType: 'json',
        data: {
          id: id
        },
        success: function(data) {
          $('input[name=id_truck]').val(data.idtruck);
          $('select[name=statustruck]').val(data.statustruck);

        }
      });
    });
    //uuid
    $('#tampildata').on('click', '.item-uuid', function() {
      $('#modalUUID').on('shown.bs.modal', function() {
        $('#uuid').trigger('focus');
      });
      $("#btnUUID").show();
      $("#btnLoadingUUID").hide();
      $('#formUUID')[0].reset();
      var id = $(this).attr('data');
      $('#modalUUID').modal('show');
      $('#modalUUID').find('.modal-title').text('UUID / RFID Truck');
      $.ajax({
        url: '<?= base_url() ?>Approvaltruck/viewtruck',
        type: 'get',
        dataType: 'json',
        data: {
          id: id
        },
        success: function(data) {
          $('input[name=uuid]').val(data.uuid);

        }
      });

    });
  </script>

</body>

</html>