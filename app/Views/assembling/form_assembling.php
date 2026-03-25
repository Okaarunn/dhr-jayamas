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
        <h1 class="m-0">Assemble Process</h1>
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
                            <input type="hidden" id="assemble_id" value="<?=$assemble_id?>">
                            <input type="hidden" id="item_id_hidden" value="<?=$item_id?>">
                            <div class="col-sm-2"><label>Item Type</label></div>
                            <div class="col-sm-4">: <?=$data_item[0]->item_type_name?></div>
                            <div class="col-sm-2"><label>Item</label></div>
                            <div class="col-sm-4">: <?=$data_item[0]->item_name?></div>
                        </div>
                    </div>
                </form><hr>
                <div id="smartwizard" class="sw sw-theme-arrows sw-justified">
                    <ul class="nav">
                      <?php foreach($process as $row){ ?>
                          <li>
                              <a class="nav-link wizard" href="#<?=$row['code']?>">
                                 <?=$row['name']?>
                              </a>
                          </li>
                       <?php } ?>
                    </ul>
                 
                    <div class="tab-content">
                      <?php foreach($process as $row){ ?>
                         <div id="<?=$row['code']?>" class="tab-pane" role="tabpanel">
                            <form class="form-horizontal form-striped was-validated" id="form_a101"  style="min-height: 450px;">
                               <?php if($row['code'] == 'A101'){ ?>
                                <div class="row form-group">
                                    <div class="col-sm-6">
                                        <label>Technician Name</label>
                                        <input class="form-control" id="technician_name" placeholder="Technician Name" required="true" value="<?=(isset($dt_ass['header'][0]->technician_name) ? $dt_ass['header'][0]->technician_name : '')?>" maxlength="100">
                                    </div>
                                    <div class="col-sm-6">
                                        <label>Date</label>
                                        <input type="text" id="date" class="form-control date datetimepicker-input" data-toggle="datetimepicker" value="<?=date('d-m-Y')?>" placeholder="Date" required="true" value="<?=(isset($dt_ass['header'][0]->trx_date) ? $dt_ass['header'][0]->trx_date : '')?>"/>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-sm-6">
                                        <label>Temperature</label>
                                        <div class="input-group mb-0">
                                            <input type="number" id="temperature" class="form-control" placeholder="Temperature" required="true" value="<?=(isset($dt_ass['header'][0]->temperature) ? $dt_ass['header'][0]->temperature : '')?>" pattern="[0-9]+([\.,][0-9]+)?" step="any">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><strong>&#8451;</strong></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label>Humidity</label>
                                        <input type="number" class="form-control" id="humidity" placeholder="Humidity" required="true" value="<?=(isset($dt_ass['header'][0]->humidity) ? $dt_ass['header'][0]->humidity : '')?>" pattern="[0-9]+([\.,][0-9]+)?" step="any">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-sm-6">
                                        <div class="row">
                                           <div class="col-sm-10">
                                                <label>Start Time</label>
                                                <input type="text" id="start_time" class="form-control time datetimepicker-input" data-toggle="datetimepicker" placeholder="Start Time" required="true" value="<?=(isset($dt_ass['header'][0]->start_time) ? $dt_ass['header'][0]->start_time : '')?>"/>
                                           </div>
                                           <div class="col-sm-2">
                                            <label style="color:white">start time</label><br>
                                              <button type="button" class="btn btn-small btn-primary" onclick="get_current_time('initial')">Get</button>
                                           </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label>Finish Time</label>
                                        <input type="text" id="finish_time" class="form-control time datetimepicker-input" data-toggle="datetimepicker" placeholder="Finish Time" required="true" value="<?=(isset($dt_ass['header'][0]->finish_time) ? $dt_ass['header'][0]->finish_time : '')?>"/>
                                    </div>
                                </div>
                                  <?php if(!empty($row['subprocess'])){ ?>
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
                                                 foreach($row['subprocess'] as $key1 => $row1){ ?>
                                                    <tr>
                                                        <td><?=($no+1)?></td>
                                                       <td>
                                                           <?=$row1->name?>
                                                       </td>
                                                       <td>
                                                           <div class="input-group mb-0">
                                                                <input type="number" id="<?=$row1->sub_process_code?>" class="form-control input_<?=$row['code']?>" required="true" pattern="[0-9]+([\.,][0-9]+)?" step="any" value="<?=(isset($dt_ass['detail'][$row1->sub_process_code]) ? $dt_ass['detail'][$row1->sub_process_code] : '')?>">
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
                               <?php } else if($row['code'] == 'A102'){ ?>
                                  <div class="row form-group">
                                     <div class="col-sm-6">
                                        <label>Class/Type</label>
                                           <input class="form-control" id="class" type="text" placeholder="Class/Type" required="true" maxlength="50" value="<?=(isset($dt_ass['header'][0]->class) ? $dt_ass['header'][0]->class : '')?>">
                                     </div>
                                     <div class="col-sm-6">
                                        <label>SN Main Unit</label>
                                        <input class="form-control" type="text" id="sn_main_unit" placeholder="SN Main Unit" required="true" maxlength="50" value="<?=(isset($dt_ass['header'][0]->sn_main_unit) ? $dt_ass['header'][0]->sn_main_unit : '')?>" <?=($is_rework == '1' ? 'disabled' : '')?>>
                                     </div>
                                  </div>
                                  <?php if(!empty($row['subprocess'])){ ?>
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
                                                    foreach($row['subprocess'] as $key1 => $row1){ ?>
                                                        <tr><td><?=($no+1)?></td><td><?=$row1->name?></td><td><input type="text" class="form-control input_<?=$row['code']?>" id="<?=$row1->sub_process_code?>" required="true" maxlength="100" value="<?=(isset($dt_ass['detail'][$row1->sub_process_code]) ? $dt_ass['detail'][$row1->sub_process_code] : '')?>" <?=($is_rework == '1' && (isset($dt_ass['detail'][$row1->sub_process_code]) ? $dt_ass['detail'][$row1->sub_process_code] : '') != '' ? 'disabled' : '')?>></td></tr>
                                                    <?php $no++; } ?>
                                               </tbody>
                                            </table>
                                         </div>
                                      </div>
                                  <?php } ?>
                               <?php } else if($row['code'] == 'A103'){ ?>
                                  <div class="row form-group">
                                     <table class="table table-bordered">
                                        <thead class="thead-dark">
                                           <tr>
                                              <th width="10%">#</th><th width="30%">Description</th><th width="30%">Standar Pemeriksaan</th><th colspan="2" width="30%">Assembling Report Visual Inspection<br><small>(Click cell)</small></th>
                                           </tr>
                                        </thead>
                                        <tbody>
                                           <?php if(!empty($row['subprocess'])){
                                            $no=0;
                                              foreach($row['subprocess'] as $key1 => $row1){ ?>
                                              <tr>
                                                <td>
                                                    <?=($no+1)?>
                                                    <input type="hidden" class="input_<?=$row['code']?>" id="<?=$row1->sub_process_code?>"></td>
                                                 <td><?=$row1->name?></td>
                                                 <td><?=$row1->description?></td>
                                                 <td width="15%" id="tdok_<?=$row1->sub_process_code?>" style="text-align:center;cursor:pointer;" onclick="change_ok('1','<?=$row1->sub_process_code?>');">
                                                    <label>&#10003;</label>
                                                </td>
                                                <td width="15%" id="tdnok_<?=$row1->sub_process_code?>" style="text-align: center;cursor:pointer;" onclick="change_ok('0','<?=$row1->sub_process_code?>');">
                                                    <label>&#215;</label><br>
                                                 </td>
                                              </tr>
                                           <?php $no++; } } ?>
                                        </tbody>
                                     </table>
                                  </div>
                               <?php } else if($row['code'] == 'A104'){ ?>
                                  <div class="row form-group">
                                     <table class="table table-bordered">
                                        <thead class="thead-dark">
                                           <tr>
                                              <th width="10%">#</th><th width="20%">Parameter Pemeriksaan</th><th width="50%">Standar Fungsi</th><th colspan="2" width="20%">Result<br><small>(Click cell)</small></th>
                                           </tr>
                                        </thead>
                                        <tbody>
                                           <?php if(!empty($row['subprocess'])){
                                            $no=0;
                                              foreach($row['subprocess'] as $key1 => $row1){ ?>
                                              <tr>
                                                <td>
                                                    <?=($no+1)?>
                                                    <input type="hidden" class="input_<?=$row['code']?>" id="<?=$row1->sub_process_code?>"></td>
                                                </td>
                                                 <td><?=$row1->name?></td>
                                                 <td><?=$row1->description?></td>
                                                 <td width="10%" id="tdok_<?=$row1->sub_process_code?>" style="text-align: center;cursor:pointer;" onclick="change_ok('1','<?=$row1->sub_process_code?>');">
                                                    <label>&#10003;</label>
                                                </td>
                                                <td width="10%" id="tdnok_<?=$row1->sub_process_code?>" style="text-align: center;cursor:pointer;" onclick="change_ok('0','<?=$row1->sub_process_code?>');">
                                                    <label>&#215;</label><br>
                                                 </td>
                                              </tr>
                                           <?php $no++; } } ?>
                                        </tbody>
                                     </table>
                                  </div>
                               <?php } else if($row['code'] == 'A105'){ ?>
                                <div class="row form-group">
                                    <div class="col-sm-6">
                                        <div class="row">
                                           <div class="col-sm-10">
                                                <label>Start Time</label>
                                                <input type="text" id="endurance_start_time" class="form-control time datetimepicker-input" data-toggle="datetimepicker" placeholder="Start Time"/>
                                           </div>
                                           <div class="col-sm-2">
                                            <label style="color:white">start time</label><br>
                                              <button type="button" class="btn btn-small btn-primary" onclick="get_current_time('endurance')">Get</button>
                                           </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label>Date</label>
                                        <input type="text" id="endurance_date" class="form-control date datetimepicker-input" data-toggle="datetimepicker" value="<?=date('d-m-Y')?>" placeholder="Date"/>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-sm-6">
                                        <label>Endurance Chamber Temperature Setting</label>
                                        <div class="input-group mb-0">
                                            <input type="number" id="endurance_temperature" class="form-control" placeholder="Endurance Chamber Temperature Setting" required="true" pattern="[0-9]+([\.,][0-9]+)?" step="any">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><strong>&#8451;</strong></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label>Duration Setting</label>
                                        <input type="text" value="<?=$data_item[0]->endurance_duration?>" id="duration" disabled class="form-control time datetimepicker-input" data-toggle="datetimepicker" placeholder="Duration"/>
                                    </div>
                                </div>
                               <?php } ?>
                            </form>
                         </div>
                      <?php } ?>
                   </div>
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
    var count_process='<?=$count_process?>';
    var arr_process = <?=json_encode($process);?>;
    var process_simple=[];

    $(function(){
        if(Object.keys(arr_process).length > 0){
            var no = 0;
            $.each(arr_process,function(key,index){
                process_simple[no] = arr_process[key].code;
                no++;
            });
        }

        var btnSaveFinalization = $('<button id="btnSaveFinalization"></button>').html('<i class="fa fa-save"></i> Save Finalization')
                                       .addClass('btn btn-green pull-right')
                                       .on('click', function(){ save_step(process_simple[count_process-1]); });

        $('#smartwizard').smartWizard({
            theme:'arrows',
            selected: 0,
            toolbarSettings: {
                showPreviousButton : false, // To hide Previous Button
                toolbarPosition: 'bottom', // both bottom
                toolbarButtonPosition: 'right',
                toolbarExtraButtons: [btnSaveFinalization]
            }
        });

        $('#smartwizard'). smartWizard("reset");
        $('#btnSaveFinalization').hide();

        $("#smartwizard").on("stepContent", function(e, anchorObject, stepNumber, stepDirection, stepPosition) {
            $('#smartwizard').smartWizard("stepState", [stepNumber-1], "disable");
        });


        <?php if(isset($selectedStep)){ ?>
            $('#smartwizard').smartWizard("goToStep", parseInt('<?=$selectedStep?>'));
            for(var i=0;i< parseInt('<?=$selectedStep?>');i++){
                $('#smartwizard').smartWizard("stepState", [i], "disable");
            }
            if (parseInt('<?=$selectedStep?>') == count_process-1) {
                $('#btnSaveFinalization').show();
                $('.sw-btn-next').hide();
            } else {
                $('#btnSaveFinalization').hide();
                $('.sw-btn-next').show();
            }
        <?php } ?>

        $("#smartwizard").on("leaveStep", function(e, anchorObject, stepNumber, stepDirection, stepPosition) {
            var valid = true;
            var err_step='';
            $.ajax({
                type:"POST",
                url:"<?php echo base_url() ?>index.php/assembling/cek_process",
                data:{
                    id : $('#assemble_id').val(),
                    code : process_simple[stepNumber],
                    menu_code : '<?=$menu_code?>',
                    is_rework : '<?=$is_rework?>',
                    sn_main_unit : '<?=$sn_main_unit?>'
                },
                dataType:"json",
                async:false
            }).done(function(res){
                console.log('cek_process response:', res);
                if(res == '1'){
                    if(process_simple[stepNumber] == 'A101'){
                        if($('#technician_name').val() == ''){
                            err_step = 'Please input technician name';valid = false;
                        } else if($('#date').val() == ''){
                            err_step = 'Please input date';valid = false;
                        } else if($('#start_time').val() == ''){
                           err_step = 'Please input start time';valid = false;
                        } else if($('#finish_time').val() == ''){
                            err_step = 'Please input finish time';valid = false;
                        } else if($('#temperature').val() == ''){
                            err_step = 'Please input temperature';valid = false;
                        } else if($('#humidity').val() == ''){
                           err_step = 'Please input humidity';valid = false;
                        } else if($('#start_time').val() >= $('#finish_time').val()){
                           err_step = 'Finish time must bigger than start time';valid = false;
                        }

                        if(valid){
                            $('.input_'+process_simple[stepNumber]).each(function(){
                                if($(this).val() == ''){
                                    valid = false;
                                    err_step = 'Please complete screwdriver';
                                }
                            });
                        }
                        
                        if(!valid){
                            alert(err_step);return false;
                        } else {
                            save_step(process_simple[stepNumber]);
                            $('#smartwizard').smartWizard("goForward");
                        }
                    } else if(process_simple[stepNumber] == 'A102'){
                        if($('#class').val() == ''){
                            alert('Please input class');return false;
                        } else if($('#sn_main_unit').val() == ''){
                            alert('Please input SN Main Unit');return false;
                        }

                        $('.input_'+process_simple[stepNumber]).each(function(){
                            if($(this).val() == ''){
                                valid = false;
                            }
                        });
                        var err='';
                        if(!valid){
                            alert('Please complete detail');return false;
                        } else {
                            var data_cek=[];
                            $('.input_'+process_simple[stepNumber]).each(function(){
                                data_cek.push($(this).val());
                            });
                            $.ajax({
                                type:"POST",
                                url:"<?php echo base_url() ?>index.php/assembling/cek_sn",
                                data:{
                                    sn_main_unit : $('#sn_main_unit').val(),
                                    is_rework : '<?=$is_rework?>'
                                },
                                dataType:"json",
                                async:false
                            }).done(function(res){
                                if(res.length > 0){
                                    for(var i=0;i<res.length;i++){
                                        err += res[i].sn;
                                    }
                                    valid = false;
                                }
                                if(!valid && err != ''){
                                    alert('Serial number: <strong>'+err+'</strong> already_taken.<br>Please change serial number!');return false;
                                } else {
                                    save_step(process_simple[stepNumber]);
                                    $('#smartwizard').smartWizard("goForward");
                                }
                            }).fail(function(err) {
                                alert('failed cek sn');return false;
                            });
                        }
                    } else if(process_simple[stepNumber] == 'A103'){

                        $('.input_'+process_simple[stepNumber]).each(function(){
                            if($(this).val() == ''){
                                valid = false;
                            }
                        });
                        if(!valid){
                            alert('Please complete all condition');return false;
                        } else {
                            save_step(process_simple[stepNumber]);
                            $('#smartwizard').smartWizard("goForward");
                        }
                    } else if(process_simple[stepNumber] == 'A104'){

                        $('.input_'+process_simple[stepNumber]).each(function(){
                            if($(this).val() == ''){
                                valid = false;
                            }
                        });

                        if(!valid){
                            alert('Please complete all condition');return false;
                        } else {
                            save_step(process_simple[stepNumber]);
                            $('#smartwizard').smartWizard("goForward");
                        }
                    }
                } else {
                    valid = false;
                    alert('Failed. Transaction has been processed');return false;
                }
            }).fail(function(err) {
                alert('Failed save assembling');return false;
            });
            
            if(!valid){
                return false;
            }

            // enable Submit button only on last step
            if (stepNumber == count_process-2) {
                $('#btnSaveFinalization').show();
                $('.sw-btn-next').hide();
            } else {
                $('#btnSaveFinalization').hide();
                $('.sw-btn-next').show();
            }
        });
    });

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

    function save_step(code){
        if(code == 'A101'){
            var data={
                tech_name : $('#technician_name').val(),
                date : $('#date').val(),
                start_time : $('#start_time').val(),
                finish_time : $('#finish_time').val(),
                temperature : $('#temperature').val(),
                humidity : $('#humidity').val(),
                subprocess: []
            }
            $('.input_'+code).each(function(){
                var dt = arr_process[code].subprocess[$(this).attr('id')];
                dt['val'] = $(this).val();
                data.subprocess.push(dt);
            });
        } else if(code == 'A102'){
            var data={
                class : $('#class').val(),
                sn_main_unit : $('#sn_main_unit').val(),
                subprocess :[]
            }
            $('.input_'+code).each(function(){
                var dt = arr_process[code].subprocess[$(this).attr('id')];
                dt['val'] = $(this).val();
                data.subprocess.push(dt);
            });
        } else if(code == 'A103'){
            var data={
                subprocess:[]
            }
            $('.input_'+code).each(function(){
                var dt = arr_process[code].subprocess[$(this).attr('id')];
                dt['val'] = $(this).val();
                data.subprocess.push(dt);
            });
        } else if(code == 'A104'){
            var data={
                subprocess:[]
            }
            $('.input_'+code).each(function(){
                var dt = arr_process[code].subprocess[$(this).attr('id')];
                dt['val'] = $(this).val();
                data.subprocess.push(dt);
            });
        } else if(code == 'A105'){
            if($('#duration').val() == ''){
                alert('Please input duration');return false;
            } else if($('#endurance_temperature').val() == ''){
                alert('Please input endurance chamber temperature setting');return false;
            } else if($('#endurance_date').val() == ''){
                alert('Please input date');return false;
            } else if($('#endurance_start_time').val() == ''){
                alert('Please input start time');return false;
            } else {
                var data={
                    endurance_start_time : $('#endurance_start_time').val(),
                    endurance_date : $('#endurance_date').val(),
                    duration : $('#duration').val(),
                    endurance_temperature : $('#endurance_temperature').val()
                }
            }
        }
        $.ajax({
            type:"POST",
            url:"<?php echo base_url() ?>index.php/assembling/save_step",
            data:{
                id : $('#assemble_id').val(),
                item_id : $('#item_id_hidden').val(),
                data : data,
                code : code,
                menu_code : '<?=$menu_code?>',
                is_rework : '<?=$is_rework?>',
                sn_main_unit : '<?=$sn_main_unit?>'
            },
            dataType:"json",
            success:function (res) {
                if(process_simple[count_process-1] == code && res.length == 0){
                    success('Data saved successfully');
                    var menu_param = '<?=urlencode(base64_encode($menu_code))?>'
                    setTimeout(function(){window.location="<?=base_url()?>index.php/assembling/data_assembling?code="+menu_param },1000);
                } else if(res.length > 0){
                    alert(res);
                }
            }
        });
    }

    function get_current_time(flag){
        var dt = new Date();
        var time = (dt.getHours() < 10 ? '0'+dt.getHours() : dt.getHours()) + ":" + (dt.getMinutes() < 10 ? '0'+dt.getMinutes() : dt.getMinutes()) + ":" + (dt.getSeconds() < 10 ? '0'+dt.getSeconds() : dt.getSeconds());
        if(flag == 'initial'){
            $('#start_time').attr('disabled',true);
            $('#finish_time').attr('disabled',true);
            $('#start_time').val(time);
            var interval = setInterval(function() {
                var momentNow = moment();
                $('#finish_time').val(momentNow.format('HH:mm:ss'));
            }, 100);
        } else {
            $('#endurance_start_time').attr('disabled',true);
            $('#endurance_start_time').val(time);
        }
    }
</script>