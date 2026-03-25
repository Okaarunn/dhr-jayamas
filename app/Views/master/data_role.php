<div class="container-fluid">
  <div class="content-header">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="m-0">Role Menu Data</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <a href="<?=base_url()?>index.php/master/form_role?code=<?=$menu_code?>" style="float:right" class="btn btn-primary">+ Input New Role</a>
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
                              <th width="15%">Role</th>
                              <th width="20%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                       <?php if(isset($data)){
                        foreach($data as $row){ ?>
                          <tr><td><?=$row->name?></td><td><a href="<?=base_url()?>index.php/master/form_role/<?=$row->id?>?code=<?=$menu_code?>" type="button" class="btn btn-warning"><span class="fa fa-edit"></span>Edit</a></td></tr>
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
<script type="text/javascript">
   $(function(){
      $('table.useDataTable').dataTable();
   });
</script>