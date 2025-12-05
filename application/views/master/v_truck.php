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
									<div class="col-md-4">
										<button id="btnAdd" type="button" class="btn btn-primary btn-icon-split">
											<span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>
											<span class="text">Tambah Truck Baru</span>
										</button>
									</div>
									<div class="form-group col-md-4">
										<select name="jenispemilik" id="jenispemilik" class="form-control">
											<option value="" selected>Pilih Jenis Penerima Jasa Layanan</option>
											<option value="DLHK">DLHK</option>
											<option value="SWASTA">SWASTA</option>
											<option value="PEMBEBASAN TARIF">Pembebasan Tarif</option>
											<!--<option value="OPERASIONAL TPA (RESIDU TPA)">Operasional TPA (Residu TPA)</option>-->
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
											<th width="20%">ID VA</th>
											<th width="20%">Penerima Jasa Layanan</th>
											<th width="20%">Kecamatan</th>
											<th width="20%">Alamat</th>
											<th width="20%">Jenis Penerima Jasa Layanan</th>
											<!-- <th width="20%">Jenis Kendaraan Lama</th> -->
											<th width="20%">Jenis Kendaraan (M3) Sesuai Perbub 51 TH 2023</th>
											<th width="10%">No Lambung</th>
											<th width="20%">Nama Sopir</th>
											<th width="5%">Username</th>
											<th width="10%">No Polisi</th>
											<th width="10%">Status</th>
											<th width="10%">RFID</th>
											<th width="5%">UUID / RFID</th>
											<th width="10%">Max Ritasi</th>
											<th width="10%">Pemakaian Ritasi</th>
											<th width="10%">Sisa Ritasi</th>
											<!-- <th width="10%">Tarif</th> -->
											<th width="5%">Keterangan</th>
											<th width="5%">Edit</th>
											<th width="5%">Aksi</th>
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
						<input type="hidden" name="kd_pemilik" id="kd_pemilik" value="0">
						<input type="hidden" name="kd_truck" id="kd_truck" value="0">
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="nama">Penerima Jasa Layanan</label>
								<input type="text" class="form-control" id="nama" name="nama" style="text-transform:uppercase">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="sopir">Nama Sopir</label>
								<input type="text" class="form-control" id="sopir" name="sopir" style="text-transform:uppercase">
							</div>
							<div class="form-group col-md-6">
								<label for="username">Username Sopir</label>
								<input type="text" class="form-control" id="username" name="username" readonly>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="nopol">No Polisi</label>
								<input type="text" class="form-control" id="nopol" name="nopol" style="text-transform:uppercase">
							</div>
							<div class="form-group col-md-6">
								<label for="jeniskendaraan">Jenis Kendaraan</label>
								<input type="text" class="form-control" id="txt_jeniskendaraan" style="text-transform:uppercase" disabled>
								<select name="jeniskendaraan" id="jeniskendaraan" class="form-control">
									<option value="">PILIH JENIS KENDARAAN</option>
									<?php
									foreach ($jenis_kendaraan as $item) { ?>
										<option value="<?= $item->id; ?>"><?= $item->jenis_kendaraan ?></option>
									<?php } ?>
								</select>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="typekendaraan">Type Kendaraan</label>
								<input type="text" class="form-control" id="typekendaraan" name="typekendaraan" style="text-transform:uppercase">
							</div>
							<div class="form-group col-md-4">
								<label for="merk">Merk</label>
								<input type="text" class="form-control" id="merk" name="merk" style="text-transform:uppercase">
							</div>
							<div class="form-group col-md-2">
								<label for="nolambung">No Lambung</label>
								<input type="text" class="form-control" id="nolambung" name="nolambung">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-4">
								<label for="tahunpembuatan">Tahun Pembuatan</label>
								<input type="number" class="form-control" id="tahunpembuatan" name="tahunpembuatan">
							</div>
							<div class="form-group col-md-4">
								<label for="tahunpengadaan">Tahun Pengadaan</label>
								<input type="number" class="form-control" id="tahunpengadaan" name="tahunpengadaan">
							</div>
							<div class="form-group col-md-4">
								<label for="warna">Warna</label>
								<input type="text" class="form-control" id="warna" name="warna" style="text-transform:uppercase">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="norangka">No Rangka</label>
								<input type="text" class="form-control" id="norangka" name="norangka" style="text-transform:uppercase">
							</div>
							<div class="form-group col-md-6">
								<label for="nomesin">No Mesin</label>
								<input type="text" class="form-control" id="nomesin" name="nomesin" style="text-transform:uppercase">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="nobpkb">No BPKB</label>
								<input type="text" class="form-control" id="nobpkb" name="nobpkb" style="text-transform:uppercase">
							</div>
							<div class="form-group col-md-6">
								<label for="bbm">BBM</label>
								<select name="bbm" id="bbm" class="form-control">
									<option value="" selected>PILIH BBM</option>
									<option value="PREMIUM">PREMIUM</option>
									<option value="PERTALITE">PERTALITE</option>
									<option value="SOLAR">SOLAR</option>
								</select>
							</div>
						</div>
						<div class="form-row" style="display:none">
							<div class="form-group col-md-6">
								<label for="beratkosong">Berat Kosong</label>
								<div class="input-group">
									<input type="number" class="form-control" id="beratkosong" name="beratkosong">
									<div class="input-group-prepend">
										<div class="input-group-text">Kg</div>
									</div>
								</div>
							</div>
							<div class="form-group col-md-6">
								<label for="tonasemaksimal">Tonase Maksimal</label>
								<div class="input-group">
									<input type="number" class="form-control" id="tonasemaksimal" name="tonasemaksimal">
									<div class="input-group-prepend">
										<div class="input-group-text">Kg</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-row">
						    <div class="form-group col-md-6">
								<label for="stnk">STNK</label>
								<input type="text" class="form-control" id="stnk" name="stnk">
							</div>
							<div class="form-group col-md-6">
								<label for="keterangan">Keterangan</label>
								<textarea class="form-control" id="keterangan" name="keterangan"></textarea>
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
								<input type="number" class="form-control" id="uuid" name="uuid" autofocus>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<button id="btnLoadingUUID" class="btn btn-primary" type="button" disabled>
									<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
									Sedang Menyimpan Data RFID
								</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal UUID-->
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
					<button type="button" id="btnDelete" class="btn btn-danger">Ya</button>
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
		$('[data-toggle="tooltip"]').tooltip();
		
		$(document).ready(function() {
			$('#txt_jeniskendaraan').hide();

			$("#nama").blur(function() {
				var keyEvent = $.Event("keydown");
				keyEvent.keyCode = $.ui.keyCode.ENTER;
				$(this).trigger(keyEvent);
			}).autocomplete({
				autoFocus: true,
				source: "<?php echo site_url('truck/getwajibretribusi'); ?>",
				select: function(event, ui) {
					$('[name="kd_pemilik"]').val(ui.item.kode);
					$('[name="nama"]').val(ui.item.nama);
					$('#txt_jeniskendaraan').val(ui.item.jenis);

					if (ui.item.jenis != 'DLHK') {
						$('#txt_jeniskendaraan').show();
						$('#jeniskendaraan').val('');
						$('#jeniskendaraan').hide();
					} else {
						$('#txt_jeniskendaraan').hide();
						$('#jeniskendaraan').val('');
						$('#jeniskendaraan').show();
					}
				}
			});

			$('#sopir').blur(function() {
				var keyEvent = $.Event("keydown");
				keyEvent.keyCode = $.ui.keyCode.ENTER;
				$(this).trigger(keyEvent);
			}).autocomplete({
				source: "<?php echo site_url('truck/getsopir'); ?>",
				select: function(event, ui) {
				    // console.log(ui.item);
					$('[name="username"]').val(ui.item.kode);
				}
			});
		});
	</script>
	<script>
		var table;
		$(function() {
			table = $('#datatruck').DataTable();
			$('#btnCari').click(function() {

				var jenispemilik = $('select[name=jenispemilik]');
				var result = '';

				if (jenispemilik.val() == '') {
					alert("Jenis Pemilik Belum Dipilih!");
					$('#jenispemilik').focus();
					return false;
				} else {
					result += 1;
				}


				if (result == '1') {
					// table.destroy();
					table = $('#datatruck').DataTable({
						processing: true,
						serverSide: true,
						'paging': true,
						'lengthChange': true,
						'ordering': true,
						'autoWidth': true,
						destroy: true,
						"ajax": {
							'url': '<?= base_url() ?>truck/tampilTruck',
							"type": "POST",
							"data": function(data) {
								data.jenispemilik = jenispemilik.val();
							}
						},
						'dom': 'lBfrtip',
						'buttons': [{
								extend: 'excel',
								exportOptions: {
									orthogonal: 'sort'
								},
								customizeData: function(data) {
									for (var i = 0; i < data.body.length; i++) {
										for (var j = 0; j < data.body[i].length; j++) {
											// data.body[i][j] = '\u200C' + data.body[i][j];
											data.body[i][j] = data.body[i][j];

											if (j === 1 || j === 11) {
												data.body[i][j] = "\0" + data.body[i][j];
											}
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
						'columns': [{
								data: 'no',
								orderable: false
							},
							{
								data: 'idva'
							},
							{
								data: 'namapemilik'
							},
							{
								data: 'kecamatan'
							},
							{
								data: 'alamat'
							},
							{
								data: 'jenispemilik'
							},
							// {
							// 	data: 'jeniskendaraan'
							// },
							{
								data: 'jenis_kendaraan'
							},
							{
								data: 'nolambung',
								className: "text-right"
							},
							{
								data: 'sopir'
							},
							{
								data: 'username'
							},
							{
								data: 'nopol'
							},
							{
								data: 'status',
								className: "text-center",
								orderable: false,
							},
							{
								data: 'uuidtext',
								orderable: false,
								className: "text-center"
							},
							{
								data: 'uuid',
								className: "text-center"
							},
							{
								data: 'maxritasi',
								className: "text-center"
							},
							{
								data: 'pemakaianritasi',
								className: "text-center"
							},
							{
								data: 'sisaritasi',
								className: "text-center"
							},
							// {
							// 	data: null,
							// 	render: function(data, type, row, meta) {
							// 		return `(${row.nama_tarif}) Rp${ Number(row.tarif).toLocaleString('id-ID') }`;
							// 	},
							// 	className: "text-center"
							// },
							{
								data: 'keterangan',
								className: "text-center"
							},
							{
								data: 'edit',
								orderable: false,
								className: "text-center"
							},
							{
								data: null,
								render: function(data, type, row, meta) {
									console.log(row.aktif)
									if (row.aktif) {
										return row.deactivate;
									} else {
										return row.activate;
									}
								},
								orderable: false,
								className: "text-center"
							}
						]
					});
				}
			});
		});
	</script>
	<script>
		//modalinsertpemilik
		$('#btnAdd').click(function() {
			$("#btnInsert").show();
			$("#btnLoading").hide();
			$('#modalTruck').modal('show');
			$('#modalTruck').find('.modal-title').text('Tambah Data Truck');
			$('#formTruck').attr('action', '<?= base_url() ?>truck/inputtruck');
			$('#formTruck')[0].reset();
		});
		//Action Insert/Update Pemilik
		$('#btnInsert').click(function() {
			var url = $('#formTruck').attr('action');
			var data = $('#formTruck').serialize();

			var nama = $('input[name=nama]');
			var sopir = $('input[name=sopir]');
			var stnk = $('input[name=stnk]');
			var nopol = $('input[name=nopol]');
			var jenis = $('select[name=jeniskendaraan]');
			var volume = $('input[name=typekendaraan]');
			var lambung = $('input[name=nolambung]');
			var tahun = $('input[name=tahunpembuatan]');
			var warna = $('input[name=warna]');
			var rangka = $('input[name=norangka]');
			var mesin = $('input[name=nomesin]');
			var bpkb = $('input[name=nobpkb]');
			var bbm = $('select[name=bbm]');

			var result = '';

			if (nama.val() == '') {
				alert("Nama Pemilik Belum Terisi!");
				$('#nama').focus();
				return false;
			} else {
				result += 1;
			}
			if (sopir.val() == '') {
				alert("Nama Sopir Belum Terisi!");
				$('#sopir').focus();
				return false;
			} else {
				result += 1;
			}
			if (nopol.val() == '') {
				alert("Nomor Polisi Belum Terisi!");
				$('#nopol').focus();
				return false;
			} else {
				result += 1;
			}

			if ($('#txt_jeniskendaraan').val() == 'DLHK') {
				if (!jenis.val()) {
					alert("Jenis Kendaraan Belum Terisi!");
					$('#jeniskendaraan').focus();
					return false;
				} else {
					result += 1;
				}
			}

			if (volume.val() == '') {
				alert("Tipe Kendaraan Belum Terisi!");
				$('#typekendaraan').focus();
				return false;
			} else {
				result += 1;
			}
			if (tahun.val() == '') {
				alert("Tahun Truck Belum Terisi!");
				$('#tahunpembuatan').focus();
				return false;
			} else {
				result += 1;
			}
			if (rangka.val() == '') {
				alert("Nomor Rangka Mesin Belum Terisi!");
				$('#norangka').focus();
				return false;
			} else {
				result += 1;
			}
			if (bpkb.val() == '') {
				alert("Nomor BPKB Belum Terisi!");
				$('#nobpkb').focus();
				return false;
			} else {
				result += 1;
			}
			if (mesin.val() == '') {
				alert("Nomor Mesin Belum Terisi!");
				$('#nomesin').focus();
				return false;
			} else {
				result += 1;
			}
			if (bbm.val() == '') {
				alert("Jenis BBM Belum Dipilih!");
				$('#bbm').focus();
				return false;
			} else {
				result += 1;
			}

			// if (result == '111111111') {
			$("#btnInsert").hide();
			$("#btnLoading").show();
			$.ajax({
				url: url,
				type: 'post',
				dataType: 'json',
				data: data,
				success: function(respon) {
					console.log(respon);
					$('#modalTruck').modal('hide');
					$('#formTruck')[0].reset();
					if (respon.type == 'add') {
						var type = "Input";
					} else if (respon.type == 'update') {
						var type = "Ubah";
					}
					$('.alert-success').html('Berhasil ' + type + ' Data Truck').fadeIn().delay(2000).fadeOut('slow');

					if (table.data().length > 0) {
						table.ajax.reload();
					}
				}
			});
			// }
		});
		//edit
		$('#tampildata').on('click', '.item-edit', function() {
			$("#btnInsert").show();
			$("#btnLoading").hide();
			$('#formTruck')[0].reset();
			var id = $(this).attr('data');
			$('#modalTruck').modal('show');
			$('#formTruck').find('.modal-title').text('Edit Data Truck');
			$('#formTruck').attr('action', '<?php echo base_url() ?>truck/updatetruck');
			$.ajax({
				url: '<?= base_url() ?>truck/viewtruck',
				type: 'get',
				dataType: 'json',
				data: {
					id: id
				},
				success: function(data) {
					$('input[name=kd_pemilik]').val(data.idpemilik);
					$('input[name=kd_truck]').val(data.idtruck);
					$('input[name=nama]').val(data.pemilik);
					$('input[name=sopir]').val(data.sopir);
					$('input[name=username]').val(data.username);
					$('input[name=stnk]').val(data.stnk);
					$('input[name=nopol]').val(data.nopol);
					$('#txt_jeniskendaraan').val(data.jenispemilik);

					if (data.jenispemilik != 'DLHK') {
						$('#txt_jeniskendaraan').show();
						$('#jeniskendaraan').val('');
						$('#jeniskendaraan').hide();
					} else {
						$('#txt_jeniskendaraan').hide();
						$('select[name=jeniskendaraan]').val(data.id_jenis_kendaraan);
						$('#jeniskendaraan').show();
					}

					$('input[name=typekendaraan]').val(data.typekendaraan);
					$('input[name=merk]').val(data.merk);
					$('input[name=nolambung]').val(data.nolambung);
					$('input[name=tahunpembuatan]').val(data.tahunpembuatan);
					$('input[name=tahunpengadaan]').val(data.tahunpengadaan);
					$('input[name=warna]').val(data.warna);
					$('input[name=norangka]').val(data.norangka);
					$('input[name=nomesin]').val(data.nomesin);
					$('input[name=nobpkb]').val(data.nobpkb);
					$('select[name=bbm]').val(data.bbm);
					$('textarea[name=keterangan]').val(data.keterangan);


				}
			});
		});
		//uuid
		$('#tampildata').on('click', '.item-uuid', function() {
			$('#modalUUID').on('shown.bs.modal', function() {
				$('#uuid').trigger('focus');
			});

			document.getElementById('uuid').disabled = false;
			$("#btnUUID").show();
			$("#btnLoadingUUID").hide();
			$('#formUUID')[0].reset();
			var id = $(this).attr('data');
			$('#modalUUID').modal('show');
			$('#modalUUID').find('.modal-title').text('UUID / RFID Truck');
			$('#formUUID').attr('action', '<?php echo base_url() ?>truck/updatetruckuuid');
			$.ajax({
				url: '<?= base_url() ?>truck/viewtruck',
				type: 'get',
				dataType: 'json',
				data: {
					id: id
				},
				success: function(data) {
					$('input[name=kd_pemilik1]').val(data.idpemilik);
					$('input[name=kd_truck1]').val(data.idtruck);
					$('input[name=uuid]').val(data.uuid);

				}
			});

		});

		$('#uuid').keypress(function(e) {
			if (e.which == '13') {
				$("#btnLoadingUUID").show();
				var uuid = $('#uuid').val();
				var url = $('#formUUID').attr('action');
				var data = $('#formUUID').serialize();
				$.ajax({
					url: url,
					type: 'post',
					dataType: 'json',
					data: data,
					success: function(respon) {
						document.getElementById('uuid').disabled = true;
						if (respon.success == false) {
							alert(respon.pesan);
							//$('#uuid').val("");
							document.getElementById('uuid').disabled = false;
							$("#btnLoadingUUID").hide();
						} else {
							setTimeout(function() {
								$('#modalUUID').modal('hide')
								$('#formUUID')[0].reset();
								$('.alert-success').html(respon.pesan).fadeIn().delay(2000).fadeOut('slow');
								table.ajax.reload();
							}, 2000);
							//$('#modalUUID').modal('hide');

						}
					}
				});
				return false;
			}
		});

		//hapus
		$('#tampildata').on('click', '.item-delete', function() {
			$("#btnDelete").show();
			$("#btnLoadingDelete").hide();
			var id = $(this).attr('data');
			$('#modalHapus').modal('show');
			$('#modalHapus').find('.modal-title').text('Konfirmasi Hapus Data Truck');
			$('#modalHapus').find('.modal-isi').text('Yakin Menghapus Data Truck Ini??');
			$('#btnDelete').unbind().click(function() {
				$.ajax({
					url: '<?php echo base_url() ?>truck/deletetruck',
					type: 'get',
					dataType: 'json',
					data: {
						id: id
					},
					success: function(respon) {
						$("#btnDelete").hide();
						$("#btnLoadingDelete").show();
						$('#modalHapus').modal('hide');
						$('.alert-success').html('Berhasil Hapus Data Truck').fadeIn().delay(2000).fadeOut('slow');
						table.ajax.reload();
					}
				});
			});
		});

		//activate
		$('#tampildata').on('click', '.item-activate', function() {
			$("#btnDelete").show();
			$("#btnLoadingDelete").hide();
			var id = $(this).attr('data');
			$('#modalHapus').modal('show');
			$('#modalHapus').find('.modal-title').text('Konfirmasi Data Truck');
			$('#modalHapus').find('.modal-isi').text('Yakin Aktifkan Data Truck Ini??');
			$('#btnDelete').unbind().click(function() {
				$.ajax({
					url: '<?php echo base_url() ?>truck/activatetruck',
					type: 'get',
					dataType: 'json',
					data: {
						id: id
					},
					success: function(respon) {
						$("#btnDelete").hide();
						$("#btnLoadingDelete").show();
						$('#modalHapus').modal('hide');
						$('.alert-success').html('Berhasil Aktifasi Data Truck').fadeIn().delay(2000).fadeOut('slow');
						table.ajax.reload();
					}
				});
			});
		});

		//deactivate
		$('#tampildata').on('click', '.item-deactivate', function() {
			$("#btnDelete").show();
			$("#btnLoadingDelete").hide();
			var id = $(this).attr('data');
			$('#modalHapus').modal('show');
			$('#modalHapus').find('.modal-title').text('Konfirmasi Data Truck');
			$('#modalHapus').find('.modal-isi').text('Yakin Non-Aktifkan Data Truck Ini??');
			$('#btnDelete').unbind().click(function() {
				$.ajax({
					url: '<?php echo base_url() ?>truck/deactivatetruck',
					type: 'get',
					dataType: 'json',
					data: {
						id: id
					},
					success: function(respon) {
						$("#btnDelete").hide();
						$("#btnLoadingDelete").show();
						$('#modalHapus').modal('hide');
						$('.alert-success').html('Berhasil Non-Aktifkan Data Truck').fadeIn().delay(2000).fadeOut('slow');
						table.ajax.reload();
					}
				});
			});
		});
	</script>

</body>

</html>