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

		<div class="row">
            <div class="col-lg-12"> 
				<div class="d-flex justify-content-center">
					<a type="button" href="<?= base_url('penimbangan/operatorpenimbangan'); ?>" value="Mulai Penimbangan Operator Masuk" target="_blank" class="btn btn-success" style="color:black">
          PENIMBANGAN MASUK OPERATOR
          </a>
          <a type="button" href="<?= base_url('penimbangan/operatorpenimbangankeluar'); ?>" value="Mulai Penimbangan Operator Masuk" target="_blank" class="btn btn-success" style="color:black">
          PENIMBANGAN KELUAR OPERATOR
          </a>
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
<script type="text/javascript">

</script>

</body>

</html>
