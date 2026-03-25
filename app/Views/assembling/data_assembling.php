<div class="container-fluid">
  <div class="content-header">
    <div class="row">
      <div class="col-sm-5">
        <h1 class="m-0">Assembling Data</h1>
      </div><!-- /.col -->
      <div class="col-sm-7">
        <form action="<?= base_url() ?>index.php/assembling/data_assembling?code=<?= $menu_code ?>" method="POST">
          <div class="row form-group">
            <div class="col-sm-3">
              <label>Start Date</label>
              <input type="text" id="filter_start" name="filter_start" class="form-control date datetimepicker-input" data-toggle="datetimepicker" value="<?= (isset($start) ? $start : date('d-m-Y')) ?>" placeholder="Start Date" />
            </div>
            <div class="col-sm-3">
              <label>End Date</label>
              <input type="text" id="filter_end" name="filter_end" class="form-control date datetimepicker-input" data-toggle="datetimepicker" value="<?= (isset($end) ? $end : date('d-m-Y')) ?>" placeholder="Start Date" />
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
                  <a class="nav-link" id="custom-tabs-four-home-tab" data-toggle="pill" href="#custom-tabs-four-home" role="tab" aria-controls="custom-tabs-four-home" aria-selected="true">Pending Assembling&nbsp;<span class="badge" style="background-color:red;color:white"><?= count($data1) ?></span></a>
                </li>
                <li class="nav-item">
                  <a class="nav-link active" id="custom-tabs-four-profile-tab" data-toggle="pill" href="#custom-tabs-four-profile" role="tab" aria-controls="custom-tabs-four-profile" aria-selected="false">Assembling Data</a>
                </li>
              </ul>
            </div>
            <div class="card-body">
              <div class="tab-content" id="custom-tabs-four-tabContent">
                <div class="tab-pane fade" id="custom-tabs-four-home" role="tabpanel" aria-labelledby="custom-tabs-four-home-tab">
                  <span style="color:red"><b>* Date : Tanggal dari proses sebelumnya</b></span><br><br>
                  <table class="table table-striped table-bordered useDataTable" id="table_assembling_pending">
                    <thead class="thead-dark">
                      <tr>
                        <th>Date</th>
                        <th>Item Name</th>
                        <th>SN Main Unit</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if (isset($data1)) {
                        foreach ($data1 as $row) { ?>
                          <tr>
                            <td><?= date('d-m-Y', strtotime($row->date)) ?></td>
                            <td><?= $row->item_name ?><?= ($row->is_rework ? '<br><small class="badge badge-info">Rework</small>' : '') ?></td>
                            <td><?= $row->sn_main_unit ?></td>
                            <td><a href="<?= base_url() ?>index.php/assembling/input_assembling/<?= $row->id ?>?code=<?= $menu_code ?>&ir=<?= $row->is_rework ?>" class="btn btn-primary"> Process</a></td>
                          </tr>
                      <?php }
                      } ?>
                    </tbody>
                  </table>
                </div>
                <div class="tab-pane fade active show" id="custom-tabs-four-profile" role="tabpanel" aria-labelledby="custom-tabs-four-profile-tab">
                  <table class="table table-bordered useDataTable" id="table_assembling">
                    <thead class="thead-dark">
                      <tr>
                        <th>Transaction Date</th>
                        <th>Transaction No</th>
                        <th>Item Name</th>
                        <th>SN Main Unit</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if (isset($data)) {
                        foreach ($data as $row) { ?>
                          <tr>
                            <td><?= date('d-m-Y', strtotime($row->trx_date)) ?></td>
                            <td><?= $row->trx_no ?></td>
                            <td><?= $row->item_name ?></td>
                            <td><?= $row->sn_main_unit ?></td>
                            <td><?= ($row->is_submit == 0 ? 'Not Submit<br><small>(' . $row->last_process_name . ')</small>' : 'Submitted') ?></td>
                            <td><?= ($row->is_submit == 1 ? '<a href="' . base_url() . 'index.php/assembling/view_assembling/' . $row->id . '?code=' . $menu_code . '" type="button" class="btn btn-secondary"><span class="fa fa-eye"></span> View</a>' : '<a class="btn btn-warning" href="' . base_url() . 'index.php/assembling/input_assembling/' . $row->id . '?code=' . $menu_code . '"><span class="fa fa-edit"></span> Edit</a>') ?></td>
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
<div class="modal fade" id="input_assembling_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Input New Assembling</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
      </div>
      <div class="modal-body">
        <form class="form form-horizontal" method="POST" action="<?= base_url() ?>index.php/assembling/input_assembling?code=<?= $menu_code ?>">
          <div class="form-body">
            <div class="row form-group">
              <div class="col-md-6">
                <label>Item Type</label>
                <select class="form-control" id="item_type" name="item_type" onchange="get_item();">
                  <?php foreach ($item_type as $row) {
                  ?>
                    <option value="<?= $row->code ?>"><?= $row->name ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="col-md-6">
                <label>Item</label>
                <select class="form-control" id="item_id" name="item_id"></select>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Start Assembling Process</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
  $(function() {
    $('.useDataTable').dataTable();
  });

  function show_modal_input() {
    get_item();
    $('#input_assembling_modal').modal('show');
  }

  function get_item() {
    $('#item_id').empty();
    $.ajax({
      type: "POST",
      url: "<?php echo base_url() ?>index.php/assembling/get_item",
      data: {
        item_type: $('#item_type option:selected').val()
      },
      dataType: "json",
      success: function(res) {
        console.log(res);
        var html = '';
        if (res.length > 0) {
          for (var i = 0; i < res.length; i++) {
            html += '<option value="' + res[i].id + '">' + res[i].name + '</option>';
          }
        }
        $('#item_id').append(html);
      }
    });
  }
</script>