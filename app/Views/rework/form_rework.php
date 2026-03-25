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
        <h1 class="m-0">Rework Process Form</h1>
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
                <form id="rework_form" class="was-validated" method="POST" enctype="multipart/form-data">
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
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-6">
                        <label>Arrival Date</label>
                        <input type="text" id="arrival_date" class="form-control date datetimepicker-input" data-toggle="datetimepicker" value="<?=date('d-m-Y')?>" placeholder="Arrival Date" required="true"/>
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
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-6">
                        <label>Temperature</label>
                        <div class="input-group mb-0">
                            <input type="number" id="temperature" class="form-control" placeholder="Temperature" required="true">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><strong>&#8451;</strong></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label>Humidity</label>
                        <input type="number" class="form-control" id="humidity" placeholder="Humidity" required="true">
                    </div>
                  </div>
                  <div class="row form-group">
                  	<table class="table table-bordered">
	                      <thead class="thead-dark">
	                        <tr>
	                          <th>#</th><th>Name</th><th>Old Serial Number</th><th>New Serial Number</th>
	                        </tr>
	                      </thead>
	                      <tbody>
	                      	<?php if(!empty($data_part)){ 
	                      		foreach($data_part as $key => $row){ ?>
	                      			<tr><td><?=($key+1)?></td><td><?=$row->name?></td>
                                <?php if(isset($is_unknown)){ ?>
                                  <td><input type="text" class="form-control" id="old_<?=$row->id?>" placeholder="Old Serial Number" maxlength="100"></td>
                                <?php } else { ?>
                                  <td><?=$row->value?></td>
                                <?php } ?>
                                <td><input type="text" class="form-control part_sn" oldvalue="<?=$row->value?>" id="<?=$row->id?>" placeholder="New Serial Number" maxlength="100"></td>
                              </tr>
	                      		<?php } ?>
	                      	<?php } ?>
	                      </tbody>
                  	</table>
                  </div>
                  <div class="row form-group">
                  	<div class="col-sm-6">
	                    <label>Analisa atau Penyebab Kerusakan</label>
	                    <textarea rows="5" id="analisa" class="form-control" placeholder="Analisa atau Penyebab Kerusakan" required="true" maxlength="500"></textarea>
  	                </div>
  	                <div class="col-sm-6">
  	                	<label>Tindakan Penyelesaian</label>
                      	<textarea rows="5" id="tindakan" class="form-control" placeholder="Tindakan Penyelesaian" required="true" maxlength="500"></textarea>
  	                </div>
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-6">
                      <label>Upload Photo</label>
                    </div>
                    <div class="row col-sm-12">
                      <div class="col-sm-4">
                        <input type="button" class="btn btn-secondary" value="Upload Photo 1" onclick="$('#foto_id1').trigger('click')">&nbsp;<input type="button" class="btn btn-danger" id="reset_foto_id1" value="X" onclick="reset_photo('foto_id1');" style="display:none">
                        <input type="file" class="custom-file-input fotos" id="foto_id1" name='foto_id1' accept="image/png, image/jpeg" style="display:none">
                        <br><br>
                        <img src="<?=base_url('assets/img/blank.jpeg')?>" class='img-fluid' style="max-width:50%;height:auto" id='preview_foto_id1'>
                      </div>
                      <div class="col-sm-4">
                        <input type="button" class="btn btn-secondary" onclick="$('#foto_id2').trigger('click');" value="Upload Photo 2">&nbsp;<input type="button" class="btn btn-danger" id="reset_foto_id2" value="X" onclick="reset_photo('foto_id2');" style="display:none">
                        <input type="file" class="custom-file-input fotos" id="foto_id2" name='foto_id2' accept="image/png, image/jpeg" style="display:none">
                        <br><br>
                        <img src="<?=base_url('assets/img/blank.jpeg')?>" class='img-fluid' style="max-width:50%;height:auto" id='preview_foto_id2'>
                      </div>
                      <div class="col-sm-4">
                        <input type="button" class="btn btn-secondary" onclick="$('#foto_id3').trigger('click');" value="Upload Photo 3">&nbsp;<input type="button" class="btn btn-danger" id="reset_foto_id3" value="X" onclick="reset_photo('foto_id3');" style="display:none">
                        <input type="file" class="custom-file-input fotos" id="foto_id3" name='foto_id3' accept="image/png, image/jpeg" style="display:none">
                        <br><br>
                        <img src="<?=base_url('assets/img/blank.jpeg')?>" class='img-fluid' style="max-width:50%;height:auto" id='preview_foto_id3'>
                      </div>
                    </div>
                  </div>
                  <div class="row form-group">
                    <label>Kembalikan proses ke</label>
                    <select class="form-control form-select" id="process_id" name="process_id" required="true">
                    	<option value="" disabled selected>- Pilih Proses -</option>
                        <option value="A1">Assembling</option>
                        <option value="Q">QC Checking</option>
                        <option value="P1">Tool Checking</option>
                        <option value="P2">Finished Inspection</option>
                    </select>
                  </div>
                  <div class="row form-group" style="float:right">
                    <button class="btn btn-success" type="submit"><span class="fa fa-save"></span> Save Changes</button>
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
	var ass_part = <?=json_encode($data_part);?>;
	var process_simple={};

	$(function(){
		if(Object.keys(ass_part).length > 0){
            $.each(ass_part,function(key,index){
                process_simple[ass_part[key].id] = ass_part[key];
                process_simple[ass_part[key].id].new_value = '';
            });
        }
	});

  $('#rework_form').submit(function(e){
    e.preventDefault();
    var is_unknown=0;
    if(validateAll('#rework_form')){
      $('.part_sn').each(function(){
        <?php if(isset($is_unknown)){ ?>
          is_unknown=1;
          process_simple[$(this).attr('id')].value = $('#old_'+$(this).attr('id')).val();
          process_simple[$(this).attr('id')].new_value = ($(this).val() == '' ? $('#old_'+$(this).attr('id')).val() : $(this).val());
        <?php } else { ?>
          process_simple[$(this).attr('id')].new_value = ($(this).val() == '' ? $(this).attr('oldvalue') : $(this).val());
        <?php } ?>
      });

      var fd = new FormData(this);
      fd.append('technician_name',$('#technician_name').val());
      fd.append('tool_name',$('#tool_name').val());
      fd.append('temperature',$('#temperature').val());
      fd.append('humidity',$('#humidity').val());
      fd.append('foto_id1',$('#foto_id1')[0].files[0]);
      fd.append('foto_id2',$('#foto_id2')[0].files[0]);
      fd.append('foto_id3',$('#foto_id3')[0].files[0]);
      fd.append('analisa',$('#analisa').val());
      fd.append('tindakan',$('#tindakan').val());
      fd.append('det',JSON.stringify(process_simple));
      fd.append('menu_code','<?=$menu_code?>');
      fd.append('item_id','<?=$item_id?>');
      fd.append('sn_main_unit',$('#sn_main_unit').val());
      fd.append('date',$('#date').val());
      fd.append('arrival_date',$('#arrival_date').val());
      fd.append('code','R101');
      fd.append('is_unknown',is_unknown);

      sure(function(){
        $.ajax({
          method:"POST",
          url:"<?php echo base_url() ?>index.php/rework/save_rework",    
          data: fd,
          cache: false,
          contentType: false,
          processData: false,   
          success: function(data){                 
            if(data== '[]'){
              success('Data saved successfully');
              var menu_param = '<?=urlencode(base64_encode($menu_code))?>'
              setTimeout(function(){window.location="<?=base_url()?>index.php/rework/data_rework?code="+menu_param },1000);
            } else {
              alert(data);
            }
          },
          error: function(xhr, status, error) {
            alert(xhr.responseText);
          }  
        });
      }, "Are you sure that data you input are correct? ");
    } else {
      const invalid_input = $('#rework_form .form-control:invalid');
      setTimeout(function() {invalid_input.first().focus();}, 300);
    }
  });


  $(".fotos").change(function() {
    readURL(this);
    $('#reset_'+$(this).attr('id')).show();
  });

  function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function(e) {
          $('#preview_'+$(input).attr('id')).attr('src', e.target.result);
        }
      reader.readAsDataURL(input.files[0]); // convert to base64 string
    }
  }

  function reset_photo(id){
    $('#'+id).val('');
    $('#preview_'+id).attr('src', '<?=base_url('assets/img/blank.jpeg')?>');
    $('#reset_'+id).hide();
  }

  // function save_result(){
  // 	if(validateAll('#rework_form')){
	 //  	$('.part_sn').each(function(){
	 //  		<?php if(isset($is_unknown)){ ?>
    //       process_simple[$(this).attr('id')].value = $('#old_'+$(this).attr('id')).val();
  //         process_simple[$(this).attr('id')].new_value = ($(this).val() == '' ? $('#old_'+$(this).attr('id')).val() : $(this).val());
  //       <?php } else { ?>
  //         process_simple[$(this).attr('id')].new_value = ($(this).val() == '' ? $(this).attr('oldvalue') : $(this).val());
  //       <?php } ?>
		//   });
  // 		sure(function(){
	 //        $.ajax({
	 //          type:"POST",
	 //          url:"<?php echo base_url() ?>index.php/rework/save_rework",
	 //          dataType:"json",
	 //          data:{
	 //            technician_name : $('#technician_name').val(),
	 //            tool_name : $('#tool_name').val(),
	 //            temperature : $('#temperature').val(),
	 //            humidity : $('#humidity').val(),
	 //            analisa : $('#analisa').val(),
	 //            tindakan : $('#tindakan').val(),
	 //            process_id : $('#process_id option:selected').val(),
	 //            menu_code : '<?=$menu_code?>',
	 //            item_id : '<?=$item_id?>',
	 //            sn_main_unit : $('#sn_main_unit').val(),
	 //            date : $('#date').val(),
  //             arrival_date : $('#arrival_date').val(),
	 //            code : 'R101',
	 //            det: process_simple
	 //          },
	 //          success:function (res) {
	 //            if(res.length == 0){
	 //              success('Data saved successfully');
	 //              var menu_param = '<?=urlencode(base64_encode($menu_code))?>'
	 //              setTimeout(function(){window.location="<?=base_url()?>index.php/rework/data_rework?code="+menu_param },1000);
	 //            }
	 //          }
	 //        });
	 //    }, "Are you sure that data you input are correct? ");
  // 	} else {
  // 		const invalid_input = $('#rework_form .form-control:invalid');
  // 		setTimeout(function() {invalid_input.first().focus();}, 300);
  // 	}
  // }
</script>