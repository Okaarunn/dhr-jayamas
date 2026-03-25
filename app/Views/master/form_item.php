<style>
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }



  ul.legend {
    -webkit-column-count: 3;
    -moz-column-count: 3;
    column-count: 3;
  }

  ul.legend li {
    width: 100%;
  }
</style>
<div class="container-fluid">
  <div class="content-header">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Item Form</h1>
      </div>
      <div class="col-sm-6">
      </div>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <form id="item_form" class="was-validated" method="POST">
                <input type="hidden" id="id" value="<?= $id ?>">
                <div class="row form-group">
                  <div class="col-sm-6">
                    <label>Item Code</label>
                    <input class="form-control" id="item_code" placeholder="Item Code" required="true" maxlength="50" value="<?= (isset($dt_item) ? $dt_item->item_code : '') ?>" <?= (isset($dt_item) ? 'disabled' : '') ?>><small>Used in numbering transaction</small>
                  </div>
                  <div class="col-sm-6">
                    <label>Item Name</label>
                    <input class="form-control" id="item_name" placeholder="Item Name" required="true" maxlength="50" value="<?= (isset($dt_item) ? $dt_item->name : '') ?>" <?= (isset($dt_item) ? 'disabled' : '') ?>>
                  </div>
                </div>
                <div class="row form-group">
                  <div class="col-sm-6">
                    <label>Item Type</label>
                    <select class="form-control form-select" id="item_type" name="item_type" data-placeholder="- Choose Item Type -">
                      <?php foreach ($item_type as $row) { ?>
                        <option value="<?= $row->code ?>" <?= (isset($dt_item) && $dt_item->item_type_code == $row->code ? 'selected' : '') ?>><?= $row->name ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <label>Endurance Duration</label>

                    <div class="input-group date" id="endurance_duration_picker" data-target-input="nearest">
                      <input
                        type="time"
                        name="endurance_duration"
                        id="endurance_duration"
                        class="form-control"
                        data-target="#endurance_duration_picker"
                        placeholder="HH:mm:ss"

                        step="1"
                        value="<?= (isset($dt_item) ? $dt_item->endurance_duration : '') ?>"
                        required>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <div id="tabs" role="tabpanel">
                    <ul>
                      <li class="nav-item dashBBtn" aria-selected="false" style="pointer-events: none;"><a id="item_process" href="#item-process-tab" class="nav-link active">Item Process</a></li>
                      <li class="nav-item dashBBtn" aria-selected="false" style="pointer-events: none;"><a id="item_subprocess" href="#item-subprocess-tab" class="nav-link">Item Sub Process</a></li>
                      <li class="nav-item dashBBtn" aria-selected="false" style="pointer-events: none;"><a id="item_subprocessdet" href="#item-subprocessdet-tab" class="nav-link">Item Sub Process Detail</a></li>
                    </ul>
                    <div id="item-process-tab">
                      <div class="row form-group">
                        <!-- <input type="button" class="btn btn-small btn-info" onclick="check('1')" value="Check all" id="btn_check">&nbsp;<input type="button" class="btn btn-secondary" onclick="check('0')" value="Uncheck all" id="btn_uncheck"> -->
                      </div>
                      <div class="row form-group">
                        <table class="table table-bordered">
                          <tbody>
                            <?php
                            $disabledCodes = ['Q101', 'Q201'];
                            $arr_process   = $arr_process ?? [];

                            foreach ($processGroups as $group): ?>
                              <tr style="background-color:#eee">
                                <td colspan="2"><strong><?= htmlspecialchars($group['label'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                              </tr>

                              <?php if (isset($group['items'])):
                                foreach ($group['items'] as $item):
                                  $code = $item['code'];
                                  $isChecked = in_array($code, $arr_process);
                                  $isSpecial = in_array($code, $disabledCodes);
                              ?>
                                  <tr>
                                    <td width="10%">
                                      <input type="checkbox"
                                        class="process-checkbox"
                                        name="arr_menu[]"
                                        value="<?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>"
                                        data-name="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>"
                                        <?= ($isChecked || $isSpecial) ? 'checked' : '' ?>
                                        <?= $isSpecial ? 'onclick="return false;" style="cursor:not-allowed;"' : '' ?>>
                                    </td>
                                    <td width="90%"><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                  </tr>
                              <?php endforeach;
                              endif; ?>
                            <?php endforeach; ?>
                          </tbody>

                        </table>
                      </div>
                      <div class="row form-group">
                        <button class="navBtn btn btn-primary" type="button" data-for="item_subprocess">Next</button>
                      </div>
                    </div>
                    <div id="item-subprocess-tab">
                      <div class="row form-group" id="box_subprocess">
                        Please wait..
                      </div>
                      <div class="row form-group">
                        <button class="navBtnBack btn btn-secondary" type="button" data-for="item_process">Back</button>&nbsp;
                        <button class="navBtn btn btn-primary" type="button" data-for="item_subprocessdet">Next</button>
                      </div>
                    </div>
                    <div id="item-subprocessdet-tab">
                      <div class="row form-group" id="box_subprocessdet">
                        Please wait..
                      </div>
                      <div class="row form-group">
                        <button class="navBtnBack btn btn-secondary" type="button" data-for="item_subprocess">Back</button>&nbsp;
                        <button class="navBtn btn btn-success" type="button" onclick="save_result();">Save Changes</button>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<div class="modal fade" id="modal_add" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="title_modal"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
      </div>
      <div class="modal-body">
        <form class="form form-horizontal was-validated" method="POST" id="form_modal_head">
          <div class="form-body">
            <input type="hidden" id="code_subprocess">
            <input type="hidden" id="id_subprocess">
            <div class="row form-group" style="background-color:#eee;padding:5px;width:100%">
              <strong>Legend :</strong><br>
              <div id="legend_box" style="width:100%"></div>
            </div>
            <div class="row form-group">
              <div class="col-sm-12">
                <label>New/Existing ?</label>
                <select id="is_exist_process" class="form-control" onchange="change_is_exist_process()">
                  <option value="1">Existing</option>
                  <option value="0">New</option>
                </select>
              </div>
            </div>
            <div class="row form-group div_new">
              <div class="col-sm-12">
                <label>New Process</label>
                <textarea id="sub_process_code_new" rows="2" class="form-control input_head" placeholder="New Process"></textarea>
              </div>
            </div>
            <div class="row form-group div_existing">
              <div class="col-sm-12">
                <label>Existing Process</label>
                <select id="sub_process_code" class="form-control" onchange="get_detail_sub_process();">
                </select>
              </div>
            </div>
            <div class="div_A103 div_A104 div_additional">
              <div class="row form-group">
                <div class="col-sm-12">
                  <label>Standard Pemeriksaan</label>
                  <textarea id="standar_pemeriksaan" rows="2" class="form-control input_head"></textarea>
                </div>
              </div>
            </div>
            <div class="div_Q201 div_additional">
              <div class="row form-group">
                <div class="col-sm-12">
                  <label>Unit</label>
                  <input type="text" class="form-control input_head" id="unit">
                </div>
              </div>
            </div>
            <div class="div_Q101 div_additional">
              <div class="row form-group">
                <div class="col-sm-6">
                  <label>1st column text</label>
                  <input type="text" class="form-control input_head" id="desc_first_column">
                </div>
                <div class="col-sm-6">
                  <label>Optional? (Bisa di show/hide)</label>
                  <select class="form-control" id="is_optional" name="is_optional">
                    <option value="0">No</option>
                    <option value="1">Yes</option>
                  </select>
                </div>
              </div>
              <div class="row form-group">
                <div class="col-sm-6">
                  <label>Number of Measurement</label>
                  <input type="number" pattern="[0-9]+([\.,][0-9]+)?" step="any" class="form-control input_head" id="num_of_measurement">
                </div>
                <div class="col-sm-6">
                  <label>Measurement 1 Text</label>
                  <input type="text" class="form-control input_head" id="measurement_text1">
                </div>
              </div>
              <div class="row form-group">
                <div class="col-sm-6">
                  <label>Measurement 2 Text</label>
                  <input type="text" class="form-control input_head" id="measurement_text2">
                </div>
                <div class="col-sm-6">
                  <label>Measurement 3 Text</label>
                  <input type="text" class="form-control input_head" id="measurement_text3">
                </div>
              </div>
              <div class="row form-group">
                <div class="col-sm-6">
                  <label>Number of Column in Measurement</label>
                  <input type="number" pattern="[0-9]+([\.,][0-9]+)?" step="any" class="form-control input_head" id="num_of_column">
                </div>
                <div class="col-sm-6">
                  <label>Column 1 in Measurement Text</label>
                  <input type="text" class="form-control input_head" id="column_text1">
                </div>
              </div>
              <div class="row form-group">
                <div class="col-sm-6">
                  <label>Column 2 in Measurement Text</label>
                  <input type="text" class="form-control input_head" id="column_text2">
                </div>
                <div class="col-sm-6">
                  <label>Column 3 in Measurement Text</label>
                  <input type="text" class="form-control input_head" id="column_text3">
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-primary" onclick="add_subprocess();"><span class="fa fa-plus"></span> Add Subprocess</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="modal_add_det" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="title_modal_det"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
      </div>
      <div class="modal-body">
        <form class="form form-horizontal was-validated" method="POST" id="form_modal_det">
          <div class="form-body">
            <input type="hidden" id="id_subprocess_det">
            <input type="hidden" id="code_subprocess_det">
            <input type="hidden" id="parent_code_subprocess_det">
            <div class="row form-group" style="background-color:#eee;padding:5px;width:100%">
              <strong>Legend :</strong><br>
              <div id="legend_box_det" style="width:100%"></div>
            </div>
            <div class="row form-group">
              <div class="col-sm-12">
                <label>New/Existing ?</label>
                <select id="is_exist" class="form-control" onchange="change_is_exist()">
                  <option value="1">Existing</option>
                  <option value="0">New</option>
                </select>
              </div>
            </div>
            <div class="row form-group div_new">
              <div class="col-sm-12">
                <label>New Measurement</label>
                <textarea id="measurement_text" rows="2" class="form-control input_det" placeholder="Measurement Text"></textarea>
              </div>
            </div>
            <div class="row form-group div_existing">
              <div class="col-sm-12">
                <label>Existing Measurement</label>
                <select id="measurement_text_exist" class="form-control" onchange="change_value_det();">
                </select>
              </div>
            </div>
            <div class="div_Q101 div_det_additional">
              <div class="row form-group">
                <div class="col-sm-12">
                  <label>Type</label>
                  <select id="type" class="form-control" onchange="change_input_det()">
                    <option value="tolerance">tolerance</option>
                    <option value="similar">similar</option>
                    <option value="min_max">min_max</option>
                    <option value="more">more</option>
                  </select>
                </div>
              </div>
              <div class="row form-group div_type div_ttext" style="display: none">
                <div class="col-sm-12">
                  <label>Tolerance Text</label>
                  <textarea id="tolerance_text" rows="2" class="form-control input_det" placeholder="Tolerance Text"></textarea>
                </div>
              </div>
              <div class="row form-group">
                <div class="col-sm-6 div_tolerance div_type div_other" style="display: none">
                  <label>Value 1</label>
                  <input type="number" pattern="[0-9]+([\.,][0-9]+)?" step="any" id="value_1" class="form-control input_det" placeholder="Value 1">
                </div>
                <div class="col-sm-6 div_type div_value2" style="display: none">
                  <label>Value 2</label>
                  <input type="number" pattern="[0-9]+([\.,][0-9]+)?" step="any" id="value_2" class="form-control input_det" placeholder="Value 2">
                </div>
                <div class="col-sm-6 div_tolerance div_other div_type" style="display: none">
                  <label>Tolerance Value</label>
                  <input type="number" pattern="[0-9]+([\.,][0-9]+)?" step="any" id="tolerance_value" class="form-control input_det" placeholder="Tolerance Value">
                </div>
              </div>
              <div class="row form-group div_min_max div_type" style="display: none">
                <div class="col-sm-6">
                  <label>Min Tolerance</label>
                  <input type="number" pattern="[0-9]+([\.,][0-9]+)?" step="any" id="min_value" class="form-control input_det" placeholder="Min Tolerance">
                </div>
                <div class="col-sm-6">
                  <label>Max Tolerance</label>
                  <input type="number" pattern="[0-9]+([\.,][0-9]+)?" step="any" id="max_value" class="form-control input_det" placeholder="Max Tolerance">
                </div>
              </div>
            </div>
          </div>
          <div class="div_Q201 div_det_additional">
            <div class="row form-group">
              <div class="col-sm-12">
                <label>Type</label>
                <select id="type_q2" class="form-control" onchange="change_input_det()">
                  <option value="tolerance">tolerance</option>
                  <option value="moreequal">&ge;</option>
                  <option value="lessequal">&le;</option>
                  <option value="is_text">Text</option>
                </select>
              </div>
            </div>
            <div class="row form-group div_text_q2">
              <div class="col-sm-12">
                <label>Measurement Text</label>
                <input type="text" id="description_q2" class="form-control input_det" placeholder="Measurement Text"></textarea>
              </div>
            </div>
            <div class="row form-group">
              <div class="col-sm-12">
                <label>Tolerance Text</label>
                <textarea id="tolerance_text_q2" rows="2" class="form-control input_det" placeholder="Tolerance Text"></textarea>
              </div>
            </div>
            <div class="row form-group">
              <div class="col-sm-6">
                <label>Value</label>
                <input type="number" pattern="[0-9]+([\.,][0-9]+)?" step="any" id="value_1_q2" class="form-control input_det" placeholder="Value">
              </div>
              <div class="col-sm-6">
                <label>Tolerance Value</label>
                <input type="number" pattern="[0-9]+([\.,][0-9]+)?" step="any" id="tolerance_value_q2" class="form-control input_det" placeholder="Tolerance Value">
              </div>
            </div>
          </div>
          <div class="div_P101 div_P201 div_det_additional">
            <div class="row form-group">
              <div class="col-sm-12">
                <label>Description</label>
                <textarea id="description" rows="2" class="form-control input_det" placeholder="Description"></textarea>
              </div>
            </div>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" onclick="add_subprocess_det();"><span class="fa fa-plus"></span> Add Subprocess Detail</button>
      </div>
      </form>
    </div>
  </div>
</div>
</div>


<script type="text/javascript">
  function clickTab(tab) {
    let click = new MouseEvent('click', {
      bubbles: true,
      cancelable: true,
      synthetic: true,
      view: window
    });
    tab.dispatchEvent(click);
    window.scrollTo(0, 0);
  }

  $(function() {
    $("#tabs").tabs();

    $(".navBtn").click(function() {
      let tab = document.getElementById(this.dataset.for);
      validate(this.dataset.for, tab);
    });

    $(".navBtnBack").click(function() {
      let tab = document.getElementById(this.dataset.for);
      validate(this.dataset.for, tab);
      clickTab(tab);
    });
  });


  var arr_process = <?= (isset($arr_process) ? json_encode($arr_process) : '""') ?>;
  if (arr_process == '') {
    arr_process = [];
  }
  var arr_subprocess = <?= (isset($arr_subprocess) ? json_encode($arr_subprocess) : '""') ?>;
  if (arr_subprocess == '') {
    arr_subprocess = [];
  }
  var det_subprocess = [];
  var det_subprocess_det = [];
  var no_subprocess = [];
  var arr_subprocess_det = <?= (isset($arr_subprocess_det) ? json_encode($arr_subprocess_det) : '""') ?>;
  if (arr_subprocess_det == '') {
    arr_subprocess_det = {};
  }
  var all_subprocess_det = <?= (isset($all_subprocess_det) ? json_encode($all_subprocess_det) : '""') ?>;
  if (all_subprocess_det == '') {
    all_subprocess_det = {};
  }
  var init_max_no_process = [];
  var no_process = [];
  var new_sub_process_det = [];
  var chosen_subprocess = <?= (isset($chosen_subprocess) ? json_encode($chosen_subprocess) : '""') ?>;
  if (chosen_subprocess == '') {
    chosen_subprocess = {};
  }

  function validate(flag, tab) {
    if (flag == 'item_subprocess') {
      arr_process = [];
      $('.process-checkbox').each(function() {
        if ($(this).is(':checked')) {
          arr_process.push($(this).val());
          if (chosen_subprocess[$(this).val()] === undefined && $(this).val() != 'A105') {
            chosen_subprocess[$(this).val()] = {};
          }
        } else {
          for (var i in arr_subprocess_det) {
            for (var j in arr_subprocess_det[i]) {
              if (arr_subprocess_det[i] !== undefined) {
                if (arr_subprocess_det[i][j].process_code == $(this).val()) {
                  delete(arr_subprocess_det[i]);
                  for (var k = 0; k < arr_subprocess.length; k++) {
                    if (arr_subprocess[k] == i) {
                      arr_subprocess.splice(k, 1);
                    }
                  }
                }
              }
            }
          }
          delete chosen_subprocess[$(this).val()];
        }
      });
      if (arr_process.length <= 0) {
        alert('Please choose at least one menu');
        return false;
      } else {
        $.ajax({
          type: "POST",
          url: "<?php echo base_url() ?>index.php/master/get_sub_process",
          dataType: "json",
          data: {
            arr_process: arr_process
          },
          success: function(res) {
            var html = '';
            if (Object.keys(res).length > 0) {
              for (var i in res) {
                if (new_sub_process_det[i] == undefined) {
                  new_sub_process_det[i] = {};
                }
                init_max_no_process[i] = res[i].max_number;
                no_process[i] = res[i].max_number;
                no_subprocess[i] = 1;
                if (i != 'A105') {
                  html += '<div class="callout callout-info" id="info" style="width:100%;background-color:lightblue;margin-top:10px"><div class="row"><h5>' + res[i].process_name + '</h5></div></div>';
                  if (i != 'P101' && i != 'P201') {
                    html += '<button type="button" class="btn btn-sm btn-primary" style="margin-bottom:10px" onclick="show_modal_add(\'' + res[i].process_code + '\',\'' + res[i].process_name + '\',\'\');"><span class="fa fa-plus"></span> Add process ' + res[i].process_name + '</button>';
                  }
                  det_subprocess[i] = res[i].detail;
                  for (var j in res[i].detail) {
                    det_subprocess_det[res[i].detail[j].code] = res[i].detail[j];
                  }
                }
                if (i == 'A101') {
                  html += '<table id="table_' + i + '" class="table table-bordered sp"><thead class="thead-light"><tr><th width="10%">#</th><th width="80%">ID</th><th width="10%">Action</th></tr></thead><tbody>';
                } else if (i == 'A102') {
                  html += '<table id="table_' + i + '" class="table table-bordered sp"><thead class="thead-light"><tr><th width="10%">#</th><th>Description</th><th width="10%">Action</th></tr></thead><tbody>';
                } else if (i == 'A103') {
                  html += '<table id="table_' + i + '" class="table table-bordered sp"><thead class="thead-light"><tr><th width="10%">#</th><th width="40%">Description</th><th width="40%">Standar Pemeriksaan</th><th width="10%">Action</th></tr></thead><tbody>';
                } else if (i == 'A104') {
                  html += '<table id="table_' + i + '" class="table table-bordered sp"><thead class="thead-light"><tr><th width="10%">#</th><th width="40%">Parameter Pemeriksaan</th><th width="40%">Standar Pemeriksaan</th><th width="10%">Action</th></tr></thead><tbody>';
                } else if (i == 'Q101') {
                  html += '<div style="overflow-x:auto;"><table id="table_' + i + '" class="table table-bordered sp"><thead class="thead-light"><tr><th width="5%">#</th><th>Process</th><th>Description 1st column</th><th>Optional?<br><small>(Bisa show/hide)</small></th><th>Number of Measurement</th><th>Measurement Text 1</th><th>Measurement Text 2</th><th>Measurement Text 3</th><th>Number of Column<br>in Measurement</th><th>Column Text 1</th><th>Column Text 2</th><th>Column Text 3</th><th width="15%">Action</th></tr></thead><tbody>';
                } else if (i == 'Q201') {
                  html += '<table id="table_' + i + '" class="table table-bordered sp"><thead class="thead-light"><tr><th width="10%">#</th><th>Parameter Pemeriksaan</th><th width="10%">Unit</th><th width="10%">Action</th></tr></thead><tbody>';
                } else if (i == 'P101' || i == 'P201') {
                  html += '<table id="table_' + i + '" class="table table-bordered sp"><thead class="thead-light"><tr><th width="10%">#</th><th>Description</th></tr></thead><tbody>';
                  for (var j in res[i].detail) {
                    html += '<tr><td><input type="checkbox" class="spd" id="' + res[i].detail[j].code + '" ' + (chosen_subprocess[i][res[i].detail[j].code] !== undefined && Object.keys(chosen_subprocess[i][res[i].detail[j].code]).length > 0 ? 'checked' : '') + '></td><td>' + res[i].detail[j].name + '</td></tr>';
                  }
                }
                if (chosen_subprocess[i] !== undefined) {
                  for (var k in chosen_subprocess[i]) {
                    if (i == 'A103' || i == 'A104') {
                      html += '<tr id="' + chosen_subprocess[i][k].code + '"><td>' + no_subprocess[i] + '</td><td>' + replace_convert(chosen_subprocess[i][k].name, 0) + '</td><td>' + replace_convert(chosen_subprocess[i][k].description, 0) + '</td><td><button type="button" class="btn btn-sm btn-warning" onclick="show_modal_add(\'' + i + '\',\'' + chosen_subprocess[i][k].name + '\',\'' + chosen_subprocess[i][k].code + '\')"><span class="fa fa-edit"></span></button>&nbsp;<button type="button" class="btn btn-sm btn-danger" onclick="remove_subprocess(\'' + i + '\',\'' + chosen_subprocess[i][k].code + '\')"><span class="fa fa-times"></span></button></td></tr>';
                    } else if (i == 'Q101') {
                      html += '<tr id="' + chosen_subprocess[i][k].code + '"><td>' + no_subprocess[i] + '</td><td>' + replace_convert(chosen_subprocess[i][k].name, 0) + '</td><td>' + replace_convert(chosen_subprocess[i][k].description, 0) + '</td><td>' + (chosen_subprocess[i][k].is_optional == '1' ? 'Yes' : 'No') + '</td><td>' + chosen_subprocess[i][k].measurement_no + '</td><td>' + replace_convert(chosen_subprocess[i][k].m1_text, 0) + '</td><td>' + replace_convert(chosen_subprocess[i][k].m2_text, 0) + '</td><td>' + replace_convert(chosen_subprocess[i][k].m3_text, 0) + '</td><td>' + chosen_subprocess[i][k].col_no + '</td><td>' + replace_convert(chosen_subprocess[i][k].input_text1, 0) + '</td><td>' + replace_convert(chosen_subprocess[i][k].input_text2, 0) + '</td><td>' + replace_convert(chosen_subprocess[i][k].input_text3, 0) + '</td><td><button type="button" class="btn btn-sm btn-warning" onclick="show_modal_add(\'' + i + '\',\'' + chosen_subprocess[i][k].name + '\',\'' + chosen_subprocess[i][k].code + '\')"><span class="fa fa-edit"></span></button>&nbsp;<button type="button" class="btn btn-sm btn-danger" onclick="remove_subprocess(\'' + i + '\',\'' + chosen_subprocess[i][k].code + '\')"><span class="fa fa-times"></span></button></td></tr>';
                    } else if (i == 'Q201') {
                      html += '<tr id="' + chosen_subprocess[i][k].code + '"><td>' + no_subprocess[i] + '</td><td>' + replace_convert(chosen_subprocess[i][k].name, 0) + '</td><td>' + replace_convert(chosen_subprocess[i][k].unit, 0) + '</td><td><button type="button" class="btn btn-sm btn-warning" onclick="show_modal_add(\'' + i + '\',\'' + chosen_subprocess[i][k].name + '\',\'' + chosen_subprocess[i][k].code + '\')"><span class="fa fa-edit"></span></button>&nbsp;<button type="button" class="btn btn-sm btn-danger" onclick="remove_subprocess(\'' + i + '\',\'' + chosen_subprocess[i][k].code + '\')"><span class="fa fa-times"></span></button></td></tr>';
                    } else if (i != 'P101' && i != 'P201') {
                      html += '<tr id="' + chosen_subprocess[i][k].code + '"><td>' + no_subprocess[i] + '</td><td>' + replace_convert(chosen_subprocess[i][k].name, 0) + '</td><td><button type="button" class="btn btn-sm btn-danger" onclick="remove_subprocess(\'' + i + '\',\'' + chosen_subprocess[i][k].code + '\')"><span class="fa fa-times"></span></button></td></tr>';
                    }
                    no_subprocess[i]++;
                  }
                }

                html += '</tbody></table>';
                if (i == 'Q101') {
                  html += '</div>';
                }
              }
              $('#box_subprocess').html(html);
              clickTab(tab);
            }
          }
        });
      }
    } else if (flag == 'item_subprocessdet') {
      var valid = true;
      $('.spd').each(function() {
        if ($(this).is(':checked')) {
          if ($.inArray($(this).attr('id'), arr_subprocess) == -1) {
            arr_subprocess.push($(this).attr('id'));
            chosen_subprocess[det_subprocess_det[$(this).attr('id')].process_code][det_subprocess_det[$(this).attr('id')].code] = {
              'code': det_subprocess_det[$(this).attr('id')].code,
              'name': det_subprocess_det[$(this).attr('id')].name,
            }
            if (arr_subprocess_det[$(this).attr('id')] === undefined) {
              arr_subprocess_det[$(this).attr('id')] = {};
              all_subprocess_det[det_subprocess_det[$(this).attr('id')].process_code + '_' + $(this).attr('id')] = {};
            }
          }
        } else {
          valid = false;
        }
      });

      for (var i in chosen_subprocess) {
        if (Object.keys(chosen_subprocess[i]).length > 0) {
          for (var j in chosen_subprocess[i]) {
            if ($.inArray(chosen_subprocess[i][j].code, arr_subprocess) == -1) {
              arr_subprocess.push(chosen_subprocess[i][j].code);
            }
            if (arr_subprocess_det[chosen_subprocess[i][j].code] === undefined) {
              arr_subprocess_det[chosen_subprocess[i][j].code] = {};
              all_subprocess_det[i + '_' + chosen_subprocess[i][j].code] = {};
            }
          }
        } else {
          if (i != 'A105') {
            valid = false;
          }
        }
      }

      if (valid) {
        $.ajax({
          type: "POST",
          url: "<?php echo base_url() ?>index.php/master/get_sub_process_det",
          dataType: "json",
          data: {
            arr_subprocess: arr_subprocess
          },
          success: function(res) {
            var html = '';
            // if(Object.keys(res).length > 0){
            for (var i in res) {
              if (Object.keys(new_sub_process_det[i]).length > 0) {
                for (var y in new_sub_process_det[i]) {
                  res[i]['sub_process'][y] = new_sub_process_det[i][y];
                }
              }
              html += '<div class="callout callout-info" id="info" style="width:100%;background-color:lightblue;margin-top:10px"><div class="row"><h5>' + res[i].process_name + '</h5></div></div>';

              if (Object.keys(res[i].sub_process).length > 0) {
                for (var j in res[i].sub_process) {
                  no_subprocess[res[i].sub_process[j].subprocess_code] = 1;
                  html += '<div class="row col-sm-12" style="margin-bottom:10px"><div class="col-sm-6"><strong style="font-size:20px">' + res[i].sub_process[j].subprocess_name + '</strong></div><div class="col-sm-6"><button style="float:right" type="button" class="btn btn-sm btn-primary" style="margin-bottom:10px" onclick="show_modal_add_det(\'' + res[i].process_code + '_' + res[i].sub_process[j].subprocess_code + '\',\'' + res[i].sub_process[j].subprocess_name + '\',\'\');"><span class="fa fa-plus"></span> Add data ' + res[i].sub_process[j].subprocess_name + '</button></div></div><hr>';
                  // if(res[i].sub_process[j].detail.length > 0){
                  if (res[i].process_code == 'Q101') {
                    html += '<table class="table table-bordered spdet" id="table_' + res[i].sub_process[j].subprocess_code + '"><thead class="thead-light"><th width="5%">#</th><th width="10%">Measurement Text</th><th width="10%">Type</th><th width="20%">Tolerance Text</th><th width="10%">Value 1</th><th width="10%">Value 2</th><th width="10%">Tolerance Value</th><th width="15%">Min-Max Value</th><th width="15%">Action</th></thead><tbody>';
                    if (arr_subprocess_det[res[i].sub_process[j].subprocess_code] !== undefined && Object.keys(arr_subprocess_det[res[i].sub_process[j].subprocess_code]).length > 0) {
                      var ok = arr_subprocess_det[res[i].sub_process[j].subprocess_code];
                      for (var k in ok) {
                        html += '<tr id="' + ok[k].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code] + '"><td>' + no_subprocess[res[i].sub_process[j].subprocess_code] + '</td><td>' + ok[k].measurement_text + '</td><td>' + ok[k].type + '</td><td>' + ok[k].tolerance_text + '</td><td>' + ok[k].default_1 + '</td><td>' + ok[k].default_2 + '</td><td>' + ok[k].tolerance_val + '</td><td>Min : ' + ok[k].min_value + '<br>Max : ' + ok[k].max_value + '</td><td><button type="button" class="btn btn-sm btn-warning" onclick="show_modal_add_det(\'' + res[i].process_code + '_' + res[i].sub_process[j].subprocess_code + '\',\'' + res[i].sub_process[j].subprocess_name + '\',\'' + res[i].sub_process[j].subprocess_code + '_' + ok[k].order_no + '\')"><span class="fa fa-edit"></span></button>&nbsp;<button type="button" class="btn btn-sm btn-danger" onclick="remove_subprocess_det(\'' + res[i].process_code + '\',\'' + res[i].sub_process[j].subprocess_code + '_' + ok[k].order_no + '\')"><span class="fa fa-times"></span></button></td></tr>';
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][ok[k].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]] = ok[k];
                        all_subprocess_det[res[i].process_code + '_' + res[i].sub_process[j].subprocess_code][ok[k].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]] = ok[k];
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][ok[k].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]]['order_no'] = no_subprocess[res[i].sub_process[j].subprocess_code];
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][ok[k].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]]['real_id'] = ok[k].subprocess_code + '_' + ok[k].order_no;
                        no_subprocess[res[i].sub_process[j].subprocess_code]++;
                      }
                    } else {
                      for (var k in res[i].sub_process[j].detail) {
                        html += '<tr id="' + res[i].sub_process[j].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code] + '"><td>' + no_subprocess[res[i].sub_process[j].subprocess_code] + '</td><td>' + res[i].sub_process[j].detail[k].measurement_text + '</td><td>' + res[i].sub_process[j].detail[k].type + '</td><td>' + res[i].sub_process[j].detail[k].tolerance_text + '</td><td>' + res[i].sub_process[j].detail[k].default_1 + '</td><td>' + res[i].sub_process[j].detail[k].default_2 + '</td><td>' + res[i].sub_process[j].detail[k].tolerance_val + '</td><td>Min : ' + res[i].sub_process[j].detail[k].min_value + '<br>Max : ' + res[i].sub_process[j].detail[k].max_value + '</td><td><button type="button" class="btn btn-sm btn-warning" onclick="show_modal_add_det(\'' + res[i].process_code + '_' + res[i].sub_process[j].subprocess_code + '\',\'' + res[i].sub_process[j].subprocess_name + '\',\'' + res[i].sub_process[j].subprocess_code + '_' + res[i].sub_process[j].detail[k].order_no + '\')"><span class="fa fa-edit"></span></button>&nbsp;<button type="button" class="btn btn-sm btn-danger" onclick="remove_subprocess_det(\'' + res[i].process_code + '\',\'' + res[i].sub_process[j].subprocess_code + '_' + res[i].sub_process[j].detail[k].order_no + '\')"><span class="fa fa-times"></span></button></td></tr>';
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][res[i].sub_process[j].subprocess_code + '_' + res[i].sub_process[j].detail[k].order_no] = res[i].sub_process[j].detail[k];
                        all_subprocess_det[res[i].process_code + '_' + res[i].sub_process[j].subprocess_code][res[i].sub_process[j].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]] = res[i].sub_process[j].detail[k];
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][res[i].sub_process[j].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]]['order_no'] = no_subprocess[res[i].sub_process[j].subprocess_code];
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][res[i].sub_process[j].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]]['real_id'] = res[i].sub_process[j].subprocess_code + '_' + res[i].sub_process[j].detail[k].order_no;
                        no_subprocess[res[i].sub_process[j].subprocess_code]++;
                      }
                    }
                    html += '</tbody></table>';
                  } else if (res[i].process_code == 'Q201') {
                    html += '<table class="table table-bordered spdet" id="table_' + res[i].sub_process[j].subprocess_code + '"><thead class="thead-light"><tr><th width="10%">#</th><th width="30%">Process</th><th width="10%">Type</th><th width="20%">Tolerance Text</th><th width="10%">Value</th><th width="10%">Tolerance Value</th><th width="10%">Action</th></tr></thead><tbody>';
                    if (arr_subprocess_det[res[i].sub_process[j].subprocess_code] !== undefined && Object.keys(arr_subprocess_det[res[i].sub_process[j].subprocess_code]).length > 0) {
                      var ok = arr_subprocess_det[res[i].sub_process[j].subprocess_code];
                      for (var k in ok) {
                        html += '<tr id="' + ok[k].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code] + '"><td>' + no_subprocess[res[i].sub_process[j].subprocess_code] + '</td><td>' + ok[k].measurement_text + '</td><td>' + ok[k].type + '</td></td><td>' + ok[k].tolerance_text + '' + (ok[k].type == 'is_text' ? '<br>Measurement Text: ' + ok[k].measurement_description : '') + '</td><td>' + ok[k].default_1 + '</td><td>' + ok[k].tolerance_val + '</td><td><button type="button" class="btn btn-sm btn-warning" onclick="show_modal_add_det(\'' + res[i].process_code + '_' + res[i].sub_process[j].subprocess_code + '\',\'' + res[i].sub_process[j].subprocess_name + '\',\'' + res[i].sub_process[j].subprocess_code + '_' + ok[k].order_no + '\')"><span class="fa fa-edit"></span></button>&nbsp;<button type="button" class="btn btn-sm btn-danger" onclick="remove_subprocess_det(\'' + res[i].process_code + '\',\'' + res[i].sub_process[j].subprocess_code + '_' + ok[k].order_no + '\')"><span class="fa fa-times"></span></button></td></tr>';
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][ok[k].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]] = ok[k];
                        all_subprocess_det[res[i].process_code + '_' + res[i].sub_process[j].subprocess_code][ok[k].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]] = ok[k];
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][ok[k].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]]['order_no'] = no_subprocess[res[i].sub_process[j].subprocess_code];
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][ok[k].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]]['real_id'] = ok[k].subprocess_code + '_' + ok[k].order_no;
                        no_subprocess[res[i].sub_process[j].subprocess_code]++;
                      }
                    } else {
                      for (var k in res[i].sub_process[j].detail) {
                        html += '<tr id="' + res[i].sub_process[j].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code] + '"><td>' + no_subprocess[res[i].sub_process[j].subprocess_code] + '</td><td>' + res[i].sub_process[j].detail[k].measurement_text + '</td><td>' + res[i].sub_process[j].detail[k].type + '</td></td><td>' + res[i].sub_process[j].detail[k].tolerance_text + ' ' + (res[i].sub_process[j].detail[k].type == 'is_text' ? '<br>Measurement Text: ' + res[i].sub_process[j].detail[k].measurement_description : '') + '</td><td>' + res[i].sub_process[j].detail[k].default_1 + '</td><td>' + res[i].sub_process[j].detail[k].tolerance_val + '</td><td><button type="button" class="btn btn-sm btn-warning" onclick="show_modal_add_det(\'' + res[i].process_code + '_' + res[i].sub_process[j].subprocess_code + '\',\'' + res[i].sub_process[j].subprocess_name + '\',\'' + res[i].sub_process[j].subprocess_code + '_' + res[i].sub_process[j].detail[k].order_no + '\')"><span class="fa fa-edit"></span></button>&nbsp;<button type="button" class="btn btn-sm btn-danger" onclick="remove_subprocess_det(\'' + res[i].process_code + '\',\'' + res[i].sub_process[j].subprocess_code + '_' + res[i].sub_process[j].detail[k].order_no + '\')"><span class="fa fa-times"></span></button></td></tr>';
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][res[i].sub_process[j].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]] = res[i].sub_process[j].detail[k];
                        all_subprocess_det[res[i].process_code + '_' + res[i].sub_process[j].subprocess_code][res[i].sub_process[j].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]] = res[i].sub_process[j].detail[k];
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][res[i].sub_process[j].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]]['order_no'] = no_subprocess[res[i].sub_process[j].subprocess_code];
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][res[i].sub_process[j].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]]['real_id'] = res[i].sub_process[j].subprocess_code + '_' + res[i].sub_process[j].detail[k].order_no;
                        no_subprocess[res[i].sub_process[j].subprocess_code]++;
                      }
                    }
                    html += '</tbody></table>';
                  } else if (res[i].process_code == 'P101' || res[i].process_code == 'P201') {
                    html += '<table class="table table-bordered spdet" id="table_' + res[i].sub_process[j].subprocess_code + '"><thead class="thead-light"><tr><th width="10%">#</th><th width="30%">Part</th><th width="30%">Description</th><th width="20%">Action</th></tr></thead><tbody>';
                    if (arr_subprocess_det[res[i].sub_process[j].subprocess_code] !== undefined && Object.keys(arr_subprocess_det[res[i].sub_process[j].subprocess_code]).length > 0) {
                      var ok = arr_subprocess_det[res[i].sub_process[j].subprocess_code];
                      for (var k in ok) {
                        html += '<tr id="' + ok[k].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code] + '"><td>' + no_subprocess[res[i].sub_process[j].subprocess_code] + '</td><td>' + ok[k].measurement_text + '</td><td>' + ok[k].measurement_description + '</td><td><button type="button" class="btn btn-sm btn-warning" onclick="show_modal_add_det(\'' + res[i].process_code + '_' + res[i].sub_process[j].subprocess_code + '\',\'' + res[i].sub_process[j].subprocess_name + '\',\'' + res[i].sub_process[j].subprocess_code + '_' + ok[k].order_no + '\')"><span class="fa fa-edit"></span></button>&nbsp;<button type="button" class="btn btn-sm btn-danger" onclick="remove_subprocess_det(\'' + res[i].process_code + '\',\'' + res[i].sub_process[j].subprocess_code + '_' + ok[k].order_no + '\')"><span class="fa fa-times"></span></button></td></tr>';
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][ok[k].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]] = ok[k];
                        all_subprocess_det[res[i].process_code + '_' + res[i].sub_process[j].subprocess_code][ok[k].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]] = ok[k];
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][ok[k].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]]['order_no'] = no_subprocess[res[i].sub_process[j].subprocess_code];
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][ok[k].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]]['real_id'] = ok[k].subprocess_code + '_' + ok[k].order_no;
                        no_subprocess[res[i].sub_process[j].subprocess_code]++;
                      }
                    } else {
                      for (var k in res[i].sub_process[j].detail) {
                        html += '<tr id="' + res[i].sub_process[j].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code] + '"><td>' + no_subprocess[res[i].sub_process[j].subprocess_code] + '</td><td>' + res[i].sub_process[j].detail[k].measurement_text + '</td><td>' + res[i].sub_process[j].detail[k].measurement_description + '</td><td><button type="button" class="btn btn-sm btn-warning" onclick="show_modal_add_det(\'' + res[i].process_code + '_' + res[i].sub_process[j].subprocess_code + '\',\'' + res[i].sub_process[j].subprocess_name + '\',\'' + res[i].sub_process[j].subprocess_code + '_' + res[i].sub_process[j].detail[k].order_no + '\')"><span class="fa fa-edit"></span></button>&nbsp;<button type="button" class="btn btn-sm btn-danger" onclick="remove_subprocess_det(\'' + res[i].process_code + '\',\'' + res[i].sub_process[j].subprocess_code + '_' + res[i].sub_process[j].detail[k].order_no + '\')"><span class="fa fa-times"></span></button></td></tr>';
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][res[i].sub_process[j].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]] = res[i].sub_process[j].detail[k];
                        all_subprocess_det[res[i].process_code + '_' + res[i].sub_process[j].subprocess_code][res[i].sub_process[j].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]] = res[i].sub_process[j].detail[k];
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][res[i].sub_process[j].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]]['order_no'] = no_subprocess[res[i].sub_process[j].subprocess_code];
                        arr_subprocess_det[res[i].sub_process[j].subprocess_code][res[i].sub_process[j].subprocess_code + '_' + no_subprocess[res[i].sub_process[j].subprocess_code]]['real_id'] = res[i].sub_process[j].subprocess_code + '_' + res[i].sub_process[j].detail[k].order_no;
                        no_subprocess[res[i].sub_process[j].subprocess_code]++;
                      }
                    }
                    html += '</tbody></table>';
                  }
                }
                // }
              }
            }
            $('#box_subprocessdet').html(html);
            clickTab(tab);
            // } else {
            //   alert(res);
            // }
          }
        });
      } else {
        alert('Please input all data');
        return false;
      }
    }
  }

  function check(flag) {
    if (flag == '1') {
      $('.menu_cbx').prop('checked', true);
    } else {
      $('.menu_cbx').prop('checked', false);
    }
  }

  function show_modal_add(code, text, id) {
    $('.input_head').val('');
    $('#sub_process_code').attr('disabled', false);
    $('#is_exist_process').attr('disabled', false);
    var html_convert = '<ul class="legend">';
    $.each(convert['type_1'], function(key, index) {
      html_convert += '<li>' + key + ' : ' + index + '</li>';
    });
    html_convert += '</ul>';
    $('#legend_box').html(html_convert);
    $('#sub_process_code').empty();
    $('.div_additional').hide();
    $('#code_subprocess').val(code);
    $('#id_subprocess').val(id);
    $('.div_' + code).show();
    for (var i in det_subprocess[code]) {
      $('#sub_process_code').append('<option value="' + det_subprocess[code][i].code + '" code="' + code + '">' + det_subprocess[code][i].name + '</option>');
    }
    $('.input_head').removeAttr('required');

    //required
    if ($('#code_subprocess').val() == 'Q101') {
      $('#desc_first_column').attr('required', true);
      $('#num_of_measurement').attr('required', true);
      $('#num_of_column').attr('required', true);
    } else if ($('#code_subprocess').val() == 'Q201') {
      $('#unit').attr('required', true);
    } else if ($('#code_subprocess').val() != 'A101' && $('#code_subprocess').val() != 'A102') {
      $('#standar_pemeriksaan').attr('required', true);
    }
    if (id != '') {
      $('#title_modal').html('Edit ' + text);
      $('#is_exist_process').val((chosen_subprocess[code][id].created_by == 'new' ? '0' : '1'));
      $('#is_exist_process').attr('disabled', true);
      change_is_exist_process();
      if ($('#is_exist_process option:selected').val() == '0') {
        $('#sub_process_code_new').val(replace_convert(chosen_subprocess[code][id].name, 0));
      } else {
        $('#sub_process_code').val(chosen_subprocess[code][id].code);
        $('#sub_process_code').attr('disabled', true);
      }
      if (code == 'Q101') {
        $('#desc_first_column').val(chosen_subprocess[code][id].description);
        $('#is_optional').val(chosen_subprocess[code][id].is_optional);
        $('#num_of_measurement').val(chosen_subprocess[code][id].measurement_no);
        $('#measurement_text1').val(chosen_subprocess[code][id].m1_text);
        $('#measurement_text2').val(chosen_subprocess[code][id].m2_text);
        $('#measurement_text3').val(chosen_subprocess[code][id].m3_text);
        $('#num_of_column').val(chosen_subprocess[code][id].col_no);
        $('#column_text1').val(chosen_subprocess[code][id].input_text1);
        $('#column_text2').val(chosen_subprocess[code][id].input_text2);
        $('#column_text3').val(chosen_subprocess[code][id].input_text3);
      } else if (code == 'Q201') {
        $('#unit').val(replace_convert(chosen_subprocess[code][id].unit, 1));
      } else {
        $('#standar_pemeriksaan').val(replace_convert(chosen_subprocess[code][id].description, 1));
      }
    } else {
      $('#is_exist_process').val('1');
      change_is_exist_process();
      $('#title_modal').html('Add Subprocess to ' + text);
      get_detail_sub_process();
    }
    $('#modal_add').modal('show');
  }

  function get_detail_sub_process() {
    if ($('#is_exist_process option:selected').val() == '1') {
      if ($('#sub_process_code option:selected').attr('code') == 'A103' || $('#sub_process_code option:selected').attr('code') == 'A104') {
        $('#standar_pemeriksaan').val(det_subprocess_det[$('#sub_process_code option:selected').val()].description);
      } else {
        $('#standar_pemeriksaan').val('');
      }
      if ($('#sub_process_code option:selected').attr('code') == 'Q101') {
        $('#desc_first_column').val(replace_convert(det_subprocess_det[$('#sub_process_code option:selected').val()].description, 1));
        $('#is_optional').val(det_subprocess_det[$('#sub_process_code option:selected').val()].is_optional);
        $('#num_of_measurement').val(det_subprocess_det[$('#sub_process_code option:selected').val()].measurement_no);
        $('#measurement_text1').val(replace_convert(det_subprocess_det[$('#sub_process_code option:selected').val()].m1_text, 1));
        $('#measurement_text2').val(replace_convert(det_subprocess_det[$('#sub_process_code option:selected').val()].m2_text, 1));
        $('#measurement_text3').val(replace_convert(det_subprocess_det[$('#sub_process_code option:selected').val()].m3_text, 1));
        $('#num_of_column').val(det_subprocess_det[$('#sub_process_code option:selected').val()].col_no);
        $('#column_text1').val(replace_convert(det_subprocess_det[$('#sub_process_code option:selected').val()].input_text1, 1));
        $('#column_text2').val(replace_convert(det_subprocess_det[$('#sub_process_code option:selected').val()].input_text2, 1));
        $('#column_text3').val(replace_convert(det_subprocess_det[$('#sub_process_code option:selected').val()].input_text3, 1));
      } else {
        $('#desc_first_column').val('');
        $('#num_of_measurement').val('');
        $('#measurement_text1').val('');
        $('#measurement_text2').val('');
        $('#measurement_text3').val('');
        $('#num_of_column').val('');
        $('#column_text1').val('');
        $('#column_text2').val('');
        $('#column_text3').val('');
      }
      if ($('#sub_process_code option:selected').attr('code') == 'Q201') {
        $('#unit').val(replace_convert(det_subprocess_det[$('#sub_process_code option:selected').val()].unit, 1));
      } else {
        $('#unit').val('');
      }
    }
  }

  function add_subprocess() {
    if (validateAll('#form_modal_head')) {
      if ($('#is_exist_process option:selected').val() == '1') {
        var id_head = $('#sub_process_code option:selected').val();
      } else if ($('#id_subprocess').val() != '') {
        var id_head = $('#id_subprocess').val();
      } else {
        var id_head = $('#code_subprocess').val() + '' + ((no_process[$('#code_subprocess').val()] + 1) < 10 ? '0' + (no_process[$('#code_subprocess').val()] + 1) : (no_process[$('#code_subprocess').val()] + 1));
      }
      var valid_head = true;
      $.each(chosen_subprocess[$('#code_subprocess').val()], function(key, value) {
        if (chosen_subprocess[$('#code_subprocess').val()][key].name == ($('#is_exist_process option:selected').val() == '1' ? $('#sub_process_code option:selected').text() : $('#sub_process_code_new').val()) && $('#id_subprocess').val() != key) {
          valid_head = false;
        }
      });
      if (valid_head) {
        if ($('#code_subprocess').val() == 'A103' || $('#code_subprocess').val() == 'A104') {
          chosen_subprocess[$('#code_subprocess').val()][id_head] = {
            'code': id_head,
            'name': replace_convert(($('#is_exist_process option:selected').val() == '1' ? $('#sub_process_code option:selected').text() : $('#sub_process_code_new').val()), 0),
            'description': replace_convert($('#standar_pemeriksaan').val(), 0),
            'order_no': no_subprocess[$('#code_subprocess').val()],
            'created_by': ($('#is_exist_process option:selected').val() == '1' ? 'exist' : 'new'),
          };
        } else if ($('#code_subprocess').val() == 'Q101') {
          chosen_subprocess[$('#code_subprocess').val()][id_head] = {
            'code': id_head,
            'name': replace_convert(($('#is_exist_process option:selected').val() == '1' ? $('#sub_process_code option:selected').text() : $('#sub_process_code_new').val()), 0),
            'description': replace_convert($('#desc_first_column').val(), 0),
            'is_optional': $('#is_optional option:selected').val(),
            'measurement_no': $('#num_of_measurement').val(),
            'm1_text': replace_convert($('#measurement_text1').val(), 0),
            'm2_text': replace_convert($('#measurement_text2').val(), 0),
            'm3_text': replace_convert($('#measurement_text3').val(), 0),
            'col_no': $('#num_of_column').val(),
            'input_text1': replace_convert($('#column_text1').val(), 0),
            'input_text2': replace_convert($('#column_text2').val(), 0),
            'input_text3': replace_convert($('#column_text3').val(), 0),
            'order_no': no_subprocess[$('#code_subprocess').val()],
            'created_by': ($('#is_exist_process option:selected').val() == '1' ? 'exist' : 'new'),
          };
        } else if ($('#code_subprocess').val() == 'Q201') {
          chosen_subprocess[$('#code_subprocess').val()][id_head] = {
            'code': id_head,
            'name': replace_convert(($('#is_exist_process option:selected').val() == '1' ? $('#sub_process_code option:selected').text() : $('#sub_process_code_new').val()), 0),
            'order_no': no_subprocess[$('#code_subprocess').val()],
            'unit': replace_convert($('#unit').val(), 0),
            'created_by': ($('#is_exist_process option:selected').val() == '1' ? 'exist' : 'new'),
          };
        } else {
          chosen_subprocess[$('#code_subprocess').val()][id_head] = {
            'code': id_head,
            'name': replace_convert(($('#is_exist_process option:selected').val() == '1' ? $('#sub_process_code option:selected').text() : $('#sub_process_code_new').val()), 0),
            'order_no': no_subprocess[$('#code_subprocess').val()],
            'created_by': ($('#is_exist_process option:selected').val() == '1' ? 'exist' : 'new'),
          };
        }
        $('#modal_add').modal('hide');
        if ($('#is_exist_process option:selected').val() == '0') {
          new_sub_process_det[$('#code_subprocess').val()][id_head] = {};
          new_sub_process_det[$('#code_subprocess').val()][id_head]['subprocess_code'] = id_head;
          new_sub_process_det[$('#code_subprocess').val()][id_head]['subprocess_name'] = replace_convert(($('#is_exist_process option:selected').val() == '1' ? $('#sub_process_code option:selected').text() : $('#sub_process_code_new').val()), 0);
          new_sub_process_det[$('#code_subprocess').val()][id_head]['detail'] = [];
          no_process[$('#code_subprocess').val()]++;
        }
        no_subprocess[$('#code_subprocess').val()]++;
        refresh_grid($('#code_subprocess').val());
      } else {
        alert('Process already exist');
        return false;
      }
    } else {
      const invalid_input = $('#form_modal_head .form-control:invalid');
      setTimeout(function() {
        invalid_input.first().focus();
      }, 300);
    }
  }

  function remove_subprocess(parent_code, code) {
    delete(chosen_subprocess[parent_code][code]);
    delete(arr_subprocess_det[code]);
    for (var i = 0; i < arr_subprocess.length; i++) {
      if (arr_subprocess[i] == code) {
        arr_subprocess.splice(i, 1);
      }
    }
    $('tr#' + code).remove();
    refresh_grid(parent_code);
  }

  function remove_subprocess_det(parent_code, code) {
    var arr_code = code.split('_');
    delete(arr_subprocess_det[arr_code[0]][code]);
    $('tr#' + code).remove();
    refresh_grid_det(parent_code, code);
  }

  function refresh_grid(code) {
    if (chosen_subprocess[code] !== undefined) {
      $('#table_' + code + ' tbody>tr').remove();
      no_subprocess[code] = 1;
      no_process[code] = init_max_no_process[$('#code_subprocess').val()];
      var chosen_subprocess_new = {};
      for (var i in chosen_subprocess[code]) {
        if (code == 'A103' || code == 'A104') {
          var html = '<tr id="' + chosen_subprocess[code][i].code + '"><td>' + no_subprocess[code] + '</td><td>' + replace_convert(chosen_subprocess[code][i].name, 0) + '</td><td>' + replace_convert(chosen_subprocess[code][i].description, 0) + '</td><td><button type="button" class="btn btn-sm btn-warning" onclick="show_modal_add(\'' + code + '\',\'' + replace_convert(chosen_subprocess[code][i].name, 0) + '\',\'' + chosen_subprocess[code][i].code + '\')"><span class="fa fa-edit"></span></button>&nbsp;<button type="button" class="btn btn-sm btn-danger" onclick="remove_subprocess(\'' + code + '\',\'' + chosen_subprocess[code][i].code + '\')"><span class="fa fa-times"></span></button></td></tr>';
        } else if (code == 'Q101') {
          var html = '<tr id="' + chosen_subprocess[code][i].code + '"><td>' + no_subprocess[code] + '</td><td>' + replace_convert(chosen_subprocess[code][i].name, 0) + '</td><td>' + replace_convert(chosen_subprocess[code][i].description, 0) + '</td><td>' + (chosen_subprocess[code][i].is_optional == '1' ? 'Yes' : 'No') + '</td><td>' + chosen_subprocess[code][i].measurement_no + '</td><td>' + replace_convert(chosen_subprocess[code][i].m1_text, 0) + '</td><td>' + replace_convert(chosen_subprocess[code][i].m2_text, 0) + '</td><td>' + replace_convert(chosen_subprocess[code][i].m3_text, 0) + '</td><td>' + chosen_subprocess[code][i].col_no + '</td><td>' + replace_convert(chosen_subprocess[code][i].input_text1, 0) + '</td><td>' + replace_convert(chosen_subprocess[code][i].input_text2, 0) + '</td><td>' + replace_convert(chosen_subprocess[code][i].input_text3, 0) + '</td><td><button type="button" class="btn btn-sm btn-warning" onclick="show_modal_add(\'' + code + '\',\'' + replace_convert(chosen_subprocess[code][i].name, 0) + '\',\'' + chosen_subprocess[code][i].code + '\')"><span class="fa fa-edit"></span></button>&nbsp;<button type="button" class="btn btn-sm btn-danger" onclick="remove_subprocess(\'' + code + '\',\'' + chosen_subprocess[code][i].code + '\')"><span class="fa fa-times"></span></button></td></tr>';
        } else if (code == 'Q201') {
          var html = '<tr id="' + chosen_subprocess[code][i].code + '"><td>' + no_subprocess[code] + '</td><td>' + replace_convert(chosen_subprocess[code][i].name, 0) + '</td><td>' + replace_convert(chosen_subprocess[code][i].unit, 0) + '</td><td><button type="button" class="btn btn-sm btn-warning" onclick="show_modal_add(\'' + code + '\',\'' + replace_convert(chosen_subprocess[code][i].name, 0) + '\',\'' + chosen_subprocess[code][i].code + '\')"><span class="fa fa-edit"></span></button>&nbsp;<button type="button" class="btn btn-sm btn-danger" onclick="remove_subprocess(\'' + code + '\',\'' + chosen_subprocess[code][i].code + '\')"><span class="fa fa-times"></span></button></td></tr>';
        } else {
          var html = '<tr id="' + chosen_subprocess[code][i].code + '"><td>' + no_subprocess[code] + '</td><td>' + replace_convert(chosen_subprocess[code][i].name, 0) + '</td><td><button type="button" class="btn btn-sm btn-danger" onclick="remove_subprocess(\'' + code + '\',\'' + chosen_subprocess[code][i].code + '\')"><span class="fa fa-times"></span></button></td></tr>';
        }
        $('#table_' + code).append(html);
        chosen_subprocess_new[code] = chosen_subprocess[code];
        chosen_subprocess_new[code][i]['order_no'] = no_subprocess[code];
        no_subprocess[code]++;
      }
      chosen_subprocess[code] = {};
      for (var k in chosen_subprocess_new[code]) {
        if (chosen_subprocess_new[code][k].created_by == 'new') {
          var id_head = code + '' + ((no_process[code] + 1) < 10 ? '0' + (no_process[code] + 1) : (no_process[code] + 1));
        } else {
          var id_head = k;
        }
        chosen_subprocess[code][id_head] = chosen_subprocess_new[code][k];
        chosen_subprocess[code][id_head]['code'] = id_head;
        if (chosen_subprocess_new[code][k].created_by == 'new') {
          no_process[code]++;
        }
      }
    }
  }

  function refresh_grid_det(parent_code, code) {
    var arr_code = code.split('_');
    if (arr_subprocess_det[arr_code[0]] !== undefined) {
      $('#table_' + arr_code[0] + ' tbody>tr').remove();
      no_subprocess[arr_code[0]] = 1;
      var arr_subprocess_det_new = {};
      for (var i in arr_subprocess_det[arr_code[0]]) {
        if (parent_code == 'Q101') {
          var html = '<tr id="' + arr_code[0] + '_' + no_subprocess[arr_code[0]] + '"><td>' + no_subprocess[arr_code[0]] + '</td><td>' + replace_convert(arr_subprocess_det[arr_code[0]][i].measurement_text, 0) + '</td><td>' + arr_subprocess_det[arr_code[0]][i].type + '</td><td>' + replace_convert(arr_subprocess_det[arr_code[0]][i].tolerance_text, 0) + '</td><td>' + arr_subprocess_det[arr_code[0]][i].default_1 + '</td><td>' + arr_subprocess_det[arr_code[0]][i].default_2 + '</td><td>' + arr_subprocess_det[arr_code[0]][i].tolerance_val + '</td><td>Min : ' + arr_subprocess_det[arr_code[0]][i].min_value + '<br>Max : ' + arr_subprocess_det[arr_code[0]][i].max_value + '</td><td><button type="button" class="btn btn-sm btn-warning" onclick="show_modal_add_det(\'' + parent_code + '_' + arr_code[0] + '\',\'' + chosen_subprocess[parent_code][arr_code[0]].name + '\',\'' + arr_code[0] + '_' + no_subprocess[arr_code[0]] + '\')"><span class="fa fa-edit"></span></button>&nbsp;<button type="button" class="btn btn-sm btn-danger" onclick="remove_subprocess_det(\'' + parent_code + '\',\'' + arr_code[0] + '_' + no_subprocess[arr_code[0]] + '\')"><span class="fa fa-times"></span></button></td></tr>';
        } else if (parent_code == 'Q201') {
          var html = '<tr id="' + arr_code[0] + '_' + no_subprocess[arr_code[0]] + '"><td>' + no_subprocess[arr_code[0]] + '</td><td>' + replace_convert(arr_subprocess_det[arr_code[0]][i].measurement_text, 0) + '</td><td>' + arr_subprocess_det[arr_code[0]][i].type + '</td></td><td>' + replace_convert(arr_subprocess_det[arr_code[0]][i].tolerance_text + '' + (arr_subprocess_det[arr_code[0]][i].type == 'is_text' ? '<br>Measurement Text: ' + arr_subprocess_det[arr_code[0]][i].measurement_description : ''), 0) + '</td><td>' + arr_subprocess_det[arr_code[0]][i].default_1 + '</td><td>' + arr_subprocess_det[arr_code[0]][i].tolerance_val + '</td><td><button type="button" class="btn btn-sm btn-warning" onclick="show_modal_add_det(\'' + parent_code + '_' + arr_code[0] + '\',\'' + chosen_subprocess[parent_code][arr_code[0]].name + '\',\'' + arr_code[0] + '_' + no_subprocess[arr_code[0]] + '\')"><span class="fa fa-edit"></span></button>&nbsp;<button type="button" class="btn btn-sm btn-danger" onclick="remove_subprocess_det(\'' + parent_code + '\',\'' + arr_code[0] + '_' + no_subprocess[arr_code[0]] + '\')"><span class="fa fa-times"></span></button></td></tr>';
        } else {
          var html = '<tr id="' + arr_code[0] + '_' + no_subprocess[arr_code[0]] + '"><td>' + no_subprocess[arr_code[0]] + '</td><td>' + replace_convert(arr_subprocess_det[arr_code[0]][i].measurement_text, 0) + '</td><td>' + replace_convert(arr_subprocess_det[arr_code[0]][i].measurement_description, 0) + '</td><td><button type="button" class="btn btn-sm btn-warning" onclick="show_modal_add_det(\'' + parent_code + '_' + arr_code[0] + '\',\'' + chosen_subprocess[parent_code][arr_code[0]].name + '\',\'' + arr_code[0] + '_' + no_subprocess[arr_code[0]] + '\')"><span class="fa fa-edit"></span></button>&nbsp;<button type="button" class="btn btn-sm btn-danger" onclick="remove_subprocess_det(\'' + parent_code + '\',\'' + arr_code[0] + '_' + no_subprocess[arr_code[0]] + '\')"><span class="fa fa-times"></span></button></td></tr>';
        }
        arr_subprocess_det_new[arr_code[0] + '_' + no_subprocess[arr_code[0]]] = arr_subprocess_det[arr_code[0]][i];
        arr_subprocess_det_new[arr_code[0] + '_' + no_subprocess[arr_code[0]]]['order_no'] = no_subprocess[arr_code[0]];
        $('#table_' + arr_code[0]).append(html);
        no_subprocess[arr_code[0]]++;
      }
      arr_subprocess_det[arr_code[0]] = {};
      for (var j in arr_subprocess_det_new) {
        arr_subprocess_det[arr_code[0]][j] = arr_subprocess_det_new[j];
      }
    }
  }

  function save_result() {
    console.log('=== SAVE RESULT DEBUG ===');
    console.log('arr_process:', arr_process);
    console.log('chosen_subprocess:', chosen_subprocess);
    console.log('arr_subprocess_det:', arr_subprocess_det);

    var valid = true
    $('.spdet').each(function() {
      var arr_code = $(this).attr('id').split('_');
      if (Object.keys(arr_subprocess_det[arr_code[1]]).length <= 0) {
        valid = false;
      }
    });

    if (validateAll('#item_form')) {
      if (valid) {
        sure(function() {
          console.log('Sending AJAX request...');
          $.ajax({
            type: "POST",
            url: "<?php echo base_url() ?>index.php/master/save_item",
            dataType: "json",
            data: {
              id: $('#id').val(),
              arr_process: arr_process,
              arr_subprocess: chosen_subprocess,
              arr_subprocess_det: arr_subprocess_det,
              item_code: $('#item_code').val(),
              item_name: $('#item_name').val(),
              item_type_id: $('#item_type option:selected').val(),
              endurance_duration: $('#endurance_duration').val()
            },
            success: function(res) {
              console.log('Response:', res);
              if (Array.isArray(res) && res.length == 0) {
                success('Data saved successfully');
                var menu_param = '<?= urlencode(base64_encode($menu_code)) ?>'
                setTimeout(function() {
                  window.location = "<?= base_url() ?>index.php/master/data_item?code=" + menu_param
                }, 1000);
              } else {
                alert(JSON.stringify(res));
              }
            },
            error: function(xhr, status, error) {
              console.error('AJAX Error:', status, error);
              console.error('Response:', xhr.responseText);
              alert('Error: ' + error);
            }
          });
        }, 'Are you sure that data you input are correct?');
      } else {
        alert('Please input all detail');
        return false;
      }
    } else {
      alert('Please input all data');
      return false;
    }
  }

  function show_modal_add_det(code, text, id) {
    $('#measurement_text_exist').attr('disabled', false);
    $('#is_exist').attr('disabled', false);
    var html_convert = '<ul class="legend">';
    $.each(convert['type_1'], function(key, index) {
      html_convert += '<li>' + key + ' : ' + index + '</li>';
    });
    html_convert += '</ul>';
    $('#legend_box_det').html(html_convert);
    var arr_code = code.split('_');
    if (new_sub_process_det[arr_code[0]][arr_code[1]] != undefined) {
      $('#is_exist').val('0');
    } else {
      $('#is_exist').val('1');
    }
    $('#measurement_text_exist').empty();
    $('.input_det').val('');
    $('.div_det_additional').hide();
    $('#title_modal_det').html('Add Subprocess Detail to ' + text);
    $('#code_subprocess_det').val(arr_code[1]);
    $('#parent_code_subprocess_det').val(arr_code[0]);
    $('#id_subprocess_det').val(id);
    $('.div_' + arr_code[0]).show();
    var html = '';
    for (var i in all_subprocess_det) {
      var arr_code_combo = i.split('_');
      if (arr_code_combo[1] == arr_code[1]) {
        for (var j in all_subprocess_det[i]) {
          html += '<option value="' + j + '">' + all_subprocess_det[i][j].measurement_text + '</option>';
        }
      }
    }
    $('#measurement_text_exist').append(html);
    if (id != '') {
      var arr_id = id.split('_');
      $('#is_exist').val((arr_subprocess_det[arr_id[0]][id].created_by == 'new' ? '0' : '1'));
      $('#is_exist').attr('disabled', true);
      change_is_exist();
      if ($('#is_exist option:selected').val() == '0') {
        $('#measurement_text').val(replace_convert(arr_subprocess_det[arr_id[0]][id].measurement_text, 0));
      } else {
        $('#measurement_text_exist').val(arr_subprocess_det[arr_id[0]][id].real_id);
      }

      if ($('#parent_code_subprocess_det').val() == 'Q101') {
        $('#type').val(arr_subprocess_det[arr_id[0]][id].type);
        change_input_det();
        $('#tolerance_text').val(replace_convert(arr_subprocess_det[arr_id[0]][id].tolerance_text, 1));
        $('#value_1').val(arr_subprocess_det[arr_id[0]][id].default_1);
        $('#value_2').val(arr_subprocess_det[arr_id[0]][id].default_2);
        $('#tolerance_value').val(arr_subprocess_det[arr_id[0]][id].tolerance_val);
        $('#min_value').val(arr_subprocess_det[arr_id[0]][id].min_value);
        $('#max_value').val(arr_subprocess_det[arr_id[0]][id].max_value);
      } else if ($('#parent_code_subprocess_det').val() == 'Q201') {
        $('#type_q2').val(arr_subprocess_det[arr_id[0]][id].type);
        change_input_det();
        $('#description_q2').val(arr_subprocess_det[arr_id[0]][id].measurement_description);
        $('#tolerance_text_q2').val(replace_convert(arr_subprocess_det[arr_id[0]][id].tolerance_text, 1));
        $('#tolerance_value_q2').val(arr_subprocess_det[arr_id[0]][id].tolerance_val);
        $('#value_1_q2').val(arr_subprocess_det[arr_id[0]][id].default_1);
      } else {
        $('#description').val(replace_convert(arr_subprocess_det[arr_id[0]][id].measurement_description, 1));
      }
    } else {
      change_is_exist();
      change_input_det();
      change_value_det();
    }

    $('#modal_add_det').modal('show');
  }

  function change_input_det() {
    $('.input_det').removeAttr('required');
    $('.input_det').val('');
    if ($('#parent_code_subprocess_det').val() == 'Q101') {
      $('.div_type').hide();
      if ($('#type option:selected').val() != 'similar') {
        if ($('#type option:selected').val() == 'tolerance' || $('#type option:selected').val() == 'min_max') {
          $('.div_' + $('#type option:selected').val()).show();
          if (chosen_subprocess[$('#parent_code_subprocess_det').val()][$('#code_subprocess_det').val()].col_no == 2) {
            $('.div_value2').show();
          } else {
            $('.div_value2').hide();
          }
          $('#tolerance_text').attr('required', true);
          if ($('#type option:selected').val() == 'tolerance') {
            $('#value_1').attr('required', true);
            $('#tolerance_value').attr('required', true);
          } else if ($('#type option:selected').val() == 'min_max') {
            $('#min_value').attr('required', true);
            $('#max_value').attr('required', true);
          }
        } else {
          $('.div_other').show();
          $('#tolerance_text').attr('required', true);
          $('#tolerance_value').attr('required', true);
        }
        $('.div_ttext').show();
      } else {
        $('.div_ttext').hide();
      }
    } else if ($('#parent_code_subprocess_det').val() == 'Q201') {
      $('.div_text_q2').hide();
      if ($('#type_q2 option:selected').val() == 'is_text') {
        $('.div_text_q2').show();
      } else {
        $('.div_text_q2').hide();
        if ($('#type_q2 option:selected').val() == 'tolerance') {
          $('#tolerance_text_q2').attr('required', true);
          $('#value_1_q2').attr('required', true);
          $('#tolerance_value_q2').attr('required', true);
        } else {
          $('#tolerance_text_q2').attr('required', true);
          $('#tolerance_value_q2').attr('required', true);
        }
      }
    } else {
      $('#description').attr('required', true);
    }
  }

  function change_value_det() {
    if ($('#is_exist option:selected').val() == '1' && $('#measurement_text_exist option:selected').val() != '' && $('#measurement_text_exist option:selected').val() != undefined) {
      if ($('#parent_code_subprocess_det').val() == 'Q101') {
        $('#type').val(all_subprocess_det[$('#parent_code_subprocess_det').val() + '_' + $('#code_subprocess_det').val()][$('#measurement_text_exist option:selected').val()].type);
        $('#tolerance_text').val(replace_convert(all_subprocess_det[$('#parent_code_subprocess_det').val() + '_' + $('#code_subprocess_det').val()][$('#measurement_text_exist option:selected').val()].tolerance_text, 1));
        $('#value_1').val(all_subprocess_det[$('#parent_code_subprocess_det').val() + '_' + $('#code_subprocess_det').val()][$('#measurement_text_exist option:selected').val()].default_1);
        $('#value_2').val(all_subprocess_det[$('#parent_code_subprocess_det').val() + '_' + $('#code_subprocess_det').val()][$('#measurement_text_exist option:selected').val()].default_2);
        $('#tolerance_value').val(all_subprocess_det[$('#parent_code_subprocess_det').val() + '_' + $('#code_subprocess_det').val()][$('#measurement_text_exist option:selected').val()].tolerance_val);
        $('#min_value').val(all_subprocess_det[$('#parent_code_subprocess_det').val() + '_' + $('#code_subprocess_det').val()][$('#measurement_text_exist option:selected').val()].min_value);
        $('#max_value').val(all_subprocess_det[$('#parent_code_subprocess_det').val() + '_' + $('#code_subprocess_det').val()][$('#measurement_text_exist option:selected').val()].max_value);
      } else if ($('#parent_code_subprocess_det').val() == 'Q201') {
        $('#type_q2').val(all_subprocess_det[$('#parent_code_subprocess_det').val() + '_' + $('#code_subprocess_det').val()][$('#measurement_text_exist option:selected').val()].type);
        $('#tolerance_text_q2').val(replace_convert(all_subprocess_det[$('#parent_code_subprocess_det').val() + '_' + $('#code_subprocess_det').val()][$('#measurement_text_exist option:selected').val()].tolerance_text, 1));
        $('#tolerance_value_q2').val(all_subprocess_det[$('#parent_code_subprocess_det').val() + '_' + $('#code_subprocess_det').val()][$('#measurement_text_exist option:selected').val()].tolerance_val);
        $('#value_1_q2').val(all_subprocess_det[$('#parent_code_subprocess_det').val() + '_' + $('#code_subprocess_det').val()][$('#measurement_text_exist option:selected').val()].default_1);
      } else {
        $('#description').val(replace_convert(all_subprocess_det[$('#parent_code_subprocess_det').val() + '_' + $('#code_subprocess_det').val()][$('#measurement_text_exist option:selected').val()].measurement_description, 1));
      }
    }
  }

  function change_is_exist() {
    $('.div_existing').hide();
    $('.div_new').hide();
    if ($('#is_exist option:selected').val() == '1') {
      $('.div_existing').show();
      change_value_det();
      $('#measurement_text').removeAttr('required');
    } else {
      $('.div_new').show();
      $('.input_det').val('');
      $('#measurement_text').attr('required', true);
    }
  }

  function change_is_exist_process() {
    $('.div_existing').hide();
    $('.div_new').hide();
    if ($('#is_exist_process option:selected').val() == '1') {
      $('.div_existing').show();
      get_detail_sub_process();
      $('#sub_process_code_new').removeAttr('required');
    } else {
      $('.div_new').show();
      $('.input_head').val('');
      $('#sub_process_code_new').attr('required', true);
    }
  }

  function add_subprocess_det() {
    if (validateAll('#form_modal_det')) {
      if ($('#id_subprocess_det').val() != '') {
        var id_det = $('#id_subprocess_det').val();
      } else {
        var id_det = $('#code_subprocess_det').val() + '_' + no_subprocess[$('#code_subprocess_det').val()];
      }
      var valid_det = true;
      $.each(arr_subprocess_det[$('#code_subprocess_det').val()], function(key, value) {
        if (arr_subprocess_det[$('#code_subprocess_det').val()][key].measurement_text == ($('#is_exist option:selected').val() == '1' ? $('#measurement_text_exist option:selected').text() : $('#measurement_text').val()) && $('#id_subprocess_det').val() != key) {
          valid_det = false;
        }
      });
      if (valid_det) {
        if ($('#parent_code_subprocess_det').val() == 'Q101') {
          arr_subprocess_det[$('#code_subprocess_det').val()][id_det] = {
            'process_code': $('#parent_code_subprocess_det').val(),
            'sub_process_code': $('#code_subprocess_det').val(),
            'subprocess_code': $('#code_subprocess_det').val(),
            'subprocess_name': chosen_subprocess[$('#parent_code_subprocess_det').val()][$('#code_subprocess_det').val()].name,
            'measurement_text': replace_convert(($('#is_exist option:selected').val() == '1' ? $('#measurement_text_exist option:selected').text() : $('#measurement_text').val()), 0),
            'measurement_description': null,
            'type': $('#type option:selected').val(),
            'default_1': $('#value_1').val(),
            'default_2': $('#value_2').val(),
            'tolerance_val': $('#tolerance_value').val(),
            'tolerance_text': replace_convert($('#tolerance_text').val(), 0),
            'min_value': $('#min_value').val(),
            'max_value': $('#max_value').val(),
            'order_no': no_subprocess[$('#code_subprocess_det').val()],
            'created_by': ($('#is_exist option:selected').val() == '1' ? 'exist' : 'new'),
          }
        } else if ($('#parent_code_subprocess_det').val() == 'Q201') {
          arr_subprocess_det[$('#code_subprocess_det').val()][id_det] = {
            'process_code': $('#parent_code_subprocess_det').val(),
            'sub_process_code': $('#code_subprocess_det').val(),
            'subprocess_code': $('#code_subprocess_det').val(),
            'subprocess_name': chosen_subprocess[$('#parent_code_subprocess_det').val()][$('#code_subprocess_det').val()].name,
            'measurement_text': replace_convert(($('#is_exist option:selected').val() == '1' ? $('#measurement_text_exist option:selected').text() : $('#measurement_text').val()), 0),
            'measurement_description': $('#description_q2').val(),
            'type': $('#type_q2 option:selected').val(),
            'default_1': $('#value_1_q2').val(),
            'default_2': 0,
            'tolerance_val': $('#tolerance_value_q2').val(),
            'tolerance_text': replace_convert($('#tolerance_text_q2').val(), 0),
            'min_value': 0,
            'max_value': 0,
            'order_no': no_subprocess[$('#code_subprocess_det').val()],
            'created_by': ($('#is_exist option:selected').val() == '1' ? 'exist' : 'new'),
          }
        } else {
          arr_subprocess_det[$('#code_subprocess_det').val()][id_det] = {
            'process_code': $('#parent_code_subprocess_det').val(),
            'sub_process_code': $('#code_subprocess_det').val(),
            'subprocess_code': $('#code_subprocess_det').val(),
            'subprocess_name': chosen_subprocess[$('#parent_code_subprocess_det').val()][$('#code_subprocess_det').val()].name,
            'measurement_text': replace_convert(($('#is_exist option:selected').val() == '1' ? $('#measurement_text_exist option:selected').text() : $('#measurement_text').val()), 0),
            'measurement_description': replace_convert($('#description').val(), 0),
            'type': null,
            'default_1': 0,
            'default_2': 0,
            'tolerance_val': 0,
            'tolerance_text': null,
            'min_value': 0,
            'max_value': 0,
            'order_no': no_subprocess[$('#code_subprocess_det').val()],
            'created_by': ($('#is_exist option:selected').val() == '1' ? 'exist' : 'new'),
          }
        }
        if ($('#is_exist option:selected').val() == '1') {
          arr_subprocess_det[$('#code_subprocess_det').val()][id_det]['real_id'] = $('#measurement_text_exist option:selected').val();
        }
        // $('#table_'+$('#code_subprocess_det').val()).append(html);
        $('#modal_add_det').modal('hide');
        if ($('#id_subprocess_det').val() == '') {
          no_subprocess[$('#code_subprocess_det').val()]++;
        }
        refresh_grid_det($('#parent_code_subprocess_det').val(), $('#code_subprocess_det').val());
      } else {
        alert('This measurement already exist. Please check the data');
        return false;
      }
    } else {
      const invalid_input = $('#form_modal_det .form-control:invalid');
      setTimeout(function() {
        invalid_input.first().focus();
      }, 300);
    }
  }

  function edit_subprocess_det(parent_code, code) {
    var arr_code = code.split('_');
    $('#is_exist').val((arr_subprocess_det[arr_code[0]][code].created_by == 'new' ? '0' : '1'));
    change_is_exist();
    if ($('#is_exist option:selected').val() == '1') {
      $('#measurement_text').val(arr_subprocess_det[arr_code[0]][code].measurement_text);
    } else {
      $('#measurement_text_exist').val(arr_subprocess_det[arr_code[0]][code].real_id);
    }
    $('#modal_add_det').modal('show');
  }
</script>