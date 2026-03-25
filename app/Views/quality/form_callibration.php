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
        <h1 class="m-0">Callibration Test Form</h1>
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
                <form id="callibration_form" class="was-validated">
                  <div class="row form-group">
                      <input type="hidden" id="item_id_hidden" value="<?=$det[0]->item_id?>">
                      <div class="col-sm-2"><label>Item Type</label></div>
                      <div class="col-sm-4">: <?=$det[0]->item_type_name?></div>
                      <div class="col-sm-2"><label>Item</label></div>
                      <div class="col-sm-4">: <?=$det[0]->item_name?></div>
                  </div><hr>
                  <div class="row form-group">
                    <div class="col-sm-6">
                        <label>SN Main Unit</label>
                        <input class="form-control" id="sn_main_unit" disabled value="<?=$det[0]->sn_main_unit?>" placeholder="SN Main Unit" required="true">
                    </div>
                    <div class="col-sm-6">
                        <label>Date</label>
                        <input type="text" id="date" class="form-control date datetimepicker-input" data-toggle="datetimepicker" value="<?=date('d-m-Y')?>" placeholder="Date" required="true"/>
                    </div>
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-6">
                        <label>Technician Name</label>
                        <input class="form-control" id="technician_name" placeholder="Technician Name" required="true" maxlength="100">
                    </div>
                    <div class="col-sm-6">
                        <label>Callibrator</label>
                        <select class="form-control form-select" id="callibrator_id" name="callibrator_id" required="true">
                            <?php foreach($callibrator as $row){ ?>
                                <option value="<?=$row->id?>"><?=$row->part_id?> - <?=$row->name?></option>
                            <?php } ?>
                        </select>
                    </div>
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-6">
                        <label>Temperature</label>
                        <div class="input-group mb-0">
                            <input type="number" id="temperature" class="form-control" placeholder="Temperature" required="true" pattern="[0-9]+([\.,][0-9]+)?" step="any">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><strong>&#8451;</strong></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label>Humidity</label>
                        <input type="number" class="form-control" id="humidity" placeholder="Humidity" required="true" pattern="[0-9]+([\.,][0-9]+)?" step="any">
                    </div>
                  </div>
                  <div class="row form-group">
                      <div class="col-sm-6">
                          <div class="row">
                             <div class="col-sm-10">
                                  <label>Start Time</label>
                                  <input type="text" id="start_time" class="form-control time datetimepicker-input" data-toggle="datetimepicker" placeholder="Start Time" required="true"/>
                             </div>
                             <div class="col-sm-2">
                              <label style="color:white">start time</label><br>
                                <button type="button" class="btn btn-small btn-primary" onclick="get_current_time()">Get</button>
                             </div>
                          </div>
                      </div>
                      <div class="col-sm-6">
                          <label>Finish Time</label>
                          <input type="text" id="finish_time" class="form-control time datetimepicker-input" data-toggle="datetimepicker" placeholder="Finish Time" required="true"/>
                      </div>
                  </div><hr>
                  <div class="row form-group" id="subprocess_box">
                    <?php if(isset($process['Q101']['subprocess'])){ 
                      foreach($process['Q101']['subprocess'] as $row){ ?>
                      <div class="callout callout-info" id="info_<?=$row['code']?>" style="width:100%;background-color:lightblue;margin-top:10px">
                        <div class="row">
                          <div class="col-sm-10">
                            <h5><?=$row['name']?></h5>
                          </div>
                          <div class="col-sm-2">
                            <input type="hidden" value="0" id="is_hidden_<?=$row['code']?>">
                            <?php if($row['is_optional']){ ?>
                              <input type="button" class="btn" style="float:right" onclick="remove_subprocess('<?=$row['code']?>')" id="status_show_hide_<?=$row['code']?>" value="Hide">
                            <?php } ?>
                          </div>
                        </div>
                      </div>
                      <table class="table table-bordered" id="table_<?=$row['code']?>">
                        <thead class="thead-light">
                          <tr><th width="15%" style="text-align:center" rowspan="<?=$row['col_no']?>"><?=$row['description']?></th>
                            <?php if($row['code'] == 'Q10110'){ ?>
                              <th width="15%" style="text-align:center" rowspan="<?=$row['col_no']?>">Interval Interbust Standart</th>
                            <?php } else if($row['code'] != 'Q10109'){ ?>
                              <th width="15%" style="text-align:center" rowspan="<?=$row['col_no']?>">Tolerance</th>
                            <?php } ?>
                            <?php for($i=1;$i<=$row['measurement_no'];$i++){ ?>
                              <th style="text-align:center" colspan="<?=$row['col_no']?>"><?=$row["m".$i."_text"]?></th>
                            <?php } ?>
                            <th style="text-align:center" rowspan="<?=$row['col_no']?>">Conclusion</th>
                          </tr>
                          <?php if($row['col_no'] > 1){ ?>
                            <tr>
                              <?php for($l=0;$l<$row['measurement_no'];$l++){
                              for($k=1;$k<=$row['col_no'];$k++){ ?>
                                <th style="text-align:center"><?=$row["input_text".$k]?></th>
                              <?php } 
                              } ?>
                            </tr>
                          <?php } ?>
                        </thead>
                        <tbody>
                          <?php if(isset($row['det'])){
                            foreach($row['det'] as $row1){ ?>
                              <tr><td style="text-align:center"><?=$row1['measurement_text']?>
                                <input type="hidden" class="conc_result conc_ok conc_<?=$row['code']?>" id="conc_<?=$row['code'].'_'.$row1['order_no']?>" code="<?=$row['code'].'_'.$row1['order_no']?>" required="true">
                              </td>
                              <?php if($row['code'] != 'Q10109'){ ?>
                                  <td style="text-align:center"><?=$row1['tolerance_text']?></td>
                              <?php } ?>
                                <?php for($i=1;$i<=$row['measurement_no'];$i++){
                                    for($j=0;$j<$row['col_no'];$j++){ ?>
                                      <td><input id="<?=$row['code'].'_'.$row1['order_no'].'_'.$i.'_'.($j+1)?>" class="form-control input_cal <?=$row['code'].'_'.$row1['order_no']?> <?=$row['code']?>" type="number" pattern="[0-9]+([\.,][0-9]+)?" step="any" onkeyup="calculate_result('<?=$row['code']?>','<?=$row['code'].'_'.$row1['order_no']?>')" required="true"></td>
                                  <?php }
                                } ?>
                                <td id="conclusion_<?=$row['code'].'_'.$row1['order_no']?>"></td>
                              </tr>
                            <?php }
                          } ?>
                        </tbody>
                      </table>
                    <?php } } ?>
                  </div>
                  <div class="row form-group" style="float:right">
                    <button class="btn btn-success" type="button" onclick="save_result()"><span class="fa fa-save"></span> Save Changes</button>
                  </div>
                </form>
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
  var process_det=<?=json_encode($process_det);?>;
  var process_head=<?=json_encode($process);?>;
  $(function(){
  });

  function get_current_time(flag){
    $('#start_time').attr('disabled',true);
    $('#finish_time').attr('disabled',true);
    var dt = new Date();
    var time = (dt.getHours() < 10 ? '0'+dt.getHours() : dt.getHours()) + ":" + (dt.getMinutes() < 10 ? '0'+dt.getMinutes() : dt.getMinutes()) + ":" + (dt.getSeconds() < 10 ? '0'+dt.getSeconds() : dt.getSeconds());
    $('#start_time').val(time);
    var interval = setInterval(function() {
        var momentNow = moment();
        $('#finish_time').val(momentNow.format('HH:mm:ss'));
    }, 100);
  }

  function calculate_result(subprocess_code,code){
    var arr_valid = [];
    $('#conclusion_'+code).css('background-color','#ffffff');
    $('#conclusion_'+code).html('');
    if(process_det[code].type == 'tolerance' && $.inArray(subprocess_code,['Q10103']) == -1){
      $('.'+code).each(function(){
        if($(this).val() != ''){
          if(parseFloat($(this).val()) >= process_det[code].min_tolerance_val && parseFloat($(this).val()) <= process_det[code].max_tolerance_val){
            arr_valid.push('1');
          } else {
            arr_valid.push('0');
          }
        }
      });
    } else if(subprocess_code == 'Q10103'){
      $('.'+code).each(function(){
        var arr_code = $(this).attr('id').split('_');
        if($(this).val() != ''){
          if(arr_code[3] == '1'){
            if(parseFloat($(this).val()) >= process_det[code].min_tolerance_val && parseFloat($(this).val()) <= process_det[code].max_tolerance_val){
              arr_valid.push('1');
            } else {
              arr_valid.push('0');
            }
          } else if(arr_code[3] == '2'){
            if(parseFloat($(this).val()) >= process_det[code].min_tolerance_val2 && parseFloat($(this).val()) <= process_det[code].max_tolerance_val2){
              arr_valid.push('1');
            } else {
              arr_valid.push('0');
            }
          }
        }
      });
    } else if(process_det[code].type == 'similar'){
      var arr_sim=[]; var arr_simcode={};
      $('.'+code).each(function(){
        var arr_code = $(this).attr('id').split('_');
        if($.inArray(arr_code[0]+'_'+arr_code[1]+'_'+arr_code[2],arr_sim) == -1){
          arr_sim.push(arr_code[0]+'_'+arr_code[1]+'_'+arr_code[2]);
          arr_simcode[arr_code[0]+'_'+arr_code[1]+'_'+arr_code[2]] = [];
        }
      });
      $('.'+code).each(function(){
        var arr_code = $(this).attr('id').split('_');
        if($(this).val() != '')
          arr_simcode[arr_code[0]+'_'+arr_code[1]+'_'+arr_code[2]].push($(this).val());
      });
      for(var i in arr_simcode){
        if(arr_simcode[i].length == process_det[code].col_no){
          if(Object.keys($.unique(arr_simcode[i])).length == 1){
            arr_valid.push('1');
          } else {
            arr_valid.push('0');
          }
        }
      }
    } else if(process_det[code].type == 'min_max'){
      $('.'+code).each(function(){
        if($(this).val() != ''){
          if(parseFloat($(this).val()) >= process_det[code].min_value && parseFloat($(this).val()) <= process_det[code].max_value){
            arr_valid.push('1');
          } else {
            arr_valid.push('0');
          }
        }
      });
    }else if(process_det[code].type == 'more'){
      $('.'+code).each(function(){
        if($(this).val() != ''){
          console.log(process_det[code].tolerance_val);
          if(parseFloat($(this).val()) > parseFloat(process_det[code].tolerance_val)){
            arr_valid.push('1');
          } else {
            arr_valid.push('0');
          }
        }
      });
    }
    if(process_det[code].type != 'similar'){
      if((process_det[code].measurement_no*process_det[code].col_no) == arr_valid.length){
        if($.inArray('0',arr_valid) == -1){
          $('#conclusion_'+code).css('background-color','#73d773');
          $('#conclusion_'+code).html('OK');
          $('#conc_'+code).val('1');
        } else if($.inArray('0',arr_valid) != -1){
          $('#conclusion_'+code).css('background-color','#d97c73');
          $('#conclusion_'+code).html('TIDAK OK');
          $('#conc_'+code).val('0');
        }
      } else {
        $('#conclusion_'+code).css('background-color','#ffffff');
        $('#conclusion_'+code).html('');
        $('#conc_'+code).val('');
      }
    } else {
      if((process_det[code].measurement_no) == arr_valid.length){
        if($.inArray('0',arr_valid) == -1){
          $('#conclusion_'+code).css('background-color','#73d773');
          $('#conclusion_'+code).html('OK');
          $('#conc_'+code).val('1');
        } else if($.inArray('0',arr_valid) != -1){
          $('#conclusion_'+code).css('background-color','#d97c73');
          $('#conclusion_'+code).html('TIDAK OK');
          $('#conc_'+code).val('0');
        }
      } else {
        $('#conclusion_'+code).css('background-color','#ffffff');
        $('#conclusion_'+code).html('');
        $('#conc_'+code).val('');
      }
    }
  }

  function save_result(){
    if($('#start_time').val() == ''){
      alert('Please input start time'); return false;
    }
    if($('#end_time').val() == ''){
      alert('Please input end time'); return false;
    }

    if($('#start_time').val() >= $('#finish_time').val()){
     alert('Finish time must bigger than start time'); return false;
    }
    if(validateAll('#callibration_form')){
      var arr_res={};var arr_value=[];
      $('.input_cal').each(function(){
        var arr_id = $(this).attr('id').split('_');
        arr_res[arr_id[0]]={};
        arr_res[arr_id[0]]['process'] = process_head['Q101']['subprocess'][arr_id[0]];
        arr_res[arr_id[0]]['process'].is_hidden = $('#is_hidden_'+arr_id[0]).val();
        arr_res[arr_id[0]]['subprocess'] ={};
      });

      $('.input_cal').each(function(){
        var arr_id = $(this).attr('id').split('_');
        var no=1;
        arr_value[arr_id[0]+'_'+arr_id[1]]={};
        for(var i=1;i<=process_det[arr_id[0]+'_'+arr_id[1]].measurement_no;i++){
          for(var j=1;j<=process_det[arr_id[0]+'_'+arr_id[1]].col_no;j++){
            arr_value[arr_id[0]+'_'+arr_id[1]]['value_'+no] = $('#'+arr_id[0]+'_'+arr_id[1]+'_'+i+'_'+j).val();
            no++;
          }
        }
        arr_value[arr_id[0]+'_'+arr_id[1]]['conclusion'] = ($('#conc_'+arr_id[0]+'_'+arr_id[1]).val() == '' ? 0 : $('#conc_'+arr_id[0]+'_'+arr_id[1]).val());
      });
      for(var key in arr_value){
        var arr_idx=key.split('_');
        for(var key1 in arr_res){
          if(arr_idx[0] == key1){
            arr_res[key1]['subprocess'][key] = $.extend(arr_value[key], process_det[key]);
          }
        }
      }

      var all_result=1;

      $('.conc_result.conc_ok').each(function(){
        all_result = all_result*parseInt($(this).val());
      });

      if(all_result == '1'){
        var text_sure = 'Are you sure that data you input are correct? ';
      } else {
        var text_sure = 'Data you just entered seems <strong>NOT OK</strong>. After submit, this transaction will send to <strong>REWORK PROCESS</strong>.<br><br>Are you sure that data you input are correct? ';
      }

      sure(function(){
        $.ajax({
          type:"POST",
          url:"<?php echo base_url() ?>index.php/quality/save_callibration",
          dataType:"json",
          data:{
            technician_name : $('#technician_name').val(),
            callibrator_id : $('#callibrator_id option:selected').val(),
            temperature : $('#temperature').val(),
            humidity : $('#humidity').val(),
            start_time : $('#start_time').val(),
            finish_time : $('#finish_time').val(),
            menu_code : '<?=$menu_code?>',
            item_id : '<?=$item_id?>',
            sn_main_unit : $('#sn_main_unit').val(),
            date : $('#date').val(),
            code : 'Q101',
            det : arr_res
          },
          success:function (res) {
            if(res.length == 0){
              success('Data saved successfully');
              var menu_param = '<?=urlencode(base64_encode($menu_code))?>'
              setTimeout(function(){window.location="<?=base_url()?>index.php/quality/data_callibration?code="+menu_param },1000);
            } else {
              alert(res);
            }
          }
        });
      }, text_sure);
    } else {
      alert('Please input all data');return false;
    }
  }

  function remove_subprocess(code){
    if($('#status_show_hide_'+code).val() == 'Show'){
      $('#status_show_hide_'+code).val('Hide');
      $('.'+code).attr('required','true');
      $('.'+code).val('');
      $('.conc_'+code).addClass('conc_ok');
      $('#is_hidden_'+code).val(0);
      $('#table_'+code).show();
    } else {
      $('#status_show_hide_'+code).val('Show');
      $('.'+code).removeAttr("required");
      $('.'+code).val('');
      $('.conc_'+code).removeClass('conc_ok');
      $('#is_hidden_'+code).val(1);
      $('#table_'+code).hide();
    }
    
  }
</script>


