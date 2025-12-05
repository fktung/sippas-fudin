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
                    </div>
                    <div class="alert alert-success" role="alert" style="display : none;"></div>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <form id="formcari" name="formcari" action="" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="vawr" id="vawr" value="0">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="tgl_awal">Tanggal Awal</label>
                                        <input type="text" class="form-control datepicker" id="tgl_awal" name="tgl_awal" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="tgl_akhir">Tanggal Akhir</label>
                                        <input type="text" class="form-control datepicker" id="tgl_akhir" name="tgl_akhir" required>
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
                                            <th width="10%">Virtual Account</th>
                                            <th width="15%">Wajib Retribusi</th>
                                            <th width="15%">Alamat</th>
                                            <th width="15%">Periode</th>
                                            <th width="15%">Max Ritasi</th>
                                            <th width="15%">Pemakaian Ritasi</th>
                                            <th width="15%">Sisa Ritasi</th>
                                            <th width="10%">Jumlah Tagihan</th>
                                            <th width="10%">Tanggal Bayar</th>
                                            <th width="5%">Status</th>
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
    <!--JavaScript-->
    <?php $this->load->view('template/code'); ?>
    <!--JavaScript-->
    <script type="text/javascript">
        $(function() {
            $(".datepicker").datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true,
                orientation: "bottom left"
            });
        });
    </script>
    <script>
        var table = $('#datapemilik').DataTable();
        $('#btnCari').click(function() {

            var awal = $('input[name=tgl_awal]');
            var akhir = $('input[name=tgl_akhir]');
            var result = '';

            if (awal.val() == '') {
                alert("Tanggal Awal Belum Diisi!");
                $('#tgl_awal').focus();
                return false;
            } else {
                result += 1;
            }
            if (akhir.val() == '') {
                alert("Tanggal Akhir Belum Diisi!");
                $('#tgl_akhir').focus();
                return false;
            } else {
                result += 1;
            }


            if (result == '11') {
                table.destroy();
                table = $('#datapemilik').DataTable({
                    processing: true,
                    serverSide: true,
                    'paging': true,
                    'lengthChange': true,
                    'ordering': false,
                    'autoWidth': true,
                    'ordering': false,
                    'dom': 'lBfrtip',
                    'buttons': [{
                            extend: 'excel',
                            exportOptions: {
                                orthogonal: 'sort'
                            },
                            customizeData: function(data) {
                                for (var i = 0; i < data.body.length; i++) {
                                    for (var j = 0; j < data.body[i].length; j++) {
                                        data.body[i][j] = '\u200C' + data.body[i][j];
                                    }
                                }
                            }
                        },
                        'pdf'
                    ],
                    'lengthMenu': [
                        [10, 25, 50, 1],
                        [10, 25, 50, "All"]
                    ],
                    "ajax": {
                        'url': '<?= base_url() ?>laporantagihanlunas/tampillaporantagihanlunas',
                        "type": "POST",
                        "data": function(data) {
                            data.awal = awal.val();
                            data.akhir = akhir.val();
                        }
                    },
                    'columns': [{
                            data: 'no'
                        },
                        {
                            data: 'virtual'
                        },
                        {
                            data: 'nama'
                        },
                        {
                            data: 'alamat'
                        },
                        {
                            data: 'periode'
                        },
                        {
                            data: 'maxritasi'
                        },
                        {
                            data: 'pemakaianritasi'
                        },
                        {
                            data: 'sisaritasi'
                        },
                        {
                            data: 'jumlahtagihan',
                            className: "text-right",
                            render: function(data, type, row) {
                                return type === 'export' ?
                                    data.replace(/[$,]/g, '') :
                                    data;
                            }
                        },
                        {
                            data: 'tglbayar'
                        },
                        {
                            data: 'status'
                        }
                    ]
                })
            }

        });

        $('#btnCetak').click(function() {
            var awal = $('input[name=tgl_awal]');
            var akhir = $('input[name=tgl_akhir]');
            window.open('<?= base_url() ?>laporantagihanlunas/laporan/' + awal.val() + '/' + akhir.val());

        });
    </script>
</body>

</html>