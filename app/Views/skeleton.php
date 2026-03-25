<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>E-DHR PT. Jayamas Medica Industri</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url('assets/plugins/fontawesome-free/css/all.min.css'); ?>">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="<?php echo base_url('assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css'); ?>">
  <!-- iCheck -->
  <link rel="stylesheet" href="<?php echo base_url('assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css'); ?>">
  <!-- JQVMap -->
  <link rel="stylesheet" href="<?php echo base_url('assets/plugins/jqvmap/jqvmap.min.css'); ?>">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url('assets/dist/css/adminlte.min.css'); ?>">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="<?php echo base_url('assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css'); ?>">
  <!-- Select2 -->
  <link rel="stylesheet" href="<?= base_url('assets'); ?>/plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="<?= base_url('assets'); ?>/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="<?php echo base_url('assets/plugins/daterangepicker/daterangepicker.css'); ?>">
  <!-- summernote -->
  <link rel="stylesheet" href="<?php echo base_url('assets/plugins/summernote/summernote-bs4.min.css'); ?>">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?= base_url('assets'); ?>/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?= base_url('assets'); ?>/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <!-- smartWizard -->
  <link rel="stylesheet" href="<?= base_url('assets'); ?>/plugins/smartWizard/css/smart_wizard.css">
  <link rel="stylesheet" href="<?= base_url('assets'); ?>/plugins/smartWizard/css/smart_wizard_all.css">
  <link rel="stylesheet" href="<?= base_url('assets'); ?>/plugins/smartWizard/css/smart_wizard_arrows.css">
  <link rel="stylesheet" href="<?= base_url('assets'); ?>/plugins/smartWizard/css/smart_wizard_progress.css">
  <!-- jQuery UI -->
  <link rel="stylesheet" href="<?php echo base_url('assets/plugins/jquery-ui/jquery-ui.css'); ?>">

  <style>
    .modal-backdrop {
      display: none !important;
    }

    .preloader {
      display: none !important;
    }

    .control-sidebar,
    .control-sidebar-slide-open::before {
      display: none !important;
    }

    body.modal-open,
    body.control-sidebar-slide-open {
      overflow: auto !important;
      padding-right: 0 !important;
    }
  </style>

  <!--Highchart -->
  <script src="<?php echo base_url('assets/plugins/highcharts/highcharts.js'); ?>"></script>
  <script src="<?php echo base_url('assets/plugins/highcharts/highcharts-3d.js'); ?>"></script>
  <script src="<?php echo base_url('assets/plugins/highcharts/modules/data.js'); ?>"></script>
  <script src="<?php echo base_url('assets/plugins/highcharts/modules/drilldown.js'); ?>"></script>
  <script src="<?php echo base_url('assets/plugins/highcharts/modules/exporting.js'); ?>"></script>
  <script src="<?php echo base_url('assets/plugins/highcharts/modules/no-data-to-display.js'); ?>"></script>
  <script src="<?php echo base_url('assets/plugins/highcharts/highcharts-more.js'); ?>"></script>
  <!-- jQuery -->
  <script src="<?php echo base_url('assets/plugins/jquery/jquery.min.js'); ?>"></script>
  <!-- jQuery UI -->
  <script src="<?php echo base_url('assets/plugins/jquery-ui/jquery-ui.min.js'); ?>"></script>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-light-lightblue" style="padding-top:10px;">
      <span class="brand-text font-weight-bold">
        <center>E-DHR<br><?= $company_name ?></center>
      </span>
      <center style="padding-bottom:10px"><small><span class="fa fa-user"></span> Welcome <?= $user->name ?></small></center>

      <!-- Sidebar -->
      <div class="sidebar" style="background-color: #d7d7d7; padding-top:20px">
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

            <li class="nav-item">
              <a href="<?= base_url() ?>index.php/dashboard" class="nav-link <?= ('dashboard' == $encrypt_code ? 'active' : '') ?>">
                <i class="nav-icon fa fa-home"></i>
                <p>Dashboard</p>
              </a>
            </li>

            <?php if (!empty($menu)) {
              foreach ($menu as $row) { ?>
                <li class="nav-item">
                  <hr style="border-top: 2px solid black;">
                  &nbsp;&nbsp;&nbsp;&nbsp;<i class="nav-icon fa fa-cube"></i><strong><?= $row['name'] ?></strong>
                  <hr style="border-top: 1px dashed #3c8dbc;">
                  <?php if (!empty($row['submenu'])) {
                    foreach ($row['submenu'] as $row1) { ?>
                      <ul class="nav nav-pills nav-sidebar flex-column">
                        <li class="nav-item" url="<?= $row1->url ?>">
                          <a href="<?= base_url() ?>index.php/<?= $row1->url ?>?code=<?= urlencode(base64_encode($row1->code)) ?>"
                            class="nav-link <?= ($row1->code == $encrypt_code ? 'active' : '') ?>">
                            &#8226; <p><?= $row1->name ?></p>
                          </a>
                        </li>
                      </ul>
                  <?php }
                  } ?>
                </li>
            <?php }
            } ?>

            <li class="nav-item">
              <hr style="border-top: 2px solid black;">
              <a href="<?= base_url() ?>index.php/master" class="nav-link <?= ('master' == $encrypt_code ? 'active' : '') ?>">
                <i class="nav-icon fa fa-key"></i>
                <p>Change Password</p>
              </a>
            </li>

            <li class="nav-item">
              <hr style="border-top: 2px solid black;">
              <a href="javascript:void(0)" onclick="backup_database()" class="nav-link">
                <i class="nav-icon fa fa-database"></i>
                <p>Backup Database</p>
              </a>
            </li>

            <li class="nav-item">
              <hr style="border-top: 2px solid black;">
              <a href="<?= base_url() ?>index.php/login/logout" class="nav-link">
                <i class="nav-icon fa fa-arrow-circle-left"></i>
                <p>Logout</p>
              </a>
            </li>

            <li class="nav-item"><br></li>
            <li class="nav-item"><br></li>
          </ul>
        </nav>
      </div>
      <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
      <?= $body ?>
    </div>

    <footer class="main-footer">
      <small><strong>Copyright &copy; 2022 Handy</strong> All rights reserved.</small>
      <div class="float-right d-none d-sm-inline-block">
        <small><b>Version</b> 1.0.0</small>
      </div>
    </footer>

  </div>
  <!-- ./wrapper -->

  <!-- Modal Konfirmasi / Alert Global -->
  <div class="modal fade" id="aysModal" tabindex="-1" role="dialog" aria-labelledby="aysModalLabel">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header btn-warning ays">
          <h4 class="modal-title"><i class="fa fa-exclamation-triangle"></i> Warning</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <div class="modal-header btn-danger alrt">
          <h4 class="modal-title"><i class="fa fa-exclamation-circle"></i> Alert!</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <div class="modal-header btn-success success">
          <h4 class="modal-title"><i class="fa fa-exclamation-circle"></i> Success!</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <div class="modal-body" id="aysModalBody">Are you sure?</div>
        <div class="modal-footer">
          <button type="button" class="ays btn btn-danger" data-dismiss="modal">No</button>
          <button type="button" class="ays btn btn-success" id="aysModalYes">Yes</button>
          <button type="button" class="alrt success btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================== SCRIPTS ===================== -->
  <script>
    $.widget.bridge('uibutton', $.ui.button)
  </script>

  <!-- Plugins kondisional -->
  <?php if (!empty($plugins)) {
    foreach ($plugins as $value) {
      if ($value == 'datatables') { ?>
        <script src="<?= base_url('assets'); ?>/plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="<?= base_url('assets'); ?>/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
        <script src="<?= base_url('assets'); ?>/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
        <script src="<?= base_url('assets'); ?>/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
      <?php } elseif ($value == 'wizard') { ?>
        <script src="<?= base_url('assets') ?>/plugins/smartWizard/js/jquery.smartWizard.js"></script>
      <?php } elseif ($value == 'upload') { ?>
        <script src="<?= base_url('assets') ?>/plugins/form/jquery.form.min.js"></script>
  <?php } else {
        echo $value;
      }
    }
  } ?>

  <!-- Bootstrap 4 -->
  <script src="<?php echo base_url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
  <!-- ChartJS -->
  <script src="<?php echo base_url('assets/plugins/chart.js/Chart.min.js'); ?>"></script>
  <!-- Sparkline -->
  <script src="<?php echo base_url('assets/plugins/sparklines/sparkline.js'); ?>"></script>
  <!-- JQVMap -->
  <script src="<?php echo base_url('assets/plugins/jqvmap/jquery.vmap.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets/plugins/jqvmap/maps/jquery.vmap.usa.js'); ?>"></script>
  <!-- jQuery Knob -->
  <script src="<?php echo base_url('assets/plugins/jquery-knob/jquery.knob.min.js'); ?>"></script>
  <!-- Moment + Daterangepicker -->
  <script src="<?php echo base_url('assets/plugins/moment/moment.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets/plugins/daterangepicker/daterangepicker.js'); ?>"></script>
  <!-- Tempusdominus -->
  <script src="<?php echo base_url('assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js'); ?>"></script>
  <!-- Summernote -->
  <script src="<?php echo base_url('assets/plugins/summernote/summernote-bs4.min.js'); ?>"></script>
  <!-- overlayScrollbars -->
  <script src="<?php echo base_url('assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js'); ?>"></script>
  <!-- AdminLTE -->
  <script src="<?php echo base_url('assets/dist/js/adminlte.js'); ?>"></script>
  <!-- Select2 -->
  <script src="<?= base_url('assets'); ?>/plugins/select2/js/select2.js"></script>
  <!-- jQuery Validation -->
  <script src="<?= base_url('assets'); ?>/plugins/jquery-validation/jquery.validate.min.js"></script>
  <script src="<?= base_url('assets'); ?>/plugins/jquery-validation/additional-methods.min.js"></script>

  <script type="text/javascript">
    var convert = <?= json_encode($convert) ?>;

    // -------------------------------------------------------
    // Inisialisasi global
    // -------------------------------------------------------
    $(document).ready(function() {

      // Select2
      $('.select2').select2();
      $('.select2bs4').select2({
        theme: 'bootstrap4'
      });

      // Datepicker
      $('.date').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true,
        language: 'id',
        orientation: 'bottom auto',
        pickerPosition: 'top-left'
      });

      $('.time').datetimepicker({
        format: 'HH:mm:ss'
      });

      // ---------------------------------------------------------
      // FIX OVERLAY: Bersihkan backdrop saat halaman pertama load
      // ---------------------------------------------------------
      cleanupModal();
    });

    // ---------------------------------------------------------
    // FIX OVERLAY: Bersihkan backdrop setiap kali modal ditutup
    // ---------------------------------------------------------
    $(document).on('hidden.bs.modal', '.modal', function() {
      cleanupModal();
    });

    // ---------------------------------------------------------
    // FIX OVERLAY: Bersihkan backdrop jika modal di-hide manual
    // ---------------------------------------------------------
    $(document).on('hide.bs.modal', '.modal', function() {
      setTimeout(cleanupModal, 300); // tunggu animasi selesai
    });

    function cleanupModal() {
      $('.modal-backdrop').remove();
      $('body').removeClass('modal-open');
      $('body').css({
        'overflow': 'auto',
        'padding-right': '0'
      });
    }

    // -------------------------------------------------------
    // Helper: konversi teks
    // -------------------------------------------------------
    function replace_convert(text, flag) {
      if (text != '') {
        $.each(convert['type_' + flag], function(key1, val1) {
          text = text.replace(key1, val1);
        });
        if (flag == 0) {
          return text.replace(/(?:\r|\n|\r\n)/g, '<br>');
        } else {
          return text.replace(/<br *\/?>/gi, '\n');
        }
      } else {
        return text;
      }
    }

    // -------------------------------------------------------
    // Modal helpers
    // -------------------------------------------------------
    function alert(text, type) {
      $('#aysModalBody').html(text);
      showIt('alrt', type);
    }

    function success(text) {
      $('#aysModalBody').html(text);
      showIt('success');
    }

    function sure(callback, customText) {
      // Lepas listener lama dulu agar tidak menumpuk
      $('#aysModalYes').off('click').on('click', function() {
        $('#aysModal').modal('hide');
        setTimeout(callback, 500);
      });

      $('#aysModal').off('hidden.bs.modal').on('hidden.bs.modal', function() {
        $('#aysModalYes').off('click');
        cleanupModal(); // FIX: pastikan backdrop bersih
      });

      $('#aysModalBody').html(customText || 'Are you sure?');
      showIt('ays');
    }

    function showIt(showBtnCls, type) {
      // FIX: Bersihkan backdrop sebelum buka modal baru
      cleanupModal();

      if (type) {
        $('#aysModal .modal-dialog').addClass('modal-' + type);
      } else {
        $('#aysModal .modal-dialog').attr('class', 'modal-dialog modal-sm');
      }

      $('#aysModal .modal-header').hide();
      $('#aysModal .modal-footer button').hide();
      $('#aysModal .modal-header.' + showBtnCls).show();
      $('.' + showBtnCls).show();

      $('#aysModal').modal({
        backdrop: false,
        keyboard: true
      }); // backdrop: false = tidak buat overlay hitam
      $('#aysModal').modal('show');
    }

    function validateAll(selector) {
      return $(selector + ' .form-control:invalid, ' + selector + ' .form-select:invalid').length <= 0;
    }

    function backup_database() {
      sure(function() {
        window.location.href = '<?= base_url() ?>index.php/backup/export_database';
      }, 'Backup database akan diunduh. Lanjutkan?');
    }
  </script>

</body>

</html>