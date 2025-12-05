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
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <div class="container-fluid">

          <!-- Content Row -->
          <div class="row justify-content-center">
			<center>
			  <img src="<?= base_url('assets/img/dlhk.png');?>" width="100%" style="margin-top:5px;">
			</center>
            
          </div>
		  
		  <div class="row justify-content-center">
			  <div class="card-body col-lg-5">
				<div class="card p-3">
                <div class="d-flex align-items-center" style="margin-left: auto;margin-right: auto;">
                <span class="p-2 mb-2 bg-success text-white">
                  <i class="fa fa-calendar"></i>
                </span>
                <div>
                  <h2 class="m-0">
                  <?=gmdate("d-m-Y", time()+60*60*7);?>
                  </h2>
                </div>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <span class="p-2 mb-2 bg-primary text-white">
                  <i class="fa fa-clock"></i>
                </span>
                <div>
                  <h2 class="m-0" id="clock">
                  <?=gmdate("H:i:s", time()+60*60*7);?>
                  </h2>
                </div>
                </div>
              </div>
			  </div>
            
          </div>
          <!-- Content Row -->

       
			<div class="row">

            <!-- Content Column 1 -->
            <div class="col-lg-6 mb-4">
			  <!-- RFID -->
              <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">
					  <i class="fa fa-address-card"></i>
					  <span> RFID / Kode</span>
				  </h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                  <div class="row justify-content-center">
					<input type="number" class="form-control" id="nolambung" name="nolambung" placeholder="Press Enter...." autofocus>
				  </div>
                </div>
              </div>

              <!-- Data Truck -->
              <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">
					  <i class="fa fa-truck"></i>
					  <span> Data Truck</span>
				  </h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
					<div class="form-group row">
						<label for="nolambung1" class="col-sm-4 col-form-label">Nomor Lambung</label>
						<div class="col-sm-8">
						  <input type="text" readonly class="form-control-plaintext" id="nolambung1" name="nolambung1">
						</div>
					</div>
					<hr>
					<div class="form-group row">
						<label for="nopol" class="col-sm-4 col-form-label">Nomor Polisi</label>
						<div class="col-sm-8">
						  <input type="text" readonly class="form-control-plaintext" id="nopol" name="nopol">
						</div>
					</div>
					<hr>
					<div class="form-group row">
						<label for="wajibretribusi" class="col-sm-4 col-form-label">Wajib Retribusi</label>
						<div class="col-sm-8">
						  <ul class="list-group">
						  
						  </ul>
						</div>
					</div>
					<hr>
					<div class="form-group row">
						<label for="nmsopir" class="col-sm-4 col-form-label">Nama Pengemudi</label>
						<div class="col-sm-8">
						  <input type="text" readonly class="form-control-plaintext" id="nmsopir" name="nmsopir">
						</div>
					</div>
					<hr>
					<div class="form-group row">
						<label for="sisatonase" class="col-sm-4 col-form-label">Sisa Tonase</label>
						<div class="col-sm-8">
						  <input type="text" readonly class="form-control-plaintext" id="sisatonase" name="sisatonase">
						</div>
					</div>
					<hr>
                </div>
              </div>

            </div>

            <div class="col-lg-6 mb-4">

              <!-- Foto -->
              <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">
					  <i class="fa fa-camera"></i>
					  <span> Foto Truck</span>
				  </h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                  <center>
					  <img src="<?= base_url('assets/img/noimage.png');?>" width="50%" style="margin-top:5px;">
				  </center>
                </div>
              </div>
			  
			  <!-- Timbangan -->
              <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">
					  <i class="fa fa-balance-scale"></i>
					  <span> Hasil Timbangan</span>
				  </h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
					<center>
                  <h2 id="hasiltimbang"></h2>
				  </center>
                </div>
              </div>
			  			  
			  
            </div>


            </div>
			
        
        </div>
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
$('select').selectpicker();
    $(document).ready(function(){
		$( "#nolambung" ).blur(function(){
         var keyEvent = $.Event("keydown");
         keyEvent.keyCode = $.ui.keyCode.ENTER;
         $(this).trigger(keyEvent);
		 }).autocomplete({
			 autoFocus: true,
			 source: "<?php echo site_url('penimbangan/get_detaillambung');?>",
			 select: function (event, ui) {
				$('.list-group').empty();
				$('[name="kd_pemilik"]').val(ui.item.idpemilik);
				$('[name="kd_truck"]').val(ui.item.nolambung);
				$('[name="nolambung"]').val(ui.item.nolambung);
				$('[name="nolambung1"]').val(': '+ui.item.nolambung);
				$('[name="nolambung2"]').val(ui.item.nolambung);
				$('[name="nopol"]').val(': '+ui.item.nopol);
				$('[name="nmsopir"]').val(': '+ui.item.sopir);
				$('[name="berat"]').val(ui.item.berat);
				$('[name="jenis"]').val(ui.item.jenis);
				var sb = ui.item.nolambung;
				
				$.ajax({
                url : "<?php echo base_url();?>/penimbangan/getsumbersampah/"+sb,
                method : "POST",
                dataType : 'json',
                success: function(data){
                    var html = '';
                    var i;

                    for(i=0; i<data.length; i++){
                        //html += '<option>'+data[i].namapemilik+'</option>';
						html += '<li class=list-group-item>'+data[i].namapemilik+'</li>';
                    }
					//$('#tipe').append(html);
				   //$('#tmp_tipe').html('<select class="form-control" readonly>'+html+'</select>');
				   $('.list-group').append(html);
					}
				});
					
			}
		 });
		
    });
	
	
</script>
<script>
setInterval(function(){ 
		$.ajax({
            url: '<?= base_url() ?>penimbangan/getindikator',
            type: 'post',
            dataType: 'json',
            success: function(respon) {
					$('input[name=indikator]').val(respon.berat);
					document.getElementById("hasiltimbang").innerHTML = respon.berat;
            }
		});
		}, 1000);
		$("#btnInsert").show();
		$("#btnLoading").hide();
</script>
<script>
//BTNMASUK
$('#btnMasuk').click(function() {	
		$.ajax({
            url: '<?= base_url() ?>penimbangan/getdatetime',
            type: 'post',
            dataType: 'json',
            success: function(respon) {
					//$('input[name=tglmasuk]').val(respon.tanggal);
					$('input[name=tglmasuk1]').val(respon.tanggal);
            }
		});
		
		$.ajax({
            url: '<?= base_url() ?>penimbangan/getindikator',
            type: 'post',
            dataType: 'json',
            success: function(respon) {
					//$('input[name=tonmasuk]').val(respon.berat);
					$('input[name=tonmasuk1]').val(respon.berat);
					document.getElementById("hasiltimbang").innerHTML = respon.berat;
            }
		});
	
});

</script>
<script>
Inputmask().mask("tanggalawal");
Inputmask().mask("tanggalakhir");
$('#tanggalawal').datepicker({
      format: 'dd-mm-yyyy',
      autoclose: true,
      todayHighlight: true,
});
$('#tanggalakhir').datepicker({
      format: 'dd-mm-yyyy',
      autoclose: true,
      todayHighlight: true,
});
</script>
</body>

</html>
