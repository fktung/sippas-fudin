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
          
          <div class="row">
            <div class="col-xl-8">
                <div class="card card-info">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">GRAFIK VOLUME SAMPAH MASUK KE UPTD TPA GRIYOMULYO PER HARI</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="barChart2" class="chartjs-render-monitor"></canvas>
                        </div>
                    </div>
                
                </div>
            </div>
          </div>
          
          <br/>
          
          <div class="row">
            <div class="col-xl-8">
                <div class="card card-info">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">GRAFIK VOLUME SAMPAH MASUK KE UPTD TPA GRIYOMULYO PER BULAN</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="barChart" class="chartjs-render-monitor"></canvas>
                        </div>
                    </div>
                
                </div>
            </div>
          </div>
          
          <br/>
          
          <div class="row">
            <div class="col-xl-8">
                <div class="card card-info">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">⁠GRAFIK VOLUME SAMPAH MASUK KE UPTD TPA GRIYOMULYO PER TAHUN</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="barChart3" class="chartjs-render-monitor"></canvas>
                        </div>
                    </div>
                
                </div>
            </div>
          </div>
          
          <br/>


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
      
        
        $.ajax({
            url: '<?= base_url() ?>home/chart_bulanan', 
            dataType: 'json',
            success: function(res) {
                setBarChartMonthly(res.data, res.prev_data)
            },
            error: function(err) {
                console.log(err);
            }
        });
        
        $.ajax({
            url: '<?= base_url() ?>home/chart_pertanggal', 
            dataType: 'json',
            success: function(res) {
                setBarChartDately(res.data, res.label)
            },
            error: function(err) {
                console.log(err);
            }
        });
        
        $.ajax({
            url: '<?= base_url() ?>home/chart_3tahun', 
            dataType: 'json',
            success: function(res) {
                setBarChart3Years(res.data, res.label)
            },
            error: function(err) {
                console.log(err);
            }
        });
      
        function setBarChartMonthly(data, prev_data) {
            const ticksStyle = {
                fontColor: '#495057',
                fontStyle: 'bold'
            }
    
            const barChartData = {
              labels  : ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
              datasets: [
                  {
                    label: 'Tahun Lalu',
                    backgroundColor: '#ced4da',
                    borderColor: '#ced4da',
                    data: prev_data
                  },
                  {
                    label: 'Tahun Berjalan',
                    backgroundColor: '#007bff',
                    borderColor: '#007bff',
                    data: data
                  }, 
              ],
            }
        
            const barChartCanvas = $('#barChart').get(0).getContext('2d')
        
            const barChartOptions = {
              responsive              : true,
              maintainAspectRatio     : true,
              datasetFill             : true,
              locale                  : 'id-ID',
              layout: {
                  padding: 4
              },
                scales: {
                    yAxes: [{
                        gridLines: {
                            display: true,
                            lineWidth: '4px',
                            color: 'rgba(0, 0, 0, .2)',
                            zeroLineColor: 'transparent'
                        },
                        ticks: $.extend({
                            beginAtZero: true,
                            callback: function(value) {
                                if (value >= 1000) {
                                    value /= 1000
                                }
                                
                                return Number(value).toLocaleString('id-ID') + ' ton';
                            }
                        }, ticksStyle)
                    }],
                    xAxes: [{
                        display: true,
                        gridLines: {
                            display: false
                        },
                        ticks: ticksStyle
                    }]
                }
            }
        
            new Chart(barChartCanvas, {
              type: 'bar',
              data: barChartData,
              options: barChartOptions
            })
        }
        
        function setBarChartDately(data, label) {
            const ticksStyle = {
                fontColor: '#495057',
                fontStyle: 'bold'
            }
            
            const barChartData = {
              labels  : label,
              datasets: [
                {
                  label               : 'Berat Sampah',
                  backgroundColor: '#007bff',
                  borderColor: '#007bff',
                  pointRadius          : false,
                  pointColor          : '#3b8bba',
                  pointStrokeColor    : 'rgba(60,141,188,1)',
                  pointHighlightFill  : '#fff',
                  pointHighlightStroke: 'rgba(60,141,188,1)',
                  data                : data
                }
              ]
            }
        
            const barChartCanvas = $('#barChart2').get(0).getContext('2d')
        
            const barChartOptions = {
              responsive              : true,
              maintainAspectRatio     : true,
              datasetFill             : true,
              locale                  : 'id-ID',
              layout: {
                  padding: 4
              },
                scales: {
                    yAxes: [{
                        gridLines: {
                            display: true,
                            lineWidth: '4px',
                            color: 'rgba(0, 0, 0, .2)',
                            zeroLineColor: 'transparent'
                        },
                        ticks: $.extend({
                            beginAtZero: true,
                            callback: function(value) {
                                if (value >= 1000) {
                                    value /= 1000
                                }
                                
                                return Number(value).toLocaleString('id-ID') + ' ton';
                            }
                        }, ticksStyle)
                    }],
                    xAxes: [{
                        display: true,
                        gridLines: {
                            display: false
                        },
                        ticks: ticksStyle
                    }]
                }
            }
        
            new Chart(barChartCanvas, {
              type: 'bar',
              data: barChartData,
              options: barChartOptions
            })
        }
        
        function setBarChart3Years(data, label) {
            const ticksStyle = {
                fontColor: '#495057',
                fontStyle: 'bold'
            }
            
            const barChartData = {
              labels  : label,
              datasets: [
                {
                  label               : 'Berat Sampah',
                  backgroundColor: '#007bff',
                  borderColor: '#007bff',
                  pointRadius          : false,
                  pointColor          : '#3b8bba',
                  pointStrokeColor    : 'rgba(60,141,188,1)',
                  pointHighlightFill  : '#fff',
                  pointHighlightStroke: 'rgba(60,141,188,1)',
                  data                : data
                }
              ]
            }
        
            const barChartCanvas = $('#barChart3').get(0).getContext('2d')
        
            const barChartOptions = {
              responsive              : true,
              maintainAspectRatio     : true,
              datasetFill             : true,
              locale                  : 'id-ID',
              layout: {
                  padding: 4
              },
              scales: {
                    yAxes: [{
                        gridLines: {
                            display: true,
                            lineWidth: '4px',
                            color: 'rgba(0, 0, 0, .2)',
                            zeroLineColor: 'transparent'
                        },
                        ticks: $.extend({
                            beginAtZero: true,
                            callback: function(value) {
                                if (value >= 1000) {
                                    value /= 1000
                                }
                                
                                return Number(value).toLocaleString('id-ID') + ' ton';
                            }
                        }, ticksStyle)
                    }],
                    xAxes: [{
                        display: true,
                        gridLines: {
                            display: false
                        },
                        ticks: ticksStyle
                    }]
                }
            }
        
            new Chart(barChartCanvas, {
              type: 'bar',
              data: barChartData,
              options: barChartOptions
            })
        }

    });
  </script>

</body>

</html>