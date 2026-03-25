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
             <?php if(isset($data) && !empty($data)){
                foreach($data as $row){ 
                    if($row['code'] == 'A1'){ 
                        $tech_ass = ''; ?>
                        <h3 style="text-align: center">REPORT OF UNIT IDENTITY</h3><br>
                        <?php if(isset($row['process']) && !empty($row['process'])){
                            foreach($row['process'] as $key => $value){ ?>
                                <?php if($value['process_code'] == 'A101') { 
                                $tech_ass = $row['header'][0]->technician_name; ?>
                                <table style="border:none" width="100%">
                                    <tbody>
                                        <tr><td>Transaction No.</td><td colspan="3">: <b><?=$row['header'][0]->trx_no?></b></td></tr>
                                        <tr><td>Technician Name</td><td>: <?=$row['header'][0]->technician_name?></td><td>Date</td><td>: <?=date('d-m-Y',strtotime($row['header'][0]->trx_date))?></td></tr>
                                        <tr><td>Temperature</td><td>: <?=$row['header'][0]->temperature?>&#8451;</td><td>Starting Time</td><td>: <?=$row['header'][0]->start_time?></td></tr>
                                        <tr><td>Humidity</td><td>: <?=$row['header'][0]->humidity?></td><td>Finishing Time</td><td>: <?=$row['header'][0]->finish_time?></td></tr>
                                    </tbody>
                                </table><br><br>
                                <?php if(!empty($value['det'])){ ?>
                                   <table border="1" width="100%">
                                    <thead>
                                        <tr style="background-color:#eee"><th colspan="3" align="center"><b>Setting Torque Meter Value</b></th></tr>
                                        <tr style="background-color: #eee;">
                                            <th width="10%">#</th><th width="40%">ID</th><th width="50%">Setting Torque</th>
                                        </tr>
                                    </thead>
                                      <tbody>
                                         <?php $no=0;
                                        foreach($value['det'] as $key1 => $row1){ ?>
                                            <tr>
                                                <td align="center"><?=($no+1)?></td>
                                               <td>
                                                   <?=$row1->name?>
                                               </td>
                                               <td><?=$row1->value?> <?=$row1->unit?></td>
                                            </tr>
                                         <?php $no++; } ?>
                                      </tbody>
                                   </table>
                                <?php } ?>
                            <?php } else if($value['process_code'] == 'A102'){ ?>
                                <h3>DETAIL</h3>
                                <table border="1" width="100%">
                                    <tbody>
                                        <tr>
                                            <td width="30%">Unit Name</td><td width="70%"><?=$row['header'][0]->item_type_name?></td>
                                        </tr>
                                        <tr>
                                            <td width="30%">Class/Type</td><td width="70%"><?=$row['header'][0]->class?></td>
                                        </tr>
                                        <tr>
                                            <td width="30%">Model</td><td width="70%"><?=$row['header'][0]->item_name?></td>
                                        </tr>
                                        <tr>
                                            <td width="30%">SN Main Unit</td><td width="70%"><?=$row['header'][0]->sn_main_unit?></td>
                                        </tr>
                                        <tr><td colspan="2">SN Board</td></tr>
                                        <?php $no=0;
                                        foreach($value['det'] as $key1 => $row1){ ?>
                                            <tr><td>&nbsp;&nbsp;<?=$row1->name?></td><td><?=$row1->value?></td></tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                                <br><br>
                                <table border="0" width="100%" align="center">
                                    <thead>
                                        <tr><th width="50%">Knowing,<br>QC<br><br><br><br><br><br><br><br></th><th width="50%">Signature<br>Technician<br><br><br><br><br><br><br><br>(<?=$tech_ass?>)</th></tr>
                                    </thead>
                                </table>
                            <?php } else if($value['process_code'] == 'A103'){ ?>
                                <pagebreak>
                                <h3 style="text-align: center">REPORT OF INSPECTION</h3><br>
                                <table style="border:none" width="100%">
                                    <tbody>
                                        <tr><td>Transaction No.</td><td colspan="3">: <b><?=$row['header'][0]->trx_no?></b></td></tr>
                                        <tr><td>Unit Name/Model</td><td>: <?=$row['header'][0]->item_type_name.' / '.$row['header'][0]->item_name?></td><td>SN Main Unit</td><td>: <?=$row['header'][0]->sn_main_unit?></td></tr>
                                        <tr><td>Technician Name</td><td>: <?=$row['header'][0]->technician_name?></td><td>Date</td><td>: <?=date('d-m-Y',strtotime($row['header'][0]->trx_date))?></td></tr>
                                        <tr><td>Temperature</td><td>: <?=$row['header'][0]->temperature?>&#8451;</td><td>Starting Time</td><td>: <?=$row['header'][0]->start_time?></td></tr>
                                        <tr><td>Humidity</td><td>: <?=$row['header'][0]->humidity?></td><td>Finishing Time</td><td>: <?=$row['header'][0]->finish_time?></td></tr>
                                    </tbody>
                                </table><br><br>
                                <h3>VISUAL INSPECTION</h3>
                                <center>
                                <table border="1" width="100%">
                                    <thead>
                                       <tr style="background-color:#eee">
                                          <th width="10%" rowspan="2">#</th><th width="30%" rowspan="2">Description</th><th width="30%" rowspan="2">Standar Fungsi</th><th colspan="2" width="30%">Assembling Report Visual Inspection</th>
                                       </tr>
                                       <tr style="background-color:#eee"><th>OK</th><th>NOT OK</th></tr>
                                    </thead>
                                    <tbody>
                                       <?php if(!empty($value['det'])){
                                        $no=0;
                                          foreach($value['det'] as $key1 => $row1){ ?>
                                          <tr>
                                            <td align="center"><?=($no+1)?></td>
                                             <td><?=$row1->name?></td>
                                             <td><?=$row1->description?></td>
                                             <td width="15%" id="tdok" style="text-align:center;">
                                                <?=($row1->value == '1' ? '<label>&#10003;</label>' : '')?>
                                            </td>
                                            <td width="15%" id="tdnok" style="text-align: center;">
                                                <?=($row1->value == '0' ? '<label>&#215;</label>' : '')?>
                                             </td>
                                          </tr>
                                       <?php $no++; } } ?>
                                    </tbody>
                                 </table>
                                </center>
                            <?php } else if($value['process_code'] == 'A104'){ ?>
                                <h3>FUNCTION TEST</h3>
                                <center>
                                <table border="1" width="100%">
                                    <thead>
                                       <tr style="background-color:#eee">
                                          <th width="10%" rowspan="2">#</th><th width="30%" rowspan="2">Parameter Pemeriksaan</th><th width="30%" rowspan="2">Standar Fungsi</th><th colspan="2" width="30%">Result</th>
                                       </tr>
                                       <tr style="background-color:#eee"><th>OK</th><th>NOT OK</th></tr>
                                    </thead>
                                    <tbody>
                                       <?php if(!empty($value['det'])){
                                        $no=0;
                                          foreach($value['det'] as $key1 => $row1){ ?>
                                          <tr>
                                            <td align="center"><?=($no+1)?></td>
                                             <td><?=$row1->name?></td>
                                             <td><?=$row1->description?></td>
                                             <td width="15%" id="tdok" style="text-align:center;">
                                                <?=($row1->value == '1' ? '<label>&#10003;</label>' : '')?>
                                            </td>
                                            <td width="15%" id="tdnok" style="text-align: center;">
                                                <?=($row1->value == '0' ? '<label>&#215;</label>' : '')?>
                                             </td>
                                          </tr>
                                       <?php $no++; } } ?>
                                    </tbody>
                                </table>
                                <br><br>
                                <table border="0" width="100%" align="center">
                                    <thead>
                                        <tr><th width="50%">Knowing,<br>QC<br><br><br><br><br><br><br><br></th><th width="50%">Signature<br>Technician<br><br><br><br><br><br><br><br>(<?=$tech_ass?>)</th></tr>
                                    </thead>
                                </table>
                                </center>
                            <?php }  else if($value['process_code'] == 'A105'){ ?>
                                <pagebreak>
                                <h3 style="text-align: center">REPORT OF ENDURANCE TEST</h3><br>
                                <center>
                                <table style="border:none" width="100%">
                                    <tbody>
                                        <tr><td>Transaction No.</td><td colspan="3">: <b><?=$row['header'][0]->trx_no?></b></td></tr>
                                        <tr><td>Unit Name/Model</td><td>: <?=$row['header'][0]->item_type_name.' / '.$row['header'][0]->item_name?></td><td>SN Main Unit</td><td>: <?=$row['header'][0]->sn_main_unit?></td></tr>
                                        <tr><td>Technician Name</td><td>: <?=$row['header'][0]->technician_name?></td><td>Date</td><td>: <?=date('d-m-Y',strtotime($row['header'][0]->trx_date))?></td></tr>
                                        <tr><td>Temperature</td><td>: <?=$row['header'][0]->temperature?>&#8451;</td><td>Starting Time</td><td>: <?=$row['header'][0]->endurance_start_time?></td></tr>
                                        <tr><td>Humidity</td><td>: <?=$row['header'][0]->humidity?></td><td>Finishing Time</td><td>: <?=$row['header'][0]->endurance_finish_time?></td></tr>
                                        <tr><td colspan="4"><br>with parameter such as:</td></tr>
                                        <tr><td>&nbsp;&nbsp;Temperature of endurance chamber</td><td colspan="3">: <?=$row['header'][0]->endurance_temperature?></td></tr>
                                        <tr><td>&nbsp;&nbsp;Duration</td><td colspan="3">: <?=$row['header'][0]->duration?></td></tr>
                                    </tbody>
                                </table>
                                <br><br>
                                <table border="0" width="100%" align="center">
                                    <thead>
                                        <tr><th width="50%">Knowing,<br>QC<br><br><br><br><br><br><br><br></th><th width="50%">Signature<br>Technician<br><br><br><br><br><br><br><br>(<?=$tech_ass?>)</th></tr>
                                    </thead>
                                </table>
                                </center>
                            <?php }
                            }
                        }
                    } else if($row['code'] == 'Q1'){ ?>
                        <pagebreak>
                        <h3 style="text-align: center">CALIBRATION REPORT</h3><br>
                        <table style="border:none" width="100%">
                            <tbody>
                                <tr><td>Transaction No.</td><td colspan="3">: <b><?=$row['header'][0]->trx_no?></b></td></tr>
                                <tr><td>Unit Name/Model</td><td>: <?=$row['header'][0]->item_type_name.' / '.$row['header'][0]->item_name?></td><td>SN Main Unit</td><td>: <?=$row['header'][0]->sn_main_unit?></td></tr>
                                <tr><td>Technician Name</td><td>: <?=$row['header'][0]->technician_name?></td><td>Date</td><td>: <?=date('d-m-Y',strtotime($row['header'][0]->trx_date))?></td></tr>
                                <tr><td>Temperature</td><td>: <?=$row['header'][0]->temperature?>&#8451;</td><td>Starting Time</td><td>: <?=$row['header'][0]->start_time?></td></tr>
                                <tr><td>Humidity</td><td>: <?=$row['header'][0]->humidity?></td><td>Finishing Time</td><td>: <?=$row['header'][0]->finish_time?></td></tr>
                            </tbody>
                        </table><br>
                        <?php if(isset($row['process']) && !empty($row['process'])){ 
                        $no_process=1;$arr_conclusion = [];
                        foreach($row['process'] as $key1 => $value1){ 
                            if(!$value1->is_hidden){
                                $arr_conclusion[$value1->name] = 1; ?>
                                <h5><strong><?=$no_process?>. <?=$value1->name?></strong></h5>
                                <div>
                                    <table border="1" width="100%">
                                        <thead>
                                          <tr style="background-color:#eee"><th width="15%" style="text-align:center" rowspan="<?=$value1->col_no?>"><?=$value1->description?></th>
                                            <?php if($value1->sub_process_code == 'Q10110'){ ?>
                                              <th width="15%" style="text-align:center" rowspan="<?=$value1->col_no?>">Interval Interbust Standart</th>
                                            <?php } else if($value1->sub_process_code != 'Q10109'){ ?>
                                              <th width="15%" style="text-align:center" rowspan="<?=$value1->col_no?>">Tolerance</th>
                                            <?php } ?>
                                            <?php for($i=1;$i<=$value1->measurement_no;$i++){ ?>
                                              <th style="text-align:center" colspan="<?=$value1->col_no?>"><?=$value1->{"m".$i."_text"}?></th>
                                            <?php } ?>
                                            <!-- <th style="text-align:center" rowspan="<?=$value1->col_no?>">Conclusion</th> -->
                                          </tr>
                                          <?php if($value1->col_no > 1){ ?>
                                            <tr style="background-color:#eee">
                                              <?php for($l=0;$l<$value1->measurement_no;$l++){
                                              for($k=1;$k<=$value1->col_no;$k++){ ?>
                                                <th style="text-align:center"><?=$value1->{"input_text".$k}?></th>
                                              <?php } 
                                              } ?>
                                            </tr>
                                          <?php } ?>
                                        </thead>
                                        <tbody>
                                          <?php if(isset($value1->det)){
                                            foreach($value1->det as $row1){ ?>
                                              <tr><td style="text-align:center"><?=$row1->measurement_text?>
                                              </td>
                                              <?php if($value1->sub_process_code != 'Q10109'){ ?>
                                                  <td style="text-align:center"><?=$row1->tolerance_text?></td>
                                              <?php } ?>
                                                <?php $no_value=1;
                                                for($i=1;$i<=$value1->measurement_no;$i++){
                                                    for($j=0;$j<$value1->col_no;$j++){ ?>
                                                      <td style="text-align:center"><?=$row1->{"value_".$no_value}?></td>
                                                  <?php $no_value++; }
                                                } 
                                                $arr_conclusion[$value1->name] *= $row1->is_ok; ?>
                                                <!-- <td style="text-align: center;background-color:<?=($row1->is_ok == '1' ? '#73d773' : '#d97c73')?>"><?=($row1->is_ok == '1' ? 'OK' : 'TIDAK OK')?></td> -->
                                              </tr>
                                            <?php }
                                          } ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php } ?>
                        <?php $no_process++; }
                        } ?>
                        <br>
                        <h3>CONCLUSION</h3>
                        <table border="1" width="100%">
                            <thead>
                                <tr style="background-color:#eee"><th>Parameters</th><th>QC Pass Status</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach($arr_conclusion as $keycon => $valuecon){ ?>
                                    <tr><td><?=$keycon?></td><td><?=($valuecon == '1' ? 'Passed' : 'Not Passed')?></td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <h3>INFORMATION CALLIBRATOR</h3>
                        <table border="1" width="100%">
                            <thead>
                                <tr style="background-color:#eee"><th width="50%">Callibrator Name</th><th width="20%">Manufacturer</th><th width="15%">Type</th><th width="15%">SN</th></tr>
                            </thead>
                            <tbody><tr><td><?=$row['header'][0]->callibrator_name?></td><td><?=$row['header'][0]->manufacture?></td><td><?=$row['header'][0]->type_callibrator?></td><td><?=$row['header'][0]->sn?></td></tr>
                            </tbody>
                        </table>
                        <br><br>
                        <table border="0" width="100%" align="center">
                            <thead>
                                <tr><th width="50%">Knowing,<br>QC<br><br><br><br><br><br><br><br></th><th width="50%">Signature<br>Technician<br><br><br><br><br><br><br><br>(<?=$row['header'][0]->technician_name?>)</th></tr>
                            </thead>
                        </table>
                    <?php } else if($row['code'] == 'Q2'){ ?>
                        <pagebreak>
                        <h3 style="text-align: center">REPORT OF ELECTRICAL SAFETY TEST</h3><br>
                        <table style="border:none" width="100%">
                            <tbody>
                                <tr><td>Transaction No.</td><td colspan="3">: <b><?=$row['header'][0]->trx_no?></b></td></tr>
                                <tr><td>Unit Name/Model</td><td>: <?=$row['header'][0]->item_type_name.' / '.$row['header'][0]->item_name?></td><td>SN Main Unit</td><td>: <?=$row['header'][0]->sn_main_unit?></td></tr>
                                <tr><td>Technician Name</td><td>: <?=$row['header'][0]->technician_name?></td><td>Date</td><td>: <?=date('d-m-Y',strtotime($row['header'][0]->trx_date))?></td></tr>
                                <tr><td>Temperature</td><td>: <?=$row['header'][0]->temperature?>&#8451;</td><td>Starting Time</td><td>: <?=$row['header'][0]->start_time?></td></tr>
                                <tr><td>Humidity</td><td>: <?=$row['header'][0]->humidity?></td><td>Finishing Time</td><td>: <?=$row['header'][0]->finish_time?></td></tr>
                            </tbody>
                        </table><br>
                        <table border="1" width="100%">
                          <thead>
                            <tr style="background-color:#eee">
                              <th>Parameter of Test</th><th>Tolerance</th><th>Value</th><th>QC Pass Status</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php if(isset($row['process'])){ 
                              foreach($row['process'] as $key1 => $value1){ 
                                if($value1->is_has_detail == '1' && count($value1->det) > 1){ ?>
                                  <tr style="background-color:#cbcfd3"><td colspan="4"><strong><?=$value1->name?></strong></td></tr>
                                <?php }
                                if(isset($value1->det)){
                                  foreach($value1->det as $row1){ ?>
                                    <tr><td>&nbsp;&nbsp;&nbsp;<?=$row1->measurement_text?></td><td><?=$row1->tolerance_text?></td>
                                    <td style="text-align:center"><?=$row1->value_1?> <?=$value1->unit?></td><td style="text-align: center;?>"><?=($row1->is_ok == '1' ? 'Passed' : 'Not Passed')?></td></tr>
                                  <?php }
                                }
                             } 
                            } ?>
                          </tbody>
                        </table>
                        <h3>INFORMATION ANALYZER</h3>
                        <table border="1" width="100%">
                            <thead>
                                <tr style="background-color:#eee"><th>Callibrator Name</th><th>Manufacturer</th><th>Type</th><th>SN</th></tr>
                            </thead>
                            <tbody><tr><td><?=$row['header'][0]->callibrator_name?></td><td></td><td></td><td></td></tr>
                            </tbody>
                        </table>
                        <br><br>
                        <table border="0" width="100%" align="center">
                            <thead>
                                <tr><th width="50%">Knowing,<br>QC<br><br><br><br><br><br><br><br></th><th width="50%">Signature<br>Technician<br><br><br><br><br><br><br><br>(<?=$row['header'][0]->technician_name?>)</th></tr>
                            </thead>
                        </table>
                <?php } else if($row['code'] == 'P1'){ ?>
                    <pagebreak>
                    <h3 style="text-align: center">REPORT OF TOOL CHECKING</h3><br>
                    <table style="border:none" width="100%">
                        <tbody>
                            <tr><td>Transaction No.</td><td colspan="3">: <b><?=$row['header'][0]->trx_no?></b></td></tr>
                            <tr><td>Unit Name/Model</td><td>: <?=$row['header'][0]->item_type_name.' / '.$row['header'][0]->item_name?></td><td>SN Main Unit</td><td>: <?=$row['header'][0]->sn_main_unit?></td></tr>
                            <tr><td>Technician Name</td><td>: <?=$row['header'][0]->technician_name?></td><td>Date</td><td>: <?=date('d-m-Y',strtotime($row['header'][0]->trx_date))?></td></tr>
                            <tr><td>Tool Name</td><td colspan="3">: <?=$row['header'][0]->tool_name?></td></tr>
                        </tbody>
                    </table><br>
                    <h3>KELENGKAPAN</h3>
                    <table border="1" width="100%">
                        <thead>
                            <tr style="background-color:#eee">
                              <th rowspan="2" style="text-align:center" width="10%">#</th><th rowspan="2" style="text-align:center" width="30%">Kelengkapan</th><th colspan="2" style="text-align:center" width="20%">Ketersediaan</th><th colspan="2" style="text-align:center" width="20%">Kondisi</th><th rowspan="2" style="text-align:center" width="10%">Jumlah</th><th rowspan="2" style="text-align:center" width="20%">Keterangan</th>
                            </tr>
                            <tr style="background-color:#eee"><th style="text-align:center">Ada</th><th style="text-align:center">Tidak<br>Ada</th><th style="text-align:center">OK</th><th style="text-align:center">Tidak<br>OK</th></tr>
                        </thead>
                        <tbody>
                            <?php $no=1;
                            foreach($row['process'] as $key1 => $value1){ 
                              if(isset($value1->det)){ 
                                foreach($value1->det as $row1){ ?>
                                  <tr class="input_check">
                                    <td style="text-align:center"><?=$no?></td><td><?=$row1->measurement_text?><br><?=$row1->measurement_description?><br>
                                    </td><td style="text-align:center;cursor:pointer;" id="sedia_ok"><?=($row1->value_1 == '1' ? '&#10003' : '')?>;</td><td style="text-align:center;cursor:pointer;" id="sedia_nok"><?=($row1->value_1 == '0' ? '&#215' : '')?></td><td style="text-align:center;cursor:pointer;" id="kondisi_ok"><?=($row1->value_2 == '1' ? '&#10003' : '')?></td><td style="text-align:center;cursor:pointer;" id="kondisi_nok"><?=($row1->value_2 == '0' ? '&#215' : '')?></td><td style="text-align:center"><?=$row1->value_3?></td><td style="text-align:center"><?=$row1->value_4?></td>
                                  </tr>
                              <?php $no++; } } ?>
                            <?php } ?>
                        </tbody>
                    </table><br>
                    <table style="border:none" width="100%">
                        <tbody>
                            <tr><td width="15%"><b>Keterangan</b></td><td colspan="3">: <?=$row['header'][0]->conclusion_text?></td></tr>
                        </tbody>
                    </table>
                    <br><br>
                    <table border="0" width="100%" align="center">
                        <thead>
                            <tr><th width="50%">Signature<br>Technician<br><br><br><br><br><br><br><br>(<?=$row['header'][0]->technician_name?>)</th><th width="50%"></th></tr>
                        </thead>
                    </table>
                <?php } 
                } 
            } ?>
        </htmlpagecontent>
        <htmlpagefooter name="myFooter1" style="display:none">
            <p style="text-align:center;font-size:10px">Electromedic - PT. Jayamas Medica Industri - <?=date('dmY His')?></p>
            <p style="text-align:right;font-size:10px">Form/QC/EM/008</p>
        </htmlpagefooter>
    </body>
</html>