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
        <h1 class="m-0">Tool Checking <?=$header[0]->sn_main_unit?></h1>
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
                <form id="checking_form" class="was-validated">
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
                        <label>Tool Name</label>
                        <input class="form-control" id="tool_name" placeholder="Tool Name" required="true" value="<?=(isset($header[0]->tool_name) ? $header[0]->tool_name : '')?>"  <?=($flag == 'view' ? 'disabled' : '')?>>
                    </div>
                  </div><hr>
                  <div class="row form-group" id="subprocess_box">
                    <table class="table table-bordered">
                      <thead class="thead-light">
                        <tr>
                          <th rowspan="2" style="text-align:center">#</th><th rowspan="2" style="text-align:center">Kelengkapan</th><th colspan="2" style="text-align:center">Ketersediaan</th><th colspan="2" style="text-align:center">Kondisi</th><th rowspan="2" style="text-align:center">Jumlah</th><th rowspan="2" style="text-align:center">Keterangan</th>
                        </tr>
                        <tr><th style="text-align:center">Ada</th><th style="text-align:center">Tidak<br>Ada</th><th style="text-align:center">OK</th><th style="text-align:center">Tidak<br>OK</th></tr>
                      </thead>
                      <tbody>
                        <?php $no=1;
                        foreach($process as $row){ 
                          if(isset($row->det)){ 
                            foreach($row->det as $row1){ ?>
                          <tr class="input_check" id="<?=$row->sub_process_code.'_'.$row1->order_no?>">
                            <td><?=$no?></td><td><?=$row1->measurement_text?><br><?=$row1->measurement_description?><br>
                              <input type="hidden" id="sedia_<?=$row->sub_process_code.'_'.$row1->order_no?>" no="<?=$no?>" class="input_checking" value="<?=$row1->value_1?>"><input type="hidden" id="kondisi_<?=$row->sub_process_code.'_'.$row1->order_no?>" class="input_checking" no="<?=$no?>" value="<?=$row1->value_2?>">
                            </td><td style="text-align:center;cursor:pointer;background-color:<?=$row1->value_1=='1' ? '#73d773' : ''?>" id="sedia_ok_<?=$row->sub_process_code.'_'.$row1->order_no?>" <?=($flag == 'view' ? '' : 'onclick="calculate_result(\'1\',\'sedia\',\''.$row->sub_process_code.'_'.$row1->order_no.'\');"')?>>&#10003;</td><td style="text-align:center;cursor:pointer;background-color:<?=$row1->value_1=='0' ? '#d97c73' : ''?>" id="sedia_nok_<?=$row->sub_process_code.'_'.$row1->order_no?>" <?=($flag == 'view' ? '' : 'onclick="calculate_result(\'0\',\'sedia\',\''.$row->sub_process_code.'_'.$row1->order_no.'\');"')?>>&#215;</td><td style="text-align:center;cursor:pointer;background-color:<?=$row1->value_2=='1' ? '#73d773' : ''?>" <?=($flag == 'view' ? '' : 'onclick="calculate_result(\'1\',\'kondisi\',\''.$row->sub_process_code.'_'.$row1->order_no.'\');"')?> id="kondisi_ok_<?=$row->sub_process_code.'_'.$row1->order_no?>">&#10003;</td><td style="text-align:center;cursor:pointer;background-color:<?=$row1->value_2=='0' ? '#d97c73' : ''?>" <?=($flag == 'view' ? '' : 'onclick="calculate_result(\'0\',\'kondisi\',\''.$row->sub_process_code.'_'.$row1->order_no.'\');"')?> id="kondisi_nok_<?=$row->sub_process_code.'_'.$row1->order_no?>">&#215;</td><td><input type="number" id="jumlah_<?=$row->sub_process_code.'_'.$row1->order_no?>" class="form-control" required="true" value="<?=$row1->value_3?>"  <?=($flag == 'view' ? 'disabled' : '')?>></td><td><input type="text" id="keterangan_<?=$row->sub_process_code.'_'.$row1->order_no?>" class="form-control" required="true" value="<?=$row1->value_4?>"  <?=($flag == 'view' ? 'disabled' : '')?>></td>
                          </tr>
                          <?php $no++; } } ?>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                  <div class="row form-group">
                    <label>Keterangan</label>
                    <textarea rows="5" id="kesimpulan" class="form-control" placeholder="Kesimpulan" required="true"  <?=($flag == 'view' ? 'disabled' : '')?>><?=$header[0]->conclusion_text?></textarea>
                  </div>
                  <div class="row form-group" style="float:right">
                    <?php if($flag == 'view'){ ?>
                      <a href="<?=base_url()?>index.php/packing/data_checking?code=<?=$menu_code?>" class="btn btn-secondary" style="float:right"><span class="fa fa-arrow-circle-left"></span> Back to list</a>&nbsp;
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

  function calculate_result(flag,trx,code){
    $('#'+trx+'_ok_'+code).css('background-color','#ffffff');
    $('#'+trx+'_nok_'+code).css('background-color','#ffffff');
    var valid = flag;
    if(valid == '1'){
      $('#'+trx+'_ok_'+code).css('background-color','#73d773');
    } else {
      $('#'+trx+'_nok_'+code).css('background-color','#d97c73');
    }
    $('#'+trx+'_'+code).val(flag);
  }

  function save_result(){
    var valid = true;
    var err=[];
    $('.input_checking').each(function(){
      if($(this).val() == ''){
        err.push($(this).attr('no'));
      }
    });
    if(err.length <= 0){
      if(validateAll('#checking_form')){
        var arr_res=[];
        var data = [];
        $('.input_check').each(function(){
          var arr_id = $(this).attr('id').split('_');
          arr_res.push({
            'sub_process_code' : arr_id[0],
            'order_no' : arr_id[1],
            'value_1' : $('#sedia_'+$(this).attr('id')).val(),
            'value_2' : $('#kondisi_'+$(this).attr('id')).val(),
            'value_3' : $('#jumlah_'+$(this).attr('id')).val(),
            'value_4' : $('#keterangan_'+$(this).attr('id')).val(),
            'conclusion' : ($('#sedia_'+$(this).attr('id')).val()*$('#kondisi_'+$(this).attr('id')).val())
          });
          if(($('#sedia_'+$(this).attr('id')).val()*$('#kondisi_'+$(this).attr('id')).val()) == 0){
            valid = false;
          }
        });
        
        if(valid){
          sure(function(){
            $.ajax({
              type:"POST",
              url:"<?php echo base_url() ?>index.php/other/save_edit_other",
              dataType:"json",
              data:{
                id : '<?=$id?>',
                date : $('#date').val(),
                technician_name : $('#technician_name').val(),
                tool_name : $('#tool_name').val(),
                kesimpulan : $('#kesimpulan').val(),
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
          },"Are you sure that data you input are correct? ");
        } else {
          alert("You can't save this transaction because some part is NOT OK");return false;
        }
      } else{
        alert('Please input all data');return false;
      }
    } else {
      alert('Please input data for number : <br>'+$.unique(err));
    }
  }
</script>