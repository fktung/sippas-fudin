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
          
          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
				<form id="formcari" name="formcari" action="" method="POST" enctype="multipart/form-data">
					<input type="hidden" name="vawr" id="vawr" value="0">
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
					  <th width="25%">No Polisi</th>
					  <th width="25%">No Lambung</th>
                      <th width="30%">Pemilik Truck</th>
                      <th width="30%">Alamat</th>
                      <th width="30%">Sopir</th>
                      <th width="30%">Jenis Kendaraan</th>
                      <th width="30%">Jenis Pemilik</th>
                      <th width="20%">Checkin</th>
                      <th width="20%">Checkout</th>
                      <th width="20%">Tanggal Masuk</th>
                      <th width="20%">Tanggal Keluar</th>
                      <th width="15%">Berat Masuk (Kg)</th>
                      <th width="15%">Berat Keluar (Kg)</th>
                      <th width="15%">Netto (Kg)</th>
                      <th width="15%">Operator</th>
                      <th width="15%">Foto Masuk</th>
					  <th width="15%">Foto Keluar</th>
					  <th width="15%">Verifikator</th>
					  <th width="15%">Tanggal Verifikator</th>
					  <th width="15%">Jenis Sampah</th>
					  <th width="15%">Tarif Jenis Sampah</th>
					  <th width="15%">Jenis Tarif</th>
					  <th width="15%">Tarif</th>
					  <th width="15%">Tagihan</th>
					  <th width="15%">Status</th>
					  <th width="15%">Tanggal Bayar</th>
					  <th width="15%">Print</th>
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
  
  <!--JavaScript-->
  <?php $this->load->view('template/code');?>
  <!--JavaScript-->

<script>
	document.getElementById('tglawal').valueAsDate = new Date();
    document.getElementById('tglakhir').valueAsDate = new Date();
    var oldExportAction = function (self, e, dt, button, config) {
    if (button[0].className.indexOf('buttons-excel') >= 0) {
        if ($.fn.dataTable.ext.buttons.excelHtml5.available(dt, config)) {
            $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt, button, config);
        }
        else {
            $.fn.dataTable.ext.buttons.excelFlash.action.call(self, e, dt, button, config);
        }
    } else if (button[0].className.indexOf('buttons-print') >= 0) {
        $.fn.dataTable.ext.buttons.print.action(e, dt, button, config);
    }
};

var newExportAction = function (e, dt, button, config) {
    var self = this;
    var oldStart = dt.settings()[0]._iDisplayStart;

    dt.one('preXhr', function (e, s, data) {
        // Just this once, load all data from the server...
        data.start = 0;
        data.length = 2147483647;

        dt.one('preDraw', function (e, settings) {
            // Call the original action function 
            oldExportAction(self, e, dt, button, config);

            dt.one('preXhr', function (e, s, data) {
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
                body: function ( data, row, column, node ) {
                    let value = data;
                    
                    // skip html
                    // if (column === 16 || column === 17) value = '';
                    
                    // return just numeric
                    if (column === 21 || column === 23 || column === 24) {
                        value = data.replace(/[^0-9,]/g, '');
                    }
                    
                    return value;
                }
            }
        }
    };
var table = $('#datapemilik').DataTable();
	$('#btnCari').click(function() {

			var bulan	= $('select[name=bulan]');
			var tahun	= $('select[name=tahun]');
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
			
			
			if(result == '11'){
				table.destroy();
				table =   $('#datapemilik').DataTable({
				fixedHeader: {
                    header: true,
                },
                scrollCollapse: true,
				scrollX: true,
				'lengthMenu': [[10, 25, 50,100, 500, 1000,10000], [10, 25, 50,100,500,1000,10000]],
				processing : true,
				serverSide : true,
				'paging': true,
				'lengthChange': true,
				'ordering': false,
        'dom': 'lBfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ],
        buttons: [
            $.extend( true, {}, buttonCommon, {
                extend: 'copyHtml5'
            } ),
            $.extend( true, {}, buttonCommon, {
                extend: 'excelHtml5',
                action: newExportAction
            } ),
            $.extend( true, {}, buttonCommon, {
                extend: 'pdfHtml5'
            } )
        ],
				'autoWidth': true,
				'ordering': false,
				"ajax": {
				'url' : '<?= base_url() ?>laporanpenimbangan/tampilPenimbangan',
				"type": "POST",
					"data": function ( data ) {
						data.tanggalawal = document.getElementById("tglawal").value;
              			data.tanggalakhir = document.getElementById("tglakhir").value;
					}
				},
					'columns' : [
							{data: 'no'},
							{data: 'nopol'},
							{data: 'nolambung'},
							{data: 'nama'},
							{data: 'alamat'},
							{data: 'sopir'},
							{data: 'jenis_kendaraan'},
							{data: 'jenispemilik'},
							{data: 'checkin'},
                            {data: 'checkout'},
                            {data: 'tgmasuk'},
							{data: 'tgkeluar'},
							{data: 'tonmasuk',className:"text-right"},
							{data: 'tonkeluar',className:"text-right"},
							{data: 'netto',className:"text-right"},
							{data: 'operator'},
							{data: 'image',className:"text-right"},
							{data: 'imagekeluar',className:"text-right"},
							{data: 'verifikator'},
							{data: 'tanggalverifikator'},
							{data: 'jenissampah'},
							{
							    data: 'tarif_jenis_sampah',
							    render: function(data) {
							        return 'Rp.' + Number(data).toLocaleString('id-ID');
							    },
							    className:"text-right"
							},
							{data: 'namatarif_angkutan'},
							{
							    data: 'tarif_angkutan',
							    render: function(data) {
							        return 'Rp.' + Number(data).toLocaleString('id-ID');
							    },
							    className:"text-right"
							},
							{
							    data: 'tagihan',
							    render: function(data) {
							        return 'Rp.' + Number(data).toLocaleString('id-ID');
							    },
							    className:"text-right"
							},
							{
							    data: 'terbayar',
							    render: function(data) {
							        return (Number(data) == 1) ? 'Terbayar' : 'Belum Terbayar';
							    }
							    
							},
							{data: 'tanggal_bayar'},
							{data: 'print',className:"text-right"},
							]
			})
			}
		
		});
		
		$('#btnCetak').click(function() {
			var tglawal	= document.getElementById("tglawal").value;
			var tglakhir	= document.getElementById("tglakhir").value;
			window.open('<?= base_url() ?>laporanpenimbangan/laporan/'+tglawal+'/'+tglakhir);
		
		});
</script>

</body>

</html>