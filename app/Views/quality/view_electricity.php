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
        <h1 class="m-0">Electricity Data <?=$header[0]->sn_main_unit?></h1>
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
                      <input type="hidden" id="id" value="<?=$id?>">
                      <div class="col-sm-2"><label>Item Type</label></div>
                      <div class="col-sm-4">: <?=$header[0]->item_type_name?></div>
                      <div class="col-sm-2"><label>Item</label></div>
                      <div class="col-sm-4">: <?=$header[0]->item_name?></div>
                  </div><hr>
                  <div class="row form-group">
                    <div class="col-sm-12">
                      <label>Transaction No.</label>
                      <input class="form-control" id="trx_no" disabled value="<?=$header[0]->trx_no?>" placeholder="Transaction No." required="true">
                    </div>
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-6">
                        <label>SN Main Unit</label>
                        <input class="form-control" id="sn_main_unit" disabled value="<?=$header[0]->sn_main_unit?>" placeholder="SN Main Unit" required="true">
                    </div>
                    <div class="col-sm-6">
                        <label>Date</label>
                        <input type="text" id="date" class="form-control date datetimepicker-input" data-toggle="datetimepicker" value="<?=date('d-m-Y',strtotime($header[0]->trx_date))?>" placeholder="Date" required="true" <?=($flag == 'view' ? 'disabled' : '')?>/>
                    </div>
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-6">
                        <label>Technician Name</label>
                        <input class="form-control" id="technician_name" placeholder="Technician Name" required="true" value="<?=(isset($header[0]->technician_name) ? $header[0]->technician_name : '')?>" <?=($flag == 'view' ? 'disabled' : '')?>>
                    </div>
                    <div class="col-sm-6">
                        <label>Callibrator</label>
                        <select class="form-control form-select" id="callibrator_id" name="callibrator_id" required="true" <?=($flag == 'view' ? 'disabled' : '')?>>
                            <?php foreach($callibrator as $row){ ?>
                                <option value="<?=$row->id?>" <?=(isset($header[0]->callibrator_id) && $header[0]->callibrator_id == $row->id ? 'selected' : '')?>><?=$row->part_id?> - <?=$row->name?></option>
                            <?php } ?>
                        </select>
                    </div>
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-6">
                        <label>Temperature</label>
                        <div class="input-group mb-0">
                            <input type="number" id="temperature" class="form-control" placeholder="Temperature" required="true" pattern="[0-9]+([\.,][0-9]+)?" step="any" value="<?=(isset($header[0]->temperature) ? $header[0]->temperature : '')?>" <?=($flag == 'view' ? 'disabled' : '')?>>
                            <div class="input-group-prepend">
                                <span class="input-group-text"><strong>&#8451;</strong></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label>Humidity</label>
                        <input type="number" class="form-control" id="humidity" placeholder="Humidity" required="true" pattern="[0-9]+([\.,][0-9]+)?" step="any" value="<?=(isset($header[0]->humidity) ? $header[0]->humidity : '')?>" <?=($flag == 'view' ? 'disabled' : '')?>>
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
                  </div><hr>
                  <div class="row form-group" id="subprocess_box">
                    <table class="table table-bordered">
                      <thead class="thead-light">
                        <tr>
                          <th>Parameter of Test</th><th>Tolerance</th><th>Value</th><th>QC Pass Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if(isset($process)){ 
                          foreach($process as $row){ 
                            if($row->is_has_detail == '1' && count($row->det) > 1){ ?>
                              <tr style="background-color:#cbcfd3"><td colspan="4"><strong><?=$row->name?></strong></td></tr>
                            <?php }
                            if(isset($row->det)){
                              foreach($row->det as $row1){ ?>
                                <tr><td>&nbsp;&nbsp;&nbsp;<?=$row1->measurement_text?><input type="hidden" class="conc_result" id="conc_<?=$row->sub_process_code.'_'.$row1->order_no?>" required="true" value="<?=$row1->is_ok?>"></td><td><?=$row1->tolerance_text?></td>
                                  <td>
                                    <div class="input-group mb-0">
                                      <input type="number" id="<?=$row->sub_process_code.'_'.$row1->order_no?>" class="form-control input_elec" <?=($flag == 'view' ? '' : 'onkeyup="calculate_result(\''.$row->sub_process_code.'_'.$row1->order_no.'\');"')?> required="true" pattern="[0-9]+([\.,][0-9]+)?" step="any" value="<?=$row1->value_1?>" <?=($flag == 'view' ? 'disabled' : '')?>>
                                      <div class="input-group-prepend">
                                          <span class="input-group-text"><strong><?=$row->unit?></strong></span>
                                      </div>
                                    </div>
                                  </td><td id="conclusion_<?=$row->sub_process_code.'_'.$row1->order_no?>" style="background-color:<?=($row1->is_ok == '1' ? '#73d773' : '#d97c73')?>"><?=($row1->is_ok == '1' ? 'OK' : 'TIDAK OK')?></td></tr>
                              <?php }
                            }
                         } 
                        } ?>
                      </tbody>
                    </table>
                  </div>
                   <div class="row form-group" style="float:right">
                    <?php if($flag == 'view'){ ?>
                      <a href="<?=base_url()?>index.php/quality/data_electricity?code=<?=$menu_code?>" class="btn btn-secondary" style="float:right"><span class="fa fa-arrow-circle-left"></span> Back to list</a>&nbsp;
                    <?php } else { ?>
                      <a href="<?=base_url()?>index.php/other/edit_other?code=<?=$menu_code?>" class="btn btn-secondary" style="float:right"><span class="fa fa-arrow-circle-left"></span> Back to list</a>&nbsp;
                    <?php } ?>
                    <?php if($flag == 'edit'){ ?>
                      <button class="btn btn-success" type="button" onclick="save_result()"><span class="fa fa-save"></span> Save Changes</button>
                    <?php } ?>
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
  <?php if($flag =='edit'){ ?>
    var process_det=<?=json_encode($process_det1);?>;
    var process_head=<?=json_encode($process1);?>;
  <?php } ?>

  $(function(){
    
  });

  function calculate_result(code){
    var is_valid='';
    type=process_det[code].type;
    value=process_det[code].tolerance_val;
    $('#conc_'+code).val('');
    $('#conclusion_'+code).css('background-color','#ffffff');
    $('#conclusion_'+code).html('');

    if($('#'+code).val() != ''){
      if(type == 'tolerance'){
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
    if(validateAll('#electricity_form')){
      var arr_res=[];
      $('.input_elec').each(function(){
        var arr_id = $(this).attr('id').split('_');
        arr_res.push({
          'sub_process_code' : arr_id[0],
          'order_no' : arr_id[1],
          'value_1' : $('#'+arr_id[0]+'_'+arr_id[1]).val(),
          'conclusion' : $('#conc_'+arr_id[0]+'_'+arr_id[1]).val()
        });
      });

      var all_result=1;

      $('.conc_result').each(function(){
        all_result = all_result*parseInt($(this).val());
      });

      if(all_result == '1'){
        var text_sure = 'Are you sure that data you input are correct? ';
      } else {
        var text_sure = 'Data you just entered seems <strong>NOT OK</strong>.<br><br>Are you sure that data you input are correct? ';
      }

      sure(function(){
        $.ajax({
          type:"POST",
          url:"<?php echo base_url() ?>index.php/other/save_edit_other",
          dataType:"json",
          data:{
            id : '<?=$id?>',
            date : $('#date').val(),
            technician_name : $('#technician_name').val(),
            callibrator_id : $('#callibrator_id option:selected').val(),
            temperature : $('#temperature').val(),
            humidity : $('#humidity').val(),
            process_code : '<?=$header[0]->process_code?>',
            det : arr_res
          },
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
      }, text_sure);
    } else {
      alert('Please input all data');return false;
    }
  }
</script>