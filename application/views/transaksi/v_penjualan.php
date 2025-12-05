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
							<span class="text">Tambah</span>
						</button>
					</div>
					<div class="alert alert-success" role="alert" style="display : none;"></div>
					<div class="alert alert-danger" role="alert" style="display : none;"></div>

					<!-- DataTales Example -->
					<div class="card shadow mb-4">
						<div class="card-header py-3">
							<h6 class="m-0 font-weight-bold text-primary"><?= $headtable ?></h6>
						</div>
						<div class="card-body">
            				<div class="form-row">
                              <div class="form-group col-md-6">
                                <label for="tglawal">Tanggal Awal</label>
                                <input type="date" class="form-control" id="tglawal" name="tglawal">
                              </div>
                              <div class="form-group col-md-6">
                                <label for="tglakhir">Tanggal Akhir</label>
                                <input type="date" class="form-control" id="tglakhir" name="tglakhir">
                              </div>
                            </div>
                            <div class="form-row">
                              <div class="form-group col-md">
                                <button type="button" id="btnCari" class="btn btn-primary"><i class="fa fa-search"></i> Cari</button>
                                <!-- <button type="button" id="btnCetak" class="btn btn-success" target="_blank"><i class="fa fa-print"></i> Cetak</button> -->
                              </div>
                            </div>
							<div class="table-responsive">
								<table class="table table-bordered" id="datapenjualan" width="100%" cellspacing="0">
									<thead>
										<tr>
											<th width="5%">No</th>
											<th width="25%">Pembeli</th>
											<th width="10%">Tanggal</th>
											<th width="10%">Status</th>
											<th width="15%">No.VA</th>
											<th width="15%">Grandtotal</th>
											<th width="20%">Aksi</th>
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
		<div class="modal-dialog modal-xl" role="document">
			<div class="modal-content">
			    <form autocomplete="off" id="formPenjualan" name="formPenjualan" action="" method="POST">
				<div class="modal-header">
					<h5 class="modal-title">Modal title</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					
					<input type="hidden" name="idpembeli" id="idpembeli" value="">

					<div class="form-row">
						<div class="col-md-6">
						    <div class="form-group">
    							<label for="pembeli">Pembeli</label>
    							<input type="text" class="form-control" id="pembeli" name="pembeli">
						    </div>
						    <div class="form-group">
						        <label for="nova">No. VA</label>
							    <input type="text" class="form-control" id="nova" name="nova" style="text-transform:uppercase" readonly>
						    </div>
						    <div class="form-group">
    							<label for="alamat">Alamat</label>
    							<textarea type="text" class="form-control" id="alamat" name="alamat" style="text-transform:uppercase" readonly></textarea>
    						</div>
						</div>
						<div class="col-md-1">
						</div>
						<div class="col-md-4">
							<div class="form-group">
						        <label for="tanggal">Tanggal Penjualan</label>
							    <input type="date" class="form-control" id="tanggal" name="tanggal">
						    </div>
						</div>
					</div>
		
					
					<br>
					<h5>Detail Penjualan</h5>
					<br>
					
					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="barang">Barang</label>
							<select class="selectpicker form-control" data-live-search="true" width="100%" name="barang" id="barang">
								<option selected="selected" value="">Pilih Barang</option>
								<?php
								foreach ($barang as $data) { ?>
									<option value="<?= $data->id ?>" data-price="<?= $data->tarif ?>" data-nama="<?= $data->nama ?>"><?= $data->nama; ?> (Rp.<?= $data->tarif ?> /kg)</option>
								<?php } ?>
							</select>
							<input type="hidden" class="form-control" id="nama_barang" name="nama_barang" style="text-align:right">
						</div>
						<div class="form-group col-md-2">
							<label for="berat">Qty</label>
							<div class="input-group">
								<input type="number" class="form-control" id="berat" name="berat" style="text-align:right">
								<div class="input-group-prepend">
									<div class="input-group-text">Kg</div>
								</div>
							</div>
						</div>
						<div class="form-group col-md-2">
							<label for="harga">Harga</label>
							<input type="text" class="form-control" id="harga" name="harga" style="text-align:right" readonly>
						</div>
						<div class="form-group col-md-2">
							<label for="tanggal_timbang">Tanggal Penimbangan</label>
							<input type="date" class="form-control" id="tanggal_timbang" name="tanggal_timbang">
						</div>
						<div class="form-group col-md-1 p-2">
						    <input type="button" id="btnAddItem" class="btn btn-primary mt-4" value="Add" />
						</div>
					</div>
					<div class="form-row">
    					<div class="table-responsive">
    						<table class="table table-bordered" id="datatrayek" width="100%" cellspacing="0">
    							<thead>
    								<tr>
    									<th width="5%">No</th>
    									<th width="25%">Barang</th>
    									<th width="10%">Qty</th>
    									<th width="10%">Harga</th>
    									<th width="20%">Total</th>
    									<th width="10%">Tanggal</th>
    									<th width="15%">Hapus</th>
    								</tr>
    							</thead>
    							<tbody id="listItems">
    
    							</tbody>
    						</table>
    					</div>
    					<input type="hidden" class="form-control" id="jsonItems" name="jsonItems">
    			    </div>
					<div class="form-row">
						<div class="form-group col-md-6 pr-5">
							<label for="keterangan">Keterangan</label>
							<textarea type="text" class="form-control" id="keterangan" name="keterangan" rows="4"></textarea>
						</div>
						<div class="col-md-6 pl-5">
						    <div class="form-group">
						        <label for="subtotal">Subtotal</label>
							    <input type="text" class="form-control" id="subtotal" name="subtotal" style="text-align: right" readonly>
						    </div>
						    <!--<div class="form-group">-->
						    <!--    <label for="nopol">Diskon</label>-->
							   <!-- <input type="text" class="form-control" id="nopol" name="nopol" style="text-transform:uppercase" readonly>-->
						    <!--</div>-->
						    <!--<div class="form-group">-->
						    <!--    <label for="nopol">Pajak</label>-->
							   <!-- <input type="text" class="form-control" id="nopol" name="nopol" style="text-transform:uppercase" readonly>-->
						    <!--</div>-->
						    <div class="form-group">
						        <label for="grandtotal">GrandTotal</label>
							    <input type="text" class="form-control" id="grandtotal" name="grandtotal" style="text-align: right" readonly>
						    </div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<div class="form-row">
						<div class="form-group col-md-12">
    						<button type="button" id="btnInsert" class="btn btn-primary">Simpan</button>
    						<button id="btnLoading" class="btn btn-primary" type="button" disabled>
    						<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
    						Loading...
    						</button>
    						<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
						<div>
					</div>
				</div>
				
				</form>
			</div>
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
	
	<!-- Modal Bayar -->
	<div id="modalPay" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Modal title</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<p class="modal-isi">Yakin Membayar</p>
				</div>
				<div class="modal-footer">
					<button type="button" id="btnPay" class="btn btn-danger">Bayar</button>
					<button id="btnLoadingPay" class="btn btn-primary" type="button" disabled>
						<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
						Loading...
					</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal Bayar -->
	
	<!--JavaScript-->
	<?php $this->load->view('template/code'); ?>
	<!--JavaScript-->
	<script type="text/javascript">
	    var table = $('#datapenjualan').DataTable();
	    var listItems = [];
	    
		$(document).ready(function() {
		    $('#btnCari').click();
		
			$("#pembeli").blur(function() {
				var keyEvent = $.Event("keydown");
				keyEvent.keyCode = $.ui.keyCode.ENTER;
				$(this).trigger(keyEvent);
			}).autocomplete({
				autoFocus: true,
				source: "<?php echo site_url('penjualan/getpembeli'); ?>",
				select: function(event, ui) {
					$('[name="idpembeli"]').val(ui.item.kode);
					$('[name="alamat"]').val(ui.item.alamat);
					$('[name="nova"]').val(ui.item.idva);
				}
			});
			
			$("#barang").on('change', function(e) {
			    const id = $(this).val();
			    const nama = $('#barang option:selected').data('nama');
			    const price = $('#barang option:selected').data('price');
			    
			    $('#nama_barang').val(nama);
			    $('#harga').val(price);
			});
			
			$('#btnAddItem').on('click', function(e) {
			    const id = $('#barang').val();
			    const name = $('#nama_barang').val();
			    const qty = $('#berat').val();
			    const price = $('#harga').val();
			    const total = Number(qty) * Number(price);
			    const tanggal = $('#tanggal_timbang').val();
			    
			    listItems.push({
                    id,
                    name,
                    qty,
                    price,
                    total,
                    tanggal,
                }); 
                
                generateListItems(listItems);
                
                $('#barang').val("");
                $('#barang').trigger('change');
                $('#nama_barang').val("");
                $('#berat').val("");
                $('#harga').val("");
                $('#tanggal_timbang').val("");
			});
			
			
		});

			function generateListItems(items) {
              var subtotal = 0;
              $('#listItems').empty();
              items.forEach(function(item, i) {
                var row = '<tr>' +
                  '<td>' + (i + 1) + '</td>' +
                  '<td>' + item.name + '</td>' +
                  '<td style="text-align: right">' + item.qty + '</td>' +
                  '<td style="text-align: right">' + item.price + '</td>' +
                  '<td style="text-align: right">' + item.total + '</td>' +
                  '<td>' + item.tanggal + '</td>' +
                  '<td><button type="button" class="btn-remove btn btn-small btn-danger" data-id="' + i + '"><i class="fas fa-trash"></i></button></td>' +
                  '</tr>';
                $('#listItems').append(row);
                subtotal += parseFloat(item.price) * parseFloat(item.qty);
              });
    
              $('.btn-remove').on('click', function(e) {
                var index = $(this).attr('data-id');
                listItems.splice(index, 1);
                generateListItems(listItems);
              });
    
              $('#subtotal').val(subtotal);
              $('#grandtotal').val(subtotal);
            }

		//modalinsertpemilik
		$('#btnAdd').click(function() {
			$("#btnInsert").show();
			$("#btnLoading").hide();
			$('#modalTruck').modal('show');
			$('#modalTruck').find('.modal-title').text('Tambah Data Penjualan');
			$('#formPenjualan').attr('action', '<?= base_url() ?>penjualan/input');
			$('#formPenjualan')[0].reset();
			$('.selectpicker').val('').selectpicker('refresh');
			listItems = [];
			generateListItems(listItems);
		});

		//Action Insert Trayek
		$('#btnInsert').click(function() {
		    var jsonItems = JSON.stringify(listItems);
            $('#jsonItems').val(jsonItems);
            
            var url = $('#formPenjualan').attr('action');
			var data = $('#formPenjualan').serialize();

			var pembeli = $('input[name=pembeli]');
			var tanggal = $('input[name=tanggal]');
			var subtotal = $('input[name=subtotal]');

			if (pembeli.val() == '') {
				alert("Pembeli Belum Terisi!");
				$('#pembeli').focus();
				return false;
			}
			
			if (tanggal.val() == '') {
				alert("Tanggal Belum Terisi!");
				$('#tanggal').focus();
				return false;
			}
			
			if (subtotal.val() == '') {
				alert("Subtotal Belum Terisi!");
				$('#subtotal').focus();
				return false;
			}

			$("#btnInsert").hide();
			$("#btnLoading").show();
			$.ajax({
				url: url,
				type: 'post',
				dataType: 'json',
				data: data,
				success: function(respon) {
					$('#modalTruck').modal('hide');
					$('#formPenjualan')[0].reset();
					
					if (respon.type == 'add') {
						var type = "Input";
					} else if (respon.type == 'update') {
						var type = "Ubah";
					}
					
					$('.alert-success').html('Berhasil ' + type + ' Data Penjualan').fadeIn().delay(2000).fadeOut('slow');
					table.ajax.reload();
					
					
					$("#btnInsert").show();
					$("#btnLoading").hide();
				}
			});
		});
		
		var newExportAction = function(e, dt, button, config) {
          var self = this;
          var oldStart = dt.settings()[0]._iDisplayStart;
    
          dt.one('preXhr', function(e, s, data) {
            // Just this once, load all data from the server...
            data.start = 0;
            data.length = 2147483647;
    
            dt.one('preDraw', function(e, settings) {
              // Call the original action function 
              oldExportAction(self, e, dt, button, config);
    
              dt.one('preXhr', function(e, s, data) {
                // DataTables thinks the first item displayed is index 0, but we're not drawing that.
                // Set the property to what it was before exporting.
                settings._iDisplayStart = oldStart;
                data.start = oldStart;
              });
    
              // Reload the grid with the original page. Otherwise, API functions like table.cell(this) don't work properly.
              setTimeout(dt.ajax.reload, 0);
    
              // Prevent rendering of the full data to the DOM
              return false;
            });
          });
    
          // Requery the server with the new one-time export settings
          dt.ajax.reload();
        };
    
		var buttonCommon = {
          exportOptions: {
            format: {
              body: function(data, row, column, node) {
                let value = data;
                // Strip $ from salary column to make it numeric
                // return just numeric
                if (column === 20 || column === 22 || column === 23) {
                    value = data.replace(/[^0-9,]/g, '');
                }
                
                return value;
              }
            }
          }
        };

        document.getElementById('tglawal').valueAsDate = new Date();
        document.getElementById('tglakhir').valueAsDate = new Date();

        $('#btnCari').click(function() {
          table.destroy();
          table = $('#datapenjualan').DataTable({
            processing: true,
            serverSide: true,
            'lengthMenu': [5, 10, 20, 50, 100, 200, 300, 500, 1000],
            'paging': true,
            'lengthChange': true,
            'autoWidth': true,
            'ordering': true,
            'dom': 'lBfrtip',
            buttons: [
              'copy', 'csv', 'excel', 'pdf', 'print'
            ],
            buttons: [
              $.extend(true, {}, buttonCommon, {
                extend: 'copyHtml5'
              }),
              $.extend(true, {}, buttonCommon, {
                extend: 'excelHtml5',
                action: newExportAction
              }),
              $.extend(true, {}, buttonCommon, {
                extend: 'pdfHtml5'
              })
            ],
            "ajax": {
              'url': '<?= base_url() ?>penjualan/tampil',
              "type": "POST",
              "data": function(data) {
                data.tanggalawal = document.getElementById("tglawal").value;
                data.tanggalakhir = document.getElementById("tglakhir").value;
              }
            },
            'columns': [
                {
                    data: 'no'
                },
                {
                    data: 'pembeli'
                },
                {
                    data: 'tanggal',
                    type: 'datetime',
                    format: 'date',
                },
                {
                    data: 'status'
                },
                {
                    data: 'no_va'
                },
                {
                    data: 'grand_total',
                    className: "text-right",
                    render: function(data) {
                        return 'Rp' + Number(data).toLocaleString('id-ID');
                    }
                },
                {
        		    data: 'pay',
        		    render: function(data, type, row) {
        		        return `<div class="class="btn-group" role="group">${row.pay} ${row.print} ${row.edit} ${row.delete}</div>`
        		    }
        		},
            ]
          })
        });
		
		// print
		//edit
		$('#datapenjualan').on('click', '.item-print', function() {
		    var id = $(this).attr('data');
		    window.open(`penjualan/print?id=${id}`, '_blank');
		});
		
		//edit
		$('#datapenjualan').on('click', '.item-edit', function() {
			$("#btnInsertEdit").show();
			$("#btnLoadingEdit").hide();
			$('#formPenjualanEdit')[0].reset();
			var id = $(this).attr('data');
			$('#modalTruckEdit').modal('show');
			$('#modalTruckEdit').find('.modal-title').text('Edit Data Sumber Sampah');
			$('#formPenjualanEdit').attr('action', '<?php echo base_url() ?>trayektruck/updatesumber');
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
		$('#datapenjualan').on('click', '.item-delete', function() {
		  //  alert('test');
			$("#btnDelete").show();
			$("#btnLoadingDelete").hide();
			var id = $(this).attr('data');
			$('#modalHapus').modal('show');
			$('#modalHapus').find('.modal-title').text('Konfirmasi Hapus Data Penjualan');
			$('#modalHapus').find('.modal-isi').text('Yakin Menghapus Data Penjualan Ini??');
			$('#btnDelete').unbind().click(function() {
			    $("#btnLoadingDelete").show();
			    
				$.ajax({
					url: '<?php echo base_url() ?>penjualan/delete',
					type: 'get',
					dataType: 'json',
					data: {
						id: id
					},
					success: function(respon) {
						$("#btnDelete").hide();
						$('#modalHapus').modal('hide');
						$('.alert-success').html('Berhasil Hapus Data Penjualan').fadeIn().delay(2000).fadeOut('slow');
						table.ajax.reload();
					}
				});
			});
		});
		
		//bayar
		$('#datapenjualan').on('click', '.item-pay', function() {
		  //  alert('test');
			$("#btnPay").show();
			$("#btnLoadingPay").hide();
			var id = $(this).attr('data');
			$('#modalPay').modal('show');
			$('#modalPay').find('.modal-title').text('Konfirmasi Bayar Data Penjualan');
			$('#modalPay').find('.modal-isi').text('Yakin Membayar Data Penjualan Ini??');
			$('#btnPay').unbind().click(function() {
			    $("#btnLoadingPay").show();
			    
				$.ajax({
					url: '<?php echo base_url() ?>penjualan/pay',
					type: 'post',
					dataType: 'json',
					data: {
						id: id
					},
					success: function(respon) {
					   // console.log(respon);
					    
					    if (!respon.success) {
					        $('.alert-danger').html(respon.message).fadeIn().delay(4000).fadeOut('slow');
					    } else {
						    $('.alert-success').html('Berhasil Bayar Data Penjualan').fadeIn().delay(2000).fadeOut('slow');
					    }
					    
					    $("#btnPay").hide();
						$('#modalPay').modal('hide');
						table.ajax.reload();
					    
					}
				});
			});
		});
	</script>

</body>

</html>
