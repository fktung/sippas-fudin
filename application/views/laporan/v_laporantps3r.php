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
							<form id="formcari" name="formcari" action="" method="POST" enctype="multipart/form-data">
								<input type="hidden" name="vawr" id="vawr" value="0">
								<div class="form-row">
									<div class="form-group col-md-4">
										<label for="bulan">Bulan</label>
										<select name="bulan" id="bulan" class="form-control">
											<option value="" selected>PILIH BULAN</option>
											<?php
											foreach ($bulan as $data) { ?>
												<option value="<?= $data->bulan_angka ?>"><?= $data->bulan_angka; ?></option>
											<?php } ?>
										</select>
									</div>
									<div class="form-group col-md-4">
										<label for="tahun">Tahun</label>
										<select name="tahun" id="tahun" class="form-control">
											<option value="" selected>PILIH TAHUN</option>
											<?php
											foreach ($tahun as $data) { ?>
												<option value="<?= $data->tahun ?>"><?= $data->tahun; ?></option>
											<?php } ?>
										</select>
									</div>
									<div class="form-group col-md-4">
										<label for="statusbayar">Aksi</label>
                                        <div class="form-group">
                                            <button type="button" id="btnCari" class="btn btn-primary"><i class="fa fa-search"></i> Cari</button>
                                            <button type="button" id="btnCetak" class="btn btn-success" target="_blank"><i class="fa fa-print"></i> Cetak</button>
                                        </div>
									</div>
								</div>
							</form>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-bordered" id="datapemilik" width="100%" cellspacing="0">
									<thead>
										<tr>
											<th width="10%">Username</th>
											<th width="10%">VA</th>
											<th width="15%">TPST</th>
											<th width="10%">Kecamatan</th>
											<th width="10%">Titik Koordinat</th>
											<th width="5%">Jumlah Penduduk</th>
											<th width="5%">Volume Sampah Per Hari</th>
											<th width="5%">Tahun Pembangunan</th>
                                            <th width="5%">Anggaran Pembangunan</th>
                                            <th width="5%">Aktif/Tidak Aktif</th>
                                            <th width="5%">Jumlah KK Desa</th>
                                            <th width="5%">Jumlah RT</th>
                                            <th width="5%">Jumlah RW</th>
                                            <th width="5%">Jumlah KK Terlayani</th>
                                            <th width="5%">Jumlah Industri</th>
                                            <th width="5%">Jumlah Rumah Makan</th>
                                            <th width="5%">Komersial Lainnya</th>
                                            <th width="5%">Keterangan</th>
                                            <th width="5%">Gerobak Unit</th>
                                            <th width="5%">Ritasi Gerobak / Unit</th>
                                            <th width="5%">Volume Gerobak / Bulan</th>
                                            <th width="5%">Motor Roda Tiga Unit</th>
                                            <th width="5%">Ritasi Motor Roda Tiga / Unit</th>
                                            <th width="5%">Volume Motor Roda Tiga / Bulan</th>
                                            <th width="5%">Pickup Unit</th>
                                            <th width="5%">Ritasi Pickup / Unit</th>
                                            <th width="5%">Volume Pickup / Bulan</th>
                                            <th width="5%">An Organik (KG/Bulan)</th>
                                            <th width="5%">Organik (KG/Bulan)</th>
                                            <th width="5%">Dump Truk (Ritasi/Bulan)</th>
                                            <th width="5%">Arm Roll (Ritasi/Bulan)</th>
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
	<!--JavaScript-->
	<?php $this->load->view('template/code'); ?>
	<!--JavaScript-->
	<script>
		var table = $('#datapemilik').DataTable();
		$('#btnCari').click(function() {

			var bulan = $('select[name=bulan]');
			var tahun = $('select[name=tahun]');
			var result = '';

			if (bulan.val() == '') {
				alert("Bulan Belum Dipilih!");
				$('#bulan').focus();
				return false;
			} else {
				result += 1;
			}
			if (tahun.val() == '') {
				alert("Tahun Belum Dipilih!");
				$('#tahun').focus();
				return false;
			} else {
				result += 1;
			}

			if (result == '11') {
				table.destroy();
				table = $('#datapemilik').DataTable({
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
						'url': '<?= base_url() ?>laporantps3r/tampillaporantps3r',
						"type": "POST",
						"data": function(data) {
							data.bulan = bulan.val();
							data.tahun = tahun.val();
						}
					},
					'columns': [
						{data: 'username'},
						{data: 'idva'},
                        {data: 'namapemilik'},
                        {data: 'kecamatan'},
                        {data: 'koordinat'},
                        {data: 'jml_penduduk_desa'},
                        {data: 'volume_sampah_perhari'},
                        {data: 'tahun_pembangunan'},
                        {data: 'anggaran_pembangunan'},
                        {data: 'status'},
                        {data: 'jml_kk'},
                        {data: 'jml_rt'},
                        {data: 'jml_rw'},
                        {data: 'jml_kk_terlayani'},
                        {data: 'jumlah_industri'},
                        {data: 'jumlah_rmakan'},
                        {data: 'jumlah_komersial'},
                        {data: 'keterangan'},
                        {data: 'unit_gerobak'},
                        {data: 'ritasi_per_hari_gerobak'},
                        {data: 'volume_per_bulan_gerobak'},
                        {data: 'unit_motor_roda_tiga'},
                        {data: 'ritas_per_hari_motor'},
						{data: 'volume_per_bulan_motor'},
						{data: 'unit_pickup'},
						{data: 'ritas_per_hari_pickup'},
						{data: 'volume_per_bulan_pickup'},
						{data: 'an_organik'},
						{data: 'organik'},
						{data: 'dumptruck_ritasi'},
						{data: 'armroll_ritasi'}
					]
				})
			}

		});

		$('#btnCetak').click(function() {
			var bulan = $('select[name=bulan]');
			var tahun = $('select[name=tahun]');
			var status = $('select[name=statusbayar]');
			window.open('<?= base_url() ?>laporantps3r/laporan/' + bulan.val() + '-' + tahun.val() + '/' + status.val());

		});
	</script>
</body>

</html>