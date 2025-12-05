<!DOCTYPE html>
<html lang="en">

<?php $this->load->view('template/head');?>
<style>
  input[type=number]::-webkit-inner-spin-button, 
  input[type=number]::-webkit-outer-spin-button 
  { 
  -webkit-appearance: none; 
  margin: 0; 
  }
  </style>
<body id="page-top">

  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <?php $this->load->view('template/menu');?>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar -->
        <?php $this->load->view('template/topbar');?>
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-2 text-gray-800"><?= $dashboard ?></h1>
          <div class="mb-4">
		  <button id="btnAdd" type="button" class="btn btn-primary btn-icon-split">
            <span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>
            <span class="text">Tarif</span>
          </button>
		  </div>
		  <div class="alert alert-success" role="alert" style="display : none;" ></div>

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary"><?= $headtable ?></h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="datatarif" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th width="5%">No</th>
					  <th width="45%">Nama Tarif</th>
                      <th width="20%">Tarif (Rp)</th>
                      <th width="20%">Tonase (Ton)</th>
					  <th width="5%">Edit</th>
					  <th width="5%">Hapus</th>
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
      <?php $this->load->view('template/footer');?>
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
  <?php $this->load->view('template/logout');?>
  <!-- Logout Modal-->
  <!-- Modal + Pemilik-->
  <div id="modalTarif" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
		<div class="modal-header">
			<h5 class="modal-title">Modal title</h5>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			  <span aria-hidden="true">&times;</span>
			</button>
		</div>
		<div class="modal-body">
			<form autocomplete="off" id="formTarif" name="formTarif" action="" method="POST">
				<input type="hidden" name="kd_tarif" id="kd_tarif" value="0">
				<div class="form-row">
					<div class="form-group col-md-12">
						<label for="namatarif">Nama Tarif</label>
						<input type="text" class="form-control" id="namatarif" name="namatarif" style="text-transform:uppercase">
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-12">
						<label for="tarif">Tarif (Rp)</label>
						<input type="number" class="form-control" id="tarif" name="tarif">
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-12">
						<label for="tonase">Tonase (Ton)</label>
						<input type="number" class="form-control" id="tonase" name="tonase">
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
  <?php $this->load->view('template/code');?>
  <!--JavaScript-->
<script>
var table;
    $(function() {
     table =   $('#datatarif').DataTable({
			processing : true,
			serverSide : true,
			'paging': true,
            'lengthChange': true,
            'ordering': false,
            'autoWidth': true,
			'ordering': false,
			"ajax": {
            'url' : '<?= base_url() ?>tarif/tampilTarif',
            "type": "POST"
			},
				'columns' : [
						{data: 'no'},
						{data: 'nama'},
						{data: 'tarif',className:"text-right"},
						{data: 'tonase',className:"text-right"},
						{data: 'edit',className:"text-center"},
						{data: 'delete',className:"text-center"}
						]
        })
    });
</script>
<script>
//modalinsertpemilik
    $('#btnAdd').click(function() {
		$("#btnInsert").show();
		$("#btnLoading").hide();
        $('#modalTarif').modal('show');
        $('#modalTarif').find('.modal-title').text('Tambah Data Tarif');
        $('#formTarif').attr('action', '<?= base_url() ?>tarif/inputtarif');
        $('#formTarif')[0].reset();
	});
//Action Insert/Update Pemilik
	$('#btnInsert').click(function() {
        var url		= $('#formTarif').attr('action');
        var data	= $('#formTarif').serialize();

		var nama  	= $('input[name=namatarif]');
		var tarif  	= $('input[name=tarif]');
		var tonase	= $('input[name=tonase]');

        var result = '';
              
		if (nama.val() == '') {
			alert("Nama Tarif Belum Terisi!");
			$('#namatarif').focus(); 
			return false;
        } else {
            result += 1;
        } 
		if (tarif.val() == '') {
			alert("Tarif Belum Terisi!");
			$('#tarif').focus(); 
			return false;
        } else {
            result += 1;
        }
		if (tonase.val() == '') {
			alert("Tonase Belum Terisi!");
			$('#tonase').focus(); 
			return false;
        } else {
            result += 1;
        }
		
       if(result == '111'){
			$("#btnInsert").hide();
			$("#btnLoading").show();
			$.ajax({
                url: url,
                type: 'post',
                dataType: 'json',
                data: data,
                success: function(respon) {														
						$('#modalTarif').modal('hide');
						$('#formTarif')[0].reset();
						if (respon.type == 'add') {
							var type = "Input";
						} else if (respon.type == 'update') {
							var type = "Ubah";
						}
						$('.alert-success').html('Berhasil ' + type + ' Data Tarif').fadeIn().delay(2000).fadeOut('slow');
						table.ajax.reload();							
						}
                });
		}              
        });
//edit
    $('#tampildata').on('click', '.item-edit', function() {
		$("#btnInsert").show();
		$("#btnLoading").hide();
        $('#formTarif')[0].reset();
        var id = $(this).attr('data');
        $('#modalTarif').modal('show');
        $('#modalTarif').find('.modal-title').text('Edit Data Tarif');
        $('#formTarif').attr('action', '<?php echo base_url() ?>tarif/updatetarif');
            $.ajax({
                url: '<?= base_url() ?>tarif/viewtarif',
                type: 'get',
                dataType: 'json',
                data: {
                    id: id
                },
                success: function(data) {
					$('input[name=kd_tarif]').val(data.id);
					$('input[name=namatarif]').val(data.namatarif);
					$('input[name=tarif]').val(data.tarif);
					$('input[name=tonase]').val(data.tonase);
					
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
                url: '<?php echo base_url() ?>tarif/deletetarif',
                type: 'get',
                dataType: 'json',
                data: {
                id: id
                },
                success: function(respon) {
					$("#btnDelete").hide();
					$("#btnLoadingDelete").show();
                    $('#modalHapus').modal('hide');
                    $('.alert-success').html('Berhasil Hapus Data Tarif').fadeIn().delay(2000).fadeOut('slow');
                    table.ajax.reload();
                    }
                });
            });
        });
</script>

</body>

</html>
