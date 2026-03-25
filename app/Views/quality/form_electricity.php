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
        <h1 class="m-0">Electricity Safety Test Form</h1>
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
                <form id="electricity_form" class="was-validated">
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
                    <table class="table table-bordered">
                      <thead class="thead-light">
                        <tr>
                          <th>Parameter of Test</th><th>Tolerance</th><th>Value</th><th>QC Pass Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if(isset($process['Q201']['subprocess'])){ 
                          foreach($process['Q201']['subprocess'] as $row){ 
                            if($row['is_has_detail'] == '1' && count($row['det']) > 1){ ?>
                              <tr style="background-color:#cbcfd3"><td colspan="4"><strong><?=$row['name']?></strong></td></tr>
                            <?php }
                            if(isset($row['det'])){
                              foreach($row['det'] as $row1){ ?>
                                <tr><td>&nbsp;&nbsp;&nbsp;<?=$row1['measurement_text']?><input type="hidden" class="conc_result" id="conc_<?=$row['code'].'_'.$row1['order_no']?>" required="true"></td><td><?=$row1['tolerance_text']?></td>
                                  <td>
                                    <div class="input-group mb-0">
                                      <?php if($row1['type'] == 'is_text'){ ?>
                                        <input type="text" id="<?=$row['code'].'_'.$row1['order_no']?>" class="form-control input_elec" onkeyup="calculate_result('<?=$row['code'].'_'.$row1['order_no']?>',1)" required="true">
                                      <?php } else { ?>
                                        <input type="number" id="<?=$row['code'].'_'.$row1['order_no']?>" class="form-control input_elec" onkeyup="calculate_result('<?=$row['code'].'_'.$row1['order_no']?>',0)" required="true" pattern="[0-9]+([\.,][0-9]+)?" step="any">
                                      <?php } ?>
                                      <div class="input-group-prepend">
                                          <span class="input-group-text"><strong><?=$row['unit']?></strong></span>
                                      </div>
                                    </div>
                                  </td><td id="conclusion_<?=$row['code'].'_'.$row1['order_no']?>"></td></tr>
                              <?php }
                            }
                         } 
                        } ?>
                      </tbody>
                    </table>
                  </div>
                  <div class="row form-group" style="float:right">
                    <button class="btn btn-success" type="button" onclick="save_result()"><span class="fa fa-save"></span> Save Changes</button>
                  </div>
                </div>
              <!-- /.card-body -->
              </form>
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

  function calculate_result(code,flag){
    var is_valid='';
    type=process_det[code].type;
    value=process_det[code].tolerance_val;
    $('#conc_'+code).val('');
    $('#conclusion_'+code).css('background-color','#ffffff');
    $('#conclusion_'+code).html('');

    if($('#'+code).val() != ''){
      if(type == 'is_text'){
        if($('#'+code).val() == process_det[code].measurement_description){
          is_valid = 1;
        } else {
          is_valid = 0;
        }
      } else if(type == 'tolerance'){
        if(parseFloat($('#'+code).val()) >= process_det[code].min_tolerance_val && parseFloat($('#'+code).val()) <= process_det[code].max_tolerance_val){
          is_valid = 1;
        } else {
          is_valid = 0;
        }
      } else if(type == 'lessequal'){
        if(parseFloat($('#'+code).val()) <= parseFloat(value)){
          is_valid = 1;
        } else {
          is_valid = 0;
        }
      } else if(type == 'moreequal'){
        if(parseFloat($('#'+code).val()) >= parseFloat(value)){
          is_valid = 1;
        } else {
          is_valid = 0;
        }
      }
    }
    if(is_valid =='1'){
      $('#conclusion_'+code).css('background-color','#73d773');
      $('#conclusion_'+code).html('OK');
      $('#conc_'+code).val('1');
    } else if(is_valid =='0'){
      $('#conclusion_'+code).css('background-color','#d97c73');
      $('#conclusion_'+code).html('TIDAK OK');
      $('#conc_'+code).val('0');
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
    if(validateAll('#electricity_form')){
      var arr_res={};var arr_value=[];
      $('.input_elec').each(function(){
        var arr_id = $(this).attr('id').split('_');
        arr_res[arr_id[0]]={};
        arr_res[arr_id[0]]['process'] = process_head['Q201']['subprocess'][arr_id[0]];
        arr_res[arr_id[0]]['subprocess'] ={};
      });

      $('.input_elec').each(function(){
        var arr_id = $(this).attr('id').split('_');
        arr_value[arr_id[0]+'_'+arr_id[1]]={};
        arr_value[arr_id[0]+'_'+arr_id[1]]['value_1'] = $('#'+arr_id[0]+'_'+arr_id[1]).val();
        arr_value[arr_id[0]+'_'+arr_id[1]]['conclusion'] = $('#conc_'+arr_id[0]+'_'+arr_id[1]).val();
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

      $('.conc_result').each(function(){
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
          url:"<?php echo base_url() ?>index.php/quality/save_electricity",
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
            code : 'Q201',
            det : arr_res
          },
          success:function (res) {
            if(res.length == 0){
              success('Data saved successfully');
              var menu_param = '<?=urlencode(base64_encode($menu_code))?>'
              setTimeout(function(){window.location="<?=base_url()?>index.php/quality/data_electricity?code="+menu_param },1000);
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
</script>