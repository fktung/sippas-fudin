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
							<!--<button type="button" id="btnCetak" class="btn btn-success" target="_blank"><i class="fa fa-print"></i> Cetak</button>-->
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
					  <th width="25%">Supir</th>
					  <th width="10%">No Lambung</th>
                      <th width="10%">No. Pol</th>
                      <th width="30%">Titik Angkut</th>
                      <th width="10%">Max. Ritasi</th>
                      <th width="10%">Pemakaian Ritasi</th>
                      <th width="10%">Sisa Ritasi</th>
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
                    if (column === 1 || column === 2) {
                        return data.includes("<span") ? '' : data;
                    }
                    
                    // Strip $ from salary column to make it numeric
                    return (column === 4 || column === 6 || column === 7) ?
                        data.replaceAll('.', '' ):data;
                }
            }
        }
    };
    
    var table = $('#datapemilik').DataTable();
	$('#btnCari').click(function() {

		var bulan	= $('select[name=bulan]');
		var tahun	= $('select[name=tahun]');
        var result = '';			
			
		table.destroy();
		table =   $('#datapemilik').DataTable({
    		'lengthMenu': [[10, 25, 50,100, 500, 1000,10000], [10, 25, 50,100,500,1000,10000]],
    		'paging': true,
    		'lengthChange': true,
    		'ordering': true,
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
			"ajax": {
			'url' : '<?= base_url() ?>laporanritasi/tampilRitasi',
			"type": "POST",
				"data": function ( data ) {
					data.tanggalawal = document.getElementById("tglawal").value;
          			data.tanggalakhir = document.getElementById("tglakhir").value;
				}
			},
			'columns' : [
					{
					    data: null,
					    render: function(data, type, row, meta) {
					        return (meta.row + 1);
					    }
					    
					},
					{
					    data: 'sopir',
					},
					{
					    data: 'nolambung',
					},
					{
					    data: 'nopol',
					},
					{
					    data: 'titik_angkut',
					},
					{
					    data: 'maxritasi',
					},
					{
					    data: 'pemakaian_ritasi',
					},
					{
					    data: null,
					    render: function(data, type, row, meta) {
					        return Number(row.maxritasi) - Number(row.pemakaian_ritasi);
					    }
					},
				]
			})
		
		});
		
</script>

</body>

</html>