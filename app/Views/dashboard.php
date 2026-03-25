<div class="container-fluid">
  <div class="content-header">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Dashboard</h1>
      </div><!-- /.col -->
    </div>
  </div>
  <section class="content">
      <div class="container-fluid">
        <div class="card card-primary card-outline card-outline-tabs">
          <div class="card-body">
            <div class="row form-group">
                <div class="col-sm-5">
                    <h5>Annual Production</h5>
                </div>
                <div class="col-sm-1">From</div>
                <div class="col-sm-4">
                    <input type="text" id="start_year" class="form-control datetimepicker-input" data-toggle="datetimepicker" placeholder="Start Year" value="2015">
                </div>
                <div class="col-sm-2">
                    <button type="button" class="btn btn-secondary" onclick="get_annual()"><span class="fa fa-search"></span> Search</button>
                </div>
            </div><hr>
            <div class="row form-group">
                <div id="annual_chart" class="col-sm-12"></div>
            </div>
          </div>
          <!-- /.card -->
        </div>
        <div class="card card-primary card-outline card-outline-tabs">
          <div class="card-body">
            <div class="row form-group">
                <div class="col-sm-5">
                    <h5>Monthly Production</h5>
                </div>
                <div class="col-sm-1">Year</div>
                <div class="col-sm-4">
                    <input type="text" id="month_year" class="form-control datetimepicker-input" data-toggle="datetimepicker" placeholder="Month Year" value="<?=date('Y')?>">
                    <!-- <select id="month" class="form-control form-select">
                    <?php
                        // for ($i = 0; $i < 12; $i++) {
                        //     $time = strtotime(sprintf('%d months', $i));   
                        //     $label = date('F', $time);   
                        //     $value = date('n', $time);
                        //     echo "<option value='$value'>$label</option>";
                        // }
                        ?>
                    </select> -->
                </div>
                <div class="col-sm-2">
                    <button type="button" class="btn btn-secondary" onclick="get_monthly();"><span class="fa fa-search"></span> Search</button>
                </div>
            </div><hr>
            <div class="row form-group">
                <div id="monthly_chart" class="col-sm-12"></div>
            </div>
          </div>
          <!-- /.card -->
        </div>
        <div class="card card-primary card-outline card-outline-tabs">
          <div class="card-body">
            <div class="row form-group">
                <div class="col-sm-5">
                    <h5>Daily Production</h5>
                </div>
                <div class="col-sm-1">Month Year</div>
                <div class="col-sm-4">
                    <input type="text" id="date" class="form-control datetimepicker-input" data-toggle="datetimepicker" placeholder="Date" value="<?=date('m-Y')?>">
                </div>
                <div class="col-sm-2">
                    <button type="button" class="btn btn-secondary" onclick="get_daily()"><span class="fa fa-search"></span> Search</button>
                </div>
            </div><hr>
            <div class="row form-group">
                <div id="daily_chart" class="col-sm-12"></div>
            </div>
          </div>
          <!-- /.card -->
        </div>
        <div class="card card-primary card-outline card-outline-tabs">
          <div class="card-body">
            <div class="row form-group">
                <div class="col-sm-6">
                    <!-- <h5>Rework Summary</h5> -->
                </div>
            </div>
            <div class="row form-group">
                <div id="rework_chart" class="col-sm-12"></div>
                <div class="col-sm-12"><br><br>
                    <table class="table table-bordered table-sm">
                        <thead class="thead-light">
                            <tr style="text-align:center">
                                <th>Unit</th><th>Total Rework</th><th>Repaired</th><th>Pending</th>
                            </tr>
                        </thead>
                        <tbody id="body_rework"></tbody>
                        <tfoot class="thead-light">
                            <tr >
                                <th>TOTAL</th><th id="total_rework" style="text-align:center"></th><th id="total_repaired" style="text-align:center"></th><th id="total_pending" style="text-align:center;background-color:#f7f783"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
          </div>
          <!-- /.card -->
        </div>
      </div>
    </section>
</div>
<script type="text/javascript">
    $(function(){
        Highcharts.setOptions({
            global: {
              useUTC: true,
              timezoneOffset: 300 //UTC-5:00 time zone

            }
        });
        $('#start_year,#month_year').datetimepicker({
            format: 'YYYY',
        });
        $('#date').datetimepicker({
            format: 'MM-YYYY',
        });

        get_annual();
        get_monthly();
        get_daily();
        get_rework();
    });

    function get_annual(){
        $.ajax({
            type:"POST",
            url:"<?php echo base_url() ?>index.php/dashboard/get_annual",
            data:{
                start_year : $('#start_year').val()
            },
            dataType:"json",
            success:function (res) {
                var chartSeriesData = [];
                var chartCategory = [];

                $.each(res.annual, function() {
                    var series_name = this.name;
                    var series_data = this.data;

                    var series = {
                      'name' : series_name,
                      'data' : series_data
                    };
                    chartSeriesData.push(series);
                });
                for(var i=res.start_year;i<=res.end_year;i++){
                    chartCategory.push(parseInt(i));
                }
                Highcharts.chart('annual_chart', {
                    chart: {
                        type: 'column'
                    },
                    title: {
                        text: 'Annual Production'
                    },
                    subtitle: {
                        text: 'Year '+res.start_year+' to '+res.end_year
                    },
                    xAxis: {
                        categories : chartCategory
                    },
                    yAxis: {
                        min: 0,
                        title: {
                            text: 'Number of units'
                        },
                        tickInterval :'5'
                    },
                    tooltip: {
                        headerFormat: '<span style="font-size:10px">Tahun {point.key}</span><table>',
                        pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                            '<td style="padding:0"><b>{point.y} units</b></td></tr>',
                        footerFormat: '</table>',
                        shared: true,
                        useHTML: true
                    },
                    plotOptions: {
                        column: {
                            pointPadding: 0.2,
                            borderWidth: 0
                        }
                    },
                    series: chartSeriesData,
                    legend: {
                        layout: 'vertical',
                        align: 'right',
                        verticalAlign: 'middle'
                    },
                });
            }
        });
    }

    function GetMonthName(monthNumber) {
      var months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
      return months[monthNumber - 1];
    }

    function get_monthly(){
        $.ajax({
            type:"POST",
            url:"<?php echo base_url() ?>index.php/dashboard/get_monthly",
            data:{
                year : $('#month_year').val()
            },
            dataType:"json",
            success:function (res) {
                var chartSeriesData = [];
                var chartCategory = [];

                $.each(res.monthly, function() {
                    var series_name = this.name;
                    var series_data = this.data;

                    var series = {
                      'name' : series_name,
                      'data' : series_data
                    };
                    chartSeriesData.push(series);
                });
                for(var i=1;i<=12;i++){
                    chartCategory.push(GetMonthName(i));
                }
                Highcharts.chart('monthly_chart', {
                    title: {
                        text: 'Monthly Production'
                    },

                    subtitle: {
                        text: 'Year '+res.year
                    },

                    yAxis: {
                        title: {
                            text: 'Number of units'
                        }
                    },

                    xAxis: {
                        categories: chartCategory,
                        crosshair: true
                    },

                    legend: {
                        layout: 'vertical',
                        align: 'right',
                        verticalAlign: 'middle'
                    },


                    series: chartSeriesData,
                    tooltip: {
                        headerFormat: '<span style="font-size:10px">Bulan {point.key}</span><table>',
                        pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                            '<td style="padding:0"><b>{point.y} units</b></td></tr>',
                        footerFormat: '</table>',
                        shared: true,
                        useHTML: true
                    },
                    responsive: {
                        rules: [{
                            condition: {
                                maxWidth: 500
                            },
                            chartOptions: {
                                legend: {
                                    layout: 'horizontal',
                                    align: 'center',
                                    verticalAlign: 'bottom'
                                }
                            }
                        }]
                    }
                });
            }
        });
    }

    function get_daily(){
        $.ajax({
            type:"POST",
            url:"<?php echo base_url() ?>index.php/dashboard/get_daily",
            data:{
                date : $('#date').val()
            },
            dataType:"json",
            success:function (res) {
                var chartSeriesData = [];
                var chartCategory = [];

                $.each(res.daily, function() {
                    var series_name = this.name;
                    var series_data = this.data;

                    var series = {
                      'name' : series_name,
                      'data' : series_data
                    };
                    chartSeriesData.push(series);
                });
                const d = new Date(res.date);
                let month = d.getMonth();
                let years = d.getFullYear();

                Highcharts.chart('daily_chart', {
                    title: {
                        text: 'Daily Production'
                    },
                    subtitle: {
                        text: GetMonthName(month)+' '+years
                    },

                    yAxis: {
                        title: {
                            text: 'Number of units'
                        },
                        tickInterval:5
                    },

                    xAxis: {
                        categories : res.tanggal
                    },

                    legend: {
                        layout: 'vertical',
                        align: 'right',
                        verticalAlign: 'middle'
                    },

                    series: chartSeriesData,
                    tooltip: {
                        headerFormat: '<span style="font-size:10px">Tanggal {point.key}</span><table>',
                        pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                            '<td style="padding:0"><b>{point.y} units</b></td></tr>',
                        footerFormat: '</table>',
                        shared: true,
                        useHTML: true
                    },
                    responsive: {
                        rules: [{
                            condition: {
                                maxWidth: 500
                            },
                            chartOptions: {
                                legend: {
                                    layout: 'horizontal',
                                    align: 'center',
                                    verticalAlign: 'bottom'
                                }
                            }
                        }]
                    }
                });
            }
        });
    }

    function get_rework(){
        $.ajax({
            type:"POST",
            url:"<?php echo base_url() ?>index.php/dashboard/get_rework",
            data:{},
            dataType:"json",
            success:function (res) {
                $('#total_rework').html(res.all_rework);
                $('#total_pending').html(res.all_pending);
                $('#total_repaired').html(res.all_repaired);

                $('#body_rework>tr').remove();
                for(var i in res.rework){
                    var html = '<tr><td>'+res.rework[i].item_name+'</td><td style="text-align:center">'+res.rework[i].total_rework+'</td><td style="text-align:center">'+res.rework[i].repaired+'</td><td style="text-align:center;">'+res.rework[i].pending+'</td></tr>';
                    $('#body_rework').append(html);
                }

                var chartSeriesData = [];

                chartSeriesData.push({
                    'name' : 'Repaired',
                    'y' : parseInt(res.all_repaired),
                    'color' : '#73d773'
                });
                chartSeriesData.push({
                    'name' : 'Pending',
                    'y' : parseInt(res.all_pending),
                    'color' : '#f7f783'
                });

                Highcharts.chart('rework_chart', {
                    chart: {
                        plotBackgroundColor: null,
                        plotBorderWidth: null,
                        plotShadow: false,
                        type: 'pie'
                    },
                    title: {
                        text: 'Rework Summary'
                    },
                    tooltip: {
                        pointFormat: 'Jumlah: <b>{point.y}</b>'
                    },
                    plotOptions: {
                        pie: {
                            allowPointSelect: true,
                            cursor: 'pointer',
                            dataLabels: {
                                enabled: true,
                                format: '<b>{point.name}</b>: {point.y}'
                            }
                        }
                    },
                    series: [{
                        colorByPoint: true,
                        data: chartSeriesData
                    }]
                });
                
            }
        });
    }
</script>