<div class="container-fluid">
  <div class="content-header">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Rework Process <?=$header[0]->sn_main_unit?></h1>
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
                <form id="rework_form" class="was-validated">
                  <div class="row form-group">
                      <input type="hidden" id="id" value="<?=$id?>">
                      <div class="col-sm-2"><label>Item Type</label></div>
                      <div class="col-sm-4">: <?=$header[0]->item_type_name?></div>
                      <div class="col-sm-2"><label>Item</label></div>
                      <div class="col-sm-4">: <?=$header[0]->item_name?></div>
                  </div><hr>
                  <div class="row form-group">
                    <div class="col-sm-6">
                      <label>Transaction No.</label>
                      <input class="form-control" id="trx_no" disabled value="<?=$header[0]->trx_no?>" placeholder="Transaction No." required="true">
                    </div>
                    <div class="col-sm-6">
                        <label>SN Main Unit</label>
                        <input class="form-control" id="sn_main_unit" disabled value="<?=$header[0]->sn_main_unit?>" placeholder="SN Main Unit" required="true">
                    </div>
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-6">
                        <label>Arrival Date</label>
                        <input type="text" id="arrival_date" class="form-control date datetimepicker-input" data-toggle="datetimepicker" value="<?=date('d-m-Y',strtotime($header[0]->arrival_date))?>" placeholder="Date" required="true" <?=($flag == 'view' ? 'disabled' : '')?>/>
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
                        <input class="form-control" id="tool_name" placeholder="Tool Name" required="true" value="<?=(isset($header[0]->tool_name) ? $header[0]->tool_name : '')?>" <?=($flag == 'view' ? 'disabled' : '')?>>
                    </div>
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-6">
                        <label>Temperature</label>
                        <div class="input-group mb-0">
                            <input type="number" id="temperature" class="form-control" placeholder="Temperature" required="true" value="<?=(isset($header[0]->temperature) ? $header[0]->temperature : '')?>" <?=($flag == 'view' ? 'disabled' : '')?>>
                            <div class="input-group-prepend">
                                <span class="input-group-text"><strong>&#8451;</strong></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label>Humidity</label>
                        <input type="number" class="form-control" id="humidity" placeholder="Humidity" required="true" value="<?=(isset($header[0]->humidity) ? $header[0]->humidity : '')?>" <?=($flag == 'view' ? 'disabled' : '')?>>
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
	                      	<?php if(!empty($process)){ 
                            $no=1;
	                      		foreach($process as $key => $row){ ?>
	                      			<tr><td><?=$no?></td><td><?=$row->name?></td><td><?=$row->old_value?></td><td><input type="text" class="form-control part_sn" oldvalue="<?=$row->old_value?>" id="<?=$row->id?>" placeholder="New Serial Number" value="<?=($row->value == $row->old_value ? '' : $row->value)?>" <?=($flag == 'view' ? 'disabled' : '')?>></td></tr>
	                      		<?php $no++; } ?>
	                      	<?php } ?>
	                      </tbody>
                  	</table>
                  </div>
                  <div class="row form-group">
                  	<div class="col-sm-6">
	                    <label>Analisa atau Penyebab Kerusakan</label>
	                    <textarea rows="5" id="analisa" class="form-control" placeholder="Analisa atau Penyebab Kerusakan" required="true" <?=($flag == 'view' ? 'disabled' : '')?>><?=(isset($header[0]->analisa) ? $header[0]->analisa : '')?></textarea>
  	                </div>
  	                <div class="col-sm-6">
  	                	<label>Tindakan Penyelesaian</label>
                      	<textarea rows="5" id="tindakan" class="form-control" placeholder="Tindakan Penyelesaian" required="true" <?=($flag == 'view' ? 'disabled' : '')?>><?=(isset($header[0]->tindakan) ? $header[0]->tindakan : '')?></textarea>
  	                </div>
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-6">
                      <label>Upload Photo</label>
                    </div>
                    <div class="row col-sm-12">
                      <div class="col-sm-4">
                        <?php if($flag == 'edit'){ ?>
                          <input type="button" class="btn btn-secondary" value="Upload Photo 1" onclick="$('#foto_id1').trigger('click')">&nbsp;<input type="button" class="btn btn-danger" id="reset_foto_id1" value="X" onclick="reset_photo('foto_id1');" style="display:none">
                        <?php } else { ?>
                          <label>Photo 1</label>
                        <?php } ?>
                        <input type="file" class="custom-file-input fotos" id="foto_id1" name='foto_id1' accept="image/png, image/jpeg" style="display:none">
                        <br><br>
                        <a href="<?=(isset($header[0]->attachment1) && $header[0]->attachment1 != '' ? base_url('assets/img/upload/'.$header[0]->attachment1) : base_url('assets/img/blank.jpeg'))?>" target="_blank"><img src="<?=(isset($header[0]->attachment1) && $header[0]->attachment1 != '' ? base_url('assets/img/upload/'.$header[0]->attachment1) : base_url('assets/img/blank.jpeg'))?>" class='img-fluid' style="max-width:50%;height:auto" id='preview_foto_id1'></a>
                      </div>
                      <div class="col-sm-4">
                        <?php if($flag == 'edit'){ ?>
                          <input type="button" class="btn btn-secondary" onclick="$('#foto_id2').trigger('click');" value="Upload Photo 2">&nbsp;<input type="button" class="btn btn-danger" id="reset_foto_id2" value="X" onclick="reset_photo('foto_id2');" style="display:none">
                        <?php } else { ?>
                          <label>Photo 2</label>
                        <?php } ?>
                        <input type="file" class="custom-file-input fotos" id="foto_id2" name='foto_id2' accept="image/png, image/jpeg" style="display:none">
                        <br><br>
                        <a href="<?=(isset($header[0]->attachment2) && $header[0]->attachment2 != '' ? base_url('assets/img/upload/'.$header[0]->attachment2) : base_url('assets/img/blank.jpeg'))?>" target="_blank"><img src="<?=(isset($header[0]->attachment2) && $header[0]->attachment2 != '' ? base_url('assets/img/upload/'.$header[0]->attachment2) : base_url('assets/img/blank.jpeg'))?>" class='img-fluid' style="max-width:50%;height:auto" id='preview_foto_id2'></a>
                      </div>
                      <div class="col-sm-4">
                        <?php if($flag == 'edit'){ ?>
                          <input type="button" class="btn btn-secondary" onclick="$('#foto_id3').trigger('click');" value="Upload Photo 3">&nbsp;<input type="button" class="btn btn-danger" id="reset_foto_id3" value="X" onclick="reset_photo('foto_id3');" style="display:none">
                        <?php } else { ?>
                          <label>Photo 3</label>
                        <?php } ?>
                        <input type="file" class="custom-file-input fotos" id="foto_id3" name='foto_id3' accept="image/png, image/jpeg" style="display:none">
                        <br><br>
                        <a href="<?=(isset($header[0]->attachment3) && $header[0]->attachment3 != '' ? base_url('assets/img/upload/'.$header[0]->attachment3) : base_url('assets/img/blank.jpeg'))?>" target="_blank"><img src="<?=(isset($header[0]->attachment3) && $header[0]->attachment3 != '' ? base_url('assets/img/upload/'.$header[0]->attachment3) : base_url('assets/img/blank.jpeg'))?>" class='img-fluid' style="max-width:50%;height:auto" id='preview_foto_id3'></a>
                      </div>
                    </div>
                  </div>
                  <div class="row form-group">
                    <label>Kembalikan proses ke</label>
                    <select class="form-control form-select" id="process_id" name="process_id" required="true" disabled>
                    	<option value="" disabled selected>- Pilih Proses -</option>
                        <option value="A1" <?=($header[0]->rework_process == 'A1' ? 'selected' : '')?>>Assembling</option>
                        <option value="Q" <?=($header[0]->rework_process == 'Q' ? 'selected' : '')?>>QC Checking</option>
                        <option value="P1" <?=($header[0]->rework_process == 'P1' ? 'selected' : '')?>>Tool Checking</option>
                        <option value="P2" <?=($header[0]->rework_process == 'P2' ? 'selected' : '')?>>Finished Inspection</option>
                    </select>
                  </div>                
                  <div class="row form-group" style="float:right">
                      <?php if($flag == 'view'){ ?>
                        <a href="<?=base_url()?>index.php/rework/data_rework?code=<?=$menu_code?>" class="btn btn-secondary" style="float:right"><span class="fa fa-arrow-circle-left"></span> Back to list</a>&nbsp;
                      <?php } else { ?>
                        <a href="<?=base_url()?>index.php/other/edit_other?code=<?=$menu_code?>" class="btn btn-secondary" style="float:right"><span class="fa fa-arrow-circle-left"></span> Back to list</a>&nbsp;
                      <?php } ?>
                      <?php if($flag == 'edit'){ ?>
                        <button class="btn btn-success" type="submit"><span class="fa fa-save"></span> Save Changes</button>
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
  var process_simple=[];

  $(function(){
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

  $('#rework_form').submit(function(e){
    e.preventDefault();
    if(validateAll('#rework_form')){
      $('.part_sn').each(function(){
        process_simple.push({
          'id' : $(this).attr('id'),
          'new_value' : ($(this).val() == '' ? $(this).attr('oldvalue') : $(this).val())
        });
      });

      var fd = new FormData(this);
      fd.append('id','<?=$id?>');
      fd.append('sn_main_unit',$('#sn_main_unit').val());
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
      fd.append('date',$('#date').val());
      fd.append('arrival_date',$('#arrival_date').val());
      fd.append('process_code','<?=$header[0]->process_code?>');

      sure(function(){
        $.ajax({
          method:"POST",
          url:"<?php echo base_url() ?>index.php/other/save_edit_rework",    
          data: fd,
          cache: false,
          contentType: false,
          processData: false,   
          success: function(data){                 
            if(data== '[]'){
              success('Data saved successfully');
              var menu_param = '<?=urlencode(base64_encode($menu_code))?>'
              setTimeout(function(){window.location="<?=base_url()?>index.php/other/edit_other?code="+menu_param },1000);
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

  // function save_result(){
  //   if(validateAll('#rework_form')){
  //     $('.part_sn').each(function(){
  //       process_simple.push({
  //         'id' : $(this).attr('id'),
  //         'new_value' : ($(this).val() == '' ? $(this).attr('oldvalue') : $(this).val())
  //       });
  //   });
  //     sure(function(){
  //         $.ajax({
  //           type:"POST",
  //           url:"<?php echo base_url() ?>index.php/other/save_edit_other",
  //           dataType:"json",
  //           data:{
  //             id : '<?=$id?>',
  //             date : $('#date').val(),
  //             arrival_date : $('#arrival_date').val(), 
  //             technician_name : $('#technician_name').val(),
  //             tool_name : $('#tool_name').val(),
  //             temperature : $('#temperature').val(),
  //             humidity : $('#humidity').val(),
  //             analisa : $('#analisa').val(),
  //             tindakan : $('#tindakan').val(),
  //             det: process_simple,
  //             process_code : '<?=$header[0]->process_code?>',
  //           },
  //           success:function (res) {
  //             success('Data saved successfully');
  //             var menu_param = '<?=urlencode(base64_encode($menu_code))?>'
  //             setTimeout(function(){window.location="<?=base_url()?>index.php/other/edit_other?code="+menu_param },1000);
  //           }
  //         });
  //     }, "Are you sure that data you input are correct? ");
  //   } else {
  //     const invalid_input = $('#rework_form .form-control:invalid');
  //     setTimeout(function() {invalid_input.first().focus();}, 300);
  //   }
  // }
</script>