<div class="container-fluid">
  <div class="content-header">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="m-0">Callibrator Data</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <button type="button" onclick="show_modal('');" style="float:right" class="btn btn-primary">+ Input New Callibrator</a>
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
                    <th width="15%">Process</th>
                    <th width="15%">Code</th>
                    <th width="15%">Name</th>
                    <th width="15%">Manufacture</th>
                    <th width="15%">Type</th>
                    <th width="15%">Serial Number</th>
                    <th width="20%">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (isset($data)) {
                    foreach ($data as $row) { ?>
                      <tr>
                        <td><?= ($row->type == 'VS' ? 'Callibration Test' : 'Electricity Safety Test') ?></td>
                        <td><?= $row->part_id ?></td>
                        <td><?= $row->name ?></td>
                        <td><?= $row->manufacture ?></td>
                        <td><?= $row->type_callibrator ?></td>
                        <td><?= $row->sn ?></td>
                        <td><button type="button" class="btn btn-warning" onclick="show_modal('<?= $row->id ?>')"><span class="fa fa-edit"></span>Edit</a></td>
                      </tr>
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
<div class="modal fade" id="callibrator_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Input New Callibrator</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
      </div>
      <div class="modal-body">
        <form class="form form-horizontal was-validated" method="POST" id="callibrator_form">
          <input type="hidden" id="id">
          <div class="form-body">
            <div class="row form-group">
              <label>Code</label>
              <input class="form-control" id="code" placeholder="Code" required="true" maxlength="100">
            </div>
            <div class="row form-group">
              <label>Name</label>
              <input class="form-control" id="name" placeholder="Name" required="true" maxlength="100">
            </div>
            <div class="row form-group">
              <label>Manufacture</label>
              <input class="form-control" id="manufacture" placeholder="Manufacture" maxlength="50" required="true">
            </div>
            <div class="row form-group">
              <label>Type</label>
              <input class="form-control" id="type_cal" placeholder="Type" maxlength="50" required="true">
            </div>
            <div class="row form-group">
              <label>Serial Number</label>
              <input class="form-control" id="sn" placeholder="Serial Number" maxlength="50" required="true">
            </div>
            <div class="row form-group">
              <label>Process</label>
              <select id="type" class="form-control form-select">
                <option value="VS">Callibration Test</option>
                <option value="ES">Electricity Safety Test</option>
              </select>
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
  $(function() {
    $('table.useDataTable').dataTable();
  });

  function show_modal(id) {
    $('#id').val('');
    $('#code').val('');
    $('#name').val('');
    $('#manufacture').val('');
    $('#type_cal').val('');
    $('#sn').val('');
    $('#type').removeAttr('disabled');
    if (id != '') {
      $.ajax({
        type: "POST",
        url: "<?php echo base_url() ?>index.php/master/get_callibrator",
        dataType: "json",
        data: {
          id: id
        },
        success: function(res) {
          $('#id').val(id);
          $('#code').val(res[0].part_id);
          $('#name').val(res[0].name);
          $('#type').val(res[0].type);
          $('#manufacture').val(res[0].manufacture);
          $('#type_cal').val(res[0].type_callibrator);
          $('#sn').val(res[0].sn);
          $('#type').attr('disabled', true);
          $('#callibrator_modal').modal('show');
        }
      });
    } else {
      $('#callibrator_modal').modal('show');
    }
  }

  function save_result() {
    if (validateAll('#callibrator_form')) {
      sure(function() {
        $.ajax({
          type: "POST",
          url: "<?php echo base_url() ?>index.php/master/save_callibrator",
          dataType: "json",
          data: {
            id: $('#id').val(),
            code: $('#code').val(),
            name: $('#name').val(),
            type: $('#type option:selected').val(),
            manufacture: $('#manufacture').val(),
            type_callibrator: $('#type_cal').val(),
            sn: $('#sn').val(),
          },
          success: function(res) {
            if (res.length == 0) {
              success('Data saved successfully');
              var menu_param = '<?= $menu_code ?>'
              setTimeout(function() {
                window.location = "<?= base_url() ?>index.php/master/data_callibrator?code=" + menu_param
              }, 1000);
            } else {
              alert(res);
            }
          }
        });
      }, "Are you sure that data you input are correct? ");
    }
  }
</script>