<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= base_url();?>assets/laporan/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
	<link rel="shortcut icon" type="image/x-icon" href="<?= base_url('assets/img/icon.ico'); ?>" />
    <title>DLHK | Laporan Penimbangan</title>
  </head>
  <body>
    
	<h3 class="text-center">LAPORAN PENIMBANGAN</h3></br>
  
  <div class="table-responsive">          
  <table id="datatable" class="table" style="font-size:14px">
    <thead>
      <tr>
        <th width="5%">No</th>
        <th width="25%">No Polisi</th>
        <th width="30%">Pemilik Truck</th>
        <th width="30%">Alamat</th>
        <th width="30%">Sopir</th>
        <th width="30%">Jenis Pemilik</th>
        <th width="20%">Tanggal Masuk</th>
        <th width="20%">Tanggal Keluar</th>
        <th width="15%">Berat Masuk (Kg)</th>
        <th width="15%">Berat Keluar (Kg)</th>
        <th width="15%">Netto (Kg)</th>
        <th width="15%">Operator</th>
        <th width="15%">Foto Masuk</th>
        <th width="15%">Foto Keluar</th>
      </tr>
    </thead>
    <tbody>
      <?php $no=1; $totaltonasemasuk=0; $totaltonasekeluar=0; $totalnetto=0;?>
	  		<?php foreach($laporan as $data): ?>
	  		  <tr>
	  			<td><?php echo $no; ?></td>
          <td><?php echo $data->nopol ?></td>
	  			<td><?php echo $data->namapemilik ?></td>
          <td><?php echo $data->alamat ?></td>
          <td><?php echo $data->sopir ?></td>
          <td><?php echo $data->jenispemilik ?></td>
          <td><?php echo $data->tanggalmasuk ?></td>
          <td><?php echo $data->tanggalkeluar ?></td>
          <td><?php echo number_format($data->tonasemasuk, 2, ',', '.'); ?></td>
          <td><?php echo number_format($data->tonasekeluar, 2, ',', '.'); ?></td>
          <td><?php echo number_format($data->netto, 2, ',', '.'); ?></td>
          <td><?php echo $data->operator ?></td>
          <td><img width="50" height="auto" src="<?php echo base_url()."assets/img/penimbangan/".$data->image;?>"></img></td>
          <td><img width="50" height="auto" src="<?php echo base_url()."assets/img/penimbangan/".$data->imagekeluar;?>"></img></td>
	  		  </tr>
	  		<?php $no++; 
        $totaltonasemasuk+=$data->tonasemasuk;
        $totaltonasekeluar+=$data->tonasekeluar;
        $totalnetto+=$data->netto;
        ?>
	  		<?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr>
        <td colspan="8">Total</td>
        <td><?php echo number_format($totaltonasemasuk, 2, ',', '.');?></td>
        <td><?php echo number_format($totaltonasekeluar, 2, ',', '.');?></td>
        <td><?php echo number_format($totalnetto, 2, ',', '.');;?></td>
        <td></td>
        <td></td>
        <td></td>
      </tr>
    </tfoot>
  </table>
  </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="<?= base_url();?>assets/laporan/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="<?= base_url();?>assets/laporan/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="<?= base_url();?>assets/laporan/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>