<div class="container-fluid">
  <div class="content-header">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Role Menu Form</h1>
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
                <form id="role_form" class="was-validated" method="POST">
                  <input type="hidden" id="id" value="<?=$id?>">
                  <div class="row form-group">
                    <div class="col-sm-2">
                      <label>Role Name</label>
                    </div>
                    <div class="col-sm-10">
                      <input class="form-control" id="role_name" placeholder="Role Name" required="true" maxlength="50" value="<?=(isset($data[0]->name) ? $data[0]->name : '')?>">
                    </div>
                  </div>
                  <div class="row form-group">
                    <div class="col-sm-2">
                      <label>Menu</label>
                    </div>
                    <div class="col-sm-10">
                      <table class="table table-bordered">
                        <tbody>
                          <tr><td colspan="2" style="background-color:#eee"><strong>List Menu</strong></td></tr>
                          <?php $arr_menu=[];
                          if(isset($data) && !empty($data)){
                            foreach($data as $value1){
                              $arr_menu[] = $value1->menu_code;
                            }
                          }
                          foreach($menu as $row){ ?>
                            <?php foreach($row['child'] as $value){ ?>
                              <tr>
                                <label><td><input type="checkbox" class="menu" id="<?=$value->code?>" <?=(in_array($value->code,$arr_menu) ? 'checked' : '')?>></td><td><?=$value->name?></td></label>
                              </tr>
                            <?php } ?>
                          <?php } ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="row form-group" style="float:right">
                    <?php if(isset($data) && !empty($data)){ ?>
                      <button class="btn btn-success" type="button" onclick="save_result('0');"><span class="fa fa-save"></span> Save Changes</button>
                    <?php } else { ?>
                      <button class="btn btn-success" type="button" onclick="save_result('1');"><span class="fa fa-save"></span> Save Changes</button>
                    <?php } ?>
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

  function save_result(flag){
    var arr_menu=[];
    $('.menu').each(function(){
      if($(this).is(':checked')){
        arr_menu.push($(this).attr('id'));
      }
    });
    if(arr_menu.length <= 0){
      alert('Please choose at least one menu');return false;
    }

    if(validateAll('#role_form')){
      sure(function(){
        $.ajax({
          type:"POST",
          url:"<?php echo base_url() ?>index.php/master/save_role",
          dataType:"json",
          data:{
            id : $('#id').val(),
            role_name : $('#role_name').val(),
            arr_menu : arr_menu,
            flag : flag
          },
          success:function (res) {
            if(res.length == 0){
              success('Data saved successfully');
              var menu_param = '<?=urlencode(base64_encode($menu_code))?>'
              setTimeout(function(){window.location="<?=base_url()?>index.php/master/data_role?code="+menu_param },1000);
            } else {
              alert(res);
            }
          }
        });
      },"Are you sure that data you input are correct? ");
    }
  }
</script>