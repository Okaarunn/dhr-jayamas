<div class="container-fluid">
  <div class="content-header">
    <div class="row form-group">
      <div class="col-sm-12">
        <h1 class="m-0">Report Process</h1>
      </div><!-- /.col -->
    </div><hr>
    <div class="row form-group">
      <div class="col-sm-12">
        <form action="<?=base_url()?>index.php/report/report_rprocess?code=<?=$menu_code?>" method="POST">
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
              <a href="<?=base_url()?>index.php/report/excel?code=<?=$menu_code?>&start=<?=(isset($start) ? $start : date('d-m-Y'))?>&end=<?=(isset($end) ? $end : date('d-m-Y'))?>" class="btn btn-info"> <span class="fa fa-download"></span> Download Excel</a>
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
                    <a class="nav-link active" id="custom-tabs-four-report1-tab" data-toggle="pill" href="#custom-tabs-four-report1" role="tab" aria-controls="custom-tabs-four-report1" aria-selected="true">Per Item</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-four-report2-tab" data-toggle="pill" href="#custom-tabs-four-report2" role="tab" aria-controls="custom-tabs-four-report2" aria-selected="false">Per Item per Date</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-four-report3-tab" data-toggle="pill" href="#custom-tabs-four-report3" role="tab" aria-controls="custom-tabs-four-report3" aria-selected="false">Rework Per Item per Date</a>
                  </li>
                </ul>
              </div>
              <div class="card-body">
                <div class="tab-content" id="custom-tabs-four-tabContent">
                  <div class="tab-pane fade active show" id="custom-tabs-four-report1" role="tabpanel" aria-labelledby="custom-tabs-four-report1-tab">
                   <table class="table table-striped table-bordered useDataTable" id="table_report1">
                      <thead class="thead-light">
                        <tr>
                          <th width="15%" rowspan="2">Item Name</th>
                          <th colspan="8" style="text-align:center">Number of</th>
                        </tr>
                        <tr>
                          <th width="12%">Assembling</th>
                          <th width="12%">Callibration</th>
                          <th width="12%">Electricity</th>
                          <th width="12%">Tool Checking</th>
                          <th width="12%">Finish Inspection</th>
                          <th width="12%">Rework to Assembling</th>
                          <th width="12%">Rework to QC Checking</th>
                          <th width="12%">Rework Total</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if(isset($data['report1'])){ 
                          foreach($data['report1'] as $row){ ?>
                            <tr>
                              <td><?=$row->item?></td><td><?=$row->jumlah_asm?></td><td><?=$row->jumlah_callib?></td>
                              <td><?=$row->jumlah_elect?></td><td><?=$row->jumlah_packing?></td><td><?=$row->jumlah_finish?></td>
                              <td><?=$row->jumlah_rework_to_assembling?></td><td><?=$row->jumlah_rework_to_qc?></td><td><?=$row->jumlah_rework_total?></td>
                            </tr>
                        <?php } 
                        } ?>
                      </tbody>
                    </table>
                  </div>
                  <div class="tab-pane fade" id="custom-tabs-four-report2" role="tabpanel" aria-labelledby="custom-tabs-four-report2-tab">
                    <table class="table table-striped table-bordered useDataTable" id="table_report2" style="width:100%">
                      <thead class="thead-light">
                          <tr>
                              <th width="15%" rowspan="2">Item Name</th>
                              <th width="15%" rowspan="2">Transaction Date</th>
                              <th colspan="8" style="text-align:center">Number of</th>
                          </tr>
                          <tr>
                          <th width="15%">Assembling</th>
                          <th width="15%">Callibration</th>
                          <th width="15%">Electricity</th>
                          <th width="15%">Tool Checking</th>
                          <th width="15%">Finish Inspection</th>
                          <th width="15%">Rework to Assembling</th>
                          <th width="15%">Rework to QC Checking</th>
                        </tr>
                      </thead>
                      <tbody>
                         <?php if(isset($data['report2'])){ 
                          foreach($data['report2'] as $row){ ?>
                            <tr>
                              <td><?=$row->item?></td><td><?=date('d-m-Y',strtotime($row->trx_date))?></td><td><?=$row->jumlah_asm?></td><td><?=$row->jumlah_callib?></td>
                              <td><?=$row->jumlah_elect?></td><td><?=$row->jumlah_packing?></td><td><?=$row->jumlah_finish?></td>
                              <td><?=$row->jumlah_rework_to_assembling?></td><td><?=$row->jumlah_rework_to_qc?></td>
                            </tr>
                        <?php } 
                        } ?>
                      </tbody>
                    </table>
                  </div>
                  <div class="tab-pane fade" id="custom-tabs-four-report3" role="tabpanel" aria-labelledby="custom-tabs-four-report3-tab">
                    <table class="table table-striped table-bordered useDataTable" id="table_report3">
                        <thead class="thead-light">
                            <tr>
                                <th width="15%">Item Name</th>
                                <th width="15%">Transaction Date</th>
                                <th width="15%">Part Name</th>
                                <th width="15%">Transaction No.</th>
                                <th width="15%">Analisa</th>
                                <th width="15%">Tindakan</th>
                                <th width="15%">Origin Part</th>
                                <th width="15%">Replacement Part</th>
                                <th width="15%">Rework to</th>
                            </tr>
                        </thead>
                        <tbody>
                           <?php if(isset($data['report3'])){ 
                          foreach($data['report3'] as $row){ ?>
                            <tr>
                              <td><?=$row->item_name?></td><td><?=date('d-m-Y',strtotime($row->trx_date))?></td><td><?=$row->part_name?></td><td><?=$row->trx_no?></td><td><?=$row->analisa?></td>
                              <td><?=$row->tindakan?></td><td><?=$row->part_asal?></td><td><?=$row->part_pengganti?></td>
                              <td><?=$row->kirim_ke?></td>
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