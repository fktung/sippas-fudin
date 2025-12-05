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
  <h3 style="text-align:center;">LAPORAN TAGIHAN</h3></br>
  </div>
  
  <div class="table-responsive">          
  <table id="datatable" class="table" style="font-size:10px">
    <thead>
      <tr>
        <th width="5%">No</th>
		<th width="15%">Virtual Account</th>
		<th width="30%">Wajib Retribusi</th>
		<th width="10%">Periode</th>
		<th width="15%">Jumlah Tagihan</th>
		<th width="10%">Tanggal Bayar</th>
		<th width="10%">Status</th>
      </tr>
    </thead>
    <tbody>
      <?php $no=1; ?>
	  		<?php foreach($laporan as $data): ?>
	  		  <tr>
	  			<td><?php echo $no; ?></td>
	  			<td><?php echo $data->idwajibretribusi ?></td>
				<td><?php echo $data->namapemilik ?></td>
				<td><?php echo $data->periode ?></td>
				<td><?php echo $data->jumlahtagihan ?></td>
				<td><?php echo $data->tanggalbayar ?></td>
				<td><?php echo $data->status ?></td>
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