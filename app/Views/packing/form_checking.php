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
        <h1 class="m-0">Tool Checking Form</h1>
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
                        <label>Tool Name</label>
                        <input class="form-control" id="tool_name" placeholder="Tool Name" required="true" maxlength="100">
                    </div>
                  </div><hr>
                  <div class="row form-group" id="subprocess_box">
                    <table class="table table-bordered">
                      <thead class="thead-light">
                        <tr>
                          <th rowspan="2" style="text-align:center">#</th><th rowspan="2" style="text-align:center">Kelengkapan</th><th colspan="2" style="text-align:center">Ketersediaan</th><th colspan="2" style="text-align:center">Kondisi</th><th rowspan="2" style="text-align:center">Jumlah</th><th rowspan="2" style="text-align:center">Lot Number</th>
                        </tr>
                        <tr><th style="text-align:center">Ada</th><th style="text-align:center">Tidak<br>Ada</th><th style="text-align:center">OK</th><th style="text-align:center">Tidak<br>OK</th></tr>
                      </thead>
                      <tbody>
                        <?php $no=1;
                        foreach($process['P101']['subprocess'] as $row){ 
                          if(isset($row['det'])){ 
                            foreach($row['det'] as $row1){ ?>
                          <tr class="input_check" id="<?=$row['code'].'_'.$row1['order_no']?>">
                            <td><?=$no?></td><td><?=$row1['measurement_text']?><br><?=$row1['measurement_description']?><br>
                              <input type="hidden" id="sedia_<?=$row['code'].'_'.$row1['order_no']?>" no="<?=$no?>" class="input_checking"><input type="hidden" id="kondisi_<?=$row['code'].'_'.$row1['order_no']?>" class="input_checking" no="<?=$no?>">
                            </td><td style="text-align:center;cursor:pointer" id="sedia_ok_<?=$row['code'].'_'.$row1['order_no']?>" onclick="calculate_result('1','sedia','<?=$row['code'].'_'.$row1['order_no']?>');">&#10003;</td><td style="text-align:center;cursor:pointer" id="sedia_nok_<?=$row['code'].'_'.$row1['order_no']?>" onclick="calculate_result('0','sedia','<?=$row['code'].'_'.$row1['order_no']?>');">&#215;</td><td style="text-align:center;cursor:pointer" onclick="calculate_result('1','kondisi','<?=$row['code'].'_'.$row1['order_no']?>');" id="kondisi_ok_<?=$row['code'].'_'.$row1['order_no']?>">&#10003;</td><td style="text-align:center;cursor:pointer" onclick="calculate_result('0','kondisi','<?=$row['code'].'_'.$row1['order_no']?>');" id="kondisi_nok_<?=$row['code'].'_'.$row1['order_no']?>">&#215;</td><td><input type="number" id="jumlah_<?=$row['code'].'_'.$row1['order_no']?>" class="form-control" required="true"></td><td><input type="text" id="keterangan_<?=$row['code'].'_'.$row1['order_no']?>" class="form-control" required="true" maxlength="50"></td>
                          </tr>
                          <?php $no++; } } ?>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                  <div class="row form-group">
                    <label>Keterangan</label>
                    <textarea rows="5" id="kesimpulan" class="form-control" placeholder="Kesimpulan" required="true" maxlength="500"></textarea>
                  </div>
                  <div class="row form-group" style="float:right">
                    <button class="btn btn-success" type="button" onclick="save_result();"><span class="fa fa-save"></span> Save Changes</button>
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
  var process_head =<?=json_encode($process);?>;
  var process_det=<?=json_encode($process_det);?>;

  $(function(){
    
  });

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
        var arr_res={};
        var data = [];
        $('.input_check').each(function(){
          var arr_id = $(this).attr('id').split('_');
          arr_res[arr_id[0]]={};
          arr_res[arr_id[0]]['process'] = process_head['P101']['subprocess'][arr_id[0]];
          for(var i=0;i<arr_res[arr_id[0]]['process']['det'].length;i++){
            if(arr_res[arr_id[0]]['process']['det'][i].order_no == arr_id[1]){
              arr_res[arr_id[0]]['process']['det'][i].value_1 = $('#sedia_'+$(this).attr('id')).val();
              arr_res[arr_id[0]]['process']['det'][i].value_2 = $('#kondisi_'+$(this).attr('id')).val();
              arr_res[arr_id[0]]['process']['det'][i].value_3 = $('#jumlah_'+$(this).attr('id')).val();
              arr_res[arr_id[0]]['process']['det'][i].value_4 = $('#keterangan_'+$(this).attr('id')).val();
              arr_res[arr_id[0]]['process']['det'][i].conclusion = ($('#sedia_'+$(this).attr('id')).val()*$('#kondisi_'+$(this).attr('id')).val());
              if(($('#sedia_'+$(this).attr('id')).val()*$('#kondisi_'+$(this).attr('id')).val()) == 0){
                valid = false;
              }
            }
          }
        });
        
        if(valid){
          sure(function(){
            $.ajax({
              type:"POST",
              url:"<?php echo base_url() ?>index.php/packing/save_checking",
              dataType:"json",
              data:{
                sn_main_unit : $('#sn_main_unit').val(),
                date : $('#date').val(),
                technician_name : $('#technician_name').val(),
                tool_name : $('#tool_name').val(),
                kesimpulan : $('#kesimpulan').val(),
                menu_code : '<?=$menu_code?>',
                item_id : '<?=$item_id?>',
                code : 'P101',
                det : arr_res
              },
              success:function (res) {
                if(res.length == 0){
                  success('Data saved successfully');
                  var menu_param = '<?=urlencode(base64_encode($menu_code))?>'
                  setTimeout(function(){window.location="<?=base_url()?>index.php/packing/data_checking?code="+menu_param },1000);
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