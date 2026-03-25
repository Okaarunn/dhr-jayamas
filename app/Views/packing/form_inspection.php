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
        <h1 class="m-0">Finished Product Inspection Form</h1>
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
                    <div class="col-sm-3">
                      <label>Item Type</label>
                    </div>
                    <div class="col-sm-3">
                        : <?=$det[0]->item_type_name?>
                    </div>
                    <div class="col-sm-3">
                      <label>Item</label>
                    </div>
                    <div class="col-sm-3">
                        : <?=$det[0]->item_name?>
                    </div>
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-3">
                      <label>SN Main Unit</label>
                    </div>
                    <div class="col-sm-3">
                      <input type="text" id="sn_main_unit" class="form-control" value="<?=$det[0]->sn_main_unit?>" placeholder="SN Main Unit" required="true" disabled/>
                    </div>
                    <div class="col-sm-3">
                      <label>Tanggal Pemeriksaan</label>
                    </div>
                    <div class="col-sm-3">
                      <input type="text" id="tanggal_pemeriksaan" class="form-control date datetimepicker-input" data-toggle="datetimepicker" value="<?=date('d-m-Y')?>" placeholder="Tanggal Pemeriksaan" required="true"/>
                    </div>
                  </div>
                  <div class="row form-group">
                    <table class="table table-bordered">
                      <thead class="thead-light">
                        <tr><th rowspan="2" width="10%">#</th><th rowspan="2" width="25%">Pemeriksaan</th><th rowspan="2" width="45%">Standard</th><th colspan="2" width="20%" style="text-align:center">Hasil</th></tr>
                        <tr><th>Sesuai</th><th>Tidak Sesuai</th></tr>
                      </thead>
                      <tbody>
                        <?php if(isset($process['P201']['subprocess'])){
                          if(!empty($process['P201']['subprocess'])){
                            foreach($process['P201']['subprocess'] as $row){
                              if(isset($row['det'])){
                                foreach($row['det'] as $key => $row1){ ?>
                                  <tr><td><?=($key+1)?><input type="hidden" id="<?=$row['code'].'_'.$row1['order_no']?>" class="input_inspection" no="<?=($key+1)?>"></td><td><?=$row1['measurement_text']?></td><td><?=$row1['measurement_description']?></td><td style="text-align:center;cursor:pointer" onclick="calculate_result('1','<?=$row['code'].'_'.$row1['order_no']?>');" id="ok_<?=$row['code'].'_'.$row1['order_no']?>">&#10003;</td><td style="text-align:center;cursor:pointer" onclick="calculate_result('0','<?=$row['code'].'_'.$row1['order_no']?>');" id="nok_<?=$row['code'].'_'.$row1['order_no']?>">&#215;</td></tr>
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
                    <textarea rows="5" id="kesimpulan" class="form-control" placeholder="Kesimpulan" required="true" maxlength="500"></textarea>
                  </div>
                  <div class="row form-group" style="float:right">
                    <button class="btn btn-success" type="button" onclick="save_result();"><span class="fa fa-save"></span> Save Changes</button>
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
  var process_head =<?=json_encode($process);?>;
  var process_det=<?=json_encode($process_det);?>;

  $(function(){

  });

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
        var arr_res={};
        var data = [];
        $('.input_inspection').each(function(){
          var arr_id = $(this).attr('id').split('_');
          arr_res[arr_id[0]]={};
          arr_res[arr_id[0]]['process'] = process_head['P201']['subprocess'][arr_id[0]];
          for(var i=0;i<arr_res[arr_id[0]]['process']['det'].length;i++){
            if(arr_res[arr_id[0]]['process']['det'][i].order_no == arr_id[1]){
              arr_res[arr_id[0]]['process']['det'][i].value_1 = $('#'+$(this).attr('id')).val();
              arr_res[arr_id[0]]['process']['det'][i].conclusion = $('#'+$(this).attr('id')).val();
              if($('#'+$(this).attr('id')).val() == 0){
                valid = false;
              }
            }
          }
        });
        
        if(valid){
          sure(function(){
            $.ajax({
              type:"POST",
              url:"<?php echo base_url() ?>index.php/packing/save_inspection",
              dataType:"json",
              data:{
                item_id : '<?=$item_id?>',
                sn_main_unit : $('#sn_main_unit').val(),
                tanggal_pemeriksaan : $('#tanggal_pemeriksaan').val(),
                menu_code : '<?=$menu_code?>',
                code : 'P201',
                det : arr_res,
                kesimpulan : $('#kesimpulan').val()
              },
              success:function (res) {
                if(res.length == 0){
                  success('Data saved successfully');
                  var menu_param = '<?=urlencode(base64_encode($menu_code))?>'
                  setTimeout(function(){window.location="<?=base_url()?>index.php/packing/data_inspection?code="+menu_param },1000);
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