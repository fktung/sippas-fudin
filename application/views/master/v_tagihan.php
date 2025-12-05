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

					<div class="row">
						<!-- Penduduk Aktif -->
						<div class="col-xl-4 col-md-6 mb-4">
							<div class="card border-left-primary shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-2">
											<div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Tagihan Lunas</div>
											<div class="h5 mb-0 font-weight-bold text-gray-800"><?= $lunas ?></div>
										</div>
										<div class="col-auto">
											<i class="fas fa-money-bill fa-2x text-gray-300"></i>
										</div>
									</div>
								</div>
							</div>
						</div>

						<!-- Penduduk Non Aktif -->
						<div class="col-xl-4 col-md-6 mb-4">
							<div class="card border-left-success shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-2">
											<div class="text-xs font-weight-bold text-success text-uppercase mb-1">Tagihan Belum Lunas</div>
											<div class="h5 mb-0 font-weight-bold text-gray-800"><?= $belum ?></div>
										</div>
										<div class="col-auto">
											<i class="fas fa-money-bill fa-2x text-gray-300"></i>
										</div>
									</div>
								</div>
							</div>
						</div>

						<!-- Total Penduduk -->
						<div class="col-xl-4 col-md-6 mb-4">
							<div class="card border-left-info shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-2">
											<div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Akhir Tahun</div>
											<div class="h5 mb-0 font-weight-bold text-gray-800"><?= $akhir ?></div>
										</div>
										<div class="col-auto">
											<i class="fas fa-money-bill fa-2x text-gray-300"></i>
										</div>
									</div>
								</div>
							</div>
						</div>

					</div>

					<!-- Page Heading -->
					<h1 class="h3 mb-2 text-gray-800"><?= $dashboard ?></h1>
					<div class="mb-4">
						<button id="btnAdd" type="button" class="btn btn-primary btn-icon-split">
							<span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>
							<span class="text">Tagihan Perumahan</span>
						</button>
						<button id="btnAddnonperumahan" type="button" class="btn btn-primary btn-icon-split">
							<span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>
							<span class="text">Tagihan Non Perumahan</span>
						</button>
						<button id="btnAddinsidentil" type="button" class="btn btn-primary btn-icon-split">
							<span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>
							<span class="text">Tagihan Insidentil</span>
						</button>
						<button id="btnAddsingle" type="button" class="btn btn-primary btn-icon-split">
							<span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>
							<span class="text">Tagihan Single</span>
						</button>
					</div>
					<!-- <div class="alert alert-success" role="alert" style="display : none;"></div> -->

					<!-- DataTales Example -->
					<div class="card shadow mb-4">
						<div class="card-header py-3">
							<form id="formcari" name="formcari" action="" method="POST" enctype="multipart/form-data">
								<input type="hidden" name="vawr" id="vawr" value="0">
								<div class="form-row">
									<div class="form-group col-md-4">
										<label for="period1">Periode</label>
										<input type="text" class="form-control" id="periode1" name="periode1" data-inputmask="'alias': 'datetime', 'inputFormat': 'mm-yyyy'">
									</div>
									<div class="form-group col-md-4">
										<label for="statusbidang">Status Bidang</label>
										<select name="statusbidang" id="statusbidang" class="form-control">
											<option value="" selected>PILIH STATUS BIDANG</option>
											<option value="0">SEMUA BIDANG</option>
											<option value="1">NON PERUMAHAN</option>
											<option value="22">PERUMAHAN</option>
											<option value="33">INSIDENTIL</option>
										</select>
									</div>
									<div class="form-group col-md-4">
										<label for="kecamatan1">Kecamatan</label>
										<select class="selectpicker form-control" data-live-search="true" width="100%" name="kecamatan1" id="kecamatan1">
											<option selected="selected" value="">Pilih Kecamatan</option>
											<option value="0">Semua Kecamatan</option>
											<?php
											foreach ($kecamatan as $data) { ?>
												<option value="<?= $data->kecamatan ?>"><?= $data->kecamatan; ?></option>
											<?php } ?>
										</select>
									</div>
								</div>
								<div class="form-row">
									<div class="form-group col-md">
										<button type="button" id="btnCari" class="btn btn-primary"><i class="fa fa-search"></i> Cari</button>
										<button type="button" id="btnCetak" class="btn btn-success" target="_blank"><i class="fa fa-print"></i> Cetak</button>
									</div>
								</div>
							</form>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-bordered" id="datapemilik" width="100%" cellspacing="0">
									<thead>
										<tr>
											<th width="5%">No</th>
											<th width="10%">Virtual Account</th>
											<th width="20%">Wajib Retribusi</th>
											<th width="15%">Alamat</th>
											<th width="10%">Periode</th>
											<th width="10%">Jumlah Tagihan</th>
											<th width="10%">Max Pembayaran</th>
											<th width="5%">Ubah Tagihan Menunggak</th>
											<th width="5%">Ubah Tagihan</th>
											<th width="5%">Ubah Status</th>
											<th width="5%">Hapus Tagihan</th>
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
	<!-- Modal + Tagihan-->
	<div id="modalTagihan" class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-xl" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Modal title</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="alert alert-success" role="alert" style="display : none;"></div>
				<div class="modal-body">
					<form autocomplete="off" id="formTagihan" name="formTagihan" action="" method="POST">
						<div class="form-row">
							<div class="form-group col-md-4">
								<label for="periode">Periode</label>
								<input type="text" class="form-control" id="periode" name="periode" data-inputmask="'alias': 'datetime', 'inputFormat': 'mm-yyyy'">
							</div>
							<div class="form-group col-md-4">
								<label for="expired">Tanggal Maksimal Pembayaran</label>
								<input type="text" class="form-control" id="expired" name="expired" data-inputmask="'alias': 'datetime', 'inputFormat': 'dd-mm-yyyy'">
							</div>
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
						</div>

					</form>
				</div>
				<div class="modal-footer">
					<button type="button" id="btnInsert" class="btn btn-primary">Kirim</button>
					<button id="btnLoading" class="btn btn-primary" type="button" disabled>
						<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
						Loading...
					</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
				</div>
				<div class="modal-body">
					<div class="table-responsive">
						<table class="table table-bordered" id="datatagihan" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th width="5%">No</th>
									<th width="10%">Virtual Account</th>
									<th width="30%">Nama</th>
									<th width="25%">Alamat</th>
									<th width="15%">Jenis</th>
									<th width="15%">Nominal Retribusi</th>
								</tr>
							</thead>
							<tbody id="tampildatatagihan">

							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal + Tagihan-->
	<!-- Modal + Tagihan Insidentil-->
	<div id="modalTagihanInsidentil" class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-xl" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Modal title</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="alert alert-success" role="alert" style="display : none;"></div>
				<div class="modal-body">
					<form autocomplete="off" id="formTagihanInsidentil" name="formTagihanInsidentil" action="" method="POST">
						<input type="hidden" id="vainsidentil" name="vainsidentil">
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="vainsidentil1">Virtual Account</label>
								<input type="number" class="form-control" id="vainsidentil1" name="vainsidentil1" readonly>
							</div>
							<div class="form-group col-md-6">
								<label for="wrinsidentil1">Wajib Retribusi</label>
								<input type="text" class="form-control" id="wrinsidentil1" name="wrinsidentil1" readonly>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-4">
								<label for="kecamataninsidentil1">Kecamatan</label>
								<input type="text" class="form-control" id="kecamataninsidentil1" name="kecamataninsidentil1" readonly>
							</div>
							<div class="form-group col-md-4">
								<label for="periodeinsidentil">Periode</label>
								<input type="text" class="form-control" id="periodeinsidentil" name="periodeinsidentil" data-inputmask="'alias': 'datetime', 'inputFormat': 'mm-yyyy'">
							</div>
							<div class="form-group col-md-4">
								<label for="expiredinsidentil">Tanggal Maksimal Pembayaran</label>
								<input type="text" class="form-control" id="expiredinsidentil" name="expiredinsidentil" data-inputmask="'alias': 'datetime', 'inputFormat': 'dd-mm-yyyy'">
							</div>
						</div>

					</form>
				</div>
				<div class="modal-footer">
					<button type="button" id="btnInsertInsidentil" class="btn btn-primary">Kirim</button>
					<button id="btnLoadingInsidentil" class="btn btn-primary" type="button" disabled>
						<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
						Loading...
					</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
				</div>
				<div class="modal-body">
					<div class="table-responsive">
						<table class="table table-bordered" id="datatagihaninsidentil" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th width="5%">No</th>
									<th width="10%">Virtual Account</th>
									<th width="30%">Nama</th>
									<th width="25%">Alamat</th>
									<th width="10%">Jenis</th>
									<th width="15%">Nominal Retribusi</th>
									<th width="5%">Pilih</th>
								</tr>
							</thead>
							<tbody id="tampildatatagihaninsidentil">

							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal + Tagihan Insidentil-->
	<!-- Modal + Tagihan Single-->
	<div id="modalTagihanSingle" class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-xl" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Modal title</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="alert alert-success" role="alert" style="display : none;"></div>
				<div class="modal-body">
					<form autocomplete="off" id="formTagihanSingle" name="formTagihanSingle" action="" method="POST">
						<input type="hidden" id="vasingle" name="vasingle">
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="vasingle1">Virtual Account</label>
								<input type="number" class="form-control" id="vasingle1" name="vasingle1" readonly>
							</div>
							<div class="form-group col-md-6">
								<label for="wrsingle">Wajib Retribusi</label>
								<input type="text" class="form-control" id="wrsingle" name="wrsingle" readonly>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-4">
								<label for="kecamatansingle">Kecamatan</label>
								<input type="text" class="form-control" id="kecamatansingle" name="kecamatansingle" readonly>
							</div>
							<div class="form-group col-md-4">
								<label for="periodesingle">Periode</label>
								<input type="text" class="form-control" id="periodesingle" name="periodesingle" data-inputmask="'alias': 'datetime', 'inputFormat': 'mm-yyyy'">
							</div>
							<div class="form-group col-md-4">
								<label for="expiredsingle">Tanggal Maksimal Pembayaran</label>
								<input type="text" class="form-control" id="expiredsingle" name="expiredsingle" data-inputmask="'alias': 'datetime', 'inputFormat': 'dd-mm-yyyy'">
							</div>
						</div>

					</form>
				</div>
				<div class="modal-footer">
					<button type="button" id="btnInsertsingle" class="btn btn-primary">Kirim</button>
					<button id="btnLoadingsingle" class="btn btn-primary" type="button" disabled>
						<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
						Loading...
					</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
				</div>
				<div class="modal-body">
					<div class="table-responsive">
						<table class="table table-bordered" id="datatagihansingle" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th width="5%">No</th>
									<th width="10%">Virtual Account</th>
									<th width="30%">Nama</th>
									<th width="25%">Alamat</th>
									<th width="10%">Jenis</th>
									<th width="15%">Nominal Retribusi</th>
									<th width="5%">Pilih</th>
								</tr>
							</thead>
							<tbody id="tampildatatagihansingle">

							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal + Tagihan Single-->
	<!-- Modal + Tagihan Ulang-->
	<div id="modalTagihanUlang" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Modal title</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="alert alert-success" role="alert" style="display : none;"></div>
				<div class="modal-body">
					<form autocomplete="off" id="formTagihanUlang" name="formTagihanUlang" action="" method="POST">
						<input type="hidden" id="viwa" name="viwa">
						<input type="hidden" id="idtagihan" name="idtagihan">
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="virtualwa">Virtual Account</label>
								<input type="text" class="form-control" id="virtualwa" name="virtualwa" disabled>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="namawa">Nama Wajibretribusi</label>
								<input type="text" class="form-control" id="namawa" name="namawa" disabled>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="nominalasli">Nominal Tagihan Asli</label>
								<input type="number" class="form-control" id="nominalasli" name="nominalasli" disabled>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="nominaltunggak">Nominal Tagihan Menunggak</label>
								<input type="number" class="form-control" id="nominaltunggak" name="nominaltunggak" disabled>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="nominalbaru">Nominal Tagihan Bulan Berikutnya</label>
								<input type="number" class="form-control" id="nominalbaru" name="nominalbaru">
							</div>
						</div>

					</form>
				</div>
				<div class="modal-footer">
					<button type="button" id="btnInsertUlang" class="btn btn-primary">Kirim</button>
					<button id="btnLoadingUlang" class="btn btn-primary" type="button" disabled>
						<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
						Loading...
					</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal + Tagihan Ulang-->
	<!-- Modal + Ubah Tagihan-->
	<div id="modalUbah" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Modal title</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="alert alert-success" role="alert" style="display : none;"></div>
				<div class="modal-body">
					<form autocomplete="off" id="formUbahTagihan" name="formUbahTagihan" action="" method="POST">
						<input type="hidden" id="vawajib" name="vawajib">
						<input type="hidden" id="vatagihan" name="vatagihan">
						<input type="hidden" id="flag" name="flag" value="2">
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="virtualwajib">Virtual Account</label>
								<input type="number" class="form-control" id="virtualwajib" name="virtualwajib" disabled>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="namawajib">Nama Wajibretribusi</label>
								<input type="text" class="form-control" id="namawajib" name="namawajib">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="tagihanwajib">Nominal Tagihan</label>
								<input type="number" class="form-control" id="tagihanwajib" name="tagihanwajib">
							</div>
						</div>

					</form>
				</div>
				<div class="modal-footer">
					<button type="button" id="btnInsertUbah" class="btn btn-primary">Kirim</button>
					<button id="btnLoadingUbah" class="btn btn-primary" type="button" disabled>
						<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
						Loading...
					</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal + Ubah Tagihan-->
	<!-- Modal Ubah Status-->
	<div id="modalStatus" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Modal title</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="alert alert-success" role="alert" style="display : none;"></div>
				<div class="modal-body">
					<form autocomplete="off" id="formUbahStatus" name="formUbahStatus" action="" method="POST">
						<input type="hidden" id="idtagihan" name="idtagihan">
						<input type="hidden" id="amount" name="amount">
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="virtualstatus">Virtual Account</label>
								<input type="number" class="form-control" id="virtualstatus" name="virtualstatus" disabled>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="namawajibstatus">Nama Wajibretribusi</label>
								<input type="text" class="form-control" id="namawajibstatus" name="namawajibstatus" disabled>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="tagihanwajibstatus">Nominal Tagihan</label>
								<input type="number" class="form-control" id="tagihanwajibstatus" name="tagihanwajibstatus" disabled>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="tgl_bayar">Tanggal Bayar</label>
								<input type="text" class="form-control" id="tgl_bayar" name="tgl_bayar" data-inputmask="'alias': 'datetime', 'inputFormat': 'dd-mm-yyyy'">
							</div>
						</div>

					</form>
				</div>
				<div class="modal-footer">
					<button type="button" id="btnInsertStatus" class="btn btn-primary">Kirim</button>
					<button id="btnLoadingStatus" class="btn btn-primary" type="button" disabled>
						<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
						Loading...
					</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal Ubah Status-->
	<!-- Modal Hapus Tagihan-->
	<div id="modalHapus" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Modal title</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="alert alert-success" role="alert" style="display : none;"></div>
				<div class="modal-body">
					<form autocomplete="off" id="formHapus" name="formHapus" action="" method="POST">
						<input type="hidden" id="tagihanidhapus" name="tagihanidhapus">
						<input type="hidden" id="tagihanvahapus" name="tagihanvahapus">
						<input type="hidden" id="flaghapus" name="flaghapus" value="3">
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="virtualhapus">Virtual Account</label>
								<input type="number" class="form-control" id="virtualhapus" name="virtualhapus" disabled>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="namahapus">Nama Wajibretribusi</label>
								<input type="text" class="form-control" id="namahapus" name="namahapus" disabled>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="tagihanhapus">Nominal Tagihan</label>
								<input type="number" class="form-control" id="tagihanhapus" name="tagihanhapus" disabled>
							</div>
						</div>
					</form>
				</div>
				<div class="modal-footer">
					<button type="button" id="btnHapustagihan" class="btn btn-primary">Hapus</button>
					<button id="btnLoadingHapustagihan" class="btn btn-primary" type="button" disabled>
						<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
						Loading...
					</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal Hapus Tagihan-->

	<!--JavaScript-->
	<?php $this->load->view('template/code'); ?>
	<!--JavaScript-->
	<script>
		//tampil tagihan by kecamatan
		var tabletagihan = $('#datatagihan').DataTable();
		$(document).ready(function() {
			$('#kecamatan').change(function() {
				var id = $(this).val();
				tabletagihan.destroy();
				tabletagihan = $('#datatagihan').DataTable({
					processing: true,
					serverSide: true,
					'paging': true,
					'lengthChange': true,
					'ordering': false,
					'autoWidth': true,
					'ordering': false,
					"ajax": {
						'url': '<?= base_url() ?>tagihan/tampiltagihanperumahan',
						"type": "POST",
						"data": function(data) {
							data.kecamatan = id;
						}
					},
					'columns': [{
							data: 'no'
						},
						{
							data: 'virtual'
						},
						{
							data: 'nama'
						},
						{
							data: 'alamat'
						},
						{
							data: 'jenis'
						},
						{
							data: 'nominal',
							className: "text-right"
						}
					]
				})
			});
		});
	</script>
	<script>
		//tampil tagihan
		var table = $('#datapemilik').DataTable();
		$(document).ready(function() {
			$('#btnCari').click(function() {
				var kecamatan = $('select[name=kecamatan1]').val();
				var periode = $('input[name=periode1]').val();
				var kode = $('select[name=statusbidang]').val();
				table.destroy();
				table = $('#datapemilik').DataTable({
					processing: true,
					serverSide: true,
					'paging': true,
					'lengthChange': true,
					'ordering': false,
					'autoWidth': true,
					'ordering': false,
					"ajax": {
						'url': '<?= base_url() ?>tagihan/tampiltagihan',
						"type": "POST",
						"data": function(data) {
							data.kecamatan = kecamatan;
							data.periode = periode;
							data.statusbidang = kode;
						}
					},
					'columns': [{
							data: 'no'
						},
						{
							data: 'virtual'
						},
						{
							data: 'nama'
						},
						{
							data: 'alamat'
						},
						{
							data: 'periode'
						},
						{
							data: 'jumlahtagihan',
							className: "text-right"
						},
						{
							data: 'maxbayar'
						},
						{
							data: 'edit',
							className: "text-center"
						},
						{
							data: 'edittagihan',
							className: "text-center"
						},
						{
							data: 'ubahstatus',
							className: "text-center"
						},
						{
							data: 'delete',
							className: "text-center"
						}
					]
				})
			});
		});
	</script>
	<script>
		//tampil tagihan insidentil
		var tableinsidentil;
		var tablesingle;
		$(function() {
			tableinsidentil = $('#datatagihaninsidentil').DataTable({
				processing: true,
				serverSide: true,
				'paging': true,
				'lengthChange': true,
				'ordering': false,
				'autoWidth': true,
				'ordering': false,
				"ajax": {
					'url': '<?= base_url() ?>tagihan/tampiltagihaninsidentil',
					"type": "POST"
				},
				'columns': [{
						data: 'no'
					},
					{
						data: 'virtual'
					},
					{
						data: 'nama'
					},
					{
						data: 'alamat'
					},
					{
						data: 'jenis'
					},
					{
						data: 'nominal',
						className: "text-right"
					},
					{
						data: 'pilih',
						className: "text-center"
					}
				]
			})
		});
		$(function() {
			tablesingle = $('#datatagihansingle').DataTable({
				processing: true,
				serverSide: true,
				'paging': true,
				'lengthChange': true,
				'ordering': false,
				'autoWidth': true,
				'ordering': false,
				"ajax": {
					'url': '<?= base_url() ?>tagihan/tampiltagihansingle',
					"type": "POST"
				},
				'columns': [{
						data: 'no'
					},
					{
						data: 'virtual'
					},
					{
						data: 'nama'
					},
					{
						data: 'alamat'
					},
					{
						data: 'jenis'
					},
					{
						data: 'nominal',
						className: "text-right"
					},
					{
						data: 'pilih',
						className: "text-center"
					}
				]
			})
		});
	</script>
	<script>
		//modalinsertagihan perumahan
		$('#btnAdd').click(function() {
			$("#btnInsert").show();
			$("#btnLoading").hide();
			$('#modalTagihan').modal('show');
			$('#modalTagihan').find('.modal-title').text('Kirim Tagihan Perumahan');
			$('#formTagihan').attr('action', '<?= base_url() ?>apijatim/registerperumahan');
			$('#formTagihan')[0].reset();
		});
		//modalinsertagihan insidentil
		$('#btnAddinsidentil').click(function() {
			$("#btnInsertInsidentil").show();
			$("#btnLoadingInsidentil").hide();
			$('#modalTagihanInsidentil').modal('show');
			$('#modalTagihanInsidentil').find('.modal-title').text('Kirim Tagihan Insidentil');
			$('#formTagihanInsidentil').attr('action', '<?= base_url() ?>apijatim/tagihaninsidentil');
			$('#formTagihanInsidentil')[0].reset();
		});
		//modalinsertagihan single
		$('#btnAddsingle').click(function() {
			$("#btnInsertsingle").show();
			$("#btnLoadingsingle").hide();
			$('#modalTagihanSingle').modal('show');
			$('#modalTagihanSingle').find('.modal-title').text('Kirim Tagihan Single');
			$('#formTagihanSingle').attr('action', '<?= base_url() ?>apijatim/tagihansingle');
			$('#formTagihanSingle')[0].reset();
		});
		//Action Insert Tagihan
		$('#btnInsert').click(function() {
			var url = $('#formTagihan').attr('action');
			var data = $('#formTagihan').serialize();

			var periode = $('input[name=periode]');
			var expired = $('input[name=expired]');
			var kecamatan = $('select[name=kecamatan]');

			var result = '';
			console.log(url);

			if (periode.val() == '') {
				alert("Periode tagihan Belum Terisi!");
				$('#periode').focus();
				return false;
			} else {
				result += 1;
			}
			if (expired.val() == '') {
				alert("Tanggal Maksimal Pembayaran Belum Terisi!");
				$('#expired').focus();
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

			if (result == '111') {
				$("#btnInsert").hide();
				$("#btnLoading").show();
				$.ajax({
					url: url,
					type: 'post',
					dataType: 'json',
					data: data,
					success: function(response) {
						$("#btnInsert").show();
						$("#btnLoading").hide();
						$(".selectpicker").val('').selectpicker("refresh");
						$('#formTagihan')[0].reset();
						$('.alert-success').html('Berhasil Kirim Tagihan Perumahan Wilayah Kecamatan ' + kecamatan.val() + ' (Lihat Tagihan Gagal Bila Ada)').fadeIn().delay(6000).fadeOut('slow');

					}
				});
			}
		});
		//edit tagihan
		$('#tampildata').on('click', '.item-edit', function() {
			$("#btnInsertUlang").show();
			$("#btnLoadingUlang").hide();
			$('#formTagihanUlang')[0].reset();
			var id = $(this).attr('data');
			$('#modalTagihanUlang').modal('show');
			$('#modalTagihanUlang').find('.modal-title').text('Edit Tagihan Wajib Retribusi Menunggak');
			$('#formTagihanUlang').attr('action', '<?php echo base_url() ?>tagihan/updatetagihan');
			$.ajax({
				url: '<?= base_url() ?>tagihan/viewtagihan',
				type: 'get',
				dataType: 'json',
				data: {
					id: id
				},
				success: function(data) {
					$('input[name=idtagihan]').val(data.id);
					$('input[name=viwa]').val(data.idva);
					$('input[name=virtualwa]').val(data.idva);
					$('input[name=namawa]').val(data.namapemilik);
					$('input[name=nominalasli]').val(data.nominal);
					$('input[name=nominaltunggak]').val(data.jumlahtagihan);
					$('input[name=nominalbaru]').val(data.tagihanbaru);

				}
			});
		});
		//Action Ubah Tagihan
		$('#btnInsertUlang').click(function() {
			var url = $('#formTagihanUlang').attr('action');
			var data = $('#formTagihanUlang').serialize();

			var nominalbaru = $('input[name=nominalbaru]');

			var result = '';

			if (nominalbaru.val() == '') {
				alert("Nominal Baru Belum Terisi!");
				$('#nominalbaru').focus();
				return false;
			} else {
				result += 1;
			}

			if (result == '1') {
				$('#modalTagihanUlang').modal('hide');
				$("#btnInsertUlang").hide();
				$("#btnLoadingUlang").show();
				$.ajax({
					url: url,
					type: 'post',
					dataType: 'json',
					data: data,
					success: function(response) {
						$("#btnInsertUlang").show();
						$("#btnLoadingUlang").hide();
						$('#formTagihanUlang')[0].reset();
						$('.alert-success').html('Berhasil Ubah Tagihan Menunggak').fadeIn().delay(6000).fadeOut('slow');
						table.ajax.reload();
					}
				});
			}
		});
		//edit tagihan baru
		$('#tampildata').on('click', '.item-edittagihan', function() {
			$("#btnInsertUbah").show();
			$("#btnLoadingUbah").hide();
			$('#formUbahTagihan')[0].reset();
			var id = $(this).attr('data');
			$('#modalUbah').modal('show');
			$('#modalUbah').find('.modal-title').text('Ubah Tagihan Wajib Retribusi');
			$('#formUbahTagihan').attr('action', '<?php echo base_url() ?>apijatim/updatetagihan');
			$.ajax({
				url: '<?= base_url() ?>tagihan/viewtagihan',
				type: 'get',
				dataType: 'json',
				data: {
					id: id
				},
				success: function(data) {
					$('input[name=vawajib]').val(data.idva);
					$('input[name=vatagihan]').val(data.id);
					$('input[name=virtualwajib]').val(data.idva);
					$('input[name=namawajib]').val(data.namapemilik);
					$('input[name=tagihanwajib]').val(data.jumlahtagihan);

				}
			});
		});
		//pilih virtual account insidentil
		$('#tampildatatagihaninsidentil').on('click', '.item-insidentil', function() {
			var id = $(this).attr('data');
			$.ajax({
				url: '<?= base_url() ?>wajibretribusi/getwrtagihan',
				type: 'get',
				dataType: 'json',
				data: {
					id: id
				},
				success: function(data) {
					$('input[name=vainsidentil]').val(data.idva);
					$('input[name=vainsidentil1]').val(data.idva);
					$('input[name=wrinsidentil1]').val(data.namapemilik);
					$('input[name=kecamataninsidentil1]').val(data.kecamatan);

				}
			});
		});
		//pilih virtual account single
		$('#tampildatatagihansingle').on('click', '.item-single', function() {
			var id = $(this).attr('data');
			$.ajax({
				url: '<?= base_url() ?>wajibretribusi/getwrtagihan',
				type: 'get',
				dataType: 'json',
				data: {
					id: id
				},
				success: function(data) {
					$('input[name=vasingle]').val(data.idva);
					$('input[name=vasingle1]').val(data.idva);
					$('input[name=wrsingle]').val(data.namapemilik);
					$('input[name=kecamatansingle]').val(data.kecamatan);

				}
			});
		});
		//Action Tagihan Insidentil
		$('#btnInsertInsidentil').click(function() {
			var url = $('#formTagihanInsidentil').attr('action');
			var data = $('#formTagihanInsidentil').serialize();

			var periode = $('input[name=periodeinsidentil]');
			var expired = $('input[name=expiredinsidentil]');

			var result = '';
			console.log(url);

			if (periode.val() == '') {
				alert("Periode tagihan Belum Terisi!");
				$('#periodeinsidentil').focus();
				return false;
			} else {
				result += 1;
			}
			if (expired.val() == '') {
				alert("Tanggal Maksimal Pembayaran Belum Terisi!");
				$('#expiredinsidentil').focus();
				return false;
			} else {
				result += 1;
			}

			if (result == '11') {
				$("#btnInsertInsidentil").hide();
				$("#btnLoadingInsidentil").show();
				$.ajax({
					url: url,
					type: 'post',
					dataType: 'json',
					data: data,
					success: function(response) {
						$("#btnInsertInsidentil").show();
						$("#btnLoadingInsidentil").hide();
						$('#formTagihanInsidentil')[0].reset();
						$('.alert-success').html('Berhasil Kirim Tagihan Insidentil (Lihat Tagihan Gagal Bila Ada)').fadeIn().delay(6000).fadeOut('slow');

					}
				});
			}
		});
		//Action Tagihan Single
		$('#btnInsertsingle').click(function() {
			var url = $('#formTagihanSingle').attr('action');
			var data = $('#formTagihanSingle').serialize();

			var periode = $('input[name=periodesingle]');
			var expired = $('input[name=expiredsingle]');

			var result = '';

			if (periode.val() == '') {
				alert("Periode tagihan Belum Terisi!");
				$('#periodesingle').focus();
				return false;
			} else {
				result += 1;
			}
			if (expired.val() == '') {
				alert("Tanggal Maksimal Pembayaran Belum Terisi!");
				$('#expiredsingle').focus();
				return false;
			} else {
				result += 1;
			}

			if (result == '11') {
				$("#btnInsertsingle").hide();
				$("#btnLoadingsingle").show();
				$.ajax({
					url: url,
					type: 'post',
					dataType: 'json',
					data: data,
					success: function(response) {
						$("#btnInsertsingle").show();
						$("#btnLoadingsingle").hide();
						$('#formTagihanSingle')[0].reset();
						$('.alert-success').html('Berhasil Kirim Tagihan Insidentil (Lihat Tagihan Gagal Bila Ada)').fadeIn().delay(6000).fadeOut('slow');

					}
				});
			}
		});
		//Action Ubah Tagihan Baru
		$('#btnInsertUbah').click(function() {
			var url = $('#formUbahTagihan').attr('action');
			var data = $('#formUbahTagihan').serialize();


			$("#btnInsertUbah").hide();
			$("#btnLoadingUbah").show();
			$.ajax({
				url: url,
				type: 'post',
				dataType: 'json',
				data: data,
				success: function(response) {
					if (response.Status.IsError == true) {
						alert('Silahkan Ulangi Lagi');
						$("#btnInsertUbah").show();
						$("#btnLoadingUbah").hide();
					} else {
						$('#modalUbah').modal('hide');
						$("#btnInsertUbah").show();
						$("#btnLoadingUbah").hide();
						$('#formUbahTagihan')[0].reset();
						$('.alert-success').html('Berhasil Ubah Tagihan').fadeIn().delay(6000).fadeOut('slow');
						table.ajax.reload();
					}
				}
			});
		});
		//edit status tagihan
		$('#tampildata').on('click', '.item-status', function() {
			$("#btnInsertStatus").show();
			$("#btnLoadingStatus").hide();
			$('#formUbahStatus')[0].reset();
			var id = $(this).attr('data');
			$('#modalStatus').modal('show');
			$('#modalStatus').find('.modal-title').text('Ubah Status Tagihan Wajib Retribusi');
			$('#formUbahStatus').attr('action', '<?php echo base_url() ?>tagihan/updatestatus');
			$.ajax({
				url: '<?= base_url() ?>tagihan/viewtagihan',
				type: 'get',
				dataType: 'json',
				data: {
					id: id
				},
				success: function(data) {
					$('input[name=idtagihan]').val(data.id);
					$('input[name=amount]').val(data.jumlahtagihan);
					$('input[name=tagihanwajibstatus]').val(data.jumlahtagihan);
					$('input[name=virtualstatus]').val(data.idva);
					$('input[name=namawajibstatus]').val(data.namapemilik);

				}
			});
		});
		//Action Ubah Status Tagihan
		$('#btnInsertStatus').click(function() {
			var url = $('#formUbahStatus').attr('action');
			var data = $('#formUbahStatus').serialize();

			var tgl = $('input[name=tgl_bayar]');

			var result = '';

			if (tgl.val() == '') {
				alert("Tanggal Bayar Belum Terisi!");
				$('#tgl_bayar').focus();
				return false;
			} else {
				result += 1;
			}

			if (result == '1') {
				$("#btnInsertStatus").hide();
				$("#btnLoadingStatus").show();
				$.ajax({
					url: url,
					type: 'post',
					dataType: 'json',
					data: data,
					success: function(response) {
						$('#modalStatus').modal('hide');
						$("#btnInsertStatus").show();
						$("#btnLoadingStatus").hide();
						$('#formUbahStatus')[0].reset();
						$('.alert-success').html(response.pesan).fadeIn().delay(6000).fadeOut('slow');
						table.ajax.reload();

					}
				});
			}
		});
		//hapus tagihan
		$('#tampildata').on('click', '.item-delete', function() {
			$("#btnHapustagihan").show();
			$("#btnLoadingHapustagihan").hide();
			$('#formHapus')[0].reset();
			var id = $(this).attr('data');
			$('#modalHapus').modal('show');
			$('#modalHapus').find('.modal-title').text('Hapus Tagihan Wajib Retribusi');
			$('#formHapus').attr('action', '<?php echo base_url() ?>apijatim/deletetagihan');
			$.ajax({
				url: '<?= base_url() ?>tagihan/viewtagihanhapus',
				type: 'get',
				dataType: 'json',
				data: {
					id: id
				},
				success: function(data) {
					$('input[name=tagihanidhapus]').val(data.id);
					$('input[name=tagihanvahapus]').val(data.nova);
					$('input[name=virtualhapus]').val(data.nova);
					$('input[name=tagihanhapus]').val(data.jumlahtagihan);
					$('input[name=namahapus]').val(data.namapemilik);

				}
			});
		});
		//Action Hapus Tagihan
		$('#btnHapustagihan').click(function() {
			var url = $('#formHapus').attr('action');
			var data = $('#formHapus').serialize();

			$("#btnHapustagihan").hide();
			$("#btnLoadingHapustagihan").show();
			$.ajax({
				url: url,
				type: 'post',
				dataType: 'json',
				data: data,
				success: function(response) {
					$('#modalHapus').modal('hide');
					$("#btnHapustagihan").show();
					$("#btnLoadingHapustagihan").hide();
					$('#formHapus')[0].reset();
					$('.alert-success').html(response.ErrorDesc).fadeIn().delay(6000).fadeOut('slow');
					table.ajax.reload();

				}
			});
		});
	</script>
	<script>
		Inputmask().mask("periode");
		Inputmask().mask("periodeinsidentil");
		Inputmask().mask("periodesingle");
		Inputmask().mask("periode1");
		Inputmask().mask("expired");
		Inputmask().mask("expiredinsidentil");
		Inputmask().mask("expiredsingle");
		Inputmask().mask("tglbayar");
		Inputmask().mask("tgl_bayar");

		function formatDate(date) {
			var d = new Date(date),
				month = '' + (d.getMonth() + 1),
				day = '' + d.getDate(),
				year = d.getFullYear();

			if (month.length < 2) month = '0' + month;
			if (day.length < 2) day = '0' + day;

			return [day, month, year].join('-');
		}
	</script>
</body>

</html>