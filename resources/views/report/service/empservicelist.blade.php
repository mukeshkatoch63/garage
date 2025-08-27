@extends('layouts.app')
@section('content')
    <style>
        button.btn.btn-default.buttons-print {
            border: 1px solid black;
            margin-right: 10px;
        }

        button.btn.btn-default.buttons-excel {
            border: 1px solid black;
        }
    </style>
    <?php
    $options = [
        'title' => trans('app.All Service'),
        'titleTextStyle' => ['color' => '#73879C', 'fontSize' => 14, 'bold' => true, 'italic' => false, 'fontName' => '"Helvetica Neue",Roboto,Arial,"Droid Sans",sans-serif'],
        'legend' => ['position' => 'right', 'textStyle' => ['color' => '#73879C', 'fontSize' => 14, 'bold' => true, 'italic' => false, 'fontName' => '"Helvetica Neue",Roboto,Arial,"Droid Sans",sans-serif']],
    
        'hAxis' => [
            'title' => trans('app.Year'),
            'titleTextStyle' => ['color' => '#73879C', 'fontSize' => 14, 'bold' => true, 'italic' => false, 'fontName' => '"Helvetica Neue",Roboto,Arial,"Droid Sans",sans-serif'],
            'textStyle' => ['color' => '#73879C', 'fontSize' => 14],
            'maxAlternation' => 2,
        ],
        'vAxis' => [
            'title' => trans('app.Service'),
            'width' => 100,
            'format' => '#',
            'titleTextStyle' => ['color' => '#73879C', 'fontSize' => 16, 'bold' => true, 'italic' => false, 'fontName' => '"Helvetica Neue",Roboto,Arial,"Droid Sans",sans-serif'],
            'textStyle' => ['color' => '#73879C', 'fontSize' => 12],
        ],
        'colors' => ['#26b99a'],
        'bar' => [
            'groupWidth' => '100',
        ],
    ];
    $chartStatus = 'no';
    if (!empty($service)) {
        $chartStatus = 'yes';
    }
    foreach ($service as $data) {
        $datas = $data->counts;
    }
    
    $chart_array = [];
    $chart_array[] = [trans('app.date'), trans('app.counts'), ['role' => 'style']];
    foreach ($service as $services) {
        $chart_array[] = [$services->date, (int) $services->counts, '#26b99a'];
    }
    
    ?>
    <style>
        body .top_nav .right_col.servi {
            min-height: 1150px !important;
        }
    </style>

    <!-- CSS For Chart -->
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('public/js/49/css/tooltip.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('public/js/49/css/util.css') }}">

    <div class="right_col servi" role="main" style="min-height: 1113px!important;">
        <div class="page-title">
            <div class="nav_menu">
                <nav>
                    <div class="nav toggle">
                        <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp
                                {{ trans('app.Report') }}</span></a>
                    </div>
                    @include('dashboard.profile')
                </nav>
            </div>
        </div>

        <div class="x_content">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    @can('report_view')
                        <a href="{!! url('/report/salesreport') !!}" class="nav-link nav-link-not-active"><span class="visible-xs"></span>
                            <i class="fa fa-tty fa-lg">&nbsp;</i><b>{{ trans('app.Vehicle Sales') }}</b></a>
                    @endcan
                </li>
                <li class="nav-item">
                    @can('report_view')
                        <a href="{!! url('/report/servicereport') !!}" class="nav-link nav-link-not-active"><span
                                class="visible-xs"></span><i
                                class="fa-brands fa-slack fa-lg">&nbsp;</i><b>{{ trans('app.Services') }}</b></a>
                    @endcan
                </li>
                <li class="nav-item">
                    @can('report_view')
                        <a href="{!! url('/report/productreport') !!}" class="nav-link nav-link-not-active"><span
                                class="visible-xs"></span><i
                                class="fa-brands fa-product-hunt fa-lg">&nbsp;</i><b>{{ trans('app.Product Stock') }}</b></a>
                    @endcan
                </li>
                <li class="nav-item">
                    @can('report_view')
                        <a href="{!! url('/report/productuses') !!}" class="nav-link nav-link-not-active"><span
                                class="visible-xs"></span><i
                                class="fa-brands fa-product-hunt fa-lg">&nbsp;</i><b>{{ trans('app.Product Usage') }}</b></a>
                    @endcan
                </li>
                <li class="nav-item">
                    @can('report_view')
                        <a href="{!! url('/report/servicebyemployee') !!}" class="nav-link active"><span class="visible-xs"></span><i
                                class="fa-brands fa-slack fa-lg">&nbsp;</i><b>{{ trans('app.Emp. Services') }}</b></a>
                    @endcan
                </li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_content">
                        <form method="post" action="{!! url('/report/employeeservice') !!}" enctype="multipart/form-data"
                            class="form-horizontal upperform">
                            <div class="row mt-3">
                                <div
                                    class="row col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 {{ $errors->has('start_date') ? ' has-error' : '' }}">
                                    <label
                                        class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 currency"
                                        for="Country">{{ trans('app.Start Date') }} <label class="color-danger">*</label>
                                    </label>

                                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8 date">

                                        <input type="text" name="start_date" id="start_date" autocomplete="off"
                                            class="form-control start_date" value="<?php if (!empty($s_date)) {
                                                echo date(getDateFormat(), strtotime($s_date));
                                            } else {
                                                echo old('start_date');
                                            } ?>"
                                            placeholder="<?php echo getDatepicker(); ?>" onkeypress="return false;" />

                                        <span id="common_error_span" class="help-block error-help-block text-danger"
                                            style="display: none">{{ trans('app.Please Select Start Date.') }}</span>
                                    </div>
                                </div>

                                <div
                                    class="row col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 {{ $errors->has('end_date') ? ' has-error' : '' }}">
                                    <label
                                        class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 currency"
                                        for="Country">{{ trans('app.End Date') }} <label class="color-danger">*</label>
                                    </label>

                                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8 date ">

                                        <input type="text" name="end_date" id="end_date" autocomplete="off"
                                            class="form-control end_date" value="<?php if (!empty($e_date)) {
                                                echo date(getDateFormat(), strtotime($e_date));
                                            } else {
                                                echo old('end_date');
                                            } ?>"
                                            placeholder="<?php echo getDatepicker(); ?>" onkeypress="return false;" />

                                        <span id="common_error_span_end" class="help-block error-help-block text-danger"
                                            style="display: none">{{ trans('app.Please Select End Date.') }}</span>
                                    </div>
                                </div>

                                <div class="row col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4">
                                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                                        for="option">{{ trans('app.Select Employee') }} </label>
                                    </label>

                                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8">
                                        <select class="form-control" name="s_customer">
                                            <option value="all" <?php if ($all_employee == 'all') {
                                                echo 'selected';
                                            } ?>>{{ trans('app.All') }}</option>
                                            @if (!empty($Select_employee))
                                                @foreach ($Select_employee as $Select_employees)
                                                    <option value="{{ $Select_employees->id }}" <?php if ($Select_employees->id == $all_employee) {
                                                        echo 'selected';
                                                    } ?>>
                                                        {{ $Select_employees->name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <div class="row mt-3">
                                <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 text-end">
                                    <button type="submit" class="btn btn-success colorname">{{ trans('app.Go') }}</button>
                                    <button type="button" onclick="myFunction()" class="btn btn-success"
                                        id="chartshow">{{ trans('app.View Chart') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        @if (!empty($datas))
            <div class="row">
                <div id="chartdiv" style="visibility:hidden;height:0;float:left;width:100%;">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="x_panel tab_bottom">
                            <div id="service_report"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">

                <div class="x_panel table_up_div">
                    <table id="datatable1" class="table table-striped jambo_table" style="margin-top:20px;">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ trans('app.Jobcard Number') }}</th>
                                <th>{{ trans('app.Customer Name') }}</th>
                                <th>{{ trans('app.Date') }}</th>
                                <th>{{ trans('app.Vehicle Name') }}</th>
                                <th>{{ trans('app.Assign To') }}</th>


                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            @if (!empty($servicereport))
                                @foreach ($servicereport as $servicereports)
                                    <tr>
                                        <td>{{ $i }}</td>
                                        <td>{{ $servicereports->job_no }}</td>
                                        <td>{{ getCustomerName($servicereports->customer_id) }}</td>
                                        <td>{{ date(getDateFormat(), strtotime($servicereports->service_date)) }}</td>
                                        <td>{{ getVehicleName($servicereports->vehicle_id) }}</td>
                                        <td>{{ getAssignedName($servicereports->assign_to) }}</td>
                                    </tr>
                                    <?php $i++; ?>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    <!-- Page content end -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script type="text/javascript" src="{{ URL::asset('public/js/loader.min.js') }}"></script>


    <!-- language change in user selected -->
    <script>
        $(document).ready(function() {
            var pdf = "{{ trans('app.PDF') }}";
            var print = "{{ trans('app.print') }}";
            var excel = "{{ trans('app.excel') }}";
            $('#datatable1').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [{
                        extend: 'pdf',
                        text: pdf,
                    },
                    {
                        extend: 'print',
                        text: print
                    },
                    {
                        extend: 'excel',
                        text: excel
                    },
                ],
                "language": {

                    "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/<?php echo getLanguageChange();
                    ?>.json"
                },
                aoColumnDefs: [{
                    bSortable: false,
                    aTargets: [-1]
                }]
            });
        });
    </script>


    <script type="text/javascript">
        <?php if (!empty($chart)) {
            echo $chart;
        } ?>
    </script>

    <script>
        $(document).ready(function() {

            $(".start_date,.input-group-addon").click(function() {
                var dateend = $('#end_date').val('');
            });


            $(".start_date,.input-group-addon").click(function() {
                var dateend = $('#end_date').val('');
            });

            $(".start_date").datetimepicker({
                    format: "<?php echo getDatepicker(); ?>",
                    minView: 2,
                    autoclose: 1,
                    language: "{{ getLangCode() }}",
                }).on('changeDate', function(selected) {
                    var startDate = new Date(selected.date.valueOf());

                    $('.end_date').datetimepicker({
                        format: "<?php echo getDatepicker(); ?>",
                        minView: 2,
                        autoclose: 1,
                        language: "{{ getLangCode() }}",
                    }).datetimepicker('setStartDate', startDate);
                })
                .on('clearDate', function(selected) {
                    $('.end_date').datetimepicker('setStartDate', null);
                })

            $(".start_date").on("dp.change", function(e) {
                $('.end_date').data("DateTimePicker").minDate(e.date);

            });
            $(".end_date").on("dp.change", function(e) {
                $('.start_date').data("DateTimePicker").maxDate(e.date);
            });



            $('.end_date').click(function() {

                var date = $('#start_date').val();
                var msg1 = "{{ trans('app.First Select Start Date') }}";
                var msg5 = "{{ trans('app.OK') }}"
                if (date == '') {
                    swal({
                        title: msg1,
                        cancelButtonColor: '#C1C1C1',
                        buttons: {
                            cancel: msg5,
                        },
                        dangerMode: true,
                    });
                } else {
                    $('.end_date').datetimepicker({
                        format: "<?php echo getDatepicker(); ?>",
                    })
                }
            });
            $(".colorname").click(function() {
                var start_date = $('#start_date').val();
                var end_date = $('#end_date').val();
                if (start_date === "") {
                    $('#common_error_span').css({
                        "display": ""
                    });
                } else {
                    $('#common_error_span').css({
                        "display": "none"
                    });
                    return true;
                }
                if (end_date === "") {
                    $('#common_error_span_end').css({
                        "display": ""
                    });
                    return false;
                } else {
                    $('#common_error_span_end').css({
                        "display": "none"
                    });
                    return true;
                }
            });
            $('body').on('change', '#start_date', function() {
                var start_date = $('#start_date').val();
                if (start_date === "") {
                    $('#common_error_span').css({
                        "display": ""
                    });
                } else {
                    $('#common_error_span').css({
                        "display": "none"
                    });
                }
            });
            $('body').on('change', '#end_date', function() {
                var end_date = $('#end_date').val();
                if (end_date === "") {
                    $('#common_error_span_end').css({
                        "display": ""
                    });
                } else {
                    $('#common_error_span_end').css({
                        "display": "none"
                    });
                }
            });

        });

        function myFunction() {
            var service = '<?php echo $chartStatus; ?>';
            if (service === 'yes') {
                var x = document.getElementById("chartdiv");
                if (x.style.visibility === "hidden") {
                    x.style.visibility = "inherit";
                    x.style.height = "auto";
                    x.style.float = "left";
                    x.style.width = "100%";

                } else {
                    x.style.visibility = "hidden";
                    x.style.height = "0";
                    x.style.float = "left";
                    x.style.width = "100%";
                }
            } else {
                var msg3 = "{{ trans('app.Data not avialable to display on chart.') }}"
                var msg4 = "{{ trans('app.OK') }}"
                swal({
                    title: msg3,
                    cancelButtonColor: '#C1C1C1',
                    buttons: {
                        cancel: msg4,
                    },
                    dangerMode: true,
                });
            }

        }
    </script>
    <script type="text/javascript">
        google.charts.load("current", {
            packages: ['corechart']
        });
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {

            var chart_report = [];
            chart_report = <?php echo json_encode($chart_array); ?>;
            var option = <?php echo json_encode($options); ?>;
            var data = google.visualization.arrayToDataTable(chart_report);
            var view = new google.visualization.DataView(data);
            view.setColumns([0, 1,
                {
                    calc: "stringify",
                    sourceColumn: 1,
                    type: "string",
                    role: "annotation"
                },
                2
            ]);


            var chart = new google.visualization.ColumnChart(document.getElementById("service_report"));
            chart.draw(view, option);
        }
    </script>
@endsection
