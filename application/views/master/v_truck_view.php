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
								<div class="form-group col-md-4 offset-md-4">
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
											<th width="20%">ID VA</th>
											<th width="20%">Wajib Retribusi</th>
											<th width="20%">Alamat</th>
											<th width="20%">Jenis Pemilik</th>
											<th width="20%">Jenis Kendaraan</th>
											<th width="10%">No Lambung</th>
											<th width="20%">Nama Sopir</th>
											<th width="10%">No Polisi</th>
											<th width="10%">Status</th>
											<th width="10%">RFID</th>
											<!-- <th width="5%">UUID / RFID</th> -->
											<th width="10%">Max Ritasi</th>
											<th width="10%">Pemakaian Ritasi</th>
											<th width="10%">Sisa Ritasi</th>
											<th width="10%">Tarif</th>
											<!--<th width="5%">Keterangan</th>-->
											<!-- <th width="5%">Edit</th> -->
											<!-- <th width="5%">Hapus</th> -->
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
					'ordering': true,
					'autoWidth': true,
					"ajax": {
					'url' : '<?= base_url() ?>truck/tampilTruck',
					"type": "POST",
						"data": function ( data ) {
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
							data: 'alamat'
						},
						{
							data: 'jenispemilik'
						},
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
							data: 'nopol'
						},
						{
							data: 'status',
							className: "text-center",
							orderable: false
						},
						{
							data: 'uuidtext',
							className: "text-center",
							orderable: false
						},
						// {
						// 	data: 'uuid',
						// 	className: "text-center"
						// },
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
						{
							data: null,
							render: function(data, type, row, meta) {
								return `(${row.nama_tarif}) Rp${ Number(row.tarif).toLocaleString('id-ID') }`;
							},
							className: "text-center",
							orderable: false
						},
				// 		{
				// 			data: 'keterangan',
				// 			className: "text-center"
				// 		},
						// {
						// 	data: 'edit',
						// 	className: "text-center"
						// },
						// {
						// 	data: 'delete',
						// 	className: "text-center"
						// }
					]
					});
				}
			});
		});
	</script>	

</body>

</html>