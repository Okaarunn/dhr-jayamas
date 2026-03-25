<!doctype html>
<html>
	<head>
		<style type="text/css">
			table { page-break-inside:auto;border-spacing: 0px;}
            thead {
                font-size:12px;
                display: table-header-group;
            }
            thead th {
                padding: 2px 0px;
                text-align: center;
                font-size:12px;
            }
			tbody td {
                padding: 2px 5px;
                vertical-align: top;
				font-size:12px;
			}
			tfoot td{
			    font-size:12px;
			}
			.break_page { page-break-after:always; }
			.center {text-align: center;}
			.right {text-align: right;}

			@page {
              size: auto;
              header: html_myHeader1;
              footer: html_myFooter1;
            }
		</style>
	</head>
	<body>
        <htmlpageheader name="myHeader1" style="display:none">
        <div style="text-align:left">
            <img src="<?php echo base_url(); ?>/assets/img/header_pdf.png" width="150" height="50"><br><br>
        </div>
        </htmlpageheader>
        <htmlpagecontent>
            <center><h3 style="text-align: center;margin-bottom:0px">REPORT OF FINISH PRODUCT INSPECTION</h3><center>
            <p style="font-size:14px;text-align:center"><strong><?=$data['header'][0]->packing_no?></strong></p><br>
            <table style="border:none" width="100%">
                <tbody>
                    <tr><td>Unit Name/Model</td><td>: <?=$data['header'][0]->item_type_name.' / '.$data['header'][0]->item_name?></td><td>Transaction Date</td><td>: <?=date('d-m-Y',strtotime($data['header'][0]->trx_date))?></td></tr>
                    <tr><td>Tanggal Produksi</td><td>: <?=$data['header'][0]->trx_date?></td><td>Jumlah Produksi</td><td>: <?=count($arr_sn)?></td></tr>
                    <tr><td>Tanggal Pemeriksaan</td><td>: <?=$data['header'][0]->trx_date?></td><td>Jumlah Sample</td><td>: <?=count($arr_sn)?></td></tr>
                </tbody>
            </table>
            <h5 style="margin-bottom:5px;">No Seri :</h5>
            <?php if(count($arr_sn) > 5){ ?>
                <columns column-count="2" vAlign="justify" column-gap="2" />
            <?php } else { ?>
                <columns column-count="1" vAlign="justify" column-gap="1" />
            <?php } ?>
            <table style="margin-top:0px;" border="1" width="100%">
                <thead>
                    <tr style="background-color:#eee"><th width="10%">#</th><th>SN Main Unit</th></tr>
                </thead>
                <tbody>
                     <?php
                    foreach($arr_sn as $key1 => $row1){ ?>
                        <tr>
                            <td style="text-align:center"><?=($key1+1)?></td>
                            <td>
                               <?=$row1?>
                            </td>
                        </tr>
                     <?php } ?>
                </tbody>
            </table><br><br>
            <columns column-count="1" vAlign="justify" column-gap="1" />
            <h5 style="margin-bottom:5px;margin-top:0px">Hasil Pemeriksaan</h5>
            <table border="1" width="100%">
                <thead>
                    <tr style="background-color:#eee"><th rowspan="2" width="10%">#</th><th rowspan="2" width="25%">Pemeriksaan</th><th rowspan="2" width="45%">Standard</th><th colspan="2" width="20%" style="text-align:center">Hasil</th></tr>
                    <tr style="background-color:#eee"><th width="10%">Sesuai</th><th width="10%">Tidak Sesuai</th></tr>
                </thead>
                <tbody>
                    <?php if(isset($data['process'])){
                      if(!empty($data['process'])){
                        foreach($data['process'] as $key1 => $value1){ ?>
                            <tr><td><?=($key1+1)?></td><td><?=$value1->measurement_text?></td><td><?=$value1->measurement_description?></td><td style="text-align:center;cursor:pointer;"><?=($value1->is_ok == '1' ? '&#10003' : '')?></td><td style="text-align:center;cursor:pointer;" id="nok"><?=($value1->is_ok == '0' ? '&#215' : '')?></td></tr>
                    <?php }
                      }
                    } ?>
                </tbody>
            </table><br>
            <table style="border:none" width="100%">
                <tbody>
                    <tr><td width="15%"><b>Kesimpulan</b></td><td colspan="3">: <?=$data['header'][0]->conclusion_text?></td></tr>
                </tbody>
            </table>
            <br><br>
            <table border="0" width="100%" align="center">
                <thead>
                    <tr><th width="50%">Signature<br>Ka. Bag QC<br><br><br><br><br><br><br><br></th><th width="50%"></th></tr>
                </thead>
            </table>
        </htmlpagecontent>
        <htmlpagefooter name="myFooter1" style="display:none">
            <p style="text-align:center;font-size:10px">Electromedic - PT. Jayamas Medica Industri - <?=date('dmY His')?></p>
        </htmlpagefooter>
    </body>
</html>