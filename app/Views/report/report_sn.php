<div class="container-fluid">
  <div class="content-header">
    <div class="row form-group">
      <div class="col-sm-12">
        <h1 class="m-0">Report by Serial Number</h1>
      </div><!-- /.col -->
    </div><hr>
    <div class="row form-group">
      <div class="col-sm-12">
        <form id="filter_form" action="<?=base_url()?>index.php/report/pdf_inspection?code=<?=$menu_code?>" method="POST">
          <div class="row form-group">
            <div class="col-sm-2">
              <label>Finish Inspection Date</label>
              <input type="text" id="filter_start" name="filter_start" class="form-control date datetimepicker-input" data-toggle="datetimepicker" value="<?=(isset($start) ? $start : date('d-m-Y'))?>" placeholder="Start Date"/>
            </div>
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
            <div class="col-sm-4"><label><br></label><br>
              <button type="button" class="btn btn-secondary" onclick="search_sn();"><span class="fa fa-search"></span> Search</button>
              <button type="submit" class="btn btn-info" id="inspection_btn"> <span class="fa fa-download"></span> Download Finish Inspection</button>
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
                <table class="table table-bordered useDataTable" id="sn_table">
                  <thead class="thead-light">
                    <tr>
                      <th>#</th><th>SN Main Unit</th><th>Action</th>
                    </tr>
                  </thead>
                  <tbody id="body_sn"></tbody>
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
      $('table.useDataTable').dataTable({
        createdRow: function( row, data, dataIndex ) {
            // Set the data-status attribute, and add a class
            $( row ).addClass('data');
        }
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
          if($('#item_id option:selected').val() != '' && $("#body_sn tr.data").length == 0){
            search_sn();
          }
      }
    });
  }

  function search_sn(){
    $('#sn_table').DataTable().clear().draw( false );
    $.ajax({
      type:"POST",
      url:"<?php echo base_url() ?>index.php/report/search_sn",
      data:{
          date : $('#filter_start').val(),
          item_type : $('#item_type option:selected').val(),
          item_id : $('#item_id option:selected').val(),
      },
      dataType:"json",
      beforeSend : show_loading,
      success:function (res) {
        hide_loading();
        $('#title_report').html('Report '+$('#filter_start').val()+' - '+$('#item_type option:selected').text()+'/'+$('#item_id option:selected').text());
        var menu_param = '<?=$menu_code?>'
        // var html='';
        if(res.length > 0){
            for(var i=0;i<res.length;i++){
              $('#sn_table').DataTable().row.add([(i+1),res[i].sn_main_unit,'<a href="<?=base_url()?>index.php/report/view_rsn?code='+menu_param+'&sn='+res[i].sn_main_unit+'&date='+$('#filter_start').val()+'" class="btn btn-secondary"><span class="fa fa-eye"></span> View</a>&nbsp;<a href="<?=base_url()?>index.php/report/pdf?sn='+res[i].sn_main_unit+'&date='+$('#filter_start').val()+'" class="btn btn-info"><span class="fa fa-download"></span> Download PDF</a>']).draw( false );
            }
            $('#inspection_btn').show();
        } else {
          $('#inspection_btn').hide();
        }
        // $('#body_sn').append(html);
      }
    });
  }
</script>