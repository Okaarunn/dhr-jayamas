<div class="container-fluid">
  <div class="content-header">
    <div class="row form-group">
      <div class="col-sm-12">
        <h1 class="m-0">Edit Transaction</h1>
      </div><!-- /.col -->
    </div><hr>
    <div class="row form-group">
      <div class="col-sm-12">
        <form id="filter_form" action="#" method="POST">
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
              <select class="form-control" id="item_id" name="item_id" onchange="get_sn();"></select>
            </div>
            <div class="col-sm-3">
              <label>SN Main Unit</label>
              <select class="form-control select2bs4" id="sn_main_unit" name="sn_main_unit" ></select>
            </div>
            <div class="col-sm-3"><label><br></label><br>
              <button type="button" class="btn btn-secondary" onclick="search_process();"><span class="fa fa-search"></span> Search</button>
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
              </div>
              <div class="card-body">
                <h4 id="title_report"></h4><br>
                <table class="table table-striped table-bordered useDataTable" id="table_process">
                  <thead class="thead-dark">
                      <tr>
                          <th width="15%">#</th>
                          <th width="15%">Process</th>
                          <th width="15%">Transaction Date</th>
                          <th width="15%">Transaction No</th>
                          <th width="15%">Action</th>
                      </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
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
      $('table.useDataTable').dataTable();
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
          get_sn();
      }
    });
  }

  function get_sn(){
    $('#sn_main_unit').empty();
    $.ajax({
      type:"POST",
      url:"<?php echo base_url() ?>index.php/other/get_sn_by_item",
      data:{
          item_id : $('#item_id option:selected').val()
      },
      dataType:"json",
      success:function (res) {
          var html='';
          if(res.length > 0){
              for(var i=0;i<res.length;i++){
                  html += '<option value="'+res[i].sn_main_unit+'">'+res[i].sn_main_unit+'</option>';
              }
          }
          $('#sn_main_unit').append(html);
          if(res.length > 0){
            search_process();
          }
      }
    });
  }

  function search_process(){
    $('#table_process').DataTable().clear().draw( false );
    if($('#sn_main_unit option:selected').val() != '' && $('#sn_main_unit option:selected').val() !== undefined){
      $.ajax({
        type:"POST",
        url:"<?php echo base_url() ?>index.php/other/search_process",
        data:{
            sn_main_unit : $('#sn_main_unit option:selected').val()
        },
        dataType:"json",
        beforeSend : show_loading,
        success:function (res) {
          hide_loading();
          $('#title_report').html('All Process ('+$('#sn_main_unit option:selected').text()+')');
          var menu_param = '<?=$menu_code?>';
          if(res.length > 0){
              for(var i=0;i<res.length;i++){
                $('#table_process').DataTable().row.add([(i+1),res[i].process_name,res[i].trx_date,res[i].trx_no,'<a href="<?=base_url()?>index.php/other/form_other/'+res[i].id+'?code='+menu_param+'" class="btn btn-warning"><span class="fa fa-edit"></span> Edit</a>']).draw( false );
              }
          }
        }
      });
    } else {
      alert('Please choose SN Main Unit first');return false;
    }
  }
</script>