<!DOCTYPE html>
<html>
<head>
<title><?= $title ?></title>
  <title><?= $title ?></title>
  <link rel="icon" type="image/gif" href="<?= base_url('assets/'); ?>dist/img/logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
  #datatable {
  font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#datatable td, #datatable th {
  border: 1px solid #ddd;
  padding: 8px;
}

#datatable tr:nth-child(even){background-color: #f2f2f2;}

#datatable tr:hover {background-color: #ddd;}

#datatable th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #4CAF50;
  color: white;
}
</style>
</head>
<body>

<div class="container text-center">
  
  <div class="row">  
  <h3 style="text-align:center;">LAPORAN TOP UP</h3></br>
  <h5 style="text-align:center;"><?= tanggal_indonesia(date("Y-m-d", strtotime(htmlspecialchars($awal)))) ?> s/d <?= tanggal_indonesia(date("Y-m-d", strtotime(htmlspecialchars($akhir)))) ?></h5>
  </div>
  
  <div class="table-responsive">          
  <table id="datatable" class="table" style="font-size:10px">
    <thead>
      <tr>
        <th width="5%">No</th>
		<th width="5%">Nama Pemilik</th>
		<th width="5%">Saldo Rupiah</th>
		<th width="5%">Saldo Tonase</th>
		<th width="5%">Tanggal</th>
      </tr>
    </thead>
    <tbody>
      <?php $no=1; ?>
	  		<?php foreach($laporan as $data): ?>
	  		  <tr>
	  			<td><?php echo $no; ?></td>
	  			<td><?php echo $data->namapemilik ?></td>
				<td><?php echo $data->jumlahbayar ?></td>
				<td><?php echo $data->tonase ?></td>
				<td><?php echo $data->tanggal ?></td>
	  		  </tr>
	  		<?php $no++; ?>
	  		<?php endforeach; ?>
    </tbody>
  </table>
  </div>
</div>

</body>
</html>
</html>