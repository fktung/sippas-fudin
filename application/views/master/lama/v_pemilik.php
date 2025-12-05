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
            <span class="text">Wajib Retribusi</span>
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
					  <th width="10%">Virtual Account</th>
					  <th width="25%">Nama</th>
                      <th width="20%">Alamat</th>
                      <th width="10%">Jenis</th>
                      <th width="10%">Saldo(Rp)</th>
                      <th width="10%">Tonase(Ton)</th>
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
  <!-- Modal + Pemilik-->
  <div id="modalPemilik" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
		<div class="modal-header">
			<h5 class="modal-title">Modal title</h5>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			  <span aria-hidden="true">&times;</span>
			</button>
		</div>
		<div class="modal-body">
			<form autocomplete="off" id="formPemilik" name="formPemilik" action="" method="POST">
				<input type="hidden" name="kd_pemilik" id="kd_pemilik" value="0">
				<div class="form-row">
					<div class="form-group col-md-12">
						<label for="virtual">Virtual Account</label>
						<input type="number" class="form-control" id="virtual" name="virtual">
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-6">
						<label for="nama">Wajib Retribusi</label>
						<input type="text" class="form-control" id="nama" name="nama" style="text-transform:uppercase">
					</div>
					<div class="form-group col-md-6">
						<label for="alamat">Alamat</label>
						<input type="text" class="form-control" id="alamat" name="alamat" style="text-transform:uppercase">
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-6">
						<label for="email">Email</label>
						<input type="email" class="form-control" id="email" name="email">
					</div>
					<div class="form-group col-md-6">
						<label for="telpon">No Telp</label>
						<input type="number" class="form-control" id="telpon" name="telpon">
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-6">
						<label for="cp">Contact Person</label>
						<input type="text" class="form-control" id="cp" name="cp" style="text-transform:uppercase">
					</div>
					<div class="form-group col-md-6">
						<label for="jenispemilik">Jenis Wajib Retribusi</label>
						<select name="jenispemilik" id="jenispemilik" class="form-control">
							<option value="" selected>PILIH JENIS WAJIB RETRIBUSI</option>
							<option value="DLHK">DLHK</option>
							<option value="SWASTA">SWASTA</option>						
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
  <!--JavaScript-->
  <?php $this->load->view('template/code');?>
  <!--JavaScript-->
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
            'url' : '<?= base_url() ?>pemilik/tampilPemilik',
            "type": "POST"
			},
				'columns' : [
						{data: 'no'},
						{data: 'virtual'},
						{data: 'nama'},
						{data: 'alamat'},
						{data: 'jenis'},
						{data: 'saldo',className:"text-right"},
						{data: 'tonase',className:"text-right"},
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
        $('#modalPemilik').modal('show');
        $('#modalPemilik').find('.modal-title').text('Tambah Data Wajib Retribusi');
        $('#formPemilik').attr('action', '<?= base_url() ?>pemilik/inputpemilik');
        $('#formPemilik')[0].reset();
	});
//Action Insert/Update Pemilik
	$('#btnInsert').click(function() {
        var url		= $('#formPemilik').attr('action');
        var data	= $('#formPemilik').serialize();

		var virtual = $('input[name=virtual]');
		var nama  	= $('input[name=nama]');
		var alamat  = $('input[name=alamat]');
		var email	= $('input[name=email]');
		var telp  	= $('input[name=telpon]');
		var contact	= $('input[name=cp]');
		var jenis	= $('select[name=jenispemilik]');

        var result = '';
           
		if (virtual.val() == '') {
			alert("Virtual Account Belum Terisi!");
			$('#virtual').focus(); 
			return false;
        } else {
            result += 1;
        }
		if (nama.val() == '') {
			alert("Nama Pemilik Belum Terisi!");
			$('#nama').focus(); 
			return false;
        } else {
            result += 1;
        } 
		if (alamat.val() == '') {
			alert("Alamat Pemilik Belum Terisi!");
			$('#alamat').focus(); 
			return false;
        } else {
            result += 1;
        }
		if (email.val() == '') {
			alert("Email Pemilik Belum Terisi!");
			$('#email').focus(); 
			return false;
        } else {
            result += 1;
        }
		if (telp.val() == '') {
			alert("Telpon Pemilik Belum Terisi!");
			$('#telpon').focus(); 
			return false;
        } else {
            result += 1;
        }
		if (contact.val() == '') {
			alert("Contact Person Belum Terisi!");
			$('#cp').focus(); 
			return false;
        } else {
            result += 1;
        }
		if (jenis.val() == '') {
			alert("Jenis Pemilik Belum Dipilih!");
			$('#jenispemilik').focus(); 
			return false;
        } else {
            result += 1;
        }
		
       if(result == '1111111'){
			$("#btnInsert").hide();
			$("#btnLoading").show();
			$.ajax({
                url: url,
                type: 'post',
                dataType: 'json',
                data: data,
                success: function(respon) {														
						$('#modalPemilik').modal('hide');
						$('#formPemilik')[0].reset();
						if (respon.type == 'add') {
							var type = "Input";
						} else if (respon.type == 'update') {
							var type = "Ubah";
						}
						$('.alert-success').html('Berhasil ' + type + ' Data Wajib Retribusi').fadeIn().delay(2000).fadeOut('slow');
						table.ajax.reload();							
						}
                });
		}              
        });
//edit
    $('#tampildata').on('click', '.item-edit', function() {
		$("#btnInsert").show();
		$("#btnLoading").hide();
        $('#formPemilik')[0].reset();
        var id = $(this).attr('data');
        $('#modalPemilik').modal('show');
        $('#modalPemilik').find('.modal-title').text('Edit Data Wajib Retribusi');
        $('#formPemilik').attr('action', '<?php echo base_url() ?>pemilik/updatepemilik');
            $.ajax({
                url: '<?= base_url() ?>pemilik/viewpemilik',
                type: 'get',
                dataType: 'json',
                data: {
                    id: id
                },
                success: function(data) {
					$('input[name=kd_pemilik]').val(data.id);
					$('input[name=virtual]').val(data.idva);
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
        $('#modalHapus').find('.modal-title').text('Konfirmasi Hapus Data Wajib Retribusi');
		$('#modalHapus').find('.modal-isi').text('Yakin Menghapus Data Wajib Retribusi Ini??');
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
                    $('.alert-success').html('Berhasil Hapus Data Wajib Retribusi').fadeIn().delay(2000).fadeOut('slow');
                    table.ajax.reload();
                    }
                });
            });
        });
</script>

</body>

</html>
