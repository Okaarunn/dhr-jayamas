<style>
  .modal-body{
    max-height: 80vh;
    overflow-y: auto;
}
</style>
<div class="container-fluid">
  <div class="content-header">
    <div class="row form-group">
      <div class="col-sm-12">
        <h1 class="m-0">Delete Transaction</h1>
      </div><!-- /.col -->
    </div><hr>
    <div class="row form-group">
      <div class="col-sm-12">
        <form action="<?=base_url()?>index.php/other/delete_otherdel?code=<?=$menu_code?>" method="POST">
          <div class="row form-group">
            <div class="col-sm-3">
              <label>Item Type</label>
              <select class="form-control" id="item_type" name="item_type" onchange="get_item();">
                <?php foreach($item_type as $row){ ?>
                    <option value="<?=$row->code?>"><?=$row->name?></option>
                <?php } ?>
              </select>
            </div>
            <div class="col-sm-3">
              <label>Item</label>
              <select class="form-control" id="item_id" name="item_id"></select>
            </div>
            <div class="col-sm-3"><label><br></label><br>
              <button type="button" class="btn btn-secondary" onclick="get_data_delete();"><span class="fa fa-search"></span> Search</button>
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
                    <a class="nav-link active" id="custom-tabs-four-report1-tab" data-toggle="pill" href="#custom-tabs-four-report1" role="tab" aria-controls="custom-tabs-four-report1" aria-selected="true">Active Unit</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-four-report2-tab" data-toggle="pill" href="#custom-tabs-four-report2" role="tab" aria-controls="custom-tabs-four-report2" aria-selected="false">Deleted Unit</a>
                  </li>
                </ul>
              </div>
              <div class="card-body">
                <div class="tab-content" id="custom-tabs-four-tabContent">
                  <div class="tab-pane fade active show" id="custom-tabs-four-report1" role="tabpanel" aria-labelledby="custom-tabs-four-report1-tab">
                    <table class="table table-striped table-bordered useDataTable" id="table_report1">
                      <thead class="thead-dark">
                        <tr>
                          <th width="50%">SN Main Unit</th>
                          <th width="50%">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if(!empty($data['active'])){ 
                          foreach($data['active'] as $active){ ?>
                            <tr><td><?=$active->sn_main_unit?></td><td><button type="button" class="btn btn-danger" onclick="delete_sn('<?=$active->sn_main_unit?>')"><span class="fa fa-times"></span> Delete</button>&nbsp;<button type="button" class="btn btn-warning" onclick="search_process('<?=$active->sn_main_unit?>')"><span class="fa fa-eye"></span> View History Process</button></td></tr>
                        <?php } 
                      } ?>
                      </tbody>
                    </table>
                  </div>
                  <div class="tab-pane fade" id="custom-tabs-four-report2" role="tabpanel" aria-labelledby="custom-tabs-four-report2-tab">
                    <table class="table table-striped table-bordered useDataTable" id="table_report2" style="width:100%">
                      <thead class="thead-dark">
                        <tr>
                          <th width="50%">SN Main Unit</th>
                          <th>Deleted Datetime</th>
                          <th>Deleted by</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if(!empty($data['delete'])){ 
                          foreach($data['delete'] as $delete){ ?>
                            <tr><td><?=$delete->sn_main_unit?></td><td><?=$delete->delete_time?></td><td><?=$delete->name?></td></tr>
                        <?php } 
                      } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <!-- /.card -->
            </div>
          <!-- /.col -->
          </div>
        <!-- /.row -->
        </div>
      </div>
      <!-- /.container-fluid -->
    </section>
</div>
<div class="modal fade" id="process_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Process Histories <span id="title_process_modal"></span></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
      </div>
      <div class="modal-body">
        <form class="form form-horizontal was-validated" method="POST" id="history_form">
          <input type="hidden" id="id">
          <div class="form-body">
              <div class="row form-group">
                 <table class="table table-bordered" style="width:100%" id="history_table">
                   <thead class="thead-dark">
                     <tr>
                       <th>#</th>
                       <th>Process Name</th>
                       <th>Transaction Date</th>
                       <th>Transaction No</th>
                     </tr>
                   </thead>
                   <tbody>
                   </tbody>
                 </table>
              </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>
<div class="modal fade" tabindex="-1" role="dialog" aria-labelledby="loading" id="loading" data-backdrop="static">
  <div class="modal-dialog modal-sm">
    <div class="modal-content text-center">
      <div class="modal-header">
        <div class="row">
          <div class="spinner-border" role="status">
            <span class="visually-hidden"></span>
          </div>&nbsp;&nbsp;Please wait..
        </div>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
   $(function(){
      $('table.useDataTable').dataTable({
        order : []
      });
      get_item();
   });

   function show_loading(){
    $('#loading').modal('show');
   }

   function hide_loading(){
    $('#loading').on('shown.bs.modal', function (e) {
        $("#loading").modal('hide');
    })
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
          get_data_delete();
      }
    });
  }

  function get_data_delete(){
    $('#table_report1').DataTable().clear().draw( false );
    $('#table_report2').DataTable().clear().draw( false );
    $.ajax({
      type:"POST",
      url:"<?php echo base_url() ?>index.php/other/get_data_delete",
      data:{
          item_id : $('#item_id option:selected').val()
      },
      dataType:"json",
      beforeSend : show_loading,
      success:function (res) {
        if(res.active.length > 0){
          for(var i=0;i<res.active.length;i++){
            $('#table_report1').DataTable().row.add([res.active[i].sn_main_unit,'<button type="button" class="btn btn-danger" onclick="delete_sn(\''+res.active[i].sn_main_unit+'\')"><span class="fa fa-times"></span> Delete</button>&nbsp;<button type="button" class="btn btn-warning" onclick="search_process(\''+res.active[i].sn_main_unit+'\')"><span class="fa fa-eye"></span> View History Process</button>']).draw( false );
          }
        }
        if(res.delete.length > 0){
          for(var i=0;i<res.delete.length;i++){
            $('#table_report2').DataTable().row.add([res.delete[i].sn_main_unit,res.delete[i].delete_time,res.delete[i].name]).draw( false );
          }
        }
        hide_loading();
      }
    });
  }

  function search_process(sn_main_unit){
    $('#history_table >tbody').empty();
    $.ajax({
      type:"POST",
      url:"<?php echo base_url() ?>index.php/other/search_process_delete",
      data:{
          sn_main_unit :sn_main_unit
      },
      dataType:"json",
      beforeSend : show_loading,
      success:function (res) {
        hide_loading();
        $('#title_process_modal').html(sn_main_unit);
        if(res.length > 0){
          for(var i=0;i<res.length;i++){
            $('#history_table >tbody').append('<tr><td>'+(i+1)+'</td><td>'+res[i].process_name+'</td><td>'+res[i].trx_date+'</td><td>'+res[i].trx_no+'</td></tr>');
          }
        }
        $('#process_modal').modal('show');
      }
    });
  }

  function delete_sn(sn_main_unit){
    sure(function(){
        $.ajax({
          type:"POST",
          url:"<?php echo base_url() ?>index.php/other/delete_sn",
          dataType:"json",
          data:{
            sn_main_unit : sn_main_unit
          },
          success:function (res) {
            if(res.length == 0){
              success('Data deleted successfully');
              var menu_param = '<?=$menu_code?>'
              setTimeout(function(){window.location="<?=base_url()?>index.php/other/delete_otherdel?code="+menu_param },1000);
            } else {
              alert(res);
            }
          }
        });
      },"Are you sure to delete this SN Main Unit and all the process? ");
  }
</script>
