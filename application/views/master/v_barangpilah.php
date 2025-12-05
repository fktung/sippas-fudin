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
                            <span class="text">Barang Pilah</span>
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
                                <table class="table table-bordered" id="databarangpilah" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th width="5%">No</th>
                                            <th width="85%">Nama</th>
                                            <th width="85%">Tarif Rp/KG</th>
                                            <th width="5%">Edit</th>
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
    <div id="modalBarangPilah" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form autocomplete="off" id="formBarangPilah" name="formBarangPilah" action="" method="POST">
                        <input type="hidden" name="id" id="id" value="0">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="pembuangan_nama">Nama</label>
                                <input type="text" class="form-control" id="nama" name="nama" style="text-transform:uppercase" required>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="tarif">Tarif</label>
                                <input type="text" class="form-control" id="tarif" name="tarif" style="text-transform:uppercase" required>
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
            table = $('#databarangpilah').DataTable({
                processing: true,
                serverSide: true,
                'paging': true,
                'lengthChange': true,
                'ordering': false,
                'autoWidth': true,
                'ordering': false,
                "ajax": {
                    'url': '<?= base_url() ?>barangpilah/tampil',
                    "type": "POST"
                },
                'columns': [{
                        data: 'no'
                    },
                    {
                        data: 'nama'
                    },
                    {
                        data: 'tarif'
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
        $('.modal').on('hidden.bs.modal', function(e) {
            var form = $("form")[0];
            form.classList.remove("was-validated");
        })
        //modalinsertpemilik
        $('#btnAdd').click(function() {
            $("#btnInsert").show();
            $("#btnLoading").hide();
            $('#modalBarangPilah').modal('show');
            $('#modalBarangPilah').find('.modal-title').text('Tambah Data Barang Pilah');
            $('#formBarangPilah').attr('action', '<?= base_url() ?>pembuangan/inputpembuangan');
            $('#formBarangPilah')[0].reset();
        });
        //Action Insert/Update Pemilik
        $('#btnInsert').click(function() {
            var url = $('#formBarangPilah').attr('action');
            var data = $('#formBarangPilah').serialize();

            var form = $("#formBarangPilah")[0];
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
                            $('#modalBarangPilah').modal('hide');
                            $('#formBarangPilah')[0].reset();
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
            $('#formBarangPilah')[0].reset();
            var id = $(this).attr('data');
            $('#modalBarangPilah').modal('show');
            $('#modalBarangPilah').find('.modal-title').text('Edit Data Barang Pilah');
            $('#formBarangPilah').attr('action', '<?php echo base_url() ?>barangpilah/update');
            $.ajax({
                url: '<?= base_url() ?>barangpilah/view',
                type: 'get',
                dataType: 'json',
                data: {
                    id: id
                },
                success: function(data) {console.log(data);
                    $('input[name=id]').val(data.id);
                    $('input[name=nama]').val(data.nama);
                    $('input[name=tarif]').val(data.tarif);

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
                url: '<?= base_url() ?>barangpilah/view',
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
            $('#modalHapus').find('.modal-title').text('Konfirmasi Hapus Data Barang Pilah');
            $('#modalHapus').find('.modal-isi').text('Yakin Menghapus Data Barang Pilah Ini??');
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