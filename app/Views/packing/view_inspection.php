<div class="container-fluid">
  <div class="content-header">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Inspection Data <?=$header[0]->sn_main_unit?></h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
      </div><!-- /.col -->
    </div>
  </div>
  <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-default">
              <div class="card-body">
                <form id="inspection_form" class="was-validated">
                  <div class="row form-group">
                    <input type="hidden" id="id" value="<?=$id?>">
                      <div class="col-sm-2"><label>Item Type</label></div>
                      <div class="col-sm-4">: <?=$header[0]->item_type_name?></div>
                      <div class="col-sm-2"><label>Item</label></div>
                      <div class="col-sm-4">: <?=$header[0]->item_name?></div>
                  </div>
                  <div class="row form-group">
                      <div class="col-sm-2">
                        <label>Transaction No.</label>
                      </div>
                      <div class="col-sm-10">
                        <input class="form-control" id="trx_no" disabled value="<?=$header[0]->trx_no?>" placeholder="Transaction No." required="true">
                      </div>
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-2">
                      <label>SN Main Unit</label>
                    </div>
                    <div class="col-sm-4">
                      <input type="text" id="sn_main_unit" class="form-control" value="<?=$header[0]->sn_main_unit?>" placeholder="SN Main Unit" required="true" disabled/>
                    </div>
                    <div class="col-sm-2">
                      <label>Tanggal Pemeriksaan</label>
                    </div>
                    <div class="col-sm-4">
                      <input type="text" id="tanggal_pemeriksaan" class="form-control date datetimepicker-input" data-toggle="datetimepicker" value="<?=date('d-m-Y',strtotime($header[0]->trx_date))?>" placeholder="Tanggal Pemeriksaan" required="true" <?=($flag == 'view' ? 'disabled' : '')?>/>
                    </div>
                  </div>
                  <div class="row form-group">
                    <table class="table table-bordered">
                      <thead class="thead-light">
                        <tr><th rowspan="2" width="10%">#</th><th rowspan="2" width="25%">Pemeriksaan</th><th rowspan="2" width="45%">Standard</th><th colspan="2" width="20%" style="text-align:center">Hasil</th></tr>
                        <tr><th>Sesuai</th><th>Tidak Sesuai</th></tr>
                      </thead>
                      <tbody>
                        <?php if(isset($process)){
                          if(!empty($process)){
                            foreach($process as $row){
                              if(isset($row->det)){
                                foreach($row->det as $key => $row1){ ?>
                                  <tr><td><?=($key+1)?><input type="hidden" id="<?=$row->sub_process_code.'_'.$row1->order_no?>" class="input_inspection" no="<?=($key+1)?>" value="<?=$row1->value_1?>"></td><td><?=$row1->measurement_text?></td><td><?=$row1->measurement_description?></td><td style="text-align:center;cursor:pointer;background-color:<?=$row1->value_1=='1' ? '#73d773' : ''?>" <?=($flag == 'view' ? '' : 'onclick="calculate_result(\'1\',\''.$row->sub_process_code.'_'.$row1->order_no.'\');"')?> id="ok_<?=$row->sub_process_code.'_'.$row1->order_no?>">&#10003;</td><td style="text-align:center;cursor:pointer;background-color:<?=$row1->value_1=='0' ? '#d97c73' : ''?>" <?=($flag == 'view' ? '' : 'onclick="calculate_result(\'0\',\''.$row->sub_process_code.'_'.$row1->order_no.'\');"')?> id="nok_<?=$row->sub_process_code.'_'.$row1->order_no?>">&#215;</td></tr>
                                <?php }
                              }
                            }
                          }
                        } ?>
                      </tbody>
                    </table>
                  </div>
                  <div class="row form-group">
                    <label>Kesimpulan</label>
                    <textarea rows="5" id="kesimpulan" class="form-control" placeholder="Kesimpulan" required="true"  <?=($flag == 'view' ? 'disabled' : '')?>><?=$header[0]->conclusion_text?></textarea>
                  </div>
                  <div class="row form-group" style="float:right">
                    <?php if($flag == 'view'){ ?>
                      <a href="<?=base_url()?>index.php/packing/data_inspection?code=<?=$menu_code?>" class="btn btn-secondary" style="float:right"><span class="fa fa-arrow-circle-left"></span> Back to list</a>&nbsp;
                    <?php } else { ?>
                        <a href="<?=base_url()?>index.php/other/edit_other?code=<?=$menu_code?>" class="btn btn-secondary" style="float:right"><span class="fa fa-arrow-circle-left"></span> Back to list</a>&nbsp;
                    <?php } ?>
                    <?php if($flag == 'edit'){ ?>
                      <button class="btn btn-success" type="button" onclick="save_result()"><span class="fa fa-save"></span> Save Changes</button>
                    <?php } ?>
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
  <?php if($flag =='edit'){ ?>
    var process_head =<?=json_encode($process1);?>;
    var process_det=<?=json_encode($process_det1);?>;
  <?php } ?>

  function calculate_result(flag,code){
    $('#ok_'+code).css('background-color','#ffffff');
    $('#nok_'+code).css('background-color','#ffffff');
    var valid = flag;
    if(valid == '1'){
      $('#ok_'+code).css('background-color','#73d773');
    } else {
      $('#nok_'+code).css('background-color','#d97c73');
    }
    $('#'+code).val(flag);
  }

  function save_result(){
    var valid= true;
    var err=[];
    $('.input_inspection').each(function(){
      if($(this).val() == ''){
        err.push($(this).attr('no'));
      }
    });
    if(err.length <= 0){
      if(validateAll('#inspection_form')){
        var arr_res=[];
        var data = [];
        $('.input_inspection').each(function(){
          var arr_id = $(this).attr('id').split('_');
          arr_res.push({
            'sub_process_code' : arr_id[0],
            'order_no' : arr_id[1],
            'value_1' : $('#'+$(this).attr('id')).val(),
            'conclusion' : $('#'+$(this).attr('id')).val()
          });
          if($('#'+$(this).attr('id')).val() == 0){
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
                date : $('#tanggal_pemeriksaan').val(),
                process_code : '<?=$header[0]->process_code?>',
                det : arr_res,
                kesimpulan : $('#kesimpulan').val()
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