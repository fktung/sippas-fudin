<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>Printout Penjualan</title>
  <link rel="shortcut icon" type="image/x-icon" href="<?= base_url('assets/img/icon.ico'); ?>" />

  <!-- Custom fonts for this template -->
  <link href="<?= base_url('assets/'); ?>vendor/jquery/jquery-ui.css" rel="stylesheet">
  <link href="<?= base_url('assets/'); ?>vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
  <!-- Custom styles for this template -->
  <link href="<?= base_url('assets/'); ?>css/sb-admin-2.css" rel="stylesheet">
  
  <style>
    body {
        font-size: 1.5em;    
    }
    
    h1, h2, h3, h4, h5, h6 {
        font-weight: 700;
        font-size: 1.5em;
    }
    
    .table-bordered td {
        border: 2px solid black !important;
    }
    
    .table-bordered thead th {
        border: 2px solid black !important;
    }
    
    tbody td {
        padding: 0.35rem !important;
    }
    
    @media print {
        .pBody {page-break-after: always;}
        
         /* Hide buttons when printing */
        .no-print {
            display: none;
        }
    }
    
  </style>
</head>
<body>
  <div class="fw-bold mt-3 mb-3" id="printarea">
    <div class="pBody table-responsive page-break">
      <div
        class="pHead text-center"
        style="display: flex; justify-content: center; align-items: center"
      >
        <div style="padding: 20px">
          <img
            style="width: 100px"
            src="/tpa/img/logo-sidoarjo-bw.0ece1998.png"
            alt=""
          />
        </div>
        <div>
          <h6 style="color: black; margin: 0">PEMERINTAH KABUPATEN SIDOARJO</h6>
          <h5 style="color: black; margin: 0">UPTD TEMPAT PEMROSESAN AKHIR</h5>
          <span style="color: black; font-weight: normal; margin: 0">
            Desa Tambakkalisogo Kecamatan Jabon Kabupaten Sidoarjo
            <br />
            Telepon: - <br />
            Email: sidoarjotpagriyomulyo@gmail.com Website: dlhk.sidoarjokab.go.id
          </span>
        </div>
      </div>
      <hr style="border: 2px solid black;" />
      <h5
        class="text-center"
        style="
          color: rgb(0, 0, 0);
          text-decoration: underline;
          text-align: center;
          font-size: 1.4em;
          margin-bottom: 0px;
        "
      >
        SURAT KETETAPAN RETRIBUSI DAERAH (SKRD)
      </h5>
      <h5
        class="text-center"
        style="
          color: rgb(0, 0, 0);
          text-decoration: underline;
          text-align: center;
          font-size: 1.4em;
          margin-top: 0px;
          margin-bottom: 0px;
        "
      >
        PENJUALAN HASIL PRODUKSI USAHA PEMERINTAH DAERAH
      </h5>
      <br />
      <table width="100%" style="color: rgb(0, 0, 0)">
        <tr style="vertical-align: top">
          <td width="50%">No. SKRD</td>
          <td>: <?= $data['data']->id ."/". date('d/mY') ?></td>
        </tr>
        <tr>
          <td>Pembeli Hasil Pilahan</td>
          <td>: <?= $data['data']->pembeli ?></td>
        </tr>
        <tr style="vertical-align: top">
          <td>Virtual Account</td>
          <td>: <?= $data['data']->no_va ?></td>
        </tr>
        <tr style="vertical-align: top">
          <td>Tanggal</td>
          <td>: <?= date('d/m/Y', strtotime($data['data']->tanggal_penjualan)) ?></td>
        </tr>
        <tr style="vertical-align: top">
          <td>No. Ref. Jatim</td>
          <td>: -</td>
        </tr>
      </table>
      <br /><br />
      <div>
        <table
          width="100%"
          class="table table-bordered"
          style="color: rgb(0, 0, 0); font-weight: normal; border: 2px solid black;"
        >
          <thead class="text-center">
            <th>No</th>
            <th>Tanggal Penimbangan</th>
            <th>Jenis Pilahan</th>
            <th>Jumlah (Kg)</th>
            <th>Harga/Kg</th>
            <th>Total</th>
          </thead>
          <tbody class="text-center">
              <?php foreach ($data['detail'] as $key => $dt ) { ?>
            <tr style="text-align: center">
              <td><?= $key+1 ?></td>
              <td><?= date('d/m/Y', strtotime($dt->tgl_timbang)) ?></td>
              <td><?= $dt->nama ?></td>
              <td><?= number_format($dt->qty,0,",",".") ?> Kg</td>
              <td style="text-align: right">Rp<?= number_format($dt->tarif,0,",",".") ?></td>
              <td style="text-align: right">Rp<?= number_format($dt->total,0,",",".") ?></td>
            </tr>
            <?php } ?>
            <tr style="text-align: center">
              <td colspan="5">Jumlah</td>
              <td style="text-align: right">Rp<?= number_format($data['data']->grand_total,0,",",".") ?></td>
            </tr>
          </tbody>
        </table>
      </div>
      <br />
      <table
        class="text-center"
        style="font-size: 1.5rem; width: 100%; color: rgb(0, 0, 0)"
      >
        <tr style="text-align: center">
          <td width="40%">
            Pembeli <br /><br /><br /><br /><br />
            <?= $data['data']->pembeli ?>
          </td>
          <td>
            Kasir <br /><br /><br /><br /><br />
            <?= strtoupper($data['data']->kasir) ?>
          </td>
        </tr>
      </table>
    </div>
    
    <br>
    <br>
    
    <?php if ($data['data']->status == 'paid') { ?>
    
   <div class="pBody table-responsive page-break">
      <div
        class="pHead text-center"
        style="display: flex; justify-content: center; align-items: center"
      >
        <div style="padding: 20px">
          <img
            style="width: 100px"
            src="/tpa/img/logo-sidoarjo-bw.0ece1998.png"
            alt=""
          />
        </div>
        <div>
          <h6 style="color: black; margin: 0">PEMERINTAH KABUPATEN SIDOARJO</h6>
          <h5 style="color: black; margin: 0">UPTD TEMPAT PEMROSESAN AKHIR</h5>
          <span style="color: black; font-weight: normal; margin: 0">
            Desa Tambakkalisogo Kecamatan Jabon Kabupaten Sidoarjo
            <br />
            Telepon: - <br />
            Email: sidoarjotpagriyomulyo@gmail.com Website: dlhk.sidoarjokab.go.id
          </span>
        </div>
      </div>
      <hr style="border: 2px solid black;" />
      <h5
        class="text-center"
        style="
          color: rgb(0, 0, 0);
          text-decoration: underline;
          text-align: center;
          font-size: 18px;
          margin-bottom: 0px;
        "
      >
        SURAT SETORAN RETRIBUSI DAERAH (SSRD)
      </h5>
      <h5
        class="text-center"
        style="
          color: rgb(0, 0, 0);
          text-decoration: underline;
          text-align: center;
          font-size: 18px;
          margin-top: 0px;
          margin-bottom: 0px;
        "
      >
        PENJUALAN HASIL PRODUKSI USAHA PEMERINTAH DAERAH
      </h5>
      <br />
      <table width="100%" style="color: rgb(0, 0, 0)">
        <tr style="vertical-align: top">
          <td width="50%">No. SSRD</td>
          <td>: <?= $data['data']->id ."/". date('d/mY') ?></td>
        </tr>
        <tr>
          <td>Pembeli Hasil Pilahan</td>
          <td>: <?= $data['data']->pembeli ?></td>
        </tr>
        <tr style="vertical-align: top">
          <td>Virtual Account</td>
          <td>: <?= $data['data']->no_va ?></td>
        </tr>
        <tr style="vertical-align: top">
          <td>Tanggal</td>
          <td>: <?= date('d/m/Y', strtotime($data['data']->tanggal_penjualan)) ?></td>
        </tr>
        <tr style="vertical-align: top">
          <td>No. Ref. Jatim</td>
          <td>: <?= $data['data']->id_ref_jatim ?></td>
        </tr>
      </table>
      <br /><br />
      <div>
        <table
          width="100%"
          class="table table-bordered"
          style="color: rgb(0, 0, 0); font-weight: normal; border: 2px solid black;"
        >
          <thead class="text-center">
            <th>No</th>
            <th>Tanggal Penimbangan</th>
            <th>Jenis Pilahan</th>
            <th>Jumlah (Kg)</th>
            <th>Harga/Kg</th>
            <th>Total</th>
          </thead>
          <tbody class="text-center">
              <?php foreach ($data['detail'] as $key => $dt ) { ?>
            <tr style="text-align: center">
              <td><?= $key+1 ?></td>
              <td><?= date('d/m/Y', strtotime($dt->tgl_timbang)) ?></td>
              <td><?= $dt->nama ?></td>
              <td><?= number_format($dt->qty,0,",",".") ?> Kg</td>
              <td style="text-align: right">Rp<?= number_format($dt->tarif,0,",",".") ?></td>
              <td style="text-align: right">Rp<?= number_format($dt->total,0,",",".") ?></td>
            </tr>
            <?php } ?>
            <tr style="text-align: center">
              <td colspan="5">Jumlah</td>
              <td style="text-align: right">Rp<?= number_format($data['data']->grand_total,0,",",".") ?></td>
            </tr>
          </tbody>
        </table>
      </div>
      <br />
      <table
        class="text-center"
        style="font-size: 1rem; width: 100%; color: rgb(0, 0, 0)"
      >
        <tr style="text-align: center">
          <td width="40%">
            Pembeli <br /><br /><br /><br /><br />
            <?= $data['data']->pembeli ?>
          </td>
          <td>
            Kasir <br /><br /><br /><br /><br />
            <?= strtoupper($data['data']->kasir) ?>
          </td>
        </tr>
      </table>
    </div>
    
    <?php } ?>
    
    <div class="no-print" align="center">
        <!-- Button 1: Close Page -->
        <button type="button" class="btn btn-danger" onclick="window.close();">
            Close
        </button>
    
        <!-- Button 2: Print Page -->
        <button type="button" class="btn btn-primary" onclick="window.print();">
            Print
        </button>    
    </div>
    
  </div>  
</body>
</html>