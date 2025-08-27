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
    <div class="right_col servi" role="main">

        <div id="stockview" class="modal fade" role="dialog">
            <div class="modal-dialog modal-lg">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 id="myLargeModalLabel" class="modal-title">{{ trans('app.Stock History') }}</h4>
                        <button type="button" data-bs-dismiss="modal" class="btn-close"></button>

                    </div>
                    <div class="modal-body">

                    </div>
                </div>
            </div>
        </div>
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
                        <a href="{!! url('/report/productuses') !!}" class="nav-link active"><span class="visible-xs"></span><i
                                class="fa-brands fa-product-hunt fa-lg">&nbsp;</i><b>{{ trans('app.Product Usage') }}</b></a>
                    @endcan
                </li>
                <li class="nav-item">
                    @can('report_view')
                        <a href="{!! url('/report/servicebyemployee') !!}" class="nav-link nav-link-not-active"><span
                                class="visible-xs"></span><i
                                class="fa-brands fa-slack fa-lg">&nbsp;</i><b>{{ trans('app.Emp. Services') }}</b></a>
                    @endcan
                </li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_content">
                        <form method="post" action="{!! url('/report/uses_product') !!}" enctype="multipart/form-data"
                            class="form-horizontal upperform">
                            <div class="row mt-3">
                                <div
                                    class="row col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 {{ $errors->has('start_date') ? ' has-error' : '' }}">
                                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                                        for="Country">{{ trans('app.Start Date') }} <label class="color-danger">*</label>
                                    </label>
                                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8 date "
                                        id="start_dates">
                                        {{-- <span class="input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span> --}}

                                        <input type="text" name="start_date" id="start_date " autocomplete="off"
                                            class="form-control start_date" value="<?php if (!empty($s_date)) {
                                                echo date(getDateFormat(), strtotime($s_date));
                                            } else {
                                                echo old('start_date');
                                            } ?>"
                                            placeholder="<?php echo getDatepicker(); ?>" onkeypress="return false;" />

                                        <span id="common_error_span" class="help-block error-help-block text-danger"
                                            style="display: none">{{ trans('app.Please Select Start Date.') }}</span>
                                    </div>
                                    @if ($errors->has('start_date'))
                                        <span class="help-block denger" style="margin-left: 27%;">
                                            <strong>{{ $errors->first('start_date') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <div
                                    class="row col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 {{ $errors->has('end_date') ? ' has-error' : '' }}">
                                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                                        for="Country">{{ trans('app.End Date') }} <label class="color-danger">*</label>
                                    </label>
                                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8 date ">
                                        {{-- <span class="input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span> --}}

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
                            </div>
                            <div class="row mt-3">
                                <div class="row col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 has-feedback">
                                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                                        for="option">{{ trans('app.Manufacturer Name') }} </label>
                                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8">
                                        <select class="form-control select_producttype" name="m_product"
                                            m_url="{!! url('/report/producttype/name') !!}">
                                            <option value="all" <?php if ($all_product == 'all') {
                                                echo 'selected';
                                            } ?>>{{ trans('app.All') }}</option>
                                            @if (!empty($Select_product))
                                                @foreach ($Select_product as $Select_products)
                                                    <option value="{{ $Select_products->id }}" <?php if ($Select_products->id == $all_product) {
                                                        echo 'selected';
                                                    } ?>>
                                                        {{ $Select_products->type }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="row col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 has-feedback">
                                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                                        for="option">{{ trans('app.Product Name') }} </label>
                                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8">
                                        <select class="form-control select_productname" name="product_name">
                                            <option value="item" <?php if ($all_item == 'item') {
                                                echo 'selected';
                                            } ?>>{{ trans('app.Items') }}</option>
                                            @if (!empty($productname))
                                                @foreach ($productname as $productreports)
                                                    <option value="{{ $productreports->id }}" <?php if ($productreports->id == $all_item) {
                                                        echo 'selected';
                                                    } ?>>
                                                        {{ $productreports->name }}</option>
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

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">

                <div class="x_panel table_up_div">
                    <table id="datatable1" class="table table-striped jambo_table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ trans('app.Product Number') }}</th>
                                <th>{{ trans('app.Manufacturer Name') }}</th>
                                <th>{{ trans('app.Product Name') }}</th>
                                <!-- <th>{{ trans('app.Date') }}</th> -->
                                <th>{{ trans('app.Total Stock') }}</th>
                                <th>{{ trans('app.Product Sales') }}</th>
                                <th>{{ trans('app.Product Service') }}</th>
                                <!--<th>{{ trans('app.Current Stock') }} </th> -->
                                @can('report_view')
                                    <th>{{ trans('app.Action') }} </th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            @if (!empty($productreport))
                                @foreach ($productreport as $productreports)
                                    <tr>
                                        <td>{{ $i }}</td>
                                        <td>{{ $productreports->product_no }}</td>
                                        <td>{{ getProductName($productreports->product_type_id) }}</td>
                                        <td>{{ $productreports->name }}</td>
                                        <td>{{ getTotalProduct($productreports->id, $s_date, $e_date) }}</td>
                                        @if ($productreports->category == 0)
                                            <td>{{ getCellProduct($productreports->id, $s_date, $e_date) }}</td>
                                        @else
                                            <td>{{ getCellProductSale($productreports->id, $s_date, $e_date) }}</td>
                                        @endif
                                        @if ($productreports->category != 0)
                                            <td>{{ getTotalServiceProduct($productreports->id, $s_date, $e_date) }}</td>
                                        @else
                                            <td>0</td>
                                        @endif
                                        @if ($productreports->category == 0)
                                            @can('report_view')
                                                <td><button type="button" data-bs-toggle="modal" data-bs-target="#stockview"
                                                        productid="{{ $productreports->product_id }}"
                                                        s_date="{{ $s_date }}" e_date="{{ $e_date }}"
                                                        url="{!! url('/report/stock/modalview') !!}"
                                                        class="btn btn-round btn-info stocksave">{{ trans('app.View') }}</button>
                                                </td>
                                            @endcan
                                        @else
                                            @can('report_view')
                                                <td><button type="button" data-bs-toggle="modal" data-bs-target="#stockview"
                                                        productid="{{ $productreports->product_id }}"
                                                        s_date="{{ $s_date }}" e_date="{{ $e_date }}"
                                                        url="{!! url('/report/stock/modalviewPart') !!}"
                                                        class="btn btn-round btn-info stocksave">{{ trans('app.View') }}</button>
                                                </td>
                                            @endcan
                                        @endif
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
    <!-- content page end -->

    <!-- language change in user selected -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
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
                        text: pdf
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
                // buttons: [
                //   'pdf', 'print', 'excel'
                // ],
                "language": {

                    "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/<?php echo getLanguageChange();
                    ?>.json"
                },
                aoColumnDefs: [{
                    bSortable: false,
                    aTargets: [-1]
                }]
            });
            $(".colorname").click(function() {
                var start_date = $('.start_date').val();
                var end_date = $('.end_date').val();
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
            $('body').on('change', '.start_date', function() {
                var start_date = $('.start_date').val();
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
            $('body').on('change', '.end_date', function() {
                var end_date = $('.end_date').val();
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


            $('.select_producttype').change(function() {
                var m_id = $(this).val();

                var url = $(this).attr('m_url');

                $.ajax({
                    type: 'GET',
                    url: url,
                    data: {
                        m_id: m_id
                    },
                    success: function(response) {
                        $('.select_productname').html(response);
                    }
                });
            });


            $(".start_date,.input-group-addon").click(function() {
                var dateend = $('#end_date').val('');
            });

            $(".start_date").datetimepicker({
                    format: "<?php echo getDatepicker(); ?>",
                    minView: 2,
                    autoclose: 1,
                }).on('changeDate', function(selected) {
                    var startDate = new Date(selected.date.valueOf());

                    $('.end_date').datetimepicker({
                        format: "<?php echo getDatepicker(); ?>",
                        minView: 2,
                        autoclose: 1,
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
                var msg35 = "{{ trans('app.OK') }}";

                if (date == '') {
                    swal({
                        title: msg1,
                        cancelButtonColor: '#C1C1C1',
                        buttons: {
                            cancel: msg35,
                        },
                        dangerMode: true,
                    });

                } else {
                    $('.end_date').datetimepicker({
                        format: "<?php echo getDatepicker(); ?>",
                    })
                }
            });



            $('body').on('click', '.stocksave', function() {
                $('.modal-body').html("");
                var productid = $(this).attr("productid");
                var s_date = $(this).attr("s_date");
                var e_date = $(this).attr("e_date");
                var url = $(this).attr('url');

                var msg2 = "{{ trans('app.An error occurred :') }}";

                $.ajax({
                    type: 'GET',
                    url: url,
                    data: {
                        productid: productid,
                        s_date: s_date,
                        e_date: e_date
                    },
                    success: function(data) {
                        $('.modal-body').html(data.html);
                    },
                    beforeSend: function() {
                        $(".modal-body").html(
                            "<center><h2 class=text-muted><b>Loading...</b></h2></center>");
                    },
                    error: function(e) {
                        alert(msg2 + " " + e.responseText);
                        console.log(e);
                    }
                });
            });
        });
    </script>


@endsection
