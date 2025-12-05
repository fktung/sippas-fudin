<!-- Bootstrap core JavaScript-->
<script src="<?= base_url('assets/'); ?>vendor/jquery/jquery.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Core plugin JavaScript-->
<script src="<?= base_url('assets/'); ?>vendor/jquery-easing/jquery.easing.min.js"></script>

<!-- Custom scripts for all pages-->
<script src="<?= base_url('assets/'); ?>js/sb-admin-2.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/jquery/jquery-ui.js"></script>

<!-- Page level plugins -->
<script src="<?= base_url('assets/'); ?>vendor/datatables/jquery.dataTables.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/datatables/plugin/dataTables.buttons.min.js"> </script>
<script src="<?= base_url('assets/'); ?>vendor/datatables/plugin/buttons.flash.min.js"> </script>
<script src="<?= base_url('assets/'); ?>vendor/datatables/plugin/jszip.min.js"> </script>
<script src="<?= base_url('assets/'); ?>vendor/datatables/plugin/pdfmake.min.js"> </script>
<script src="<?= base_url('assets/'); ?>vendor/datatables/plugin/vfs_fonts.js"> </script>
<script src="<?= base_url('assets/'); ?>vendor/datatables/plugin/buttons.html5.min.js"> </script>
<script src="<?= base_url('assets/'); ?>vendor/datatables/plugin/buttons.print.min.js"> </script>

<!-- Page level custom scripts -->
<script src="<?= base_url('assets/'); ?>js/demo/datatables-demo.js"></script>
<!--
  <script src="<?= base_url('assets/'); ?>vendor/select2/select2.full.min.js" type="text/javascript"></script>-->

<!--SELECT BOOTSTRAP-->
<link href="<?= base_url(); ?>assets/vendor/bootstrap-select/css/bootstrap-select.min.css" rel="stylesheet" />
<script src="<?= base_url(); ?>assets/vendor/bootstrap-select/js/bootstrap-select.min.js"></script>


<!--DATPICKER-->
<link href="<?= base_url(); ?>assets/vendor/datepicker/css/bootstrap-datepicker.css" rel="stylesheet" />
<script src="<?= base_url(); ?>assets/vendor/datepicker/js/bootstrap-datepicker.js"></script>

<!--WEBCAM JS-->
<script src="<?= base_url(); ?>assets/vendor/webcamjs/webcam.min.js"></script>

<!--CHART JS-->
<script src="<?= base_url(); ?>assets/vendor/chart.js/Chart.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-theme/0.1.0-beta.10/select2-bootstrap.min.css" integrity="sha512-kq3FES+RuuGoBW3a9R2ELYKRywUEQv0wvPTItv3DSGqjpbNtGWVdvT8qwdKkqvPzT93jp8tSF4+oN4IeTEIlQA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
  //modalinsertpemilik
  $('#btnUbahPassword').click(function() {
    $("#btnUPassword").show();
    $("#btnLoadingUPassword").hide();
    $('#UbahPasswordModal').modal('show');
    $('#UbahPasswordModal').find('.modal-title').text('Ubah Password Pengguna');
    $('#formUbahPassword').attr('action', '<?= base_url() ?>auth/ubahpassword');
    $('#formUbahPassword')[0].reset();
  });
  //Action Insert/Update Pemilik
  $('#btnUPassword').click(function() {
    var url = $('#formUbahPassword').attr('action');
    var data = $('#formUbahPassword').serialize();

    var password = $('input[name=password]');

    var result = '';

    if (password.val() == '') {
      alert("Password Belum Terisi!");
      $('#password').focus();
      return false;
    } else {
      result += 1;
    }

    if (result == '1') {
      $("#btnUPassword").hide();
      $("#btnLoadingUPassword").show();
      $.ajax({
        url: url,
        type: 'post',
        dataType: 'json',
        data: data,
        success: function(respon) {
          $('#UbahPasswordModal').modal('hide');
          $("#btnInsertAnggota").show();
          $("#btnLoadingAnggota").hide();
          $('#formUbahPassword')[0].reset();
          $('#ModalUbahSukses').modal('show');
        }
      });
    }


  });
</script>