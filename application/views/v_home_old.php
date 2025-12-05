<!DOCTYPE html>
<html lang="en">

<?php $this->load->view('template/head'); ?>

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

          <div class="row">

            <div class="col-xl-4">
              <div class="card-body">
                <div class="card shadow mb-4">
                  <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top Netto Harian</h6>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-bordered" id="dataharian" width="100%" cellspacing="0">
                        <thead>
                          <tr>
                            <th width="5%">No</th>
                            <th width="65%">Penerima Jasa Layanan</th>
                            <th width="30%">Netto (Kg)</th>
                          </tr>
                        </thead>
                        <tbody id="tampildata">

                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-4">
              <div class="card-body">
                <div class="card shadow mb-4">
                  <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top Netto Bulanan</h6>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-bordered" id="databulanan" width="100%" cellspacing="0">
                        <thead>
                          <tr>
                            <th width="5%">No</th>
                            <th width="65%">Penerima Jasa Layanan</th>
                            <th width="30%">Netto (Kg)</th>
                          </tr>
                        </thead>
                        <tbody id="tampildata">

                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-4">
              <div class="card-body">
                <div class="card shadow mb-4">
                  <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top Netto Tahunan</h6>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-bordered" id="datatahunan" width="100%" cellspacing="0">
                        <thead>
                          <tr>
                            <th width="5%">No</th>
                            <th width="65%">Penerima Jasa Layanan</th>
                            <th width="30%">Netto (Kg)</th>
                          </tr>
                        </thead>
                        <tbody id="tampildata">

                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
          
          <!--
          <div class="row">
            <div class="col-xl-12">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Line Chart</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <div class="chartjs-size-monitor">
                                <div class="chartjs-size-monitor-expand">
                                    <div class=""></div>
                                </div>
                                <div class="chartjs-size-monitor-shrink">
                                    <div class=""></div>
                                </div>
                            </div>
                            <canvas id="barChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%; display: block; width: 449px;" width="449" height="250" class="chartjs-render-monitor"></canvas>
                        </div>
                    </div>
                
                </div>
            </div>
          </div>
          -->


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
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- Logout Modal-->
  <?php $this->load->view('template/logout'); ?>
  <!-- Logout Modal-->

  <!--JavaScript-->
  <?php $this->load->view('template/code'); ?>
  <!--JavaScript-->
  <script>
    var tabletopharian;
    var tabletopbulanan;
    var tabletoptahunan;

    $(function() {
      tabletopharian = $('#dataharian').DataTable({
        processing: true,
        serverSide: true,
        searching: false,
        'paging': false,
        'lengthChange': false,
        'ordering': false,
        'autoWidth': false,
        'info': false,
        "ajax": {
          'url': '<?= base_url() ?>home/topnetto_harian',
          "type": "POST"
        },
        'columns': [{
            data: 'no'
          },
          {
            data: 'nama'
          },
          {
            data: 'netto'
          },
        ]
      })

      tabletopbulanan = $('#databulanan').DataTable({
        processing: true,
        serverSide: true,
        searching: false,
        'paging': false,
        'lengthChange': false,
        'ordering': false,
        'autoWidth': false,
        'info': false,
        "ajax": {
          'url': '<?= base_url() ?>home/topnetto_bulanan',
          "type": "POST"
        },
        'columns': [{
            data: 'no'
          },
          {
            data: 'nama'
          },
          {
            data: 'netto'
          },
        ]
      })

      tabletoptahunan = $('#datatahunan').DataTable({
        processing: true,
        serverSide: true,
        searching: false,
        'paging': false,
        'lengthChange': false,
        'ordering': false,
        'autoWidth': false,
        'info': false,
        "ajax": {
          'url': '<?= base_url() ?>home/topnetto_tahunan',
          "type": "POST"
        },
        'columns': [{
            data: 'no'
          },
          {
            data: 'nama'
          },
          {
            data: 'netto'
          },
        ]
      })
      
      
        var areaChartData = {
          labels  : ['January', 'February', 'March', 'April', 'May', 'June', 'July'],
          datasets: [
            {
              label               : 'Digital Goods',
              backgroundColor     : 'rgba(60,141,188,0.9)',
              borderColor         : 'rgba(60,141,188,0.8)',
              pointRadius          : false,
              pointColor          : '#3b8bba',
              pointStrokeColor    : 'rgba(60,141,188,1)',
              pointHighlightFill  : '#fff',
              pointHighlightStroke: 'rgba(60,141,188,1)',
              data                : [28, 48, 40, 19, 86, 27, 90]
            },
            {
              label               : 'Electronics',
              backgroundColor     : 'rgba(210, 214, 222, 1)',
              borderColor         : 'rgba(210, 214, 222, 1)',
              pointRadius         : false,
              pointColor          : 'rgba(210, 214, 222, 1)',
              pointStrokeColor    : '#c1c7d1',
              pointHighlightFill  : '#fff',
              pointHighlightStroke: 'rgba(220,220,220,1)',
              data                : [65, 59, 80, 81, 56, 55, 40]
            },
          ]
        }
    
        //-------------
        //- BAR CHART -
        //-------------
        var barChartCanvas = $('#barChart').get(0).getContext('2d')
        var barChartData = $.extend(true, {}, areaChartData)
        var temp0 = areaChartData.datasets[0]
        var temp1 = areaChartData.datasets[1]
        barChartData.datasets[0] = temp1
        barChartData.datasets[1] = temp0
    
        var barChartOptions = {
          responsive              : true,
          maintainAspectRatio     : false,
          datasetFill             : false
        }
    
        // new Chart(barChartCanvas, {
        //   type: 'bar',
        //   data: barChartData,
        //   options: barChartOptions
        // })

    });
  </script>

</body>

</html>