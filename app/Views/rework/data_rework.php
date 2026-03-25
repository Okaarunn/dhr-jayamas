<div class="container-fluid">
  <div class="content-header">
    <div class="row">
      <div class="col-sm-5">
        <h1 class="m-0">Rework Process Data</h1>
      </div><!-- /.col -->
      <div class="col-sm-7">
        <form action="<?=base_url()?>index.php/rework/data_rework?code=<?=$menu_code?>" method="POST">
          <div class="row form-group">
            <div class="col-sm-3">
              <label>Start Date</label>
              <input type="text" id="filter_start" name="filter_start" class="form-control date datetimepicker-input" data-toggle="datetimepicker" value="<?=(isset($start) ? $start : date('d-m-Y'))?>" placeholder="Start Date"/>
            </div>
            <div class="col-sm-3">
              <label>End Date</label>
              <input type="text" id="filter_end" name="filter_end" class="form-control date datetimepicker-input" data-toggle="datetimepicker" value="<?=(isset($end) ? $end : date('d-m-Y'))?>" placeholder="Start Date"/>
            </div>
            <div class="col-sm-6"><label><br></label><br>
              <button type="submit" class="btn btn-secondary"><span class="fa fa-search"></span> Search</button>
              <button type="button" onclick="show_modal_input();" class="btn btn-primary">+ Input New Data</button>
            </div>
          </div>
        </form>
      </div><!-- /.col -->
    </div>
  </div>
  <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary card-outline card-outline-tabs">
              <div class="card-header p-0 border-bottom-0">
                <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link active" id="custom-tabs-four-home-tab" data-toggle="pill" href="#custom-tabs-four-home" role="tab" aria-controls="custom-tabs-four-home" aria-selected="true">Pending Rework&nbsp;<span class="badge" style="background-color:red;color:white"><?=count($data)?></span></a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-four-profile-tab" data-toggle="pill" href="#custom-tabs-four-profile" role="tab" aria-controls="custom-tabs-four-profile" aria-selected="false">Rework Data</a>
                  </li>
                </ul>
              </div>
              <div class="card-body">
                <div class="tab-content" id="custom-tabs-four-tabContent">
                  <div class="tab-pane fade active show" id="custom-tabs-four-home" role="tabpanel" aria-labelledby="custom-tabs-four-home-tab">
                    <span style="color:red"><b>*  Date : Tanggal dari proses sebelumnya</b></span><br><br>
                   <table class="table table-striped table-bordered useDataTable" id="table_callibration_pending">
                      <thead class="thead-dark">
                          <tr>
                                <th>Date</th>
                                <th width="15%">Item Name</th>
                                <th width="15%">SN Main Unit</th>
                                <th width="15%">Technician Name</th>
                                <th width="20%">Action</th>
                          </tr>
                      </thead>
                      <tbody>
                         <?php if(isset($data)){
                          foreach($data as $row){ ?>
                            <tr><td><?=date('d-m-Y',strtotime($row->date))?></td><td><?=$row->item_name?></td><td><?=$row->sn_main_unit?></td><td><?=$row->technician_name?></td><td><a href="<?=base_url()?>index.php/rework/form_rework/<?=$row->id?>?code=<?=$menu_code?>" class="btn btn-primary"> Process</a></td></tr>
                          <?php }
                        } ?>
                      </tbody>
                    </table>
                  </div>
                  <div class="tab-pane fade" id="custom-tabs-four-profile" role="tabpanel" aria-labelledby="custom-tabs-four-profile-tab">
                     <table class="table table-striped table-bordered useDataTable" id="table_callibration_data">
                        <thead class="thead-dark">
                            <tr>
                                <th>Transaction Date</th>
                                <th width="15%">Transaction No</th>
                                <th width="15%">Item Name</th>
                                <th width="15%">SN Main Unit</th>
                                <th width="10%">Technician Name</th>
                                <th width="45%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                           <?php if(isset($data1)){
                            foreach($data1 as $row){ ?>
                              <tr><td><?=date('d-m-Y',strtotime($row->trx_date))?></td><td><?=$row->trx_no?></td><td><?=$row->item_name?></td><td><?=$row->sn_main_unit?></td><td><?=$row->technician_name?></td>
                                <td width="30%"><a href="<?=base_url()?>index.php/rework/view_rework/<?=$row->id?>?code=<?=$menu_code?>" type="button" class="btn btn-secondary"><span class="fa fa-eye"></span> View</a>&nbsp;<a href="<?=base_url()?>index.php/report/pdf_rework/<?=$row->id?>?code=<?=$menu_code?>" class="btn btn-info"><span class="fa fa-download"></span> Download PDF</a></td>
                              </tr>
                            <?php }
                          } ?>
                        </tbody>
                      </table>
                  </div>
                </div>
              </div>
              <!-- /.card -->
            </div>
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
</div>
<div class="modal fade" id="input_rework_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Input New Rework</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
      </div>
      <div class="modal-body">
        <form class="form form-horizontal was-validated" method="POST" action="#" id="modal_rework">
          <div class="form-body">
              <div class="row form-group">
                  <div class="col-md-6">
                      <label>Item Type</label>
                      <select class="form-control" id="item_type" name="item_type" onchange="get_item();">
                          <?php foreach($item_type as $row){ ?>
                              <option value="<?=$row->code?>"><?=$row->name?></option>
                          <?php } ?>
                      </select>
                  </div>
                  <div class="col-md-6">
                      <label>Item</label>
                      <select class="form-control" id="item_id" name="item_id" onchange="get_sn_main_unit();"></select>
                  </div>
              </div>
              <div class="row form-group">
                <label>Existing/New</label>
                <select class="form-control form-select" id="is_exist" onchange="change_is_exist();">
                  <option value="1">Existing</option>
                  <option value="0">New</option>
                </select>
              </div>
              <div class="row form-group div_existing">
                <label>Existing SN Main Unit</label>
                <select class="form-control select2" style="width:100%;height:auto" id="sn_main_unit" name="sn_main_unit"></select>
              </div>
              <div class="row form-group div_new">
                <label>New SN Main Unit</label>
                <input type="text" class="form-control" id="sn_main_unit_new" name="sn_main_unit_new">
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" onclick="go_to_form()" class="btn btn-primary">Start Rework Process</button>
          </div>
      </form>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
   $(function(){
      $('table.useDataTable').dataTable();
   });

   function show_modal_input(){
    get_item();
    $('#sn_main_unit_new').val('');
    $('#is_exist').val('1');
    change_is_exist();
    $('#input_rework_modal').modal('show');
   }

   function change_is_exist(){
    $('.div_existing').hide();
    $('.div_new').hide();
    if($('#is_exist option:selected').val() == '1'){
      $('.div_existing').show();
      $('#sn_main_unit').attr('required',true);
      $('#sn_main_unit_new').removeAttr('required');
    } else {
      $('.div_new').show();
      $('#sn_main_unit_new').attr('required',true);
      $('#sn_main_unit').removeAttr('required');
    }
   }

   function get_item(){
    $('#item_id').empty();
    $.ajax({
        type:"POST",
        url:"<?php echo base_url() ?>index.php/assembling/get_item",
        data:{
            item_type : $('#item_type option:selected').val()
        },
        dataType:"json",
        success:function (res) {
            var html='';
            if(res.length > 0){
                for(var i=0;i<res.length;i++){
                    html += '<option value="'+res[i].id+'">'+res[i].name+'</option>';
                }
            }
            $('#item_id').append(html);
            get_sn_main_unit();
        }
    });
  }

  function get_sn_main_unit(){
    $('#sn_main_unit').empty();
    $.ajax({
        type:"POST",
        url:"<?php echo base_url() ?>index.php/rework/get_available_sn_main_unit",
        data:{
            item_type : $('#item_type option:selected').val(),
            item_id : $('#item_id option:selected').val()
        },
        dataType:"json",
        success:function (res) {
            var html='';
            if(res.length > 0){
                for(var i=0;i<res.length;i++){
                    html += '<option value="'+res[i].assemble_id+'">'+res[i].sn_main_unit+'</option>';
                }
            }
            $('#sn_main_unit').append(html);
            $('.select2').select2({
              tags: true,
              dropdownParent: $("#input_rework_modal"),
              theme: 'bootstrap4'
            });

        }
    });
  }

  function go_to_form(){
    if(validateAll('#modal_rework')){
      var menu_param = '<?=$menu_code?>'
      if($('#is_exist option:selected').val() == '1'){
        setTimeout(function(){ window.location="<?=base_url()?>index.php/rework/form_rework/"+$('#sn_main_unit option:selected').val()+'?code='+menu_param+'&in=1' }, 300);
      } else {
        $.ajax({
          type:"POST",
          url:"<?php echo base_url() ?>index.php/assembling/cek_sn",
          data:{
              sn_main_unit : $('#sn_main_unit_new').val(),
              is_rework : 0
          },
          dataType:"json",
          async:false
      }).done(function(res){
        if(res.length > 0){
          alert('SN Main Unit already exist.');return false;
        } else {
          setTimeout(function(){ window.location="<?=base_url()?>index.php/rework/form_rework/"+$('#sn_main_unit_new').val()+'_'+$('#item_id option:selected').val()+'?code='+menu_param+'&in=2' }, 300);
        }
      });
      }
    } else {
      alert('Please choose/fill SN Main Unit first');return false;
    }
  }
</script>