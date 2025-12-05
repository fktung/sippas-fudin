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
            <span class="text">Penimbangan</span>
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
                <table class="table table-bordered" id="datapemilik" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th width="5%">No</th>
					  <th width="30%">Wajib Retribusi</th>
                      <th width="25%">No Polisi</th>
                      <th width="20%">Tanggal Masuk</th>
                      <th width="15%">Jumlah Berat</th>
					  <th width="10%">Status</th>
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
  <div id="modalPenimbangan" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
		<div class="modal-header">
			<h5 class="modal-title">Modal title</h5>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			  <span aria-hidden="true">&times;</span>
			</button>
		</div>
		<div class="modal-body">
			<form autocomplete="off" id="formPenimbangan" name="formPenimbangan" action="" method="POST">
				<input type="hidden" name="kd_pemilik" id="kd_pemilik" value="0">
				<input type="hidden" name="kd_truck" id="kd_truck" value="0">
				<input type="hidden" name="tglmasuk1" id="tglmasuk1" value="">
				<input type="hidden" name="tonmasuk1" id="tonmasuk1" value="">
				<input type="hidden" name="berat" id="berat" value="">
				<input type="hidden" name="jenis" id="jenis" value="">
				
				<div class="form-row">
					<div class="form-group col-md-6">
						<label for="nolambung">No Lambung</label>
						<input type="number" class="form-control" id="nolambung" name="nolambung">
					</div>
					<div class="form-group col-md-6" id="">
						<label for="tipe1">Wajib Retribusi</label>
						<div class="form-row" id="tmp_tipe" name="tmp_tipe">
							<select>
							<option selected>-</option>
							</select>
						</div>
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-6">
						<label for="nopol">No Polisi</label>
						<input type="text" class="form-control" id="nopol" name="nopol" style="text-transform:uppercase" readonly>
					</div>
					<div class="form-group col-md-6">
						<label for="sopir">Nama Sopir</label>
						<input type="text" class="form-control" id="sopir" name="sopir" style="text-transform:uppercase" readonly>
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-6">
						
					</div>
					<div class="form-group col-md-6">
						<label for="indikator">Indikator</label>
						<input type="text" class="form-control" id="indikator" name="indikator" readonly>
					</div>
				</div>
				<div class="form-row text-center row-masuk">
					<div class="form-group col-md-12">
					<button type="button" id="btnMasuk" class="btn btn-primary">MASUK</button>	
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-6">
						<label for="tglmasuk">Tanggal Masuk</label>
						<input type="text" class="form-control" id="tglmasuk" name="tglmasuk" readonly>
					</div>
					<div class="form-group col-md-6">
						<label for="tonmasuk">Tonase Masuk</label>
						<input type="number" class="form-control" id="tonmasuk" name="tonmasuk" readonly>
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
$('select').selectpicker();
    $(document).ready(function(){
		$( "#nolambung" ).blur(function(){
         var keyEvent = $.Event("keydown");
         keyEvent.keyCode = $.ui.keyCode.ENTER;
         $(this).trigger(keyEvent);
		 }).autocomplete({
			 autoFocus: true,
			 source: "<?php echo site_url('penimbangan/get_detaillambung');?>",
			 select: function (event, ui) {
				$('[name="kd_pemilik"]').val(ui.item.idpemilik);
				$('[name="kd_truck"]').val(ui.item.nolambung);
				$('[name="nolambung"]').val(ui.item.nolambung);
				$('[name="nopol"]').val(ui.item.nopol);
				$('[name="sopir"]').val(ui.item.sopir);
				$('[name="berat"]').val(ui.item.berat);
				$('[name="jenis"]').val(ui.item.jenis);
				var sb = ui.item.nolambung;
				
				$.ajax({
                url : "<?php echo base_url();?>/penimbangan/getsumbersampah/"+sb,
                method : "POST",
                dataType : 'json',
                success: function(data){
                    var html = '';
                    var i;

                    for(i=0; i<data.length; i++){
                        html += '<option>'+data[i].namapemilik+'</option>';
                    }
					//$('#tipe').append(html);
				   $('#tmp_tipe').html('<select class="form-control" readonly>'+html+'</select>');

                }
            });
					
			}
		 });
		
    });
	
	
</script>
<script>
var table;
    $(function() {
     table =   $('#datapemilik').DataTable({
			processing : true,
			serverSide : true,
			'paging': true,
            'lengthChange': true,
            'ordering': false,
            'autoWidth': true,
			'ordering': false,
			"ajax": {
            'url' : '<?= base_url() ?>penimbangan/tampilPenimbangan',
            "type": "POST"
			},
				'columns' : [
						{data: 'no'},
						{data: 'nama'},
						{data: 'nopol'},
						{data: 'tgmasuk'},
						{data: 'tonmasuk',className:"text-right"},
						{data: 'status',className:"text-center"}
						]
        })
    });
</script>
<script>
//modalreport
    $('#btnLaporan').click(function() {
        $('#modalreport').modal('show');
        $('#modalreport').find('.modal-title').text('Report Penimbangan');
        $('#formReport').attr('action', '<?= base_url() ?>penimbangan/laporan');
        $('#formReport')[0].reset();
				
	});
//modalinsertpenimbangan
    $('#btnAdd').click(function() {
		$("#btnInsert").show();
		$("#btnLoading").hide();
        $('#modalPenimbangan').modal('show');
        $('#modalPenimbangan').find('.modal-title').text('Form Penimbangan');
        $('#formPenimbangan').attr('action', '<?= base_url() ?>penimbangan/inputpenimbangan');
        $('#formPenimbangan')[0].reset();
		$("#tmp_tipe").empty();
		setInterval(function(){ 
		$.ajax({
            url: '<?= base_url() ?>penimbangan/getindikator',
            type: 'post',
            dataType: 'json',
            success: function(respon) {
					$('input[name=indikator]').val(respon.berat);
            }
		});
		}, 1000);
		
	});
//BTNMASUK
$('#btnMasuk').click(function() {	
		$.ajax({
            url: '<?= base_url() ?>penimbangan/getdatetime',
            type: 'post',
            dataType: 'json',
            success: function(respon) {
					$('input[name=tglmasuk]').val(respon.tanggal);
					$('input[name=tglmasuk1]').val(respon.tanggal);
            }
		});
		
		$.ajax({
            url: '<?= base_url() ?>penimbangan/getindikator',
            type: 'post',
            dataType: 'json',
            success: function(respon) {
					$('input[name=tonmasuk]').val(respon.berat);
					$('input[name=tonmasuk1]').val(respon.berat);
            }
		});
	
});

//Action Insert/Update Pemilik
	$('#btnInsert').click(function() {
        var url		= $('#formPenimbangan').attr('action');
        var data	= $('#formPenimbangan').serialize();

		var nolambung  	= $('input[name=nolambung]');
		var tglmasuk  	= $('input[name=tglmasuk]');
		var tonmasuk  	= $('input[name=tonmasuk]');
		var tglkeluar  	= $('input[name=tglkeluar]');
		var tonkeluar  	= $('input[name=tonkeluar]');
		var netto  		= $('input[name=netto]');

        var result = '';
              
		if (nolambung.val() == '') {
			alert("No Lambung Belum Terisi!");
			$('#nolambung').focus(); 
			return false;
        } else {
            result += 1;
        } 
		if (tglmasuk.val() == '') {
			alert("Tanggal Masuk Belum Terisi!");
			$('#tglmasuk').focus(); 
			return false;
        } else {
            result += 1;
        }
		if (tonmasuk.val() == '') {
			alert("Tonase Masuk Belum Terisi!");
			$('#tonmasuk').focus(); 
			return false;
        } else {
            result += 1;
        }
		if (tglkeluar.val() == '') {
			alert("Tanggal Keluar Belum Terisi!");
			$('#tglkeluar').focus(); 
			return false;
        } else {
            result += 1;
        }
		if (tonkeluar.val() == '') {
			alert("Tonase Keluar Belum Terisi!");
			$('#tonkeluar').focus(); 
			return false;
        } else {
            result += 1;
        }
		if (netto.val() == '') {
			alert("Netto Belum Terisi!");
			$('#netto').focus(); 
			return false;
        } else {
            result += 1;
        }
		
       if(result == '111111'){
			$.ajax({
                url: url,
                type: 'post',
                dataType: 'json',
                data: data,
                success: function(respon) {
					if(respon.success == false){
						alert("Saldo Tonase Tidak Cukup");
					}else{
						$("#btnInsert").hide();
						$("#btnLoading").show();
						$('#modalPenimbangan').modal('hide');
						$('#formPenimbangan')[0].reset();
						if (respon.type == 'add') {
							var type = "Input";
						} else if (respon.type == 'update') {
							var type = "Ubah";
						}
						$('.alert-success').html('Berhasil ' + type + ' Penimbangan').fadeIn().delay(2000).fadeOut('slow');
						table.ajax.reload();	
					}
												
					}
                });
		}              
        });
//edit
    $('#tampildata').on('click', '.item-edit', function() {
		$("#btnInsert").show();
		$("#btnLoading").hide();
        $('#formPenimbangan')[0].reset();
        var id = $(this).attr('data');
        $('#modalPenimbangan').modal('show');
        $('#modalPenimbangan').find('.modal-title').text('Edit Data Pemilik');
        $('#formPenimbangan').attr('action', '<?php echo base_url() ?>pemilik/updatepemilik');
            $.ajax({
                url: '<?= base_url() ?>pemilik/viewpemilik',
                type: 'get',
                dataType: 'json',
                data: {
                    id: id
                },
                success: function(data) {
					$('input[name=kd_pemilik]').val(data.id);
					$('input[name=nama]').val(data.namapemilik);
					$('input[name=alamat]').val(data.alamat);
					$('input[name=email]').val(data.email);
					$('input[name=telpon]').val(data.telp);
					$('input[name=cp]').val(data.contactperson);
					$('select[name=jenispemilik]').val(data.jenispemilik);
					
                }
            });
        });
 //hapus
    $('#tampildata').on('click', '.item-delete', function() {
		$("#btnDelete").show();
		$("#btnLoadingDelete").hide();
        var id = $(this).attr('data');
        $('#modalHapus').modal('show');
        $('#modalHapus').find('.modal-title').text('Konfirmasi Hapus Data Pemilik');
		$('#modalHapus').find('.modal-isi').text('Yakin Menghapus Data Pemilik Ini??');
        $('#btnDelete').unbind().click(function() {
            $.ajax({
                url: '<?php echo base_url() ?>pemilik/deletepemilik',
                type: 'get',
                dataType: 'json',
                data: {
                id: id
                },
                success: function(respon) {
					$("#btnDelete").hide();
					$("#btnLoadingDelete").show();
                    $('#modalHapus').modal('hide');
                    $('.alert-success').html('Berhasil Hapus Data Pemilik').fadeIn().delay(2000).fadeOut('slow');
                    table.ajax.reload();
                    }
                });
            });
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
