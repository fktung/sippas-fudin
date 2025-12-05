<!DOCTYPE html>
<html lang="en">
  <script src="<?= base_url() ?>assets/ckeditor/ckeditor.js"></script>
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
          <div class="alert alert-success" role="alert" style="display : none;"></div>

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary"><?= $headtable ?></h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <form action="<?= base_url('website/websiteSimpan') ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="website" id="website" value="<?= $website ?>">
                <input type="hidden" name="id" id="id" value="<?= $id ?>">
                <div class="form-row">

                  <div class="form-group col-md-12">
                    <label for="nama">Judul</label>
                    <input type="input" class="form-control" id="nama" name="nama" value="<?= $judul ?>">
                  </div>
                  <div class="form-group col-md-12">
                    <label for="nama">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="10" cols="80"><?= $deskripsi ?></textarea>
                    <script>
                      CKEDITOR.replace( 'deskripsi' );
                    </script>  
                  </div>
                  <div class="form-group col-md-12">
                    <label for="nama">Gambar Slider</label>
                    <input type="file" class="form-control" id="img" name="img" accept =".jpg,.jpeg">
                    <div class="card-body">
                      <?php if($image != ""){ ?><img src="<?= base_url('assets/assets/images/profil/').$image; ?>" height="60px"><?php } ?>
                    </div>
                    <button type="submit" id="btnInsert" class="btn btn-primary col-md-12">Simpan</button>
                  </div>
                  
                </div>
              </form>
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
  <!-- Modal + Pemilik-->

</body>

</html>