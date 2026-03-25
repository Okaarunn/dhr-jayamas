<div class="container-fluid">
  <div class="content-header">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Detail SN Main Unit <?=$history[0]->sn_main_unit?></h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
          <a href="<?=base_url()?>index.php/report/report_rsn?code=<?=$menu_code?>" class="btn btn-secondary" style="float:right"><span class="fa fa-arrow-circle-left"></span> Kembali ke list</a>
      </div><!-- /.col -->
    </div>
  </div>
  <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <form class="form form-horizontal form-striped">
                    <div class="form-body">
                        <div class="row form-group">
                            <div class="col-sm-2"><label>Item Type / Item</label></div>
                            <div class="col-sm-4">: <?=$history[0]->item_type_name.' / '.$history[0]->item_name?></div>
                            <div class="col-sm-2"><label>SN Main Unit</label></div>
                            <div class="col-sm-4">: <?=$history[0]->sn_main_unit?></div>
                        </div><hr>
                        <div class="row form-group">
                            <div class="callout callout-warning" style="width:100%;background-color:#f1ce66;margin-top:10px;padding-left:15px;padding-bottom:5px;padding-top:7px">
                                <div class="row">
                                <h5><strong>Process History</strong></h5>
                                </div>
                            </div>
                            <table class="table table-striped table-bordered table-sm">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th><th>Process</th><th>Transaction Date</th><th>Transaction No.</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(isset($history) && !empty($history)){ 
                                        foreach($history as $key => $row){ ?>
                                            <tr>
                                                <td><?=($key+1)?></td>
                                                <td><?=$row->process_name?></td>
                                                <td><?=date('d-m-Y',strtotime($row->trx_date))?></td>
                                                <td><?=$row->trx_no?></td>
                                            </tr>
                                    <?php } 
                                    } ?>
                                </tbody>
                            </table><hr>
                        </div>
                        <div class="row form-group">
                            <div class="callout callout-warning" style="width:100%;background-color:#f1ce66;margin-top:10px;margin-bottom: 0px;padding-left:15px;padding-bottom:5px;padding-top:7px">
                                <div class="row">
                                <h5><strong>Last Process Data</strong></h5>
                                </div>
                            </div>
                        </div>
                            <?php if(isset($data) && !empty($data)){
                                foreach($data as $row){ ?>
                                    <div class="row form-group">
                                        <div class="callout callout-info" style="width:100%;background-color:lightblue;margin-top:0px;padding-left:15px;padding-bottom:5px;padding-top:7px">
                                            <div class="row">
                                            <h5><strong><?=$row['name']?></strong></h5>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if($row['code'] == 'A1'){ ?>
                                        <div class="row form-group">
                                            <div class="col-sm-2">
                                                <label>Transaction No.</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <strong>: <?=$row['header'][0]->trx_no?></strong>
                                            </div>
                                            <div class="col-sm-2">
                                                <label>Transaction Date</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <strong>: <?=date('d-m-Y',strtotime($row['header'][0]->trx_date))?></strong>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-sm-12">
                                        <?php if(isset($row['process']) && !empty($row['process'])){ 
                                            $no_process=1;
                                            foreach($row['process'] as $key => $value){ ?>
                                                <div class="callout callout-info" style="width:100%;background-color:#eee;margin-top:5px;padding-left:15px;padding-bottom:5px;padding-top:7px">
                                                    <div class="row">
                                                    <h5><strong><?=$no_process?>. <?=$value['process_name']?></strong></h5>
                                                    </div>
                                                </div>
                                                <div>
                                                    <?php if($value['process_code'] == 'A101') { ?>
                                                        <div class="row form-group">
                                                            <div class="col-sm-2">
                                                                <label>Technician Name</label>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                : <?=$row['header'][0]->technician_name?>
                                                            </div>
                                                            <div class="col-sm-2">
                                                                <label>Date</label>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                : <?=date('d-m-Y',strtotime($row['header'][0]->trx_date))?>
                                                            </div>
                                                        </div>
                                                        <div class="row form-group">
                                                            <div class="col-sm-2">
                                                                <label>Temperature</label>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                : <?=$row['header'][0]->temperature?>&#8451;
                                                            </div>
                                                            <div class="col-sm-2">
                                                                <label>Humidity</label>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                : <?=$row['header'][0]->humidity?>
                                                            </div>
                                                        </div>
                                                        <div class="row form-group">
                                                            <div class="col-sm-2">
                                                                <label>Start Time</label>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                : <?=$row['header'][0]->start_time?>
                                                            </div>
                                                            <div class="col-sm-2">
                                                                <label>Finish Time</label>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                : <?=$row['header'][0]->finish_time?>
                                                            </div>
                                                        </div>
                                                        <?php if(!empty($value['det'])){ ?>
                                                            <div class="row form-group">
                                                                <div class="col-sm-12"><label>Screw Driver</label>
                                                                   <table class="table table-bordered">
                                                                      <thead class="thead-dark">
                                                                         <tr>
                                                                            <th width="10%">#</th><th width="40%">ID</th><th width="50%">Setting Torque</th>
                                                                         </tr>
                                                                      </thead>
                                                                      <tbody>
                                                                         <?php $no=0;
                                                                         foreach($value['det'] as $key1 => $row1){ ?>
                                                                            <tr>
                                                                                <td><?=($no+1)?></td>
                                                                               <td>
                                                                                   <?=$row1->name?>
                                                                               </td>
                                                                               <td><?=$row1->value?> <?=$row1->unit?></td>
                                                                            </tr>
                                                                         <?php $no++; } ?>
                                                                      </tbody>
                                                                   </table>
                                                                </div>
                                                            </div>
                                                        <?php } ?>
                                                    <?php } else if($value['process_code'] == 'A102'){ ?>
                                                        <div class="row form-group">
                                                            <div class="col-sm-2">
                                                                <label>Class/Type</label>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                : <?=$row['header'][0]->class?>
                                                            </div>
                                                            <div class="col-sm-2">
                                                                <label>SN Main Unit</label>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                : <?=$row['header'][0]->sn_main_unit?>
                                                            </div>
                                                        </div>
                                                        <?php if(!empty($value['det'])){ ?>
                                                          <div class="row form-group">
                                                             <div class="col-sm-12">
                                                                <table class="table table-bordered">
                                                                   <thead class="thead-dark">
                                                                      <tr>
                                                                         <th width="10%">#</th><th width="40%">Name</th><th width="50%">Serial Number</th>
                                                                      </tr>
                                                                   </thead>
                                                                   <tbody>
                                                                        <?php $no=0;
                                                                        foreach($value['det'] as $key1 => $row1){ ?>
                                                                            <tr><td><?=($no+1)?></td><td><?=$row1->name?></td><td><?=$row1->value?></td></tr>
                                                                        <?php $no++; } ?>
                                                                   </tbody>
                                                                </table>
                                                             </div>
                                                          </div>
                                                        <?php } ?>
                                                    <?php } else if($value['process_code'] == 'A103'){ ?>
                                                        <div class="row form-group">
                                                            <div class="col-sm-12">
                                                                <table class="table table-bordered">
                                                                    <thead class="thead-dark">
                                                                       <tr>
                                                                          <th width="10%">#</th><th width="30%">Description</th><th width="30%">Standar Fungsi</th><th colspan="2" width="30%">Assembling Report Visual Inspection</th>
                                                                       </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                       <?php if(!empty($value['det'])){
                                                                        $no=0;
                                                                          foreach($value['det'] as $key1 => $row1){ ?>
                                                                          <tr>
                                                                            <td>
                                                                                <?=($no+1)?>
                                                                             <td><?=$row1->name?></td>
                                                                             <td><?=$row1->description?></td>
                                                                             <td width="15%" id="tdok" style="text-align:center;cursor:pointer;background-color:<?=$row1->value=='1' ? '#73d773' : ''?>">
                                                                                <label>&#10003;</label>
                                                                            </td>
                                                                            <td width="15%" id="tdnok" style="text-align: center;cursor:pointer;background-color:<?=$row1->value=='0' ? '#d97c73' : ''?>">
                                                                                <label>&#215;</label><br>
                                                                             </td>
                                                                          </tr>
                                                                       <?php $no++; } } ?>
                                                                    </tbody>
                                                                 </table>
                                                             </div>
                                                        </div>
                                                    <?php } else if($value['process_code'] == 'A104'){ ?>
                                                        <div class="row form-group">
                                                            <div class="col-sm-12">
                                                                <table class="table table-bordered">
                                                                    <thead class="thead-dark">
                                                                       <tr>
                                                                          <th width="10%">#</th><th width="30%">Parameter Pemeriksaan</th><th width="30%">Standar Fungsi</th><th colspan="2" width="30%" style="text-align:center">Result</th>
                                                                       </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                       <?php if(!empty($value['det'])){
                                                                        $no=0;
                                                                          foreach($value['det'] as $key1 => $row1){ ?>
                                                                          <tr>
                                                                            <td>
                                                                                <?=($no+1)?>
                                                                            </td>
                                                                             <td><?=$row1->name?></td>
                                                                             <td><?=$row1->description?></td>
                                                                             <td width="15%" id="tdok" style="text-align: center;cursor:pointer;background-color:<?=$row1->value=='1' ? '#73d773' : ''?>">
                                                                                <label>&#10003;</label>
                                                                            </td>
                                                                            <td width="15%" id="tdnok" style="text-align: center;cursor:pointer;background-color:<?=$row1->value=='0' ? '#d97c73' : ''?>">
                                                                                <label>&#215;</label><br>
                                                                             </td>
                                                                          </tr>
                                                                       <?php $no++; } } ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    <?php } else if($value['process_code'] == 'A105'){ ?>
                                                        <div class="row form-group">
                                                            <div class="col-sm-2">
                                                                <label>Start Time</label>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                : <?=$row['header'][0]->endurance_start_time?>
                                                            </div>
                                                            <div class="col-sm-2">
                                                                <label>Duration Setting</label>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                : <?=$row['header'][0]->duration?>
                                                            </div>
                                                        </div>
                                                        <div class="row form-group">
                                                            <div class="col-sm-2">
                                                                <label>Endurance Chamber Temperature Setting</label>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                : <?=$row['header'][0]->endurance_temperature?>&#8451;
                                                            </div>
                                                            <div class="col-sm-2">
                                                                <label>Date</label>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                : <?=date('d-m-Y',strtotime($row['header'][0]->endurance_date))?>
                                                            </div>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                        <?php $no_process++; } 
                                        } ?>
                                            </div>
                                        </div>
                                    <?php } else if($row['code'] == 'Q1'){ ?>
                                        <div class="row form-group">
                                            <div class="col-sm-2">
                                                <label>Transaction No.</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <strong>: <?=$row['header'][0]->trx_no?></strong>
                                            </div>
                                            <div class="col-sm-2">
                                                <label>Transaction Date</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <strong>: <?=date('d-m-Y',strtotime($row['header'][0]->trx_date))?></strong>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-sm-2">
                                                <label>Technician Name</label>
                                            </div>
                                            <div class="col-sm-4">
                                                : <?=$row['header'][0]->technician_name?>
                                            </div>
                                            <div class="col-sm-2">
                                                <label>Callibrator</label>
                                            </div>
                                            <div class="col-sm-4">
                                                : <?=$row['header'][0]->callibrator_name?>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-sm-2">
                                                <label>Temperature</label>
                                            </div>
                                            <div class="col-sm-4">
                                                : <?=$row['header'][0]->temperature?>&#8451;
                                            </div>
                                            <div class="col-sm-2">
                                                <label>Humidity</label>
                                            </div>
                                            <div class="col-sm-4">
                                                : <?=$row['header'][0]->humidity?>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                              <div class="col-sm-2">
                                                  <label>Start Time</label>
                                              </div>
                                              <div class="col-sm-4">
                                                  : <?=$row['header'][0]->start_time?>
                                              </div>
                                              <div class="col-sm-2">
                                                  <label>Finish Time</label>
                                              </div>
                                              <div class="col-sm-4">
                                                  : <?=$row['header'][0]->finish_time?>
                                              </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-sm-12">
                                                <?php if(isset($row['process']) && !empty($row['process'])){ 
                                                $no_process=1;
                                                foreach($row['process'] as $key1 => $value1){ 
                                                    if(!$value1->is_hidden){ ?>
                                                        <div class="callout callout-info" style="width:100%;background-color:#eee;margin-top:5px;padding-left:15px;padding-bottom:5px;padding-top:7px">
                                                            <div class="row">
                                                            <h5><strong><?=$no_process?>. <?=$value1->name?></strong></h5>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <table class="table table-bordered">
                                                                <thead class="thead-light">
                                                                  <tr><th width="15%" style="text-align:center" rowspan="<?=$value1->col_no?>"><?=$value1->description?></th>
                                                                    <?php if($value1->sub_process_code == 'Q10110'){ ?>
                                                                      <th width="15%" style="text-align:center" rowspan="<?=$value1->col_no?>">Interval Interbust Standart</th>
                                                                    <?php } else if($value1->sub_process_code != 'Q10109'){ ?>
                                                                      <th width="15%" style="text-align:center" rowspan="<?=$value1->col_no?>">Tolerance</th>
                                                                    <?php } ?>
                                                                    <?php for($i=1;$i<=$value1->measurement_no;$i++){ ?>
                                                                      <th style="text-align:center" colspan="<?=$value1->col_no?>"><?=$value1->{"m".$i."_text"}?></th>
                                                                    <?php } ?>
                                                                    <th style="text-align:center" rowspan="<?=$value1->col_no?>">Conclusion</th>
                                                                  </tr>
                                                                  <?php if($value1->col_no > 1){ ?>
                                                                    <tr>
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
                                                                        } ?>
                                                                        <td style="text-align: center;background-color:<?=($row1->is_ok == '1' ? '#73d773' : '#d97c73')?>"><?=($row1->is_ok == '1' ? 'OK' : 'TIDAK OK')?></td>
                                                                      </tr>
                                                                    <?php }
                                                                  } ?>
                                                                </tbody>
                                                              </table>
                                                        </div>
                                                    <?php } ?>
                                                <?php $no_process++; }
                                                } ?>
                                            </div>
                                        </div>
                                    <?php } else if($row['code'] == 'Q2'){ ?>
                                        <div class="row form-group">
                                            <div class="col-sm-2">
                                                <label>Transaction No.</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <strong>: <?=$row['header'][0]->trx_no?></strong>
                                            </div>
                                            <div class="col-sm-2">
                                                <label>Transaction Date</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <strong>: <?=date('d-m-Y',strtotime($row['header'][0]->trx_date))?></strong>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-sm-2">
                                                <label>Technician Name</label>
                                            </div>
                                            <div class="col-sm-4">
                                                : <?=$row['header'][0]->technician_name?>
                                            </div>
                                            <div class="col-sm-2">
                                                <label>Callibrator</label>
                                            </div>
                                            <div class="col-sm-4">
                                                : <?=$row['header'][0]->callibrator_name?>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-sm-2">
                                                <label>Temperature</label>
                                            </div>
                                            <div class="col-sm-4">
                                                : <?=$row['header'][0]->temperature?>&#8451;
                                            </div>
                                            <div class="col-sm-2">
                                                <label>Humidity</label>
                                            </div>
                                            <div class="col-sm-4">
                                                : <?=$row['header'][0]->humidity?>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                              <div class="col-sm-2">
                                                  <label>Start Time</label>
                                              </div>
                                              <div class="col-sm-4">
                                                  : <?=$row['header'][0]->start_time?>
                                              </div>
                                              <div class="col-sm-2">
                                                  <label>Finish Time</label>
                                              </div>
                                              <div class="col-sm-4">
                                                  : <?=$row['header'][0]->finish_time?>
                                              </div>
                                        </div>
                                        <div>
                                            <table class="table table-bordered">
                                              <thead class="thead-light">
                                                <tr>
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
                                                        <td style="text-align:center"><?=$row1->value_1?> <?=$value1->unit?></td><td style="text-align: center;background-color:<?=($row1->is_ok == '1' ? '#73d773' : '#d97c73')?>"><?=($row1->is_ok == '1' ? 'OK' : 'TIDAK OK')?></td></tr>
                                                      <?php }
                                                    }
                                                 } 
                                                } ?>
                                              </tbody>
                                            </table>
                                        </div>
                                    <?php } else if($row['code'] == 'P1'){ ?>
                                        <div class="row form-group">
                                            <div class="col-sm-2">
                                                <label>Transaction No.</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <strong>: <?=$row['header'][0]->trx_no?></strong>
                                            </div>
                                            <div class="col-sm-2">
                                                <label>Transaction Date</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <strong>: <?=date('d-m-Y',strtotime($row['header'][0]->trx_date))?></strong>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-sm-2">
                                                <label>Technician Name</label>
                                            </div>
                                            <div class="col-sm-4">
                                                : <?=$row['header'][0]->technician_name?>
                                            </div>
                                            <div class="col-sm-2">
                                                <label>Tool Name</label>
                                            </div>
                                            <div class="col-sm-4">
                                                : <?=$row['header'][0]->tool_name?>
                                            </div>
                                        </div>
                                        <div>
                                            <table class="table table-bordered">
                                                <thead class="thead-light">
                                                    <tr>
                                                      <th rowspan="2" style="text-align:center">#</th><th rowspan="2" style="text-align:center">Kelengkapan</th><th colspan="2" style="text-align:center">Ketersediaan</th><th colspan="2" style="text-align:center">Kondisi</th><th rowspan="2" style="text-align:center">Jumlah</th><th rowspan="2" style="text-align:center">Keterangan</th>
                                                    </tr>
                                                    <tr><th style="text-align:center">Ada</th><th style="text-align:center">Tidak<br>Ada</th><th style="text-align:center">OK</th><th style="text-align:center">Tidak<br>OK</th></tr>
                                                </thead>
                                                <tbody>
                                                    <?php $no=1;
                                                    foreach($row['process'] as $key1 => $value1){ 
                                                      if(isset($value1->det)){ 
                                                        foreach($value1->det as $row1){ ?>
                                                          <tr class="input_check">
                                                            <td><?=$no?></td><td><?=$row1->measurement_text?><br><?=$row1->measurement_description?><br>
                                                            </td><td style="text-align:center;cursor:pointer;background-color:<?=$row1->value_1=='1' ? '#73d773' : ''?>" id="sedia_ok">&#10003;</td><td style="text-align:center;cursor:pointer;background-color:<?=$row1->value_1=='0' ? '#d97c73' : ''?>" id="sedia_nok">&#215;</td><td style="text-align:center;cursor:pointer;background-color:<?=$row1->value_2=='1' ? '#73d773' : ''?>" id="kondisi_ok">&#10003;</td><td style="text-align:center;cursor:pointer;background-color:<?=$row1->value_2=='0' ? '#d97c73' : ''?>" id="kondisi_nok">&#215;</td><td style="text-align:center"><?=$row1->value_3?></td><td style="text-align:center"><?=$row1->value_4?></td>
                                                          </tr>
                                                      <?php $no++; } } ?>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                            <label>Keterangan :</label><br>
                                            <?=$row['header'][0]->conclusion_text?><br><br>
                                          </div>
                                    <?php } else if($row['code'] == 'P2'){ ?>
                                        <div class="row form-group">
                                            <div class="col-sm-2">
                                                <label>Transaction No.</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <strong>: <?=$row['header'][0]->trx_no?></strong>
                                            </div>
                                            <div class="col-sm-2">
                                                <label>Transaction Date</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <strong>: <?=date('d-m-Y',strtotime($row['header'][0]->trx_date))?></strong>
                                            </div>
                                        </div>
                                        <div>
                                            <table class="table table-bordered">
                                              <thead class="thead-light">
                                                <tr><th rowspan="2" width="10%">#</th><th rowspan="2" width="25%">Pemeriksaan</th><th rowspan="2" width="45%">Standard</th><th colspan="2" width="20%" style="text-align:center">Hasil</th></tr>
                                                <tr><th>Sesuai</th><th>Tidak Sesuai</th></tr>
                                              </thead>
                                              <tbody>
                                                <?php if(isset($row['process'])){
                                                  if(!empty($row['process'])){
                                                    foreach($row['process'] as $key1 => $value1){
                                                      if(isset($value1->det)){
                                                        foreach($value1->det as $key => $row1){ ?>
                                                          <tr><td><?=($key+1)?></td><td><?=$row1->measurement_text?></td><td><?=$row1->measurement_description?></td><td style="text-align:center;cursor:pointer;background-color:<?=$row1->value_1=='1' ? '#73d773' : ''?>">&#10003;</td><td style="text-align:center;cursor:pointer;background-color:<?=$row1->value_1=='0' ? '#d97c73' : ''?>" id="nok">&#215;</td></tr>
                                                        <?php }
                                                      }
                                                    }
                                                  }
                                                } ?>
                                              </tbody>
                                            </table>
                                            <label>Kesimpulan :</label><br>
                                            <?=$row['header'][0]->conclusion_text?><br><br>
                                        </div>
                                    <?php } ?>
                                <?php }
                            } ?>
                        </div>
                    </div>
                </form><hr>
                </div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
</div>