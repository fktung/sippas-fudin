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
                        <!-- <button id="btnAdd" type="button" class="btn btn-primary btn-icon-split">
                            <span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>
                            <span class="text">Wajib Retribusi</span>
                        </button> -->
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
                                            <th width="10%">Virtual Account</th>
                                            <th width="25%">Nama</th>
                                            <th width="20%">Alamat</th>
                                            <th width="10%">Jenis</th>
                                            <th width="15%">Nominal Retribusi</th>
                                            <th width="5%">View</th>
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
    <!-- Modal + Pemilik-->
    <div id="modalPemilik" class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form autocomplete="off" id="formPemilik" name="formPemilik" action="" method="POST">
                        <input type="hidden" name="kd_pemilik" id="kd_pemilik" value="0">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="virtual">Virtual Account</label>
                                <input type="number" class="form-control" id="virtual" name="virtual" readonly>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="nama">Wajib Retribusi</label>
                                <input type="text" class="form-control" id="nama" name="nama" style="text-transform:uppercase">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="alamat">Alamat</label>
                                <input type="text" class="form-control" id="alamat" name="alamat" style="text-transform:uppercase">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="telpon">No Telp</label>
                                <input type="number" class="form-control" id="telpon" name="telpon">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="cp">Contact Person</label>
                                <input type="text" class="form-control" id="cp" name="cp" style="text-transform:uppercase">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="jenispemilik">Jenis Wajib Retribusi</label>
                                <select name="jenispemilik" id="jenispemilik" class="form-control">
                                    <option value="" selected>PILIH JENIS WAJIB RETRIBUSI</option>
                                    <option value="DLHK">DLHK</option>
                                    <option value="SWASTA">SWASTA</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="kecamatan">Kecamatan</label>
                                <select class="selectpicker form-control" data-live-search="true" width="100%" name="kecamatan" id="kecamatan">
                                    <option selected="selected" value="">Pilih Kecamatan</option>
                                    <?php
                                    foreach ($kecamatan as $data) { ?>
                                        <option value="<?= $data->kecamatan ?>"><?= $data->kecamatan; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="kode">Kode</label>
                                <select name="kode" id="kode" class="selectpicker form-control" data-live-search="true">
                                    <option value="" selected>PILIH KODE LAYANAN</option>
                                    <option value="01">01</option>
                                    <option value="02">02</option>
                                    <option value="03">03</option>
                                    <option value="05">05</option>
                                    <option value="06">06</option>
                                    <option value="07">07</option>
                                    <option value="08">08</option>
                                    <option value="09">09</option>
                                    <option value="10">10</option>
                                    <option value="11">11</option>
                                    <option value="12">12</option>
                                    <option value="13">13</option>
                                    <option value="14">14</option>
                                    <option value="16">16</option>
                                    <option value="17">17</option>
                                    <option value="22">22</option>
                                    <option value="23">23</option>
                                    <option value="24">24</option>
                                    <option value="25">25</option>
                                    <option value="27">27</option>
                                    <option value="28">28</option>
                                    <option value="29">29</option>
                                    <option value="30">30</option>
                                    <option value="31">31</option>
                                    <option value="32">32</option>
                                    <option value="33">33</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="bidang">Bidang</label>
                                <select name="bidang" id="bidang" class="selectpicker form-control" data-live-search="true">
                                    <option value="" selected>PILIH BIDANG LAYANAN</option>
                                    <option value="Industri">Industri</option>
                                    <option value="Industri Kecil">Industri Kecil</option>
                                    <option value="Industri Besar">Industri Besar</option>
                                    <option value="Niaga Kecil">Niaga Kecil</option>
                                    <option value="Niaga Besar">Niaga Besar</option>
                                    <option value="Perdagangan">Perdagangan</option>
                                    <option value="Sosial Kelas A">Sosial Kelas A</option>
                                    <option value="Sosial Kelas B">Sosial Kelas B</option>
                                    <option value="Sosial Kelas C">Sosial Kelas C</option>
                                    <option value="Niaga Kecil Kelas B">Niaga Kecil Kelas B</option>
                                    <option value="Kantor">Kantor</option>
                                    <option value="Restaurant">Restaurant</option>
                                    <option value="Cafe">Cafe</option>
                                    <option value="Rumah Makan">Rumah Makan</option>
                                    <option value="Mall">Mall</option>
                                    <option value="Supermarket">Supermarket</option>
                                    <option value="Melati II">Melati II</option>
                                    <option value="Melati III">Melati III</option>
                                    <option value="Perumahan A4">Perumahan A4</option>
                                    <option value="Depot">Depot</option>
                                    <option value="Warung">Warung</option>
                                    <option value="Hotel Berbintang I">Hotel Berbintang I</option>
                                    <option value="Hotel Berbintang II">Hotel Berbintang II</option>
                                    <option value="Hotel Berbintang III">Hotel Berbintang III</option>
                                    <option value="Pedagang Kaki Lima">Pedagang Kaki Lima</option>
                                    <option value="Buang Sampah Langsung TPA">Buang Sampah Langsung TPA</option>
                                    <option value="Insidentil">Insidentil</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="nominal">Nominal</label>
                                <input type="number" class="form-control" id="nominal" name="nominal">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="statuswr">Status Wajib Retribusi</label>
                                <select name="statuswr" id="statuswr" class="selectpicker form-control" data-live-search="true">
                                    <option value="" selected>PILIH STATUS WAJIBRETRIBUSI</option>
                                    <option value="NONTITIKANGKUT">NON TITIK ANGKUT</option>
                                    <option value="TITIKANGKUT">TITIK ANGKUT</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="koordinat">Koordinat</label>
                                <input type="text" class="form-control" id="koordinat" name="koordinat">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="koordinat">Berat Maks dalam 1 bulan</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="maxberat" name="maxberat">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">Kg</div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="koordinat">Portal Timbangan</label>
                                <div class="input-group">
                                    <select name="blockportal" id="blockportal" class="form-control">
                                        <option value="TUTUP">TUTUP</option>
                                        <option value="BUKA">BUKA</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="koordinat">Maks Ritasi dalam 1 bulan</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="maxritasi" name="maxritasi">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">Ritasi</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="koordinat">Pemakaian Ritasi Bulan ini</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="pemakaianritasi" name="pemakaianritasi">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">Ritasi</div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="koordinat">Sisa Ritasi Bulan ini</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="sisaritasi" name="sisaritasi">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">Ritasi</div>
                                    </div>
                                </div>
                            </div>
                        <div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal + Pemilik-->
    <!--JavaScript-->
    <?php $this->load->view('template/code'); ?>
    <!--JavaScript-->
    <script>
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
                        if (column === 5 ) {
                            value = data.replace(/[^0-9,]/g, '');
                        }
                        
                        if (column > 5 ) {
                            value = '';
                        }
                        
                        return value;
                    }
                }
            }
        };
    
        var table;
        $(function() {
            table = $('#datapemilik').DataTable({
                processing: true,
                serverSide: true,
                'paging': true,
                'lengthChange': true,
                'ordering': false,
                'autoWidth': true,
                'ordering': false,
                "lengthMenu": [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"] // change per page values here
                ],
                "pageLength": 10,
                pagingType: 'full_numbers',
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
                "ajax": {
                    'url': '<?= base_url() ?>wajibretribusi/tampilwr',
                    "type": "POST"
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
                        data: 'jenis'
                    },
                    {
                        data: 'nominal',
                        className: "text-right"
                    },
                    {
                        data: 'edit',
                        className: "text-center"
                    }
                ]
            })
        });
    </script>
    <script>
        //edit
        $('#tampildata').on('click', '.item-edit', function() {
            $('#formPemilik')[0].reset();
            var id = $(this).attr('data');
            $('#modalPemilik').modal('show');
            $('#modalPemilik').find('.modal-title').text('Edit Data Wajib Retribusi');
            $('#formPemilik').attr('action', '<?php echo base_url() ?>wajibretribusi/updatewr');
            $.ajax({
                url: '<?= base_url() ?>wajibretribusi/viewwr',
                type: 'get',
                dataType: 'json',
                data: {
                    id: id
                },
                success: function(data) {
                    $('input[name=kd_pemilik]').val(data.id);
                    $('input[name=virtual]').val(data.idva);
                    $('input[name=nama]').val(data.namapemilik);
                    $('input[name=alamat]').val(data.alamat);
                    $('input[name=email]').val(data.email);
                    $('input[name=telpon]').val(data.telp);
                    $('input[name=cp]').val(data.contactperson);
                    $('select[name=jenispemilik]').val(data.jenispemilik);
                    $('input[name=koordinat]').val(data.koordinat);
                    $('select[name=kode]').val(data.kode).trigger('change');
                    $('select[name=bidang]').val(data.bidang).trigger('change');
                    $('select[name=kecamatan]').val(data.kecamatan).trigger('change');
                    $('input[name=nominal]').val(data.nominal);
                    $('input[name=maxberat]').val(data.maxberat);
                    $('input[name=maxritasi]').val(data.maxritasi);
                    $('select[name=blockportal]').val(data.blockportal).trigger('change');
                    $('select[name=statuswr]').val(data.status).trigger('change');
                    get_ritasi(data.idva);
                }
            });
        });

        function get_ritasi(idva){
        $.ajax({
              url: "<?php echo base_url(); ?>/penimbangan/get_ritasi_info/" + idva,
              type: 'get',
              dataType: 'json',
              success: function(respon) {
                $("#maxritasi").val(respon.maxritasi);
                $("#pemakaianritasi").val(respon.pemakaianritasi);
                $("#sisaritasi").val(respon.sisaritasi);
              }
            });
      }

        Inputmask().mask("periode");
        Inputmask().mask("expired");
    </script>

</body>

</html>