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
            <span class="text">Trayek Truk</span>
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
                <table class="table table-bordered" id="datatruck" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th width="5%">No</th>
					  <th width="30%">Wajib Retribusi</th>
					  <th width="25%">Nama Sopir</th>
					  <th width="15%">No Polisi</th>
					  <th width="15%">Kecamatan</th>
					  <th width="15%">Alamat</th>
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
				<input type="hidden" name="kd_sumber" id="kd_sumber" value="0">
				<input type="hidden" name="kd_pemilik" id="kd_pemilik" value="0">
				<input type="hidden" name="kd_truck" id="kd_truck" value="0">
				<input type="hidden" name="np" id="np" value="0">
				<input type="hidden" name="sopir" id="sopir" value="0">
				<div class="form-row">
					<div class="form-group col-md-12">
						<label for="pemilik">Wajib Retribusi</label>
						<input type="text" class="form-control" id="pemilik" name="pemilik" style="text-transform:uppercase">						
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-6">
						<label for="nolambung">No Lambung</label>
						<input type="number" class="form-control" id="nolambung" name="nolambung">
					</div>
					<div class="form-group col-md-6">
						<label for="nopol">No Polisi</label>
						<input type="text" class="form-control" id="nopol" name="nopol" style="text-transform:uppercase" readonly>						
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-6">
						<label for="kecamatan">Kecamatan</label>
						<select class="selectpicker form-control" data-live-search="true" width="100%" name="kecamatan" id="kecamatan">
						  <option selected="selected" data-tokens="ketchup mustard" value="" >Pilih Kecamatan</option>
						  <?php
                                foreach ($kecamatan as $data) { ?>
                                    <option value="<?= $data->kecamatan ?>"><?= $data->kecamatan; ?></option>
                                <?php } ?>
						</select>						
					</div>
					<div class="form-group col-md-6">
						<label for="alamat">Alamat</label>
						<input type="text" class="form-control" id="alamat" name="alamat" style="text-transform:uppercase">						
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-6">
						<label for="beratsampah">Berat Sampah (Ton)</label>
						<input type="number" class="form-control" id="beratsampah" name="beratsampah" style="text-transform:uppercase">						
					</div>
					<div class="form-group col-md-6">
						<label for="cp">Contact Person</label>
						<input type="text" class="form-control" id="cp" name="cp" style="text-transform:uppercase">						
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
  <!-- Modal Hapus Truck-->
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
  <!-- Modal Hapus Truck-->
  <!--JavaScript-->
  <?php $this->load->view('template/code');?>
  <!--JavaScript-->
<script type="text/javascript">
$(document).ready(function(){ 
		$( "#pemilik" ).blur(function(){
         var keyEvent = $.Event("keydown");
         keyEvent.keyCode = $.ui.keyCode.ENTER;
         $(this).trigger(keyEvent);
		 }).autocomplete({
			 autoFocus: true,
            source: "<?php echo site_url('truck/get_autocomplete');?>",
			 select: function (event, ui) {
				$('[name="kd_pemilik"]').val(ui.item.kode); 
				$('[name="pemilik"]').val(ui.item.nama); 
			}
		 });
		 
		 $( "#nolambung" ).blur(function(){
         var keyEvent = $.Event("keydown");
         keyEvent.keyCode = $.ui.keyCode.ENTER;
         $(this).trigger(keyEvent);
		 }).autocomplete({
			 autoFocus: true,
			 source: "<?php echo site_url('sbsampah/get_lambung');?>",
			 select: function (event, ui) {
				$('[name="nolambung"]').val(ui.item.nolambung);
				$('[name="kd_truck"]').val(ui.item.idtruck);
				$('[name="nopol"]').val(ui.item.nopol);
				$('[name="np"]').val(ui.item.nopol);
				$('[name="sopir"]').val(ui.item.sopir);
			}
		 });
    });
</script>
<script>
var table;
    $(function() {
     table =   $('#datatruck').DataTable({
			processing : true,
			serverSide : true,
			'paging': true,
            'lengthChange': true,
            'ordering': false,
            'autoWidth': true,
			'ordering': false,
			"ajax": {
            'url' : '<?= base_url() ?>sbsampah/tampilSumber',
            "type": "POST"
			},
				'columns' : [
						{data: 'no'},
						{data: 'nama'},
						{data: 'sopir'},
						{data: 'nopol'},
						{data: 'kecamatan'},
						{data: 'alamat'},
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
        $('#modalTruck').modal('show');
        $('#modalTruck').find('.modal-title').text('Tambah Data Trayek Truk');
        $('#formTruck').attr('action', '<?= base_url() ?>sbsampah/inputsumber');
        $('#formTruck')[0].reset();
	});
//Action Insert/Update Pemilik
	$('#btnInsert').click(function() {
        var url		= $('#formTruck').attr('action');
        var data	= $('#formTruck').serialize();

		var pemilik  	= $('input[name=pemilik]');
		var lambung  	= $('input[name=nolambung]');
		var kecamatan	= $('select[name=kecamatan]');
		var alamat  	= $('input[name=alamat]');
		var beratsampah	= $('input[name=beratsampah]');
		var cp		  	= $('input[name=cp]');

        var result = '';
              
		if (pemilik.val() == '') {
			alert("Nama Pemilik Belum Terisi!");
			$('#pemilik').focus(); 
			return false;
        } else {
            result += 1;
        }
		if (lambung.val() == '') {
			alert("No Lambung Belum Terisi!");
			$('#nolambung').focus(); 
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
		if (alamat.val() == '') {
			alert("Alamat Belum Terisi!");
			$('#alamat').focus(); 
			return false;
        } else {
            result += 1;
        }	
		if (beratsampah.val() == '') {
			alert("Berat Sampah Belum Terisi!");
			$('#alamat').focus(); 
			return false;
        } else {
            result += 1;
        }	
		if (cp.val() == '') {
			alert("Contact Person Belum Terisi!");
			$('#cp').focus(); 
			return false;
        } else {
            result += 1;
        }
		
       if(result == '111111'){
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
						$('.alert-success').html('Berhasil ' + type + ' Data Truck').fadeIn().delay(2000).fadeOut('slow');
						table.ajax.reload();				
						$('select').selectpicker("refresh");						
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
        $('#modalTruck').find('.modal-title').text('Edit Data Sumber Sampah');
        $('#formTruck').attr('action', '<?php echo base_url() ?>sbsampah/updatesumber');
            $.ajax({
                url: '<?= base_url() ?>sbsampah/viewsumber',
                type: 'get',
                dataType: 'json',
                data: {
                    id: id
                },
                success: function(data) {
					$('input[name=kd_sumber]').val(data.idsumber);
					$('input[name=kd_pemilik]').val(data.idpemilik);
					$('input[name=nolambung]').val(data.idtruck);
					$('input[name=kd_truck]').val(data.idtruck);
					$('input[name=nopol]').val(data.nopol);
					$('input[name=np]').val(data.nopol);
					$('input[name=sopir]').val(data.sopir);
					$('input[name=pemilik]').val(data.pemilik);
					$('input[name=sumbersampah]').val(data.sumbersampah);
					$('select[name=kecamatan]').val(data.kecamatan);
					$('input[name=alamat]').val(data.alamatsumber);
					$('input[name=beratsampah]').val(data.beratsampah);
					$('input[name=cp]').val(data.contactpersonsumber);					
					$('.selectpicker').selectpicker('refresh');
					
					
                }
            });
        });
 //hapus
    $('#tampildata').on('click', '.item-delete', function() {
		$("#btnDelete").show();
		$("#btnLoadingDelete").hide();
        var id = $(this).attr('data');
        $('#modalHapus').modal('show');
        $('#modalHapus').find('.modal-title').text('Konfirmasi Hapus Data Sumber Sampah');
		$('#modalHapus').find('.modal-isi').text('Yakin Menghapus Data Sumber Sampah Ini??');
        $('#btnDelete').unbind().click(function() {
            $.ajax({
                url: '<?php echo base_url() ?>sbsampah/deletesumber',
                type: 'get',
                dataType: 'json',
                data: {
                id: id
                },
                success: function(respon) {
					$("#btnDelete").hide();
					$("#btnLoadingDelete").show();
                    $('#modalHapus').modal('hide');
                    $('.alert-success').html('Berhasil Hapus Data Sumber Sampah').fadeIn().delay(2000).fadeOut('slow');
                    table.ajax.reload();
                    }
                });
            });
        });
</script>

</body>

</html>
