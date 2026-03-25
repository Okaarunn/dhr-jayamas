<div class="container-fluid">
  <div class="content-header">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="m-0">User Data</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <button type="button" onclick="show_modal('');" style="float:right" class="btn btn-primary">+ Input New User</a>
      </div><!-- /.col -->
    </div>
  </div>
  <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary card-outline card-outline-tabs">
              <div class="card-body">
                 <table class="table table-striped table-bordered useDataTable" id="table_checking_pending">
                    <thead class="thead-dark">
                        <tr>
                              <th width="15%">Nama User</th>
                              <th width="15%">Role</th>
                              <th width="15%">Username</th>
                              <th width="20%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                       <?php if(isset($data)){
                        foreach($data as $row){ ?>
                          <tr><td><?=$row->name?></td><td><?=$row->role?></td><td><?=$row->username?></td><td><button type="button" class="btn btn-warning" onclick="show_modal('<?=$row->id?>')"><span class="fa fa-edit"></span>Edit</a></td></tr>
                        <?php }
                      } ?>
                    </tbody>
                  </table>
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
<div class="modal fade" id="user_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Input New User</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
      </div>
      <div class="modal-body">
        <form class="form form-horizontal was-validated" method="POST" id="user_form">
          <input type="hidden" id="id">
          <div class="form-body">
              <div class="row form-group">
                  <label>Name</label>
                  <input class="form-control" id="name" placeholder="Name" required="true" maxlength="50">
              </div>
              <div class="row form-group">
                  <label>Role</label>
                  <select class="form-control form-select" id="role_id" name="role_id" required="true">
                      <?php foreach($role as $row){ ?>
                          <option value="<?=$row->id?>"><?=$row->name?></option>
                      <?php } ?>
                  </select>
              </div>
              <div class="row form-group">
                  <label>Username</label>
                  <input class="form-control" id="username" placeholder="Username" required="true" maxlength="50">
              </div>
              <div class="row form-group">
                  <label>Password</label>
                  <input class="form-control" id="password" placeholder="Password" required="true" maxlength="50">
                  <span id="ket_pwd"></span>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-success" onclick="save_result();">Save Changes</button>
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

   function show_modal(id){
    $('#id').val('');
    $('#name').val('');
    $('#username').val('');
    $('#password').val('');
    if(id != ''){
      $.ajax({
        type:"POST",
        url:"<?php echo base_url() ?>index.php/master/get_user",
        dataType:"json",
        data:{
          id : id
        },
        success:function (res) {
          $('#id').val(id);
          $('#name').val(res[0].name);
          $('#username').val(res[0].username);
          $('#role_id').val(res[0].role_id).trigger('change');
          $('#password').removeAttr('required');
          $('#ket_pwd').html('<small>Jika tidak ingin mereset password, silahkan kosongi kolom password.</small>');
          $('#user_modal').modal('show');
        }
      });
    } else {
      $('#password').attr('required',true);
      $('#user_modal').modal('show');
      $('#ket_pwd').html('');
    }
   }

   function save_result(){
    if(validateAll('#user_form')){
      sure(function(){
        $.ajax({
          type:"POST",
          url:"<?php echo base_url() ?>index.php/master/save_user",
          dataType:"json",
          data:{
            id : $('#id').val(),
            name : $('#name').val(),
            role_id : $('#role_id option:selected').val(),
            username : $('#username').val(),
            password : $('#password').val()
          },
          success:function (res) {
            if(res.length == 0){
              success('Data saved successfully');
              var menu_param = '<?=$menu_code?>'
              setTimeout(function(){window.location="<?=base_url()?>index.php/master/data_user?code="+menu_param },1000);
            } else {
              alert(res);
            }
          }
        });
      },"Are you sure that data you input are correct? ");
    }
   }
</script>