<div class="container-fluid">
  <div class="content-header">
    <div class="row">
      <div class="col-sm-7">
        <h1 class="m-0">Electricity Safety Test Data</h1>
      </div><!-- /.col -->
      <div class="col-sm-5">
        <form action="<?=base_url()?>index.php/quality/data_electricity?code=<?=$menu_code?>" method="POST">
          <div class="row form-group">
            <div class="col-sm-4">
              <label>Start Date</label>
              <input type="text" id="filter_start" name="filter_start" class="form-control date datetimepicker-input" data-toggle="datetimepicker" value="<?=(isset($start) ? $start : date('d-m-Y'))?>" placeholder="Start Date"/>
            </div>
            <div class="col-sm-4">
              <label>End Date</label>
              <input type="text" id="filter_end" name="filter_end" class="form-control date datetimepicker-input" data-toggle="datetimepicker" value="<?=(isset($end) ? $end : date('d-m-Y'))?>" placeholder="Start Date"/>
            </div>
            <div class="col-sm-4"><label><br></label><br>
              <button type="submit" class="btn btn-secondary"><span class="fa fa-search"></span> Search</button>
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
                    <a class="nav-link active" id="custom-tabs-four-home-tab" data-toggle="pill" href="#custom-tabs-four-home" role="tab" aria-controls="custom-tabs-four-home" aria-selected="true">Pending Electricity&nbsp;<span class="badge" style="background-color:red;color:white"><?=count($data)?></span></a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-four-profile-tab" data-toggle="pill" href="#custom-tabs-four-profile" role="tab" aria-controls="custom-tabs-four-profile" aria-selected="false">Electricity Data</a>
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
                            <tr><td><?=date('d-m-Y',strtotime($row->date))?></td><td><?=$row->item_name?><?=($row->is_rework ? '<br><small class="badge badge-info">Rework</small>' : '')?></td><td><?=$row->sn_main_unit?></td><td><?=$row->technician_name?></td><td><a href="<?=base_url()?>index.php/quality/form_electricity/<?=$row->id?>?code=<?=$menu_code?>" class="btn btn-primary"> Process</a></td></tr>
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
                                <th width="20%">Transaction No</th>
                                <th width="15%">Item Name</th>
                                <th width="15%">SN Main Unit</th>
                                <th width="15%">Technician Name</th>
                                <th width="30%">Callibrator</th>
                                <th width="10%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                           <?php if(isset($data1)){
                            foreach($data1 as $row){ ?>
                              <tr><td><?=date('d-m-Y',strtotime($row->trx_date))?></td><td><?=$row->trx_no?></td><td><?=$row->item_name?></td><td><?=$row->sn_main_unit?></td><td><?=$row->technician_name?></td><td><?=$row->callibrator_name?></td>
                                <td><a href="<?=base_url()?>index.php/quality/view_electricity/<?=$row->id?>?code=<?=$menu_code?>" type="button" class="btn btn-secondary"><span class="fa fa-eye"></span> View</a></td>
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
<script type="text/javascript">
   $(function(){
      $('table.useDataTable').dataTable();
   });
</script>