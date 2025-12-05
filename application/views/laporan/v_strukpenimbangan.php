<body onload="setData();" style="font-size:10px">
    <div class="wrapper">
        <!-- Main content -->
        <section class="invoice">

            <!-- Table row -->
            <div class="row">
                <div class="col-xs-12 table-responsive">
                    <table class="" style="width:355px;padding:5px;margin-left:15px;margin-top:10px;margin-bottom:0px;" align="center">
                        <tr>
                            <td colspan="2" style="text-align: center;border-bottom: 1px solid black;">
                            <strong>TPA GRIYOMULYO</strong><br>
                            <b>TAMBAK KALISOGO</b><br>
                            <strong>JABON-SIDOARJO (61276)</strong><br>
                            <strong>Telp:-; Fax: </strong><br>
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 120px;border:1px solid black;text-align:center">ORIGINAL</td>
                            <td>
                                <div id="" style="text-align:end">No Tiket : <?php echo $timbangan->idstruk;?></div>
                            </td>
                        </tr>
                        <tr>
                            <td>SUPPLIER</td>
                            <td>
                                <div id="">: <?php echo $timbangan->namapemilik;?></div>
                            </td>
                        </tr>
                        <tr>
                            <td>NO.POLISI</td>
                            <td>
                                <div id="">: <?php echo $timbangan->nopol;?></div>
                            </td>
                        </tr>
                        <tr>
                            <td>WAKTU MASUK/IN</td>
                            <td>
                                <div id="">: <?php echo $timbangan->tanggalmasuk;?></div>
                            </td>
                        </tr>
                        <tr>
                            <td>WAKTU KELUAR/OUT</td>
                            <td>
                                <div id="">: <?php echo $timbangan->tanggalkeluar;?></div>
                            </td>
                        </tr>
						<tr>
                            <td>GROSS</td>
                            <td>
                                <div id=""  style="text-align:end"> <?php echo $timbangan->tonasemasuk;?> kg</div>
                            </td>
                        </tr>
                        <tr>
                            <td>TARE</td>
                            <td>
                                <div id="Bruto" style="text-align:end"> <?php echo $timbangan->tonasekeluar;?> kg</div>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td><hr></td>
                        </tr>
                        <tr>
                            <td>NETTO</td>
                            <td>
                                <div id="Netto"  style="text-align:end"> <?php echo $timbangan->netto;?> kg</div>
                            </td>
                        </tr>                        
                    </table>                    
                    <table class="" style="border-top: 0px; width:355px;height:30px;margin-left:15px;margin-top:0px;margin-bottom: 0px;" align="center">
                        <tr style="height:20px">
                            <td style="width:50%;text-align: center;vertical-align:top;">SUPIR</td>
                            <td style="width:50%;text-align: center;vertical-align:top;">OPERATOR</td>
                        </tr> 
						<tr style="border-bottom:0px;height:50px;border-right: 0px;">
                            <td style="width:50%;text-align: center;vertical-align:bottom;" id="Sopir"><?= (empty($timbangan->nama_sopir)) ? $timbangan->sopir : $timbangan->nama_sopir ?></td>
                            <td style="width:50%;text-align: center;vertical-align:bottom;" id="OperatorIn"><?php echo $timbangan->operator;?></td>
                        </tr>
                    </table>
                    
                </div>
                <!-- /.col -->
            </div>


            <!-- /.row -->
        </section>
        <!-- /.content -->
    </div>