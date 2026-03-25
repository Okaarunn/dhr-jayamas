<div class="container-fluid">
  <div class="content-header">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Change Password Form</h1>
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
                <form id="password_form" class="was-validated" method="POST">
                  <div class="row form-group">
                    <div class="col-sm-2">
                      <label>Name</label>
                    </div>
                    <div class="col-sm-10">
                      <?=$user->name?>
                    </div>
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-2">
                      <label>Username</label>
                    </div>
                    <div class="col-sm-10">
                      <?=$user->username?>
                    </div>
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-2">
                      <label>Current Password</label>
                    </div>
                    <div class="col-sm-10">
                      <input class="form-control" id="current_pwd" placeholder="Current Password" required="true" maxlength="50">
                    </div>
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-2">
                      <label>Password</label>
                    </div>
                    <div class="col-sm-10">
                      <input type="password" class="form-control" id="pwd" placeholder="Password" required="true" maxlength="50">
                    </div>
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-2">
                      <label>Repeat Password</label>
                    </div>
                    <div class="col-sm-10">
                      <input type="password" class="form-control" id="repeat_pwd" placeholder="Repeat Password" required="true" maxlength="50">
                    </div>
                  </div>
                  <div class="row form-group" style="float:right">
                      <button class="btn btn-success" type="button" onclick="save_result();"><span class="fa fa-save"></span> Save Changes</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
</div>
<script type="text/javascript">
  $(function(){
    
  });

  function save_result(){
    if(validateAll('#password_form')){
      if($('#pwd').val() != $('#repeat_pwd').val()){
        alert('Password dan Repeat Password harus sama');return false;
      }

      sure(function(){
        $.ajax({
            type:"POST",
            url:"<?php echo base_url() ?>index.php/master/check_pwd",
            data:{
                'user_id' :'<?=$user->id?>',
                'current_pwd' : $('#current_pwd').val(),
                'pwd' : $('#pwd').val(),
                'repeat_pwd' : $('#repeat_pwd').val(),
            },
            dataType:"json",
            success:function (res) {
                if(res.length > 0){
                  alert(res);
                } else {
                  success('Data saved successfully');
                  setTimeout(function(){window.location="<?=base_url()?>index.php/master" },1000);
                }
            }
        },'Are you sure to change your password?');
      });
    }
  }
</script>