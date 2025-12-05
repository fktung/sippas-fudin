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
                      <th width="5%" rowspan="2">No</th>
					  <th width="25%" rowspan="2">VA</th>
					  <th width="25%" rowspan="2">Nama</th>
                      <th width="30%" colspan="2">TOP UP</th>
                      <th width="30%" colspan="2">PEMAKAIAN</th>
                      <th width="30%" rowspan="2">SALDO</th>
                      <th width="30%" rowspan="2">NO REF</th>
                    </tr>
                    <tr>
                      <th>TGL</th>
                      <th>NILAI</th>
                      <th>TGL</th>
                      <th>NILAI</th>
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
                    if (column === 1) {
                        return data.includes("<span") ? '' : `'${data}`;
                    }
                    
                    if (column === 2) {
                        return data.includes("<span") ? '' : `${data}`;   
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
    		'paging': false,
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
			'url' : '<?= base_url() ?>laporanmutasi/tampilMutasi',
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
					        if (meta.row < 1) return '';
					        
					        return meta.row;
					    }
					    
					},
					{
					    data: 'idva',
					    render: function(data, type, row, meta) {
					        if (meta.row == 0 || meta.row == 1) return data;
					        
					        const prev = table.row(meta.row -1).data();
					        if (data == prev.idva) {
					            return `<span style="visibility: hidden">${data}</span>`;
					        } else {
					            return data;
					        }
					    }
					},
					{
					    data: 'nama',
					    render: function(data, type, row, meta) {
					        if (meta.row == 0 || meta.row == 1) return data;
					        
					        const prev = table.row(meta.row -1).data();
					        if (data == prev.nama) {
					            return `<span style="visibility: hidden">${data}</span>`;
					        } else {
					            return data;
					        }
					    }
					    
					},
					{
					    data: 'tanggal',
					    render: function(data, type, row, meta) {
					        if (Number(row.masuk) <= 0) return '';
					        
					        const date = new Date(data);
                            const optionsWithZeros = { day: '2-digit', month: '2-digit', year: 'numeric' };
					        return date.toLocaleString('id-ID', optionsWithZeros);
					    }
					},
					{
					    data: 'masuk',
					    className:"text-right",
					    render: function(data) {
					        return Number(data).toLocaleString('id-ID');
					    }
					},
					{
					    data: 'tanggal',
					    render: function(data, type, row, meta) {
					        if (Number(row.keluar) <= 0) return '';
					        
					        const date = new Date(data);
					        const optionsWithZeros = { day: '2-digit', month: '2-digit', year: 'numeric' };
					        return date.toLocaleString('id-ID', optionsWithZeros);
					    }
					},
					{
					    data: 'keluar',
					    className:"text-right",
					    render: function(data) {
					        return Number(data).toLocaleString('id-ID');
					    }
					},
					{
					    data: 'saldo',
					    className:"text-right",
					    render: function(data) {
					        return Number(data).toLocaleString('id-ID');
					    }
					},
                    {data: 'referensi'},
    //                 {data: 'tgmasuk'},
				// 	{data: 'tgkeluar'},
				// 	{data: 'tonmasuk',className:"text-right"},
				// 	{data: 'tonkeluar',className:"text-right"},
				// 	{data: 'netto',className:"text-right"},
				// 	{data: 'operator'},
				// 	{data: 'image',className:"text-right"},
				// 	{data: 'imagekeluar',className:"text-right"},
				// 	{data: 'verifikator'},
				// 	{data: 'tanggalverifikator'},
				// 	{data: 'jenissampah'},
				// 	{data: 'print',className:"text-right"},
				]
			})
		
		});
		
</script>

</body>

</html>