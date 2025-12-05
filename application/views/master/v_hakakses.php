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
		  </div>
		  <div class="alert alert-success" role="alert" style="display : none;" ></div>

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary"><?= $headtable ?></h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="datahakakses" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th width="5%">No</th>
					            <th width="10%">Nama Level</th>
                      <th width="10%">Edit</th>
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
      <div id="modalEdit" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Edit</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form autocomplete="off" id="formAccessEdit" name="form1" action="" method="POST">
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <input type="hidden" class="form-control" id="level_id" name="level_id" readonly>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-8">
                    <div class="table-responsive">
                      <table class="table table-bordered" id="datahakaksesedit" width="100%" cellspacing="0">
                        <thead>
                          <tr>
                            <th width="5%">No</th>
                            <th width="30%">Header</th>
                            <th width="25%">Menu</th>
                            <th width="5%">Access</th>
                          </tr>
                        </thead>
                        <tbody id="tampildata">

                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" id="btnInsertEdit" class="btn btn-primary">Simpan</button>
              <button id="btnLoadingEdit" class="btn btn-primary" type="button" disabled>
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                Loading...
              </button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            </div>
          </div>
        </div>
      </div>
	<!-- Modal Edit Truck-->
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
var table;
    $(function() {
     table =   $('#datahakakses').DataTable({
			processing : true,
			serverSide : true,
			'paging': true,
            'lengthChange': true,
            'ordering': false,
            'autoWidth': true,
			'ordering': false,
			"ajax": {
            'url' : '<?= base_url() ?>hakakses/tampilhakses',
            "type": "POST"
			},
				'columns' : [
						{data: 'no'},
						{data: 'nama'},
            {data: 'edit'}
						]
        });
      $("#datahakakses").on('click', '.item-edit', function() {
        var id = $(this).attr('data');
        $("#level_id").val(id);
        $("#btnLoadingEdit").hide();
        getDataLevel(id);
        $("#modalEdit").modal('show');
      });

      function getDataLevel(level_id){
        var table = $('#datahakaksesedit').DataTable();
        table.destroy();
        table = $('#datahakaksesedit').DataTable({
        processing: true,
        serverSide: true,
        'paging': true,
        'lengthChange': true,
        'ordering': false,
        'autoWidth': true,
        'ordering': false,
        "ajax": {
        'url' : '<?= base_url() ?>hakakses/tampiHakaksesedit',
        "type": "POST",
          "data": function ( data ) {
            data.level_id = level_id;
          }
        },
        'lengthMenu': [
          [10, 25, 50, 1],
          [10, 25, 50, "All"]
        ],
        'columns': [
              {data: 'no'},
              {data: 'menu_header_name'},	
              {data: 'menu_name'},
              {data: 'access'}
        ]
        });
        table.ajax.reload();
      }

      $("#btnInsertEdit").click(function(){
        var this_master = $('#datahakaksesedit');
        this_master.find('[type="checkbox"]').each( function () {
            var checkbox_this = $(this);

            if( checkbox_this.is(":checked") == true ) {
                checkbox_this.prop('checked',true);
                checkbox_this.attr('value','1');
            } else {
                checkbox_this.prop('checked',false);
                //DONT' ITS JUST CHECK THE CHECKBOX TO SUBMIT FORM DATA    
                checkbox_this.attr('value','0');
            }
        });
        
        $.ajax({
				url: '<?= base_url() ?>hakakses/edit',
				type: 'post',
        data: $('#formAccessEdit').serialize(),
				success: function(data) {
          alert('sukses save');
				}
			  });
      });
    });
</script>

</body>

</html>