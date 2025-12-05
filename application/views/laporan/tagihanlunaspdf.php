<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= base_url(); ?>assets/laporan/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url('assets/img/icon.ico'); ?>" />
    <title>Laporan Tagihan Lunas</title>
</head>

<body>

    <h3 class="text-center">LAPORAN TAGIHAN LUNAS</h3></br>

    <div class="table-responsive">
        <table id="datatable" class="table" style="font-size:14px">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Virtual Account</th>
                    <th width="30%">Wajib Retribusi</th>
                    <th width="10%">Periode</th>
                    <th width="10%">Max Ritasi</th>
                    <th width="10%">Pemakaian Ritasi</th>
                    <th width="10%">Sisa Ritasi</th>
                    <th width="15%">Jumlah Tagihan</th>
                    <th width="10%">Tanggal Bayar</th>
                    <th width="10%">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($laporan as $data) : ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $data->idwajibretribusi ?></td>
                        <td><?php echo $data->namapemilik ?></td>
                        <td><?php echo $data->periode ?></td>
                        <td><?php echo $data->maxritasi ?></td>
                        <td><?php echo $data->pemakaianritasi ?></td>
                        <td><?php echo ($data->maxritasi - $data->pemakaianritasi) ?></td>
                        <td><?php echo $data->jumlahtagihan ?></td>
                        <td><?php echo $data->tanggalbayar ?></td>
                        <td><?php echo $data->status ?></td>
                    </tr>
                    <?php $no++; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="<?= base_url(); ?>assets/laporan/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="<?= base_url(); ?>assets/laporan/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="<?= base_url(); ?>assets/laporan/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>

</html>