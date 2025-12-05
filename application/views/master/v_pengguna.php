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
					    <?php if ($this->session->userdata('level') == '1') : ?>
						<button id="btnAdd" type="button" class="btn btn-primary btn-icon-split">
							<span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>
							<span class="text">Pengguna DLHK</span>
						</button>
						<?php endif; ?>
						<?php if ($this->session->userdata('level') == '1' || $this->session->userdata('level') == '4'): ?>
						<button id="btnAddWR" type="button" class="btn btn-primary btn-icon-split">
							<span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>
							<span class="text">Pengguna Penerima Layanan</span>
						</button>
						<?php endif; ?>
						<?php if ($this->session->userdata('level') == '1' || $this->session->userdata('level') == '3'): ?>
						<button id="btnAddSopir" type="button" class="btn btn-primary btn-icon-split">
							<span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>
							<span class="text">Pengguna Sopir</span>
						</button>
						<?php endif; ?>
						<?php if ($this->session->userdata('level') == '1' || $this->session->userdata('level') == '12'): ?>
						<button id="btnAddOutsource" type="button" class="btn btn-primary btn-icon-split">
							<span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>
							<span class="text">Pengguna Outsource</span>
						</button>
						<?php endif; ?>
						<?php if ($this->session->userdata('level') == '1' || $this->session->userdata('level') == '11'): ?>
						<button id="btnAddVerifikator" type="button" class="btn btn-primary btn-icon-split">
							<span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>
							<span class="text">Pengguna Verifikator</span>
						</button>
						<?php endif; ?>
					</div>
					<div class="alert alert-success" role="alert" style="display : none;"></div>
					<div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
					    <?php if ($this->session->userdata('level') == '1'): ?>
						<a class="nav-item nav-link <?php if ($this->session->userdata('level') == '1') {echo 'active';}?>" id="nav-penggunadlhk-tab" data-toggle="tab" href="#nav-penggunadlhk" role="tab" aria-selected="<?php if ($this->session->userdata('level') == '1') {echo 'true';}else{echo 'false';} ?>">Pengguna DLHK</a>
						<?php endif; ?>
						<?php if ($this->session->userdata('level') == '1' || $this->session->userdata('level') == '4'): ?>
						<a class="nav-item nav-link <?php if ($this->session->userdata('level') == '4') {echo 'active';}?>" id="nav-penggunawr-tab" data-toggle="tab" href="#nav-penggunawr" role="tab" aria-selected="<?php if ($this->session->userdata('level') == '4') {echo 'true';}else{echo 'false';} ?>">Pengguna Penerima Layanan</a>
						<?php endif; ?>
						<?php if ($this->session->userdata('level') == '1' || $this->session->userdata('level') == '3'): ?>
						<a class="nav-item nav-link <?php if ($this->session->userdata('level') == '3') {echo 'active';}?>" id="nav-penggunasopir-tab" data-toggle="tab" href="#nav-penggunasopir" role="tab" aria-selected="<?php if ($this->session->userdata('level') == '3') {echo 'true';}else{echo 'false';} ?>">Pengguna Sopir</a>
						<?php endif; ?>
						<?php if ($this->session->userdata('level') == '1' || $this->session->userdata('level') == '12'): ?>
						<a class="nav-item nav-link <?php if ($this->session->userdata('level') == '12') {echo 'active';}?>" id="nav-penggunaoutsource-tab" data-toggle="tab" href="#nav-penggunaoutsource" role="tab" aria-selected="<?php if ($this->session->userdata('level') == '12') {echo 'true';}else{echo 'false';} ?>">Pengguna Outsource</a>
						<?php endif; ?>
						<?php if ($this->session->userdata('level') == '1' || $this->session->userdata('level') == '11'): ?>
						<a class="nav-item nav-link <?php if ($this->session->userdata('level') == '11') {echo 'active';}?>" id="nav-penggunaverifikator-tab" data-toggle="tab" href="#nav-penggunaverifikator" role="tab" aria-selected="<?php if ($this->session->userdata('level') == '11') {echo 'true';}else{echo 'false';} ?>">Pengguna Verifikator</a>
						<?php endif; ?>
					</div>
					<div class="tab-content py-3 px-3 px-sm-0" id="nav-tabContent">
						<!-- PENGGUNA DLHK -->
						<div class="tab-pane fade show <?php if ($this->session->userdata('level') == '1') {echo 'show active';} ?>" id="nav-penggunadlhk" role="tabpanel" aria-labelledby="nav-penggunadlhk-tab">

							<div class="card shadow mb-4">
								<div class="card-header py-3">
									<h6 class="m-0 font-weight-bold text-primary">Data Pengguna DLHK</h6>
								</div>
								<div class="card-body">
									<div class="table-responsive">
										<table class="table table-bordered" id="penggunadlhk" width="100%" cellspacing="0">
											<thead>
												<tr>
													<th width="5%">No</th>
													<th width="25%">Username</th>
													<th width="20%">Email</th>
													<th width="20%">nama</th>
													<th width="10%">HP</th>
													<th width="10%">Level</th>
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
						<!-- PENGGUNA DLHK -->
						<!-- PENGGUNA WAJIB RETRIBUSI -->
						<div class="tab-pane fade <?php if ($this->session->userdata('level') == '4') {echo 'show active';} ?>" id="nav-penggunawr" role="tabpanel" aria-labelledby="nav-penggunawr-tab">

							<div class="card shadow mb-4">
								<div class="card-header py-3">
									<h6 class="m-0 font-weight-bold text-primary">Data Pengguna Penerima Layanan</h6>
								</div>
								<div class="card-body">
									<div class="table-responsive">
										<table class="table table-bordered" id="penggunawr" width="100%" cellspacing="0">
											<thead>
												<tr>
													<th width="5%">No</th>
													<th width="25%">Username</th>
													<th width="30%">Penerima Layanan</th>
													<th width="20%">nama</th>
													<th width="10%">HP</th>
													<th width="5%">Edit</th>
													<th width="5%">Hapus</th>
												</tr>
											</thead>
											<tbody id="tampildatawr">

											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
						<!-- PENGGUNA WAJIB RETRIBUSI -->
						<!-- PENGGUNA WAJIB SOPIR -->
						<div class="tab-pane fade <?php if ($this->session->userdata('level') == '3') {echo 'show active';} ?>" id="nav-penggunasopir" role="tabpanel" aria-labelledby="nav-penggunasopir-tab">

							<div class="card shadow mb-4">
								<div class="card-header py-3">
									<h6 class="m-0 font-weight-bold text-primary">Data Pengguna SOPIR</h6>
								</div>
								<div class="card-body">
									<div class="table-responsive">
										<table class="table table-bordered" id="penggunasopir" width="100%" cellspacing="0">
											<thead>
												<tr>
													<th width="5%">No</th>
													<th width="25%">Username</th>
													<th width="30%">Email</th>
													<th width="20%">nama</th>
													<th width="10%">HP</th>
													<th width="5%">Edit</th>
													<th width="5%">Hapus</th>
												</tr>
											</thead>
											<tbody id="tampilsopir">

											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
						<!-- PENGGUNA WAJIB SOPIR -->
						<!-- PENGGUNA WAJIB OUTSOURCE -->
						<div class="tab-pane fade <?php if ($this->session->userdata('level') == '12') {echo 'show active';} ?>" id="nav-penggunaoutsource" role="tabpanel" aria-labelledby="nav-penggunaoutsource-tab">

							<div class="card shadow mb-4">
								<div class="card-header py-3">
									<h6 class="m-0 font-weight-bold text-primary">Data Pengguna Outsource</h6>
								</div>
								<div class="card-body">
									<div class="table-responsive">
										<table class="table table-bordered" id="penggunaoutsource" width="100%" cellspacing="0">
											<thead>
												<tr>
													<th width="5%">No</th>
													<th width="25%">Username</th>
													<th width="30%">Email</th>
													<th width="20%">nama</th>
													<th width="10%">HP</th>
													<th width="5%">Edit</th>
													<th width="5%">Hapus</th>
												</tr>
											</thead>
											<tbody id="tampiloutsource">

											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
						<!-- PENGGUNA WAJIB OUTSOURCE -->
						<!-- PENGGUNA VERIFIKATOR -->
						<div class="tab-pane fade <?php if ($this->session->userdata('level') == '11') {echo 'show active';} ?>" id="nav-penggunaverifikator" role="tabpanel" aria-labelledby="nav-penggunaverifikator-tab">

							<div class="card shadow mb-4">
								<div class="card-header py-3">
									<h6 class="m-0 font-weight-bold text-primary">Data Pengguna Verifikator</h6>
								</div>
								<div class="card-body">
									<div class="table-responsive">
										<table class="table table-bordered" id="penggunaverifikator" width="100%" cellspacing="0">
											<thead>
												<tr>
													<th width="5%">No</th>
													<th width="25%">Username</th>
													<th width="30%">Email</th>
													<th width="20%">nama</th>
													<th width="10%">HP</th>
													<th width="5%">Edit</th>
													<th width="5%">Hapus</th>
												</tr>
											</thead>
											<tbody id="tampilverifikator">

											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
						<!-- PENGGUNA WAJIB OUTSOURCE -->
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
	<!-- Modal Pengguna DLHK-->
	<div id="modalpenggunaDLHK" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Modal title</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<form autocomplete="off" id="formpenggunaDLHK" name="formpenggunaDLHK" action="" method="POST">
						<input type="hidden" name="username1" id="username1" value="0">
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="username">Username</label>
								<input type="text" class="form-control" id="username" name="username" autocomplete="off">
							</div>
							<div class="form-group col-md-6">
								<label for="passwd">Password</label>
								<input type="password" class="form-control" id="passwd" name="passwd" autocomplete="off">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="nama">Nama</label>
								<input type="nama" class="form-control" id="nama" name="nama" style="text-transform:uppercase">
							</div>
							<div class="form-group col-md-6">
								<label for="email">Email</label>
								<input type="text" class="form-control" id="email" name="email">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="hp">No HP</label>
								<input type="number" class="form-control" id="hp" name="hp">
							</div>
							<div class="form-group col-md-6">
								<label for="level">Level Pengguna</label>
								<select name="level" id="level" class="form-control">
									<option value="" selected>PILIH LEVEL PENGGUNA</option>
									<?php
									foreach ($penggunadlhk as $data) { ?>
										<option value="<?= $data->level_id ?>"><?= $data->level_name; ?></option>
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
	<!-- Modal Pengguna DLHK-->
	<!-- Modal Pengguna WR-->
	<div id="modalpenggunaWR" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Modal title</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<form autocomplete="off" id="formpenggunaWR" name="formpenggunaWR" action="" method="POST">
						<input type="hidden" name="usernamewr1" id="usernamewr1" value="0">
						<input type="hidden" name="idpemilik" id="idpemilik" value="0">
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="wajibretribusi">Penerima Jasa Layanan</label>
								<input type="text" class="form-control" id="wajibretribusi" name="wajibretribusi" autocomplete="off">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="usernamewr">Username</label>
								<input type="text" class="form-control" id="usernamewr" name="usernamewr" autocomplete="off">
							</div>
							<div class="form-group col-md-6">
								<label for="passwdwr">Password</label>
								<input type="password" class="form-control" id="passwdwr" name="passwdwr" autocomplete="off">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="namawr">Nama</label>
								<input type="nama" class="form-control" id="namawr" name="namawr" style="text-transform:uppercase">
							</div>
							<div class="form-group col-md-6">
								<label for="emailwr">Email</label>
								<input type="text" class="form-control" id="emailwr" name="emailwr">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="hpwr">No HP</label>
								<input type="number" class="form-control" id="hpwr" name="hpwr">
							</div>
						</div>
					</form>
				</div>
				<div class="modal-footer">
					<button type="button" id="btnInsertWR" class="btn btn-primary">Simpan</button>
					<button id="btnLoadingWR" class="btn btn-primary" type="button" disabled>
						<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
						Loading...
					</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal Pengguna WR-->
	<!-- Modal Pengguna SOPIR-->
	<div id="modalpenggunaSOPIR" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Modal title</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<form autocomplete="off" id="formpenggunaSOPIR" name="formpenggunaSOPIR" action="" method="POST">
						<input type="hidden" name="usernamesopir1" id="usernamesopir1" value="0">
						<!--<input type="hidden" name="idva" id="idva" value="0">-->
						<!--<input type="hidden" name="idtruck" id="idtruck" value="0">-->
						<!--<div class="form-row">-->
						<!--	<div class="form-group col-md-12">-->
						<!--		<label for="nopol">No Polisi</label>-->
						<!--		<input type="text" class="form-control" id="nopol" name="nopol" autocomplete="off">-->
						<!--	</div>-->
						<!--</div>-->
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="usernamesopir">Username</label>
								<input type="text" class="form-control" id="usernamesopir" name="usernamesopir" autocomplete="off">
							</div>
							<div class="form-group col-md-6">
								<label for="passwdsopir">Password</label>
								<input type="password" class="form-control" id="passwdsopir" name="passwdsopir" autocomplete="off">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="namasopir">Nama</label>
								<input type="nama" class="form-control" id="namasopir" name="namasopir" style="text-transform:uppercase">
							</div>
							<!--<div class="form-group col-md-6">-->
							<!--	<label for="emailsopir">Email</label>-->
							<!--	<input type="text" class="form-control" id="emailsopir" name="emailsopir">-->
							<!--</div>-->
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="hpsopir">No HP</label>
								<input type="number" class="form-control" id="hpsopir" name="hpsopir">
							</div>
						</div>
					</form>
				</div>
				<div class="modal-footer">
					<button type="button" id="btnInsertSOPIR" class="btn btn-primary">Simpan</button>
					<button id="btnLoadingSOPIR" class="btn btn-primary" type="button" disabled>
						<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
						Loading...
					</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal Pengguna SOPIR-->
	<!-- Modal Pengguna OUTSOURCE-->
	<div id="modalpenggunaOUTSOURCE" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Modal title</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<form autocomplete="off" id="formpenggunaOUTSOURCE" name="formpenggunaOUTSOURCE" action="" method="POST">
						<input type="hidden" name="usernameoshidden" id="usernameoshidden" value="">
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="usernameos">Username</label>
								<input type="text" class="form-control" id="usernameos" name="usernameos" autocomplete="off">
							</div>
							<div class="form-group col-md-6">
								<label for="passwdos">Password</label>
								<input type="password" class="form-control" id="passwdos" name="passwdos" autocomplete="off">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="nama">Nama</label>
								<input type="text" class="form-control" id="namaos" name="namaos" style="text-transform:uppercase">
							</div>
							<div class="form-group col-md-6">
								<label for="email">Email</label>
								<input type="text" class="form-control" id="emailos" name="emailos">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="hp">No HP</label>
								<input type="number" class="form-control" id="hpos" name="hpos">
							</div>
							<div class="form-group col-md-6">
								<label for="levelos">Level Pengguna</label>
								<select name="levelos" id="levelos" class="form-control">
									<option value="9">OUTSOURCE</option>
								</select>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-3">
								<button type="button" id="btnInsertOUTSOURCE" class="btn btn-primary">Simpan</button>
								<button id="btnLoadingOUTSOURCE" class="btn btn-primary" type="button" disabled>
									<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
									Loading...
								</button>
								<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
							</div>
							<div class="col-md-2">
								<label for="pemilik" class="pemilik">Titik Angkut</label>
							</div>
							<div class="form-group col-md-3">
								<input type="hidden" class="form-control" id="idpemiliktpst" name="idpemiliktpst">
								<input type="text" rows="2" class="form-control" id="pemilik" name="pemilik" style="text-transform:uppercase" label="Titik Angkut">
							</div>
							<div class="form-group col-md-3">
								<button type="button" id="btnInsertTPST" class="btn btn-primary">Tambah TPST</button>
							</div>
						
						</div>
					</form>
					<div class="form-row tablepemilik">
						<div class="table-responsive">
							<table class="table table-bordered" id="datatpst" width="100%" cellspacing="0">
								<thead>
									<tr>
										<th width="5%">No</th>
										<th width="30%">Titik Angkut</th>
										<th width="25%">Alamat</th>
										<th width="15%">Kecamatan</th>
										<th width="15%">Contact Person</th>
										<th width="15%">Aksi</th>
									</tr>
								</thead>
								<tbody id="tampildatatpst">

								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal Pengguna OUTSOURCE-->
	<!-- Modal Pengguna VERIFIKATOR-->
	<div id="modalpenggunaVERIFIKATOR" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Modal title</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<form autocomplete="off" id="formpenggunaVERIFIKATOR" name="formpenggunaVERIFIKATOR" action="" method="POST">
						<input type="hidden" name="usernameoshidden" id="usernameoshidden" value="">
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="usernameos">Username</label>
								<input type="text" class="form-control" id="usernameverifikator" name="usernameverifikator" autocomplete="off">
							</div>
							<div class="form-group col-md-6">
								<label for="passwdos">Password</label>
								<input type="password" class="form-control" id="passwdverifikator" name="passwdverifikator" autocomplete="off">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="nama">Nama</label>
								<input type="text" class="form-control" id="namaverifikator" name="namaverifikator" style="text-transform:uppercase">
							</div>
							<div class="form-group col-md-6">
								<label for="email">Email</label>
								<input type="text" class="form-control" id="emailverifikator" name="emailverifikator">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="hp">No HP</label>
								<input type="number" class="form-control" id="hpverifikator" name="hpverifikator">
							</div>
							<div class="form-group col-md-6">
								<label for="levelos">Level Pengguna</label>
								<select name="levelverifikator" id="levelverifikator" class="form-control">
									<option value="10">VERIFIKATOR</option>
								</select>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-3">
								<button type="button" id="btnInsertVERIFIKATOR" class="btn btn-primary">Simpan</button>
								<button id="btnLoadingVERIFIKATOR" class="btn btn-primary" type="button" disabled>
									<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
									Loading...
								</button>
								<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal Pengguna VERIFIKATOR-->
	<!-- Modal Hapus Pengguna DLHK-->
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
		$(document).ready(function() {
			$("#wajibretribusi").blur(function() {
				var keyEvent = $.Event("keydown");
				keyEvent.keyCode = $.ui.keyCode.ENTER;
				$(this).trigger(keyEvent);
			}).autocomplete({
				autoFocus: true,
				source: "<?php echo site_url('wajibretribusi/getwajibretribusi'); ?>",
				select: function(event, ui) {
					$('[name="idpemilik"]').val(ui.item.idva);
				}
			});
		});

		$(document).ready(function() {
			$("#nopol").blur(function() {
				var keyEvent = $.Event("keydown");
				keyEvent.keyCode = $.ui.keyCode.ENTER;
				$(this).trigger(keyEvent);
			}).autocomplete({
				autoFocus: true,
				source: "<?php echo site_url('pengguna/getTruck'); ?>",
				select: function(event, ui) {
					$('[name="idtruck"]').val(ui.item.idtruck);
					$('[name="idva"]').val(ui.item.idva);
					$('[name="namasopir"]').val(ui.item.sopir);
				}
			});
		});
	</script>
	<script>
		var table;
		var tablewr;
		var tablesopir;
		var tabletoutsource;
		var tableoutsourcetpst;
		var tableverifikator;
		
		table = $('#penggunadlhk').DataTable({
			processing: true,
			serverSide: true,
			'paging': true,
			'lengthChange': true,
			'ordering': false,
			'autoWidth': true,
			'ordering': false,
			"ajax": {
				'url': '<?= base_url() ?>pengguna/tampilpenggunaDLHK',
				"type": "POST"
			},
			'columns': [{
					data: 'no'
				},
				{
					data: 'username'
				},
				{
					data: 'email'
				},
				{
					data: 'nama'
				},
				{
					data: 'hp'
				},
				{
					data: 'level'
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
		});	
		
		tablewr = $('#penggunawr').DataTable({
			processing: true,
			serverSide: true,
			'paging': true,
			'lengthChange': true,
			'ordering': false,
			'autoWidth': true,
			'ordering': false,
			"ajax": {
				'url': '<?= base_url() ?>pengguna/tampilpenggunaWR',
				"type": "POST"
			},
			'columns': [{
					data: 'no'
				},
				{
					data: 'username'
				},
				{
					data: 'namawr'
				},
				{
					data: 'nama'
				},
				{
					data: 'hp'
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
		});
		
		tablesopir = $('#penggunasopir').DataTable({
			processing: true,
			serverSide: true,
			'paging': true,
			'lengthChange': true,
			'ordering': false,
			'autoWidth': true,
			'ordering': false,
			"ajax": {
				'url': '<?= base_url() ?>pengguna/tampilpenggunaSopir',
				"type": "POST"
			},
			'columns': [{
					data: 'no'
				},
				{
					data: 'username'
				},
				{
					data: 'email'
				},
				{
					data: 'nama'
				},
				{
					data: 'hp'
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
		});

		tableoutsource = $('#penggunaoutsource').DataTable({
			processing: true,
			serverSide: true,
			'paging': true,
			'lengthChange': true,
			'ordering': false,
			'autoWidth': true,
			'ordering': false,
			"ajax": {
				'url': '<?= base_url() ?>pengguna/tampilpenggunaOutsource',
				"type": "POST"
			},
			'columns': [{
					data: 'no'
				},
				{
					data: 'username'
				},
				{
					data: 'email'
				},
				{
					data: 'nama'
				},
				{
					data: 'hp'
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
		});

		tableoutsourcetpst = $('#datatpst').DataTable({
			processing: true,
			serverSide: true,
			'paging': true,
			'lengthChange': true,
			'ordering': false,
			'autoWidth': true,
			'ordering': false,
			"ajax": {
				'url': '<?= base_url() ?>pengguna/tampiltpst',
				"type": "POST",
				"data": function ( data ) {
						data.id = $('input[name=usernameoshidden]').val();
					},
			},
			'columns': [{
					data: 'no'
				},
				{
					data: 'namapemilik'
				},
				{
					data: 'alamat'
				},
				{
					data: 'kecamatan'
				},
				{
					data: 'contactperson'
				},
				{
					data: 'delete'//,
					//className: "text-center"
				}
			]
		});
		
		tableverifikator = $('#penggunaverifikator').DataTable({
			processing: true,
			serverSide: true,
			'paging': true,
			'lengthChange': true,
			'ordering': false,
			'autoWidth': true,
			'ordering': false,
			"ajax": {
				'url': '<?= base_url() ?>pengguna/tampilpenggunaverifikator',
				"type": "POST"
			},
			'columns': [{
					data: 'no'
				},
				{
					data: 'username'
				},
				{
					data: 'email'
				},
				{
					data: 'nama'
				},
				{
					data: 'hp'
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
		});
	</script>
	<script>
		//modalinsertpenggunadlhk
		$('#btnAdd').click(function() {
			document.getElementById("username").readOnly = false;
			$("#btnInsert").show();
			$("#btnLoading").hide();
			$('#modalpenggunaDLHK').modal('show');
			$('#modalpenggunaDLHK').find('.modal-title').text('Tambah Data Pengguna DLHK');
			$('#formpenggunaDLHK').attr('action', '<?= base_url() ?>pengguna/inputpenggunadlhk');
			$('#formpenggunaDLHK')[0].reset();
		});
		//modalinsertpenggunawr
		$('#btnAddWR').click(function() {
			document.getElementById("usernamewr").readOnly = false;
			$("#btnInsertWR").show();
			$("#btnLoadingWR").hide();
			$('#modalpenggunaWR').modal('show');
			$('#modalpenggunaWR').find('.modal-title').text('Tambah Data Pengguna Penerima Jasa Layanan');
			$('#formpenggunaWR').attr('action', '<?= base_url() ?>pengguna/inputpenggunawr');
			$('#formpenggunaWR')[0].reset();
		});
		//modalinsertpenggunasopir
		$('#btnAddSopir').click(function() {
			document.getElementById("usernamesopir").readOnly = false;
			$("#btnInsertSOPIR").show();
			$("#btnLoadingSOPIR").hide();
			$('#modalpenggunaSOPIR').modal('show');
			$('#modalpenggunaSOPIR').find('.modal-title').text('Tambah Data Pengguna Sopir');
			$('#formpenggunaSOPIR').attr('action', '<?= base_url() ?>pengguna/inputpenggunasopir');
			$('#formpenggunaSOPIR')[0].reset();
		});
		//modalinsertpenggunaoutsource
		$('#btnAddOutsource').click(function() {
			document.getElementById("usernameos").readOnly = false;
			$("#btnInsertOUTSOURCE").show();
			$("#btnLoadingOUTSOURCE").hide();
			$('#modalpenggunaOUTSOURCE').modal('show');
			$('#modalpenggunaOUTSOURCE').find('.modal-title').text('Tambah Data Pengguna Outsource');
			$('#formpenggunaOUTSOURCE').attr('action', '<?= base_url() ?>pengguna/inputpenggunaoutsource');
			$('#formpenggunaOUTSOURCE')[0].reset();
			$('#btnInsertTPST').hide();
			$('#pemilik').hide();
			$('.pemilik').hide();
			$('.tablepemilik').hide();
		});
		//modalinsertpenggunaverifikator
		$('#btnAddVerifikator').click(function() {
			document.getElementById("usernameos").readOnly = false;
			$("#btnInsertVERIFIKATOR").show();
			$("#btnLoadingVERIFIKATOR").hide();
			$('#modalpenggunaVERIFIKATOR').modal('show');
			$('#modalpenggunaVERIFIKATOR').find('.modal-title').text('Tambah Data Pengguna Verifikator');
			$('#formpenggunaVERIFIKATOR').attr('action', '<?= base_url() ?>pengguna/inputpenggunaverifikator');
			$('#formpenggunaVERIFIKATOR')[0].reset();
		});
		//Action Insert/Update Pengguna DLHK
		$('#btnInsert').click(function() {
			var url = $('#formpenggunaDLHK').attr('action');
			var data = $('#formpenggunaDLHK').serialize();

			var username = $('input[name=username]');
			var passwd = $('input[name=passwd]');
			var nama = $('input[name=nama]');
			var hp = $('input[name=hp]');
			var email = $('input[name=email]');
			var level = $('select[name=level]');

			var result = '';

			if (username.val() == '') {
				alert("Username Belum Terisi!");
				$('#username').focus();
				return false;
			} else {
				result += 1;
			}
			if (passwd.val() == '') {
				alert("Password Belum Terisi!");
				$('#passwd').focus();
				return false;
			} else {
				result += 1;
			}
			if (nama.val() == '') {
				alert("Nama Belum Terisi!");
				$('#nama').focus();
				return false;
			} else {
				result += 1;
			}
			if (hp.val() == '') {
				alert("No HP Belum Terisi!");
				$('#hp').focus();
				return false;
			} else {
				result += 1;
			}
			if (email.val() == '') {
				alert("Email Belum Terisi!");
				$('#email').focus();
				return false;
			} else {
				result += 1;
			}
			if (level.val() == '') {
				alert("Level Belum Dipilih!");
				$('#level').focus();
				return false;
			} else {
				result += 1;
			}

			if (result == '111111') {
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
							$('#modalpenggunaDLHK').modal('hide');
							$('#formpenggunaDLHK')[0].reset();
							$('.alert-success').html(respon.pesan).fadeIn().delay(2000).fadeOut('slow');
							table.ajax.reload();
						}
					}
				});
			}
		});
		//Action Insert/Update Pengguna WR
		$('#btnInsertWR').click(function() {
			var url = $('#formpenggunaWR').attr('action');
			var data = $('#formpenggunaWR').serialize();

			var username = $('input[name=usernamewr]');
			var passwd = $('input[name=passwdwr]');
			var nama = $('input[name=namawr]');
			var hp = $('input[name=hpwr]');
			var email = $('input[name=emailwr]');

			var result = '';

			if (username.val() == '') {
				alert("Username Belum Terisi!");
				$('#usernamewr').focus();
				return false;
			} else {
				result += 1;
			}
			if (passwd.val() == '') {
				alert("Password Belum Terisi!");
				$('#passwdwr').focus();
				return false;
			} else {
				result += 1;
			}
			if (nama.val() == '') {
				alert("Nama Belum Terisi!");
				$('#namawr').focus();
				return false;
			} else {
				result += 1;
			}
			if (hp.val() == '') {
				alert("No HP Belum Terisi!");
				$('#hpwr').focus();
				return false;
			} else {
				result += 1;
			}
			if (email.val() == '') {
				alert("Email Belum Terisi!");
				$('#emailwr').focus();
				return false;
			} else {
				result += 1;
			}

			if (result == '11111') {
				$("#btnInsertWR").hide();
				$("#btnLoadingWR").show();
				$.ajax({
					url: url,
					type: 'post',
					dataType: 'json',
					data: data,
					success: function(respon) {
						if (respon.success == false) {
							alert(respon.pesan);
							$("#btnInsertWR").show();
							$("#btnLoadingWR").hide();
						} else {
							$('#modalpenggunaWR').modal('hide');
							$('#formpenggunaWR')[0].reset();
							$('.alert-success').html(respon.pesan).fadeIn().delay(2000).fadeOut('slow');
							tablewr.ajax.reload();
						}
					}
				});
			}
		});
		//Action Insert/Update Pengguna Sopir
		$('#btnInsertSOPIR').click(function() {
			var url = $('#formpenggunaSOPIR').attr('action');
			var data = $('#formpenggunaSOPIR').serialize();

			var username = $('input[name=usernamesopir]');
			var passwd = $('input[name=passwdsopir]');
			var nama = $('input[name=namasopir]');
			var hp = $('input[name=hpsopir]');
			var email = $('input[name=emailsopir]');

			var result = '';

			if (username.val() == '') {
				alert("Username Belum Terisi!");
				$('#usernamewr').focus();
				return false;
			} else {
				result += 1;
			}
			if (passwd.val() == '') {
				alert("Password Belum Terisi!");
				$('#passwdwr').focus();
				return false;
			} else {
				result += 1;
			}
			if (nama.val() == '') {
				alert("Nama Belum Terisi!");
				$('#namawr').focus();
				return false;
			} else {
				result += 1;
			}
			if (hp.val() == '') {
				alert("No HP Belum Terisi!");
				$('#hpwr').focus();
				return false;
			} else {
				result += 1;
			}
			if (email.val() == '') {
				alert("Email Belum Terisi!");
				$('#emailwr').focus();
				return false;
			} else {
				result += 1;
			}

			if (result == '11111') {
				$("#btnInsertSOPIR").hide();
				$("#btnLoadingSOPIR").show();
				$.ajax({
					url: url,
					type: 'post',
					dataType: 'json',
					data: data,
					success: function(respon) {
						if (respon.success == false) {
							alert(respon.pesan);
							$("#btnInsertSOPIR").show();
							$("#btnLoadingSOPIR").hide();
						} else {
							$('#modalpenggunaSOPIR').modal('hide');
							$('#formpenggunaSOPIR')[0].reset();
							$('.alert-success').html(respon.pesan).fadeIn().delay(2000).fadeOut('slow');
							tablesopir.ajax.reload();
						}
					}
				});
			}
		});
		//Action Insert/Update Pengguna outsource
		$('#btnInsertOUTSOURCE').click(function() {
			var url = $('#formpenggunaOUTSOURCE').attr('action');
			var data = $('#formpenggunaOUTSOURCE').serialize();

			var username = $('input[name=usernameos]');
			var passwd = $('input[name=passwdos]');
			var nama = $('input[name=namaos]');
			var hp = $('input[name=hpos]');
			var email = $('input[name=emailos]');

			var result = '';

			if (username.val() == '') {
				alert("Username Belum Terisi!");
				$('#usernamewr').focus();
				return false;
			} else {
				result += 1;
			}
			if (passwd.val() == '') {
				alert("Password Belum Terisi!");
				$('#passwdos').focus();
				return false;
			} else {
				result += 1;
			}
			if (nama.val() == '') {
				alert("Nama Belum Terisi!");
				$('#namaos').focus();
				return false;
			} else {
				result += 1;
			}
			if (hp.val() == '') {
				alert("No HP Belum Terisi!");
				$('#hpos').focus();
				return false;
			} else {
				result += 1;
			}
			if (email.val() == '') {
				alert("Email Belum Terisi!");
				$('#emailos').focus();
				return false;
			} else {
				result += 1;
			}

			if (result == '11111') {
				$("#btnInsertOUTSOURCE").hide();
				$("#btnLoadingOUTSOURCE").show();
				$.ajax({
					url: url,
					type: 'post',
					dataType: 'json',
					data: data,
					success: function(respon) {
						if (respon.success == false) {
							alert(respon.pesan);
							$("#btnInsertOUTSOURCE").show();
							$("#btnLoadingOUTSOURCE").hide();
						} else {
							$('#modalpenggunaOUTSOURCE').modal('hide');
							$('#formpenggunaOUTSOURCE')[0].reset();
							$('.alert-success').html(respon.pesan).fadeIn().delay(2000).fadeOut('slow');
							tablewr.ajax.reload();
						}
					}
				});
			}
		});
		//Action Insert/Update Pengguna Verifikator
		$('#btnInsertVERIFIKATOR').click(function() {
			var url = $('#formpenggunaVERIFIKATOR').attr('action');
			var data = $('#formpenggunaVERIFIKATOR').serialize();

			var username = $('input[name=usernameverifikator]');
			var passwd = $('input[name=passwdverifikator]');
			var nama = $('input[name=namaverifikator]');
			var hp = $('input[name=hpverifikator]');
			var email = $('input[name=emailverifikator]');

			var result = '';

			if (username.val() == '') {
				alert("Username Belum Terisi!");
				$('#usernamewr').focus();
				return false;
			} else {
				result += 1;
			}
			if (passwd.val() == '') {
				alert("Password Belum Terisi!");
				$('#passwdos').focus();
				return false;
			} else {
				result += 1;
			}
			if (nama.val() == '') {
				alert("Nama Belum Terisi!");
				$('#namaos').focus();
				return false;
			} else {
				result += 1;
			}
			if (hp.val() == '') {
				alert("No HP Belum Terisi!");
				$('#hpos').focus();
				return false;
			} else {
				result += 1;
			}
			if (email.val() == '') {
				alert("Email Belum Terisi!");
				$('#emailos').focus();
				return false;
			} else {
				result += 1;
			}

			if (result == '11111') {
				$("#btnInsertVERIFIKATOR").hide();
				$("#btnLoadingVERIFIKATOR").show();
				$.ajax({
					url: url,
					type: 'post',
					dataType: 'json',
					data: data,
					success: function(respon) {
						if (respon.success == false) {
							alert(respon.pesan);
							$("#btnInsertVERIFIKATOR").show();
							$("#btnLoadingVERIFIKATOR").hide();
						} else {
							$('#modalpenggunaVERIFIKATOR').modal('hide');
							$('#formpenggunaVERIFIKATOR')[0].reset();
							$('.alert-success').html(respon.pesan).fadeIn().delay(2000).fadeOut('slow');
							tablewr.ajax.reload();
						}
					}
				});
			}
		});
		//edit DLHK
		$('#tampildata').on('click', '.item-edit', function() {
			document.getElementById("username").readOnly = true;
			$("#btnInsert").show();
			$("#btnLoading").hide();
			$('#formpenggunaDLHK')[0].reset();
			var id = $(this).attr('data');
			$('#modalpenggunaDLHK').modal('show');
			$('#modalpenggunaDLHK').find('.modal-title').text('Edit Pengguna DLHK');
			$('#formpenggunaDLHK').attr('action', '<?php echo base_url() ?>pengguna/updatepenggunadlhk');
			$.ajax({
				url: '<?= base_url() ?>pengguna/viewpengguna',
				type: 'get',
				dataType: 'json',
				data: {
					id: id
				},
				success: function(data) {
					$('input[name=username1]').val(data.username);
					$('input[name=username]').val(data.username);
					$('input[name=nama]').val(data.nama);
					$('input[name=email]').val(data.email);
					$('input[name=hp]').val(data.hp);
					$('select[name=level]').val(data.level_id);

				}
			});
		});
		//edit WR
		$('#tampildatawr').on('click', '.item-edit', function() {
			document.getElementById("usernamewr").readOnly = true;
			$("#btnInsertWR").show();
			$("#btnLoadingWR").hide();
			$('#formpenggunaWR')[0].reset();
			var id = $(this).attr('data');
			$('#modalpenggunaWR').modal('show');
			$('#modalpenggunaWR').find('.modal-title').text('Edit Pengguna Penerima Jasa Layanan');
			$('#formpenggunaWR').attr('action', '<?php echo base_url() ?>pengguna/updatepenggunawr');
			$.ajax({
				url: '<?= base_url() ?>pengguna/viewpenggunawr',
				type: 'get',
				dataType: 'json',
				data: {
					id: id
				},
				success: function(data) {
					$('input[name=usernamewr1]').val(data.username);
					$('input[name=usernamewr]').val(data.username);
					$('input[name=wajibretribusi]').val(data.namapemilik);
					$('input[name=idpemilik]').val(data.idpemilik);
					$('input[name=namawr]').val(data.nama);
					$('input[name=emailwr]').val(data.email);
					$('input[name=hpwr]').val(data.hp);

				}
			});
		});
		//edit SOPIR
		$('#tampilsopir').on('click', '.item-edit', function() {
			document.getElementById("usernamesopir").readOnly = true;
			$("#btnInsertSOPIR").show();
			$("#btnLoadingSOPIR").hide();
			$('#formpenggunaSOPIR')[0].reset();
			var id = $(this).attr('data');
			$('#modalpenggunaSOPIR').modal('show');
			$('#modalpenggunaSOPIR').find('.modal-title').text('Edit Pengguna Sopir');
			$('#formpenggunaSOPIR').attr('action', '<?php echo base_url() ?>pengguna/updatepenggunasopir');
			$.ajax({
				url: '<?= base_url() ?>pengguna/viewpenggunasopir',
				type: 'get',
				dataType: 'json',
				data: {
					id: id
				},
				success: function(data) {
					$('input[name=usernamesopir1]').val(data.username);
					$('input[name=usernamesopir]').val(data.username);
				// 	$('input[name=idtruck]').val(data.idtruck);
				// 	$('input[name=nopol]').val(data.nopol);
					$('input[name=namasopir]').val(data.nama);
				// 	$('input[name=emailsopir]').val(data.email);
					$('input[name=hpsopir]').val(data.hp);

				}
			});
		});
		//edit OURSOURCE
		$('#tampiloutsource').on('click', '.item-edit', function() {
			document.getElementById("usernameos").readOnly = true;
			$("#btnInsertOUTSOURCE").show();
			$("#btnLoadingOUTSOURCE").hide();
			$('#formpenggunaOUTSOURCE')[0].reset();
			$('#btnInsertTPST').show();
			$('#pemilik').show();
			$('.pemilik').show();
			$('.tablepemilik').show();
			var id = $(this).attr('data');
			$('#modalpenggunaOUTSOURCE').modal('show');
			$('#modalpenggunaOUTSOURCE').find('.modal-title').text('Edit Pengguna Outsource');
			$('#formpenggunaOUTSOURCE').attr('action', '<?php echo base_url() ?>pengguna/updatepenggunaos');
			$.ajax({
				url: '<?= base_url() ?>pengguna/viewpenggunaos',
				type: 'get',
				dataType: 'json',
				data: {
					id: id
				},
				success: function(data) {
					$('input[name=usernameos]').val(data.username);
					$('input[name=usernameoshidden]').val(data.username);
					$('input[name=namaos]').val(data.nama);
					$('input[name=emailos]').val(data.email);
					$('input[name=hpos]').val(data.hp);
					tableoutsourcetpst.ajax.reload();
				}
			});
		});
		//edit VERIFIKATOR
		$('#tampilverifikator').on('click', '.item-edit', function() {
			document.getElementById("usernameos").readOnly = true;
			$("#btnInsertVERIFIKATOR").show();
			$("#btnLoadingVERIFIKATOR").hide();
			$('#formpenggunaVERIFIKATOR')[0].reset();
			
			var id = $(this).attr('data');
			$('#modalpenggunaVERIFIKATOR').modal('show');
			$('#modalpenggunaVERIFIKATOR').find('.modal-title').text('Edit Pengguna Verifikator');
			$('#formpenggunaVERIFIKATOR').attr('action', '<?php echo base_url() ?>pengguna/updatepenggunaverifikator');
			$.ajax({
				url: '<?= base_url() ?>pengguna/viewpenggunaverifikator',
				type: 'get',
				dataType: 'json',
				data: {
					id: id
				},
				success: function(data) {
					$('input[name=usernameverifikator]').val(data.username);
					$('input[name=usernameverifikatorhidden]').val(data.username);
					$('input[name=namaverifikator]').val(data.nama);
					$('input[name=emailverifikator]').val(data.email);
					$('input[name=hpverifikator]').val(data.hp);
					tableoutsourcetpst.ajax.reload();
				}
			});
		});
		//hapus
		$('#tampildata').on('click', '.item-delete', function() {
			$("#btnDelete").show();
			$("#btnLoadingDelete").hide();
			var id = $(this).attr('data');
			$('#modalHapus').modal('show');
			$('#modalHapus').find('.modal-title').text('Konfirmasi Hapus Pengguna DLHK');
			$('#modalHapus').find('.modal-isi').text('Yakin Menghapus Pengguna DLHK Ini??');
			$('#btnDelete').unbind().click(function() {
				$.ajax({
					url: '<?php echo base_url() ?>pengguna/deletepenggunadlhk',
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
		//hapus wajib retribusi
		$('#tampildatawr').on('click', '.item-delete', function() {
			$("#btnDelete").show();
			$("#btnLoadingDelete").hide();
			var id = $(this).attr('data');
			$('#modalHapus').modal('show');
			$('#modalHapus').find('.modal-title').text('Konfirmasi Hapus Pengguna DLHK');
			$('#modalHapus').find('.modal-isi').text('Yakin Menghapus Pengguna DLHK Ini??');
			$('#btnDelete').unbind().click(function() {
				$.ajax({
					url: '<?php echo base_url() ?>pengguna/deletepenggunadlhk',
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
						tablewr.ajax.reload();
					}
				});
			});
		});
		//hapus sopir
		$('#tampilsopir').on('click', '.item-delete', function() {
			$("#btnDelete").show();
			$("#btnLoadingDelete").hide();
			var id = $(this).attr('data');
			$('#modalHapus').modal('show');
			$('#modalHapus').find('.modal-title').text('Konfirmasi Hapus Pengguna SOPIR');
			$('#modalHapus').find('.modal-isi').text('Yakin Menghapus Pengguna SOPIR Ini??');
			$('#btnDelete').unbind().click(function() {
				$.ajax({
					url: '<?php echo base_url() ?>pengguna/deletepenggunadlhk',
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
						tablesopir.ajax.reload();
					}
				});
			});
		});
		//hapus outsource
		$('#tampiloutsource').on('click', '.item-delete', function() {
			$("#btnDelete").show();
			$("#btnLoadingDelete").hide();
			var id = $(this).attr('data');
			$('#modalHapus').modal('show');
			$('#modalHapus').find('.modal-title').text('Konfirmasi Hapus Pengguna Outsource');
			$('#modalHapus').find('.modal-isi').text('Yakin Menghapus Pengguna Outsource Ini??');
			$('#btnDelete').unbind().click(function() {
				$.ajax({
					url: '<?php echo base_url() ?>pengguna/deletepenggunaos',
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
						tablewr.ajax.reload();
					}
				});
			});
		});
		

		//hapus outsource tpst
		$('#tampildatatpst').on('click', '.item-delete', function() {
			$("#btnDelete").show();
			$("#btnLoadingDelete").hide();
			var id = $(this).attr('data');
			$('#modalHapus').modal('show');
			$('#modalHapus').find('.modal-title').text('Konfirmasi Hapus TPST Outsource');
			$('#modalHapus').find('.modal-isi').text('Yakin Menghapus TPST Outsource Ini??');
			$('#btnDelete').unbind().click(function() {
				$.ajax({
					url: '<?php echo base_url() ?>pengguna/deletepenggunaostpst',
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
						tableoutsourcetpst.ajax.reload();
					}
				});
			});
		});
		
		//hapus verifikator
		$('#tampilverifikator').on('click', '.item-delete', function() {
			$("#btnDelete").show();
			$("#btnLoadingDelete").hide();
			var id = $(this).attr('data');
			$('#modalHapus').modal('show');
			$('#modalHapus').find('.modal-title').text('Konfirmasi Hapus Pengguna Verifikator');
			$('#modalHapus').find('.modal-isi').text('Yakin Menghapus Pengguna Verifikator Ini??');
			$('#btnDelete').unbind().click(function() {
				$.ajax({
					url: '<?php echo base_url() ?>pengguna/deletepenggunaverifikator',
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
						tablewr.ajax.reload();
					}
				});
			});
		});

		$("#pemilik").blur(function() {
			var keyEvent = $.Event("keydown");
			keyEvent.keyCode = $.ui.keyCode.ENTER;
			$(this).trigger(keyEvent);
		}).autocomplete({
			autoFocus: true,
			source: "<?php echo site_url('trayektruck/getwajibretribusi'); ?>",
			select: function(event, ui) {
				$('[name="idpemiliktpst"]').val(ui.item.idva);
			}
		});

		$("#btnInsertTPST").click(function (){
			var url = '<?= base_url() ?>pengguna/inputtpst';
			var pemilik = $('input[name=pemilik]');
			var result = '0';
			if (pemilik.val() == '') {
				alert("Penerima Jasa Layanan Belum Terisi!");
				$('#pemilik').focus();
				return false;
			} else {
				result = '1';
			}
			if (result == '1') { 
				$("#btnInsertTPST").hide();
				$("#btnLoadingTPST").show();
				$.ajax({
					url: url,
					type: 'post',
					dataType: 'json',
					data: {
						username : $('input[name=usernameos]').val(),
						idva : $('input[name=idpemiliktpst]').val()
					},
					success: function(respon) {
						$("#btnInsertTPST").show();
						$("#btnLoadingTPST").hide();
						$('.alert-success').html('Berhasil Simpan Data').fadeIn().delay(2000).fadeOut('slow');
						$('.selectpicker').val('').selectpicker('refresh');
						tableoutsourcetpst.ajax.reload();
					}
				});
			}
		});
	</script>

</body>

</html>