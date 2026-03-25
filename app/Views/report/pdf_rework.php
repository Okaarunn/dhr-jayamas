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
            <center><h3 style="text-align: center;margin-bottom:0px">REPORT REWORK</h3><center><br><br>
            <table style="border:none" width="100%">
                <tbody>
                    <tr><td>Unit Name/Model</td><td colspan="3">: <?=$header[0]->item_type_name.' / '.$header[0]->item_name?></td></tr>
                    <tr><td>Transaction No.</td><td>: <b><?=$header[0]->trx_no?></b></td><td>SN Main Unit</td><td>: <?=$header[0]->sn_main_unit?></td></tr>
                    <tr><td>Arrival Date</td><td>: <?=date('d-m-Y',strtotime($header[0]->arrival_date))?></td><td>Date</td><td>: <?=date('d-m-Y',strtotime($header[0]->trx_date))?></td></tr>
                    <tr><td>Technician Name</td><td>: <?=$header[0]->technician_name?></td><td>Tool Name</td><td>: <?=$header[0]->tool_name?></td></tr>
                    <tr><td>Temperature</td><td>: <?=$header[0]->temperature?>&#8451;</td><td>Humidity</td><td>: <?=$header[0]->humidity?></td></tr>
                </tbody>
            </table><br><br>
            <h5 style="margin-bottom:5px;margin-top:0px">Part</h5>
            <table border="1" width="100%">
                <thead>
                    <tr style="background-color:#eee">
                      <th>#</th><th>Name</th><th>Old Serial Number</th><th>New Serial Number</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($process)){ 
                    $no=1;
                        foreach($process as $key => $row){ ?>
                            <tr><td><?=$no?></td><td><?=$row->name?></td><td><?=$row->old_value?></td><td><?=($row->value == $row->old_value ? '' : $row->value)?></td></tr>
                        <?php $no++; } ?>
                    <?php } ?>
                </tbody>
            </table><br><br>
            <table border="1" width="100%">
                <tbody>
                    <tr style="padding:20px"><td width="25%"><b>Analisa</b></td><td colspan="3"><?=$header[0]->analisa?></td></tr>
                    <tr><td width="25%"><b>Tindakan</b></td><td colspan="3"><?=$header[0]->tindakan?></td></tr>
                    <tr><td width="25%"><b>Kembalikan proses ke</b></td><td colspan="3"><?=($header[0]->rework_process == 'Q' ? 'QC Checking' : 'Assembling')?></td></tr>
                </tbody>
            </table>
            <br><br>
            <h5>Photo</h5><br><br>
            <?php if($header[0]->attachment1 != ''){ ?>
                <img src="<?=base_url('assets/img/upload/'.$header[0]->attachment1)?>" class='img-fluid' style="max-width:50%;height:auto">
            <?php } ?>
            <?php if($header[0]->attachment2 != ''){ ?>
                <br><img src="<?=base_url('assets/img/upload/'.$header[0]->attachment2)?>" class='img-fluid' style="max-width:50%;height:auto">
            <?php } ?>
            <?php if($header[0]->attachment3 != ''){ ?>
                <br><img src="<?=base_url('assets/img/upload/'.$header[0]->attachment3)?>" class='img-fluid' style="max-width:50%;height:auto">
            <?php } ?>
        </htmlpagecontent>
        <htmlpagefooter name="myFooter1" style="display:none">
            <p style="text-align:center;font-size:10px">Electromedic - PT. Jayamas Medica Industri - <?=date('dmY His')?></p>
            <p style="text-align:right;font-size:10px">Form/QC/EM/001</p>
        </htmlpagefooter>
    </body>
</html>