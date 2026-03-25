<style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    /* Firefox */
    input[type=number] {
      -moz-appearance: textfield;
    }
</style>
<div class="container-fluid">
  <div class="content-header">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Assembling Data <?=$header[0]->sn_main_unit?></h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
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
                            <input type="hidden" id="id" value="<?=$id?>">
                            <div class="col-sm-2"><label>Item Type</label></div>
                            <div class="col-sm-4">: <?=$header[0]->item_type_name?></div>
                            <div class="col-sm-2"><label>Item</label></div>
                            <div class="col-sm-4">: <?=$header[0]->item_name?></div>
                        </div>
                        <div class="row form-group">
                            <label>Transaction No.</label>
                            <input class="form-control" id="trx_no" disabled value="<?=$header[0]->trx_no?>" placeholder="Transaction No." required="true">
                        </div>
                    </div>
                </form><hr>
                <form class="form-horizontal form-striped was-validated" id="form_assembling">
                <?php if(!empty($process)){
                    foreach($process as $row){ ?>
                        <div class="callout callout-info" id="info_<?=$row['process_code']?>" style="width:100%;background-color:lightblue;margin-top:10px">
                            <div class="row">
                            <h5><?=$row['process_name']?></h5>
                            </div>
                        </div>
                        <div>
                            <?php if($row['process_code'] == 'A101') { ?>
                                <div class="row form-group">
                                    <div class="col-sm-6">
                                        <label>Technician Name</label>
                                        <input class="form-control" id="technician_name" placeholder="Technician Name" required="true" value="<?=(isset($header[0]->technician_name) ? $header[0]->technician_name : '')?>" <?=($flag == 'view' ? 'disabled' : '')?>>
                                    </div>
                                    <div class="col-sm-6">
                                        <label>Date</label>
                                        <input type="text" id="date" class="form-control date datetimepicker-input" data-toggle="datetimepicker" value="<?=(isset($header[0]->trx_date) ? date('d-m-Y',strtotime($header[0]->trx_date)) : '')?>" placeholder="Date" required="true" <?=($flag == 'view' ? 'disabled' : '')?>/>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-sm-6">
                                        <label>Temperature</label>
                                        <div class="input-group mb-0">
                                            <input type="number" id="temperature" class="form-control" placeholder="Temperature" required="true" value="<?=(isset($header[0]->temperature) ? $header[0]->temperature : '')?>" pattern="[0-9]+([\.,][0-9]+)?" step="any"  <?=($flag == 'view' ? 'disabled' : '')?>>
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><strong>&#8451;</strong></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label>Humidity</label>
                                        <input type="number" class="form-control" id="humidity" placeholder="Humidity" required="true" value="<?=(isset($header[0]->humidity) ? $header[0]->humidity : '')?>" pattern="[0-9]+([\.,][0-9]+)?" step="any"  <?=($flag == 'view' ? 'disabled' : '')?>>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-sm-6">
                                        <label>Start Time</label>
                                        <input type="text" id="start_time" disabled class="form-control time datetimepicker-input" data-toggle="datetimepicker" placeholder="Start Time" required="true" value="<?=(isset($header[0]->start_time) ? $header[0]->start_time : '')?>"/>
                                    </div>
                                    <div class="col-sm-6">
                                        <label>Finish Time</label>
                                        <input type="text" id="finish_time" disabled class="form-control time datetimepicker-input" data-toggle="datetimepicker" placeholder="Finish Time" required="true" value="<?=(isset($header[0]->finish_time) ? $header[0]->finish_time : '')?>"/>
                                    </div>
                                </div>
                                <?php if(!empty($row['det'])){ ?>
                                    <div class="row form-group">
                                        <div class="col-sm-12"><label>Screw Driver</label>
                                           <table class="table table-bordered">
                                              <thead class="thead-dark">
                                                 <tr>
                                                    <th>#</th><th>ID</th><th>Setting Torque</th>
                                                 </tr>
                                              </thead>
                                              <tbody>
                                                 <?php $no=0;
                                                 foreach($row['det'] as $key1 => $row1){ ?>
                                                    <tr>
                                                        <td><?=($no+1)?></td>
                                                       <td>
                                                           <?=$row1->name?>
                                                       </td>
                                                       <td>
                                                           <div class="input-group mb-0">
                                                                <input type="number" id="<?=$row1->sub_process_code?>" class="form-control input_<?=$row['process_code']?>" required="true" pattern="[0-9]+([\.,][0-9]+)?" step="any" value="<?=$row1->value?>"  <?=($flag == 'view' ? 'disabled' : '')?>>
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><strong><?=$row1->unit?></strong></span>
                                                                </div>
                                                            </div>
                                                       </td>
                                                    </tr>
                                                 <?php $no++; } ?>
                                              </tbody>
                                           </table>
                                        </div>
                                    </div>
                                <?php } ?>
                            <?php } else if($row['process_code'] == 'A102'){ ?>
                                <div class="row form-group">
                                    <div class="col-sm-6">
                                        <label>Class/Type</label>
                                           <input class="form-control" id="class" type="text" placeholder="Class/Type" required="true" value="<?=(isset($header[0]->class) ? $header[0]->class : '')?>"  <?=($flag == 'view' ? 'disabled' : '')?>>
                                    </div>
                                    <div class="col-sm-6">
                                        <label>SN Main Unit</label>
                                        <input class="form-control" type="text" id="sn_main_unit" placeholder="SN Main Unit" required="true" value="<?=(isset($header[0]->sn_main_unit) ? $header[0]->sn_main_unit : '')?>" disabled>
                                    </div>
                                </div>
                                <?php if(!empty($row['det'])){ ?>
                                  <div class="row form-group">
                                     <div class="col-sm-12">
                                        <table class="table table-bordered">
                                           <thead class="thead-dark">
                                              <tr>
                                                 <th>#</th><th>Name</th><th>Serial Number</th>
                                              </tr>
                                           </thead>
                                           <tbody>
                                                <?php $no=0;
                                                foreach($row['det'] as $key1 => $row1){ ?>
                                                    <tr><td><?=($no+1)?></td><td><?=$row1->name?></td><td><input type="text" class="form-control input_<?=$row['process_code']?>" id="<?=$row1->sub_process_code?>" required="true" value="<?=$row1->value?>"  <?=($flag == 'view' ? 'disabled' : '')?>></td></tr>
                                                <?php $no++; } ?>
                                           </tbody>
                                        </table>
                                     </div>
                                  </div>
                                <?php } ?>
                            <?php } else if($row['process_code'] == 'A103'){ ?>
                                <div class="row form-group">
                                    <table class="table table-bordered">
                                        <thead class="thead-dark">
                                           <tr>
                                              <th width="10%">#</th><th width="20%">Description</th><th width="50%">Standar Pemeriksaan</th><th colspan="2" width="30%">Assembling Report Visual Inspection</th>
                                           </tr>
                                        </thead>
                                        <tbody>
                                           <?php if(!empty($row['det'])){
                                            $no=0;
                                              foreach($row['det'] as $key1 => $row1){ ?>
                                              <tr>
                                                <td>
                                                    <?=($no+1)?>
                                                    <input type="hidden" class="input_<?=$row['process_code']?>" id="<?=$row1->sub_process_code?>" value="<?=$row1->value?>"></td>
                                                 <td><?=$row1->name?></td>
                                                 <td><?=$row1->description?></td>
                                                 <td width="15%" id="tdok_<?=$row1->sub_process_code?>" style="text-align:center;cursor:pointer;background-color:<?=$row1->value=='1' ? '#73d773' : ''?>" <?=($flag == 'view' ? '' : 'onclick="change_ok(\'1\',\''.$row1->sub_process_code.'\');"')?>>
                                                    <label>&#10003;</label>
                                                </td>
                                                <td width="15%" id="tdnok_<?=$row1->sub_process_code?>" style="text-align: center;cursor:pointer;background-color:<?=$row1->value=='0' ? '#d97c73' : ''?>" <?=($flag == 'view' ? '' : 'onclick="change_ok(\'0\',\''.$row1->sub_process_code.'\');"')?>>
                                                    <label>&#215;</label><br>
                                                 </td>
                                              </tr>
                                           <?php $no++; } } ?>
                                        </tbody>
                                     </table>
                                </div>
                            <?php } else if($row['process_code'] == 'A104'){ ?>
                                <div class="row form-group">
                                    <table class="table table-bordered">
                                        <thead class="thead-dark">
                                           <tr>
                                              <th width="10%">#</th><th width="20%">Parameter Pemeriksaan</th><th width="50%">Standar Fungsi</th><th colspan="2" width="20%" style="text-align:center">Result</th>
                                           </tr>
                                        </thead>
                                        <tbody>
                                           <?php if(!empty($row['det'])){
                                            $no=0;
                                              foreach($row['det'] as $key1 => $row1){ ?>
                                              <tr>
                                                <td>
                                                    <?=($no+1)?>
                                                    <input type="hidden" class="input_<?=$row['process_code']?>" id="<?=$row1->sub_process_code?>" value="<?=$row1->value?>"></td>
                                                </td>
                                                 <td><?=$row1->name?></td>
                                                 <td><?=$row1->description?></td>
                                                 <td width="10%" id="tdok_<?=$row1->sub_process_code?>" style="text-align: center;cursor:pointer;background-color:<?=$row1->value=='1' ? '#73d773' : ''?>" <?=($flag == 'view' ? '' : 'onclick="change_ok(\'1\',\''.$row1->sub_process_code.'\');"')?>>
                                                    <label>&#10003;</label>
                                                </td>
                                                <td width="10%" id="tdnok_<?=$row1->sub_process_code?>" style="text-align: center;cursor:pointer;background-color:<?=$row1->value=='0' ? '#d97c73' : ''?>" <?=($flag == 'view' ? '' : 'onclick="change_ok(\'0\',\''.$row1->sub_process_code.'\');"')?>>
                                                    <label>&#215;</label><br>
                                                 </td>
                                              </tr>
                                           <?php $no++; } } ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php } else if($row['process_code'] == 'A105'){ ?>
                                <div class="row form-group">
                                    <div class="col-sm-6">
                                        <label>Start Time</label>
                                        <input type="text" id="endurance_start_time" disabled class="form-control time datetimepicker-input" data-toggle="datetimepicker" placeholder="Start Time" value="<?=(isset($header[0]->endurance_start_time) ? $header[0]->endurance_start_time : '')?>"/>
                                    </div>
                                    <div class="col-sm-6">
                                        <label>Duration Setting</label>
                                        <input type="text" value="<?=(isset($header[0]->duration) ? $header[0]->duration : '')?>" id="duration" disabled class="form-control time datetimepicker-input" data-toggle="datetimepicker" placeholder="Duration"/>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-sm-6">
                                        <label>Endurance Chamber Temperature Setting</label>
                                        <div class="input-group mb-0">
                                            <input type="number" id="endurance_temperature" class="form-control" placeholder="Endurance Chamber Temperature Setting" required="true" pattern="[0-9]+([\.,][0-9]+)?" step="any" value="<?=(isset($header[0]->endurance_temperature) ? $header[0]->endurance_temperature : '')?>" <?=($flag == 'view' ? 'disabled' : '')?>>
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><strong>&#8451;</strong></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label>Date</label>
                                        <input type="text" id="endurance_date" class="form-control date datetimepicker-input" data-toggle="datetimepicker" value="<?=(isset($header[0]->endurance_date) ? date('d-m-Y',strtotime($header[0]->endurance_date)) : '')?>" placeholder="Date" <?=($flag == 'view' ? 'disabled' : '')?>/>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } 
                } ?>
                <div class="row form-group" style="float:right">
                    <?php if($flag == 'view'){ ?>
                        <a href="<?=base_url()?>index.php/assembling/data_assembling?code=<?=$menu_code?>" class="btn btn-secondary" style="float:right"><span class="fa fa-arrow-circle-left"></span> Back to list</a>&nbsp;
                    <?php } else { ?>
                        <a href="<?=base_url()?>index.php/other/edit_other?code=<?=$menu_code?>" class="btn btn-secondary" style="float:right"><span class="fa fa-arrow-circle-left"></span> Back to list</a>&nbsp;
                    <?php } ?>
                    <?php if($flag == 'edit'){ ?>
                        <button class="btn btn-success" type="button" onclick="save_result()"><span class="fa fa-save"></span> Save Changes</button>
                    <?php } ?>
                </div>
                </form>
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
<script type="text/javascript">
    function change_ok(flag,code){
        if(flag == '1'){var color='#73d773';} else{var color='#d97c73';}
        if(flag == '1'){
            $('#tdok_'+code).css('background-color',color);
            $('#tdnok_'+code).css('background-color','#ffffff');
            $('#'+code).val(flag);
        } else {
            $('#tdnok_'+code).css('background-color',color);
            $('#tdok_'+code).css('background-color','#ffffff');
            $('#'+code).val(flag);
        }
    }

    function save_result(){
        if(validateAll('#form_assembling')){
            sure(function(){
                var arr=[];
                $('.input_A101,.input_A102,.input_A103,.input_A104').each(function(){
                    arr.push({
                        'id' : $(this).attr('id'),
                        'val' : $(this).val()
                    });
                });
                console.log(arr);
                $.ajax({
                    type:"POST",
                    url:"<?php echo base_url() ?>index.php/other/save_edit_other",
                    data:{
                        id : '<?=$id?>',
                        date : $('#date').val(),
                        endurance_date : $('#endurance_date').val(),
                        technician_name : $('#technician_name').val(),
                        temperature : $('#temperature').val(),
                        humidity : $('#humidity').val(),
                        class : $('#class').val(),
                        endurance_temperature : $('#endurance_temperature').val(),
                        process_code : '<?=$header[0]->process_code?>',
                        det : arr
                    },
                    dataType:"json",
                    success:function (res) {
                        if(res.length == 0){
                            success('Data saved successfully');
                            var menu_param = '<?=urlencode(base64_encode($menu_code))?>'
                            setTimeout(function(){window.location="<?=base_url()?>index.php/other/edit_other?code="+menu_param },1000);
                        } else {
                            alert(res);
                        }
                    }
                });
            },'Are you sure to edit this transaction?');
        } else {
            alert('Please input all data');return false;
        }
    }
</script>