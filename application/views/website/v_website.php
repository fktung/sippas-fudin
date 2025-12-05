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
          <div class="mb-4" >
            <a id="btnAdd" type="button" class="btn btn-primary btn-icon-split" href="<?= base_url("website/websiteTambah/0/$id") ?>">
              <span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>
              <span class="text">Data Website</span>
            </a>
          </div>
          <div class="alert alert-success" role="alert" style="display : none;"></div>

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
                      <th width="10%">Judul</th>
                      <th width="10%">Gambar</th>
                      <th width="15%">Deskripsi</th>
                      <th width="5%">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $no = 1; foreach ($isi as $key) { ?>
                    <tr>
                      <th width="5%"><?= $no; ?></th>
                      <th width="10%"><?= $key->nama ?></th>
                      <th width="10%"><?php if($key->image != ""){ ?><img src="<?= base_url('assets/assets/images/profil/').$key->image; ?>" width="200px"><?php } ?></th>
                      <th width="15%"><?= substr($key->deskripsi,0, 150) ?></th>
                      <th width="10%"><a href="<?= base_url('website/websiteTambah/').$key->id.'/'.$id ?>">Edit</a> | <a href="<?= base_url('website/websiteHapus/').$key->id.'/'.$id ?>">Hapus</a></th>
                    </tr>
                   <?php $no++; } ?>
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
  <!-- Modal + Pemilik-->

</body>

</html>