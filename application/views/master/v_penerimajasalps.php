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
              <span class="text">Penerima Jasa LPS</span>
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
                <table class="table table-bordered" id="datapembuangan" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th width="5%">No</th>
                      <th width="30%">Nama Tarif</th>
                      <th width="20%">Zona</th>
                      <th width="30%">Golongan</th>
                      <th width="15%">Tarif</th>
                      <th width="5%">Edit</th>
                      <th width="5%">Delete</th>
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
  <div id="modalPembuangan" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form autocomplete="off" id="formModalTarif" name="formModalTarif" action="" method="POST">
            <input type="hidden" name="kd_kordinator" id="kd_kordinator" value="0">
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="kordinator">Kordinator PJL</label>
                <input type="text" class="form-control" id="kordinator" name="kordinator" style="text-transform:uppercase" required>
              </div>
              <div class="form-group col-md-12">
                <label for="namapenerima">Nama</label>
                <input type="text" class="form-control" id="namapenerima" name="nama" style="text-transform:uppercase" required>
              </div>
              <div class="form-group col-md-12">
                <label for="nikpenerima">NIK</label>
                <input type="text" class="form-control" id="nikpenerima" name="nik" style="text-transform:uppercase" required>
              </div>
              <div class="form-group col-md-12">
                <label for="emailpenerima">Email</label>
                <input type="email" class="form-control" id="emailpenerima" name="email" style="text-transform:uppercase" required>
              </div>
              <div class="form-group col-md-12">
                <label for="telppenerima">No Telp</label>
                <input type="text" class="form-control" id="telppenerima" name="telp" style="text-transform:uppercase" required>
              </div>
              <div class="form-group col-md-12">
                <label for="golongan">Golongan</label>
                <select name="golongan" id="golongan" class="form-control">
                  <option value="">PILIH GOLONGAN</option>
                  <?php
                  foreach ($golongan as $item) { ?>
                    <option value="<?= $item->id; ?>"><?= $item->kode . " - " . $item->nama ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-md-12">
                <label for="daya_listrik">DAYA LISTRIK</label>
                <select name="daya_listrik" id="daya_listrik" class="form-control">
                  <option value="">PILIH DAYA LISTRIK</option>
                  <?php
                  foreach ($daya_listrik as $item) { ?>
                    <option value="<?= $item; ?>"><?= $item ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-md-12">
                <label for="tarif_lps">Tarif LPS</label>
                <select name="tarif_lps" id="tarif_lps" class="form-control selectpicker" data-live-search="true">
                  <option value="">PILIH TARIF LPS</option>
                  <?php
                  foreach ($tarif_lps as $item) { ?>
                    <option value="<?= $item->id; ?>"><?= $item->nama ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-md-12">
                <label for="jenis_harga">Jenis Harga</label>
                <select name="jenis_harga" id="jenis_harga" class="form-control">
                  <option value="">PILIH Jenis Harga</option>
                  <?php
                  foreach ($jenis_harga as $item) { ?>
                    <option value="<?= $item; ?>"><?= $item ?></option>
                  <?php } ?>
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
  <!-- Modal + Pemilik-->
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
  <!--JavaScript-->
  <?php $this->load->view('template/code'); ?>
  <!--JavaScript-->
  <script>
    var table;
    $(function() {
      table = $('#datapembuangan').DataTable({
        processing: true,
        serverSide: true,
        'paging': true,
        'lengthChange': true,
        'ordering': false,
        'autoWidth': true,
        'ordering': false,
        "ajax": {
          'url': '<?= base_url() ?>penerimajasalps/tampilpenerimajasalps',
          "type": "POST"
        },
        'columns': [{
            data: 'no'
          },
          {
            data: 'nama'
          },
          {
            data: 'wajibretribusi'
          },
          {
            data: 'golongan'
          },
          {
            data: 'status'
          },
          {
            data: 'edit',
            className: "text-center"
          }, {
            data: 'delete',
            className: "text-center"
          }
        ]
      })
    });
  </script>
  <script>
    $('.modal').on('hidden.bs.modal', function(e) {
      var form = $("form")[0];
      form.classList.remove("was-validated");
    })

    // Autocomplete Kordinator
    $('#kordinator').blur(function() {
        var keyEvent = $.Event("keydown");
        keyEvent.keyCode = $.ui.keyCode.ENTER;
        $(this).trigger(keyEvent);
      })
      .focus(function() {
        var currentValue = $(this).val();
        $(this).autocomplete("search", currentValue);
      })
      .autocomplete({
        source: function(request, response) {
          var postData = {
            darw: 0,
            'search[value]': request.term,
            start: 0,
            length: 10
          };
          $.ajax({
            url: "<?php echo site_url('wajibretribusi/gettampilwr'); ?>",
            method: 'POST',
            dataType: 'json',
            data: postData,
            success: function(data) {
              const result = data.data.map(item => {
                return {
                  kode: item.id,
                  label: item.nama,
                  value: item.nama
                }
              })
              response(result);
            },
            error: function() {
              response([]);
            }
          });
        },
        select: function(event, ui) {
          $('[name="kd_kordinator"]').val(ui.item.kode);
        }
      });
    //modalinsertpemilik
    $('#btnAdd').click(function() {
      $("#btnInsert").show();
      $("#btnLoading").hide();
      $('#modalPembuangan').modal('show');
      $('#modalPembuangan').find('.modal-title').text('Tambah Penerima Jasa LPS');
      $('#formModalTarif').attr('action', '<?= base_url() ?>penerimajasalps/insertpenerimajasalps');
      $('#formModalTarif')[0].reset();
    });
    //Action Insert/Update Pemilik
    $('#btnInsert').click(function() {
      var url = $('#formModalTarif').attr('action');
      var data = $('#formModalTarif').serialize();

      var form = $("#formModalTarif")[0];
      var isValid = form.checkValidity();
      if (!isValid) {
        form.classList.add("was-validated");
      } else {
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
              $('#modalPembuangan').modal('hide');
              $('#formModalTarif')[0].reset();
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
      $('#formModalTarif')[0].reset();
      var id = $(this).attr('data');
      $('#modalPembuangan').modal('show');
      $('#modalPembuangan').find('.modal-title').text('Edit Data Tarif LPS');
      $('#formModalTarif').attr('action', '<?php echo base_url() ?>tariflps/updatetariflps');
      $.ajax({
        url: '<?= base_url() ?>tariflps/viewtariflps',
        type: 'get',
        dataType: 'json',
        data: {
          id: id
        },
        success: function(data) {
          $('input[name=id]').val(data.id);
          $('input[name=nama]').val(data.nama);
          $('select[name=jenis_zona]').val(data.id_jenis_zona);
          $('select[name=golongan]').val(data.golongan);
          $('input[name=tarif_perkg]').val(data.tarif_perkg);
          $('input[name=tarif_perbln]').val(data.tarif_perbln);
        }
      });
    });
    //hapus
    $('#tampildata').on('click', '.item-delete', function() {
      $("#btnDelete").show();
      $("#btnLoadingDelete").hide();
      var id = $(this).attr('data');
      $('#modalHapus').modal('show');
      $('#modalHapus').find('.modal-title').text('Konfirmasi Hapus Data Tarif');
      $('#modalHapus').find('.modal-isi').text('Yakin Menghapus Data Tarif Ini??');
      $('#btnDelete').unbind().click(function() {
        $.ajax({
          url: '<?php echo base_url() ?>tariflps/deletetariflps',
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
    Inputmask().mask("periode");
    Inputmask().mask("expired");
  </script>

</body>

</html>