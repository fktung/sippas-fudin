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
                        <button id="btnAdd" type="button" class="btn btn-primary btn-icon-split">
                            <span class="icon text-white-50"><i class="fas fa-fw fa-plus"></i></span>
                            <span class="text">Pembuangan</span>
                        </button>
                    </div>
                    <div class="alert alert-success" role="alert" style="display : none;"></div>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary"><?= $headtable ?></h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="datapembuangan" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th width="5%">No</th>
                                            <th width="85%">Tempat Pembuangan</th>
                                            <th width="5%">Edit</th>
                                            <th width="5%">Hapus</th>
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
    <div id="modalPembuangan" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form autocomplete="off" id="formPembuangan" name="formPembuangan" action="" method="POST">
                        <input type="hidden" name="pembuangan_id" id="pembuangan_id" value="0">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="pembuangan_nama">Tempat Pembuangan</label>
                                <input type="text" class="form-control" id="pembuangan_nama" name="pembuangan_nama" style="text-transform:uppercase" required>
                            </div>
                        </div>

                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" id="btnInsert" class="btn btn-primary">Simpan</button>
                    <button id="btnLoading" class="btn btn-primary" type="button" disabled>
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        Loading...
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal + Pemilik-->
    <!-- Modal + Tagihan-->
    <div id="modalTagihan" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form autocomplete="off" id="formTagihan" name="formTagihan" action="" method="POST">
                        <input type="hidden" name="idva" id="idva" value="0">
                        <input type="hidden" name="flag" id="flag" value="1">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="va">pembuangan_nama Account</label>
                                <input type="number" class="form-control" id="va" name="va" readonly>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="namava">Wajib Retribusi</label>
                                <input type="text" class="form-control" id="namava" name="namava" style="text-transform:uppercase" readonly>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="alamatva">Alamat</label>
                                <input type="text" class="form-control" id="alamatva" name="alamatva" style="text-transform:uppercase" readonly>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="periode">Periode</label>
                                <input type="text" class="form-control" id="periode" name="periode" data-inputmask="'alias': 'datetime', 'inputFormat': 'mm-yyyy'">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="expired">Tanggal Maksimal Pembayaran</label>
                                <input type="text" class="form-control" id="expired" name="expired" data-inputmask="'alias': 'datetime', 'inputFormat': 'dd-mm-yyyy'">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="jumlahtagihan">Jumlah Tagihan</label>
                                <input type="number" class="form-control" id="jumlahtagihan" name="jumlahtagihan" readonly>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" id="btnInsertTagihan" class="btn btn-primary">Simpan</button>
                    <button id="btnLoadingTagihan" class="btn btn-primary" type="button" disabled>
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        Loading...
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal + Tagihan-->
    <!-- Modal Hapus Pemilik-->
    <div id="modalHapus" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="modal-isi">Yakin Menghapus</p>
                </div>
                <div class="modal-footer">
                    <button type="button" id="btnDelete" class="btn btn-danger">Hapus</button>
                    <button id="btnLoadingDelete" class="btn btn-primary" type="button" disabled>
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        Loading...
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Hapus Pemilik-->
    <!--JavaScript-->
    <?php $this->load->view('template/code'); ?>
    <!--JavaScript-->
    <script>
        var table;
        $(function() {
            table = $('#datapembuangan').DataTable({
                processing: true,
                serverSide: true,
                'paging': true,
                'lengthChange': true,
                'ordering': false,
                'autoWidth': true,
                'ordering': false,
                "ajax": {
                    'url': '<?= base_url() ?>pembuangan/tampilpembuangan',
                    "type": "POST"
                },
                'columns': [{
                        data: 'no'
                    },
                    {
                        data: 'pembuangan_nama'
                    },
                    {
                        data: 'edit',
                        className: "text-center"
                    },
                    {
                        data: 'delete',
                        className: "text-center"
                    }
                ]
            })
        });
    </script>
    <script>
        $('.modal').on('hidden.bs.modal', function(e) {
            var form = $("form")[0];
            form.classList.remove("was-validated");
        })
        //modalinsertpemilik
        $('#btnAdd').click(function() {
            $("#btnInsert").show();
            $("#btnLoading").hide();
            $('#modalPembuangan').modal('show');
            $('#modalPembuangan').find('.modal-title').text('Tambah Data Pembuangan');
            $('#formPembuangan').attr('action', '<?= base_url() ?>pembuangan/inputpembuangan');
            $('#formPembuangan')[0].reset();
        });
        //Action Insert/Update Pemilik
        $('#btnInsert').click(function() {
            var url = $('#formPembuangan').attr('action');
            var data = $('#formPembuangan').serialize();

            var form = $("#formPembuangan")[0];
            var isValid = form.checkValidity();
            if (!isValid) {
                form.classList.add("was-validated");
            } else {
                $("#btnInsert").hide();
                $("#btnLoading").show();
                $.ajax({
                    url: url,
                    type: 'post',
                    dataType: 'json',
                    data: data,
                    success: function(respon) {
                        if (respon.success == false) {
                            alert(respon.pesan);
                            $("#btnInsert").show();
                            $("#btnLoading").hide();
                        } else {
                            $('#modalPembuangan').modal('hide');
                            $('#formPembuangan')[0].reset();
                            $('.alert-success').html(respon.pesan).fadeIn().delay(2000).fadeOut('slow');
                            table.ajax.reload();
                        }
                    }
                });
            }


        });
        //edit
        $('#tampildata').on('click', '.item-edit', function() {
            $("#btnInsert").show();
            $("#btnLoading").hide();
            $('#formPembuangan')[0].reset();
            var id = $(this).attr('data');
            $('#modalPembuangan').modal('show');
            $('#modalPembuangan').find('.modal-title').text('Edit Data Wajib Retribusi');
            $('#formPembuangan').attr('action', '<?php echo base_url() ?>wajibretribusi/updatewr');
            $.ajax({
                url: '<?= base_url() ?>wajibretribusi/viewwr',
                type: 'get',
                dataType: 'json',
                data: {
                    id: id
                },
                success: function(data) {
                    $('input[name=pembuangan_id]').val(data.id);
                    $('input[name=pembuangan_nama]').val(data.idva);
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

                }
            });
        });
        //tagihan
        $('#tampildata').on('click', '.item-tagihan', function() {
            $("#btnInsertTagihan").show();
            $("#btnLoadingTagihan").hide();
            $('#formTagihan')[0].reset();
            var id = $(this).attr('data');
            $('#modalTagihan').modal('show');
            $('#modalTagihan').find('.modal-title').text('Register Pembayaran');
            $('#formTagihan').attr('action', '<?php echo base_url() ?>apijatim/registersingle');
            $.ajax({
                url: '<?= base_url() ?>wajibretribusi/viewwr',
                type: 'get',
                dataType: 'json',
                data: {
                    id: id
                },
                success: function(data) {
                    $('input[name=idva]').val(data.idva);
                    $('input[name=va]').val(data.idva);
                    $('input[name=namava]').val(data.namapemilik);
                    $('input[name=alamatva]').val(data.alamat);
                    $('input[name=jumlahtagihan]').val(data.nominal);
                }
            });
        });
        //Action Tagihan
        $('#btnInsertTagihan').click(function() {
            var url = $('#formTagihan').attr('action');
            var data = $('#formTagihan').serialize();

            var periode = $('input[name=periode]');
            var expired = $('input[name=expired]');

            var result = '';

            if (periode.val() == '') {
                alert("Periode Belum Terisi!");
                $('#periode').focus();
                return false;
            } else {
                result += 1;
            }
            if (expired.val() == '') {
                alert("Tanggal Maksimal Pembayaran Belum Terisi!");
                $('#expired').focus();
                return false;
            } else {
                result += 1;
            }

            if (result == '11') {
                $("#btnInsertTagihan").hide();
                $("#btnLoadingTagihan").show();
                $.ajax({
                    url: url,
                    type: 'post',
                    dataType: 'json',
                    data: data,
                    success: function(respon) {
                        if (respon.Status.IsError == false) {
                            $('#modalTagihan').modal('hide');
                            $('#formTagihan')[0].reset();
                            $('.alert-success').html(respon.Status.ErrorDesc + ' Kirim Tagihan').fadeIn().delay(2000).fadeOut('slow');
                            table.ajax.reload();

                        } else {
                            alert(respon.Status.ErrorDesc);
                            $("#btnInsertTagihan").show();
                            $("#btnLoadingTagihan").hide();
                            //table.ajax.reload();
                        }
                    }
                });
            }
        });
        //hapus
        $('#tampildata').on('click', '.item-delete', function() {
            $("#btnDelete").show();
            $("#btnLoadingDelete").hide();
            var id = $(this).attr('data');
            $('#modalHapus').modal('show');
            $('#modalHapus').find('.modal-title').text('Konfirmasi Hapus Data Wajib Retribusi');
            $('#modalHapus').find('.modal-isi').text('Yakin Menghapus Data Wajib Retribusi Ini??');
            $('#btnDelete').unbind().click(function() {
                $.ajax({
                    url: '<?php echo base_url() ?>wajibretribusi/deletewr',
                    type: 'get',
                    dataType: 'json',
                    data: {
                        id: id
                    },
                    success: function(respon) {
                        $("#btnDelete").hide();
                        $("#btnLoadingDelete").show();
                        $('#modalHapus').modal('hide');
                        $('.alert-success').html(respon.pesan).fadeIn().delay(2000).fadeOut('slow');
                        table.ajax.reload();
                    }
                });
            });
        });
        Inputmask().mask("periode");
        Inputmask().mask("expired");
    </script>

</body>

</html>