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
            <span class="text">Top Up</span>
          </button>
		  <button id="btnLaporan" type="button" class="btn btn-success btn-icon-split">
            <span class="icon text-white-50"><i class="fas fa-fw fa-print"></i></span>
            <span class="text">Laporan</span>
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
                <table class="table table-bordered" id="datatopup" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th width="5%">No</th>
					  <th width="35%">Nama Pemilik</th>
                      <th width="20%">Tarif (Rp)</th>
                      <th width="20%">Tonase (Ton)</th>
					  <th width="20%">Tanggal Top Up</th>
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
				<input type="hidden" name="kd_pemilik" id="kd_pemilik" value="0">
				<div class="form-row">
					<div class="form-group col-md-12">
						<label for="nama">Nama Pemilik</label>
						<input type="text" class="form-control" id="nama" name="nama" style="text-transform:uppercase">
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-12">
						<label for="tarif">Pilih Tarif</label>
						<select class="form-control form-control-lg" id="tarif" name="tarif">
                            <option selected="selected" value="">Pilih Tarif</option>
                            <?php
                            foreach ($tarif as $data) { ?>
                            <option value="<?= $data->id ?>"><?= number_format($data->tarif,0,',','.') ?> (<?= $data->tonase ?> Ton)</option>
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
  <!-- Modal Laporan-->
  <div id="modalreport" class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
		<div class="modal-header">
			<h5 class="modal-title">Modal title</h5>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			  <span aria-hidden="true">&times;</span>
			</button>
		</div>
		<div class="modal-body">
			<form autocomplete="off" id="formReport" action="" method="POST" enctype="multipart/form-data" target="_blank">
				<div class="form-row">
					<div class="form-group col-md-6">
						<label for="tanggalawal">Tanggal Penimbangan Awal</label>
						<input type="text" class="form-control" id="tanggalawal" name="tanggalawal" data-inputmask="'alias': 'datetime', 'inputFormat': 'dd-mm-yyyy'" required>
					</div>
					<div class="form-group col-md-6">
						<label for="tanggalakhir">Tanggal Penimbangan Akhir</label>
						<input type="text" class="form-control" id="tanggalakhir" name="tanggalakhir" data-inputmask="'alias': 'datetime', 'inputFormat': 'dd-mm-yyyy'" required>
					</div>
				</div>
				
		<div class="modal-footer">
			<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <input type="submit" id="btnCetak" value="Cetak" class="btn btn-primary"/>
		</div>
			</form>
		</div>
      </div>
    </div>
  </div>
  <!-- Modal Laporan-->
  <!--JavaScript-->
  <?php $this->load->view('template/code');?>
  <!--JavaScript-->
<script type="text/javascript">
    $(document).ready(function(){ 
        $('#nama').autocomplete({
            source: "<?php echo site_url('topup/get_autocomplete');?>",
			select: function (event, ui) {
				$('[name="kd_pemilik"]').val(ui.item.kode); 
				$('[name="nama"]').val(ui.item.nama); 
			}
        }); 
    });
</script>
<script>
var table;
    $(function() {
     table =   $('#datatopup').DataTable({
			processing : true,
			serverSide : true,
			'paging': true,
            'lengthChange': true,
            'ordering': false,
            'autoWidth': true,
			'ordering': false,
			"ajax": {
            'url' : '<?= base_url() ?>topup/tampilTopup',
            "type": "POST"
			},
				'columns' : [
						{data: 'no'},
						{data: 'nama'},
						{data: 'tarif',className:"text-right"},
						{data: 'tonase',className:"text-right"},
						{data: 'tanggal',className:"text-center"}
						]
        })
    });
</script>
<script>
//modalreport
    $('#btnLaporan').click(function() {
        $('#modalreport').modal('show');
        $('#modalreport').find('.modal-title').text('Report Penimbangan');
        $('#formReport').attr('action', '<?= base_url() ?>topup/laporan');
        $('#formReport')[0].reset();
				
	});
//modalinsertpemilik
    $('#btnAdd').click(function() {
		$("#btnInsert").show();
		$("#btnLoading").hide();
        $('#modalTarif').modal('show');
        $('#modalTarif').find('.modal-title').text('Top Up Saldo Tonase');
        $('#formTarif').attr('action', '<?= base_url() ?>topup/inputtopup');
        $('#formTarif')[0].reset();
	});
//Action Insert/Update Pemilik
	$('#btnInsert').click(function() {
        var url		= $('#formTarif').attr('action');
        var data	= $('#formTarif').serialize();

		var nama  	= $('input[name=nama]');
		var tarif  	= $('input[name=tarif]');

        var result = '';
              
		if (nama.val() == '') {
			alert("Nama Pemilik Belum Terisi!");
			$('#nama').focus(); 
			return false;
        } else {
            result += 1;
        } 
		if (tarif.val() == '') {
			alert("Nominal Tarif Belum Dipilih!");
			$('#tarif').focus(); 
			return false;
        } else {
            result += 1;
        }
		
       if(result == '11'){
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
						$('.alert-success').html('Berhasil Top Up').fadeIn().delay(2000).fadeOut('slow');
						table.ajax.reload();							
						}
                });
		}              
        });

</script>
<script>
Inputmask().mask("tanggalawal");
Inputmask().mask("tanggalakhir");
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
