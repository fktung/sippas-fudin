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
            <span class="text">Truck Wajib Retribusi</span>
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
					  <th width="25%">Wajib Retribusi</th>
					  <th width="20%">Nama Sopir</th>
					  <th width="15%">No Polisi</th>
					  <th width="15%">Volume Truck</th>
					  <th width="10%">Status</th>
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
				<input type="hidden" name="kd_pemilik" id="kd_pemilik" value="0">
				<input type="hidden" name="kd_truck" id="kd_truck" value="0">
				<div class="form-row">
					<div class="form-group col-md-12">
						<label for="nama">Wajib Retribusi</label>
						<input type="text" class="form-control" id="nama" name="nama" style="text-transform:uppercase">
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-6">
						<label for="sopir">Nama Sopir</label>
						<input type="text" class="form-control" id="sopir" name="sopir" style="text-transform:uppercase">
					</div>
					<div class="form-group col-md-6">
						<label for="stnk">STNK</label>
						<input type="text" class="form-control" id="stnk" name="stnk">
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-6">
						<label for="nopol">No Polisi</label>
						<input type="text" class="form-control" id="nopol" name="nopol" style="text-transform:uppercase">
					</div>
					<div class="form-group col-md-6">
						<label for="jeniskendaraan">Jenis Kendaraan</label>
						<select name="jeniskendaraan" id="jeniskendaraan" class="form-control">
							<option value="" selected>PILIH JENIS KENDARAAN</option>
							<option value="DUMP">DUMP</option>
							<option value="ARM ROL">ARM ROL</option>	
					    </select>
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-6">
						<label for="volumetruck">Volume Truck</label>
						<input type="text" class="form-control" id="volumetruck" name="volumetruck" style="text-transform:uppercase">
					</div>
					<div class="form-group col-md-6">
						<label for="nolambung">Nomor Lambung</label>
						<input type="number" class="form-control" id="nolambung" name="nolambung">
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-6">
						<label for="tahunpembuatan">Tahun Pembuatan</label>
						<input type="number" class="form-control" id="tahunpembuatan" name="tahunpembuatan">
					</div>
					<div class="form-group col-md-6">
						<label for="warna">Warna</label>
						<input type="number" class="form-control" id="warna" name="warna">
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
				<div class="form-row">
					<div class="form-group col-md-6">
						<label for="beratkosong">Berat Kosong</label>
						<input type="number" class="form-control" id="beratkosong" name="beratkosong">
					</div>
					<div class="form-group col-md-6">
						<label for="tonasemaksimal">Tonase Maksimal</label>
						<input type="number" class="form-control" id="tonasemaksimal" name="tonasemaksimal">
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
		$( "#nama" ).blur(function(){
         var keyEvent = $.Event("keydown");
         keyEvent.keyCode = $.ui.keyCode.ENTER;
         $(this).trigger(keyEvent);
		 }).autocomplete({
			 autoFocus: true,
            source: "<?php echo site_url('truck/get_autocomplete');?>",
			 select: function (event, ui) {
				$('[name="kd_pemilik"]').val(ui.item.kode); 
				$('[name="nama"]').val(ui.item.nama); 
			}
		 });
		
        $('#nama1').autocomplete({
            source: "<?php echo site_url('truck/get_autocomplete');?>",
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
     table =   $('#datatruck').DataTable({
			processing : true,
			serverSide : true,
			'paging': true,
            'lengthChange': true,
            'ordering': false,
            'autoWidth': true,
			'ordering': false,
			"ajax": {
            'url' : '<?= base_url() ?>truck/tampilTruck',
            "type": "POST"
			},
				'columns' : [
						{data: 'no'},
						{data: 'nama'},
						{data: 'sopir'},
						{data: 'nopol'},
						{data: 'volum',className:"text-right"},
						{data: 'status',className:"text-center"},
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
        $('#modalTruck').find('.modal-title').text('Tambah Data Truck');
        $('#formTruck').attr('action', '<?= base_url() ?>truck/inputtruck');
        $('#formTruck')[0].reset();
	});
//Action Insert/Update Pemilik
	$('#btnInsert').click(function() {
        var url		= $('#formTruck').attr('action');
        var data	= $('#formTruck').serialize();

		var nama  	= $('input[name=nama]');
		var sopir  	= $('input[name=sopir]');
		var stnk  	= $('input[name=stnk]');
		var nopol  	= $('input[name=nopol]');
		var jenis	= $('select[name=jeniskendaraan]');
		var volume 	= $('input[name=volumetruck]');
		var lambung = $('input[name=nolambung]');
		var tahun  	= $('input[name=tahunpembuatan]');
		var warna  	= $('input[name=warna]');
		var rangka 	= $('input[name=norangka]');
		var mesin  	= $('input[name=nomesin]');
		var bpkb  	= $('input[name=nobpkb]');
		var bbm		= $('select[name=bbm]');
		var berat  	= $('input[name=beratkosong]');
		var tonase  = $('input[name=tonasemaksimal]');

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
		if (volume.val() == '') {
			alert("Volume Truck Belum Terisi!");
			$('#volumetruck').focus(); 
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
		if (berat.val() == '') {
			alert("Berat Kosong Truck Belum Terisi!");
			$('#beratkosong').focus(); 
			return false;
        } else {
            result += 1;
        }
		if (tonase.val() == '') {
			alert("Tonase Maksimal Truck Belum Terisi!");
			$('#tonasemaksimal').focus(); 
			return false;
        } else {
            result += 1;
        }
		
       if(result == '11111111111'){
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
					$('input[name=stnk]').val(data.stnk);
					$('input[name=nopol]').val(data.nopol);
					$('select[name=jeniskendaraan]').val(data.jeniskendaraan);
					$('input[name=volumetruck]').val(data.volumetruck);
					$('input[name=nolambung]').val(data.nolambung);
					$('input[name=tahunpembuatan]').val(data.tahunpembuatan);
					$('input[name=warna]').val(data.warna);
					$('input[name=norangka]').val(data.norangka);
					$('input[name=nomesin]').val(data.nomesin);
					$('input[name=nobpkb]').val(data.nobpkb);
					$('select[name=bbm]').val(data.bbm);
					$('input[name=beratkosong]').val(data.beratkosong);
					$('input[name=tonasemaksimal]').val(data.tonasemaksimal);
					
                }
            });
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
</script>

</body>

</html>
