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
							<span class="text">Trayek Truk</span>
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
								<table class="table table-bordered" id="datatruck" width="100%" cellspacing="0">
									<thead>
										<tr>
											<th width="5%">No</th>
											<th width="30%">Wajib Retribusi</th>
											<th width="25%">Nama Sopir</th>
											<th width="15%">No Polisi</th>
											<th width="15%">Kecamatan</th>
											<th width="15%">Titik Angkut</th>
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
						<input type="hidden" name="kd_sumber" id="kd_sumber" value="0">
						<input type="hidden" name="kd_pemilik" id="kd_pemilik" value="0">
						<input type="hidden" name="kd_truck" id="kd_truck" value="0">
						<input type="hidden" name="alamat" id="alamat" value="0">
						<input type="hidden" name="np" id="np" value="0">
						<input type="hidden" name="sopir" id="sopir" value="0">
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
							<div class="form-group col-md-12">
								<label for="pemilik">Titik Angkut</label>
								<input type="text" rows="2" class="form-control" id="pemilik" name="pemilik" style="text-transform:uppercase">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="alamat1">Alamat</label>
								<textarea type="text" class="form-control" id="alamat1" name="alamat1" style="text-transform:uppercase" readonly></textarea>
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
								<label for="beratsampah">Berat Sampah (Kg)</label>
								<div class="input-group">
									<input type="number" class="form-control" id="beratsampah" name="beratsampah" style="text-transform:uppercase">
									<div class="input-group-prepend">
										<div class="input-group-text">Kg</div>
									</div>
								</div>
							</div>
							<div class="form-group col-md-4">
								<label for="cp">Contact Person</label>
								<input type="text" class="form-control" id="cp" name="cp" style="text-transform:uppercase">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-4">
							<button type="button" id="btnInsert" class="btn btn-primary">Simpan</button>
							<button id="btnLoading" class="btn btn-primary" type="button" disabled>
							<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
							Loading...
							</button>
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
							<div>
						</div>
					</form>
				</div>
				<div class="modal-footer">
					<div class="form-row">
					<div class="table-responsive">
						<table class="table table-bordered" id="datatrayek" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th width="5%">No</th>
									<th width="30%">Titik Angkut</th>
									<th width="25%">Alamat</th>
									<th width="15%">Kecamatan</th>
									<th width="15%">Berat Sampah</th>
									<th width="15%">Contact Person</th>
								</tr>
							</thead>
							<tbody id="tampildata">

							</tbody>
						</table>
					</div>
				</div>
				</div>
				
			</div>
		</div>
	</div>
	
	</div>
	</div>
	<!-- Modal + Truck-->

	<!-- Modal Edit Truck-->
	<div id="modalTruckEdit" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Modal title</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<form autocomplete="off" id="formTruckEdit" name="formTruck" action="" method="POST">
						<input type="hidden" name="kd_sumber1" id="kd_sumber1" value="0">
						<input type="hidden" name="kd_pemilik1" id="kd_pemilik1" value="0">
						<input type="hidden" name="kd_truck1" id="kd_truck1" value="0">
						<input type="hidden" name="alamat3" id="alamat3" value="0">
						<input type="hidden" name="np1" id="np1" value="0">
						<input type="hidden" name="sopir1" id="sopir1" value="0">
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="nolambung1">No Lambung</label>
								<input type="number" class="form-control" id="nolambung1" name="nolambung1">
							</div>
							<div class="form-group col-md-6">
								<label for="nopol1">No Polisi</label>
								<input type="text" class="form-control" id="nopol1" name="nopol1" style="text-transform:uppercase" readonly>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="pemilik1">Wajib Retribusi</label>
								<input type="text" rows="2" class="form-control" id="pemilik1" name="pemilik1" style="text-transform:uppercase">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="alamat2">Alamat</label>
								<textarea type="text" class="form-control" id="alamat2" name="alamat2" style="text-transform:uppercase" readonly></textarea>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-4">
								<label for="kecamatan1">Kecamatan</label>
								<select class="selectpicker form-control" data-live-search="true" width="100%" name="kecamatan1" id="kecamatan1">
									<option selected="selected" value="">Pilih Kecamatan</option>
									<?php
									foreach ($kecamatan as $data) { ?>
										<option value="<?= $data->kecamatan ?>"><?= $data->kecamatan; ?></option>
									<?php } ?>
								</select>
							</div>
							<div class="form-group col-md-4">
								<label for="beratsampah1">Berat Sampah (Kg)</label>
								<div class="input-group">
									<input type="number" class="form-control" id="beratsampah1" name="beratsampah1" style="text-transform:uppercase">
									<div class="input-group-prepend">
										<div class="input-group-text">Kg</div>
									</div>
								</div>
							</div>
							<div class="form-group col-md-4">
								<label for="cp1">Contact Person</label>
								<input type="text" class="form-control" id="cp1" name="cp1" style="text-transform:uppercase">
							</div>
						</div>
					</form>
				</div>
				<div class="modal-footer">
					<button type="button" id="btnInsertEdit" class="btn btn-primary">Simpan</button>
					<button id="btnLoadingEdit" class="btn btn-primary" type="button" disabled>
						<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
						Loading...
					</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal Edit Truck-->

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
	<?php $this->load->view('template/code'); ?>
	<!--JavaScript-->
	<script type="text/javascript">
		$(document).ready(function() {
			function getDataTrayek(nolambung){
				var table = $('#datatrayek').DataTable();
				table.destroy();
				table = $('#datatrayek').DataTable({
				processing: true,
				serverSide: true,
				'paging': true,
				'lengthChange': true,
				'ordering': false,
				'autoWidth': true,
				'ordering': false,
				"ajax": {
				'url' : '<?= base_url() ?>trayektruck/tampilTrayek',
				"type": "POST",
					"data": function ( data ) {
						data.nolambung = nolambung;
					}
				},
				'lengthMenu': [
					[10, 25, 50, 1],
					[10, 25, 50, "All"]
				],
				'columns': [{data: 'no'},
							{data: 'nama'},	
							{data: 'alamatsumber'},
							{data: 'kecamatan'},
							{data: 'beratkosong'},
							{data: 'contactperson'}
				]
				});
				table.ajax.reload();
			}


			$("#pemilik").blur(function() {
				var keyEvent = $.Event("keydown");
				keyEvent.keyCode = $.ui.keyCode.ENTER;
				$(this).trigger(keyEvent);
			}).autocomplete({
				autoFocus: true,
				source: "<?php echo site_url('trayektruck/getwajibretribusi'); ?>",
				select: function(event, ui) {
					$('[name="kd_pemilik"]').val(ui.item.idva);
					$('[name="pemilik"]').val(ui.item.nama);
					$('[name="alamat"]').val(ui.item.alamat);
					$('[name="alamat1"]').val(ui.item.alamat);
					$('select[name=kecamatan]').val(ui.item.kecamatan).trigger('change');
				}
			});

			$("#pemilik1").blur(function() {
				var keyEvent = $.Event("keydown");
				keyEvent.keyCode = $.ui.keyCode.ENTER;
				$(this).trigger(keyEvent);
			}).autocomplete({
				autoFocus: true,
				source: "<?php echo site_url('trayektruck/getwajibretribusi'); ?>",
				select: function(event, ui) {
					$('[name="kd_pemilik1"]').val(ui.item.idva);
					$('[name="pemilik1"]').val(ui.item.nama);
					$('[name="alamat2"]').val(ui.item.alamat);
					$('[name="alamat3"]').val(ui.item.alamat);
					$('select[name=kecamatan1]').val(ui.item.kecamatan).trigger('change');

				}
			});

			$("#nolambung").blur(function() {
				var keyEvent = $.Event("keydown");
				keyEvent.keyCode = $.ui.keyCode.ENTER;
				$(this).trigger(keyEvent);
			}).autocomplete({
				autoFocus: true,
				source: "<?php echo site_url('trayektruck/get_lambung'); ?>",
				select: function(event, ui) {
					$('[name="nolambung"]').val(ui.item.nolambung);
					$('[name="kd_truck"]').val(ui.item.idtruck);
					$('[name="nopol"]').val(ui.item.nopol);
					$('[name="np"]').val(ui.item.nopol);
					$('[name="sopir"]').val(ui.item.sopir);
					getDataTrayek(ui.item.nolambung);
				}
			});

			
		});
	</script>
	<script>
		var table;
		$(function() {
			table = $('#datatruck').DataTable({
				processing: true,
				serverSide: true,
				'paging': true,
				'lengthChange': true,
				'ordering': false,
				'autoWidth': true,
				'ordering': false,
				'dom': 'lBfrtip',
				'buttons': [{
						extend: 'excel',
						exportOptions: {
							orthogonal: 'sort'
						},
						customizeData: function(data) {
							for (var i = 0; i < data.body.length; i++) {
								for (var j = 0; j < data.body[i].length; j++) {
									data.body[i][j] = '\u200C' + data.body[i][j];
								}
							}
						}
					},
					'pdf'
				],
				'lengthMenu': [
					[10, 25, 50, 1],
					[10, 25, 50, "All"]
				],
				"ajax": {
					'url': '<?= base_url() ?>trayektruck/tampilSumber',
					"type": "POST"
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
						data: 'kecamatan'
					},
					{
						data: 'alamat'
					},
					{
						data: 'edit',
						className: "text-center"
					},
					{
						data: 'delete',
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
			$('#modalTruck').modal('show');
			$('#modalTruck').find('.modal-title').text('Tambah Data Trayek Truk');
			$('#formTruck').attr('action', '<?= base_url() ?>trayektruck/inputsumber');
			$('#formTruck')[0].reset();
			$('.selectpicker').val('').selectpicker('refresh');
		});
		function getDataTrayek(nolambung){
			var table = $('#datatrayek').DataTable();
			table.destroy();
			table = $('#datatrayek').DataTable({
			processing: true,
			serverSide: true,
			'paging': true,
			'lengthChange': true,
			'ordering': false,
			'autoWidth': true,
			'ordering': false,
			"ajax": {
			'url' : '<?= base_url() ?>trayektruck/tampilTrayek',
			"type": "POST",
				"data": function ( data ) {
					data.nolambung = nolambung;
				}
			},
			'lengthMenu': [
				[10, 25, 50, 1],
				[10, 25, 50, "All"]
			],
			'columns': [{data: 'no'},
						{data: 'nama'},	
						{data: 'alamatsumber'},
						{data: 'kecamatan'},
						{data: 'beratkosong'},
						{data: 'contactperson'}
			]
			});
			table.ajax.reload();
		}
		//Action Insert Trayek
		$('#btnInsert').click(function() {
			var url = $('#formTruck').attr('action');
			var data = $('#formTruck').serialize();

			var pemilik = $('input[name=pemilik]');
			var lambung = $('input[name=nolambung]');
			var kecamatan = $('select[name=kecamatan]');
			var beratsampah = $('input[name=beratsampah]');
			var cp = $('input[name=cp]');

			var result = '';
			if (lambung.val() == '') {
				alert("No Lambung Belum Terisi!");
				$('#nolambung').focus();
				return false;
			} else {
				result += 1;
			}
			if (pemilik.val() == '') {
				alert("Wajib Retribusi Belum Terisi!");
				$('#pemilik').focus();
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

			if (result == '11111') {
				$("#btnInsert").hide();
				$("#btnLoading").show();
				$.ajax({
					url: url,
					type: 'post',
					dataType: 'json',
					data: data,
					success: function(respon) {
						//$('#modalTruck').modal('hide');
						//$('#formTruck')[0].reset();
						$("#btnInsert").show();
						$("#btnLoading").hide();console.log('1');
						getDataTrayek(lambung.val());console.log('2');
						if (respon.type == 'add') {console.log('3');
							var type = "Input";
						} else if (respon.type == 'update') {console.log('4');
							var type = "Ubah";
						}console.log('5');
						$('.alert-success').html('Berhasil ' + type + ' Data Trayek').fadeIn().delay(2000).fadeOut('slow');
						table.ajax.reload();console.log('6');
						//$('select').selectpicker("refresh");
						//$("#kecamatan").selectpicker('deselectAll');
						$('.selectpicker').val('').selectpicker('refresh');
						$("#btnInsert").show();
						$("#btnLoading").hide();
						$('[name="pemilik"]').val("");
						$('[name="kd_pemilik"]').val("");
						$('[name="alamat"]').val("");
						$('[name="alamat1"]').val("");
						$('[name="beratsampah"]').val("");
						$('[name="cp"]').val("");
						console.log('7');
					}
				});
			}
		});
		//Action Update Trayek
		$('#btnInsertEdit').click(function() {
			var url = $('#formTruckEdit').attr('action');
			var data = $('#formTruckEdit').serialize();

			var pemilik = $('input[name=pemilik1]');
			var lambung = $('input[name=nolambung1]');
			var kecamatan = $('select[name=kecamatan1]');
			var beratsampah = $('input[name=beratsampah1]');
			var cp = $('input[name=cp1]');

			var result = '';
			if (lambung.val() == '') {
				alert("No Lambung Belum Terisi!");
				$('#nolambung1').focus();
				return false;
			} else {
				result += 1;
			}
			if (pemilik.val() == '') {
				alert("Wajib Retribusi Belum Terisi!");
				$('#pemilik1').focus();
				return false;
			} else {
				result += 1;
			}
			if (kecamatan.val() == '') {
				alert("Kecamatan Belum Dipilih!");
				$('#kecamatan1').focus();
				return false;
			} else {
				result += 1;
			}
			if (beratsampah.val() == '') {
				alert("Berat Sampah Belum Terisi!");
				$('#alamat1').focus();
				return false;
			} else {
				result += 1;
			}
			if (cp.val() == '') {
				alert("Contact Person Belum Terisi!");
				$('#cp1').focus();
				return false;
			} else {
				result += 1;
			}

			if (result == '11111') {
				$("#btnInsertEdit").hide();
				$("#btnLoadingEdit").show();
				$.ajax({
					url: url,
					type: 'post',
					dataType: 'json',
					data: data,
					success: function(respon) {
						$('#modalTruckEdit').modal('hide');
						$('#formTruckEdit')[0].reset();
						if (respon.type == 'add') {
							var type = "Input";
						} else if (respon.type == 'update') {
							var type = "Ubah";
						}
						$('.alert-success').html('Berhasil ' + type + ' Data Trayek').fadeIn().delay(2000).fadeOut('slow');
						table.ajax.reload();
						$('.selectpicker').val('').selectpicker('refresh');
					}
				});
			}
		});
		//edit
		$('#tampildata').on('click', '.item-edit', function() {
			$("#btnInsertEdit").show();
			$("#btnLoadingEdit").hide();
			$('#formTruckEdit')[0].reset();
			var id = $(this).attr('data');
			$('#modalTruckEdit').modal('show');
			$('#modalTruckEdit').find('.modal-title').text('Edit Data Sumber Sampah');
			$('#formTruckEdit').attr('action', '<?php echo base_url() ?>trayektruck/updatesumber');
			$.ajax({
				url: '<?= base_url() ?>trayektruck/viewsumber',
				type: 'get',
				dataType: 'json',
				data: {
					id: id
				},
				success: function(data) {
					$('input[name=kd_sumber1]').val(data.idsumber);
					$('input[name=kd_pemilik1]').val(data.idpemilik);
					$('input[name=nolambung1]').val(data.idtruck);
					$('input[name=kd_truck1]').val(data.idtruck);
					$('input[name=nopol1]').val(data.nopol);
					$('input[name=np1]').val(data.nopol);
					$('input[name=sopir1]').val(data.sopir);
					$('input[name=pemilik1]').val(data.namapemilik);
					$('input[name=sumbersampah1]').val(data.sumbersampah);
					//$('select[name=kecamatan1]').val(data.kecamatan);
					$('textarea[name=alamat2]').val(data.alamatsumber);
					$('input[name=beratsampah1]').val(data.beratsampah);
					$('input[name=cp1]').val(data.contactpersonsumber);
					$('select[name=kecamatan1]').val(data.kecamatan).trigger('change');

				}
			});
		});
		//hapus
		$('#tampildata').on('click', '.item-delete', function() {
		  //  alert('test');
			$("#btnDelete").show();
			$("#btnLoadingDelete").hide();
			var id = $(this).attr('data');
			$('#modalHapus').modal('show');
			$('#modalHapus').find('.modal-title').text('Konfirmasi Hapus Data Sumber Sampah');
			$('#modalHapus').find('.modal-isi').text('Yakin Menghapus Data Sumber Sampah Ini??');
			$('#btnDelete').unbind().click(function() {
				$.ajax({
					url: '<?php echo base_url() ?>trayektruck/deletesumber',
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