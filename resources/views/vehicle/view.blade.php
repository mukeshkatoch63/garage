@extends('layouts.app')
@section('content')

    <style>
        .box_color {
            width: 40px;
            height: 20px;
            float: left;
            margin: 0px 5px 3px 0px;
        }

        .table>tbody>tr>td {
            padding: 10px 8px !important;
        }

        .right_side .table_row,
        .table_row {
            border-bottom: 1px solid #dedede;
            float: left;
            width: 100%;
            padding: 1px 0px 4px 2px;

        }

        .member_right {
            border: 1px solid #dedede;
            /* margin-left: 9px; */
        }

        .table_row .table_td {
            padding: 8px 8px !important;

        }

        .report_title {
            float: left;
            font-size: 20px;
            margin-bottom: 10px;
            padding-top: 10px;
            width: 100%;
        }

        .b-detail__head-title {
            border-left: 4px solid #2A3F54;
            padding-left: 15px;
            text-transform: capitalize;

        }

        .b-detail__head-price {
            width: 100%;
            float: right;
            text-align: center;
        }

        .b-detail__head-price-num {
            padding: 4px 34px;
            font: 700 23px 'PT Sans', sans-serif;

        }

        .thumb img {
            border-radius: 0px;
        }


        .item .thumb {
            width: 23%;
            cursor: pointer;
            float: left;
            border: 1px solid;
            margin: 3px;

        }

        .item .thumb img {
            width: 100%;
            height: 80px;
        }

        .item img {
            width: 435px;

        }

        .carousel-inner-1 {
            margin-top: 16px;
        }

        .carousel-inner>.item>a>img,
        .carousel-inner>.item>img,
        .img-responsive,
        .thumbnail a>img,
        .thumbnail>img {
            height: 300px;
            width: 100%;
        }

        .shiptitleright {
            float: right;
        }

        ul.bar_tabs>li.active {
            background: #fff !important;
        }
    </style>

    <!-- page content -->
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="nav_menu">
                    <nav>
                        <div class="nav toggle">
                            <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp
                                    {{ trans('app.Vehicle') }} </span></a>
                        </div>
                        @include('dashboard.profile')
                    </nav>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                    {{-- nav tabs new code start --}}
                    <ul class="nav nav-tabs">
                        @can('vehicle_view')
                            <li class="nav-item">
                                <a href="{!! url('/vehicle/list') !!}" class="nav-link nav-link-not-active"><span
                                        class="visible-xs"></span> <i
                                        class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Vehicle List') }}</b></a>
                            </li>
                        @endcan
                        @can('vehicle_view')
                            <li class="nav-item">
                                <a href="{!! url('/vehicle/list/view/' . $view_id) !!}" class="nav-link active"><span class="visible-xs"></span><i
                                        class="fa fa-eye fa-lg">&nbsp;</i><b>{{ trans('app.View Vehicle') }}</b></a>
                            </li>
                        @endcan
                    </ul>
                    {{-- nav tabs new code end --}}
                    <!--page conten -->
                    <div class="row">
                        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-12 col-xs-12 6">
                            <div class="x_panel">
                                <div id="carousel" class="carousel slide">
                                    <div class="carousel-inner">
                                    </div>
                                </div>
                                <div id="thumbcarousel">
                                    <div class="carousel-inner-1">
                                    </div><!-- /carousel-inner -->
                                </div> <!-- /thumbcarousel -->
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-12 col-xs-12 6">
                            <div class="x_panel table-responsive">

                                <span class="report_title">
                                    <span class="fa-stack cutomcircle">
                                        <i class="fa fa-align-left fa-stack-1x"></i>
                                    </span>
                                    <span class="shiptitle"
                                        style="text-transform: capitalize;">{{ $vehical->modelname }}</span>

                                    <span class="shiptitleright">(<?php echo getCurrencySymbols(); ?>) {{ $vehical->price }}</span>
                                </span>
                                <table class="table ">
                                    <tbody>
                                        <tr class="">
                                            <td class="">
                                                <b>{{ trans('app.Make :') }}</b>
                                            </td>
                                            <td>
                                                <span class="txt_color">{{ $vehical->modelname }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <b>{{ trans('app.Vehicle Brand :') }}</b>
                                            </td>
                                            <td>
                                                <span
                                                    class="txt_color">{{ getVehicleBrands($vehical->vehiclebrand_id) }}</span>
                                            <td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <b>{{ trans('app.Engine :') }}</b>
                                            </td>
                                            <td>
                                                <span class="txt_color"> {{ $vehical->engine }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <b>{{ trans('app.Model Year :') }}</b>
                                            </td>
                                            <td>
                                                <span class="txt_color">{{ $vehical->modelyear }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <b>{{ trans('app.Color :') }}</b>
                                            </td>
                                            <td>
                                                @if (!empty($col))
                                                    @foreach ($col as $color_id)
                                                        <span class="box_color txt_color"
                                                            style=" background-color:{{ getColor($color_id->color) }}">
                                                        </span>
                                                    @endforeach
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- end  slider -->
                    <div class="row">
                        <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                            <div class="x_content">

                                <div class="row">
                                    <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                                        <ul class="nav nav-tabs" role="tablist" id="myTab">
                                            <li class="nav-item" role="presentation" id="basicDetailtab"><a
                                                    href="#tab_content1" class="nav-link active text-dark fw-bold"
                                                    data-bs-toggle="tab" aria-selected="true"></i>
                                                    {{ trans('app.Basic Detail') }}</a></li>
                                            <li class="nav-item" role="presentation" id="DescriptionTab"><a
                                                    href="#tab_content2" class="nav-link text-dark fw-bold"
                                                    data-bs-toggle="tab">
                                                    {{ trans('app.Description') }}</a></li>
                                            <li class="MaintanceHistoryTab nav-item" role="presentation"
                                                id="MaintanceHistoryTab"><a href="#tab_content3"
                                                    class="nav-link text-dark fw-bold" data-bs-toggle="tab">
                                                    {{ trans('app.Maintenance History') }}</a></li>

                                            <!-- MOT Test Details Tab Start-->
                                            <li class="MotTestTab nav-item" role="presentation" id="MotTestTab">
                                                <a href="#tab_content4" class="nav-link text-dark fw-bold"
                                                    data-bs-toggle="tab">{{ trans('app.MOT Test Details') }}</a>
                                            </li>
                                            <!-- MOT Test Details Tab End-->

                                        </ul>
                                        <div class="x_panel">
                                            <div class="tab-content">

                                                <div class="tab-pane fade " id="tab_content2" style="min-height: 320px;">
                                                    <div class="row">
                                                        <?php
                                                        if(count($desription) == 0) {
                                                            ?>
                                                        <h4 class="text-center" style="margin-top: 50px;">
                                                            <b>{{ trans('app.Description not available') }}</b>
                                                        </h4>
                                                        <?php
                                                        } else {
                                                            foreach ($desription as $desriptions)
                                                            ?>
                                                        <div
                                                            class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                                                            {{ $desriptions->vehicle_description }}
                                                        </div>
                                                    <?php
                                                        }
                                                        ?>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade " style="margin-top: 15px" id="tab_content3">
                                                @if (!empty($services))
                                                    <div class="row">
                                                        <div class="x_panel table_up_div" style="margin-top: 40px;">
                                                            <table id="datatable" class="table table-striped jambo_table"
                                                                style="margin-top:20px;">
                                                                <thead>
                                                                    <tr>
                                                                        <th>{{ trans('app.#') }}</th>
                                                                        <th>{{ trans('app.Job Card No') }}</th>
                                                                        <th>{{ trans('app.Service Type') }}</th>
                                                                        <th>{{ trans('app.Customer Name') }}</th>
                                                                        <th>{{ trans('app.Service Date') }}</th>
                                                                        <th>{{ trans('app.Status') }}</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @if (!empty($services))
                                                                        <?php $i = 1; ?>
                                                                        @foreach ($services as $servicess)
                                                                            <tr>
                                                                                <td>{{ $i }}</td>
                                                                                <td>{{ $servicess->job_no }}</td>
                                                                                <td>{{ trans('app.' . ucfirst($servicess->service_type)) }}
                                                                                </td>
                                                                                <td>{{ getCustomerName($servicess->customer_id) }}
                                                                                </td>
                                                                                <?php $dateservice = date('Y-m-d', strtotime($servicess->service_date)); ?>
                                                                                @if (strpos($available, $dateservice) !== false)
                                                                                    <td><span class="label  label-danger"
                                                                                            style="font-size:13px;">{{ date(getDateFormat(), strtotime($dateservice)) }}</span>
                                                                                    </td>
                                                                                @else
                                                                                    <td>{{ date(getDateFormat(), strtotime($dateservice)) }}
                                                                                    </td>
                                                                                @endif
                                                                                <td><?php if ($servicess->done_status == 0) {
                                                                                    echo trans('app.Open');
                                                                                } elseif ($servicess->done_status == 1) {
                                                                                    echo trans('app.Completed');
                                                                                } elseif ($servicess->done_status == 2) {
                                                                                    echo trans('app.Progress');
                                                                                } ?>
                                                                                </td>

                                                                            </tr>
                                                                            <?php $i++; ?>
                                                                        @endforeach
                                                                    @endif
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                @else
                                                    {{ trans('app.Maintenance History not available.') }}
                                                @endif
                                            </div>

                                            <!-- MOT Test Tab Main Content Starting -->
                                            <div class="tab-pane fade" style="margin-top: 20px;" id="tab_content4"
                                                style="min-height: 320px;">
                                                <div class="row">
                                                    <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12"
                                                        style="margin-top: 40px;">
                                                        <div class="table-responsive">
                                                            @if ($mot_test_status_yes_or_no == 1)
                                                                <table class="table">
                                                                    <thead class="thead-dark">
                                                                        <tr>
                                                                            <th><b>{{ trans('app.Vehicle Id') }}</b>
                                                                            </th>
                                                                            <th><b>{{ trans('app.Service Id') }}</b>
                                                                            </th>
                                                                            <th><b>{{ trans('app.MOT Test Status') }}</b>
                                                                            </th>
                                                                            <th><b>{{ trans('app.MOT Test Number') }}</b>
                                                                            </th>
                                                                            <th><b>{{ trans('app.Date') }}</b></th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>
                                                                                {{ $get_vehicle_mot_test_reports_data->vehicle_id }}
                                                                            </td>
                                                                            <td>
                                                                                {{ $get_vehicle_mot_test_reports_data->service_id }}
                                                                            </td>
                                                                            <td style="text-transform: uppercase;">
                                                                                {{ $get_vehicle_mot_test_reports_data->test_status }}
                                                                            </td>
                                                                            <td>
                                                                                {{ $get_vehicle_mot_test_reports_data->mot_test_number }}
                                                                            </td>
                                                                            <td>
                                                                                {{ $get_vehicle_mot_test_reports_data->date }}
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>

                                                                @if ($get_vehicle_mot_test_reports_data->test_status == 'fail')
                                                                    <br>
                                                                    <div class="col-md-12">
                                                                        <table class="table table-dark">
                                                                            <thead class="thead-dark">
                                                                                <tr>
                                                                                    <td><b>{{ trans('app.Code') }}</b>
                                                                                    </td>
                                                                                    <td><b>{{ trans('app.Point') }}</b>
                                                                                    </td>
                                                                                    <td><b>{{ trans('app.Answer') }}</b>
                                                                                    </td>
                                                                                </tr>
                                                                            </thead>
                                                                            @foreach ($answers_question_id_array as $key => $ques_answer_id)
                                                                                @if ($answers_question_id_array[$key] == 'x' || $answers_question_id_array[$key] == 'r')
                                                                                    <tbody>
                                                                                        <tr>
                                                                                            <td> {{ $key }}
                                                                                            </td>

                                                                                            @foreach ($get_inspection_points_library_data as $insp_point_linrary)
                                                                                                @if ($insp_point_linrary->id == $key)
                                                                                                    <td>{{ $insp_point_linrary->point }}
                                                                                                    </td>
                                                                                                @endif
                                                                                            @endforeach

                                                                                            <td
                                                                                                style="text-transform: uppercase;">
                                                                                                {{ $ques_answer_id }}
                                                                                            </td>
                                                                                        </tr>
                                                                                    </tbody>
                                                                                @endif
                                                                            @endforeach
                                                                        </table>
                                                                    </div>
                                                                @endif
                                                            @else
                                                                <h4 class="text-center" style="margin-top: 50px;">
                                                                    <b>{{ trans('app.MOT Test Details are not Available for This Vehicle') }}</b>
                                                                </h4>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- MOT Test Tab Main Content Ending -->

                                            <div class="tab-pane fade show active" {{-- style="margin-top: 60px;" --}}
                                                id="tab_content1">
                                                <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                                                    <span class="report_title">
                                                        <span class="fa-stack cutomcircle">
                                                            <i class="fa fa-align-left fa-stack-1x"></i>
                                                        </span>
                                                        <span class="shiptitle">{{ trans('app.Basic Details') }}</span>
                                                    </span>
                                                    <div class="row">
                                                        <div class="col-md-5 col-sm-12 col-xs-12 member_right table-responsive"
                                                            style="border: 1px solid #dedede;">
                                                            <table class="table ">
                                                                <tr>
                                                                    <td>
                                                                        <b>{{ trans('app.Vehicle Name :') }}</b>
                                                                    </td>
                                                                    <td>
                                                                        <span class="txt_color">
                                                                            {{ $vehical->modelname }}</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <b>{{ trans('app.Vehicle Type') }} :</b>
                                                                    </td>
                                                                    <td>
                                                                        <span class="txt_color">
                                                                            {{ getVehicleType($vehical->vehicletype_id) }}</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <b>{{ trans('app.Chasic No :') }}</b>
                                                                    </td>
                                                                    <td>
                                                                        <span class="txt_color">
                                                                            {{ $vehical->chassisno }}</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <b>{{ trans('app.Number Plate') }} :</b>
                                                                    </td>
                                                                    <td>
                                                                        <span class="txt_color">
                                                                            {{ $vehical->number_plate ?? trans('app.Not Added') }}</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <b>{{ trans('app.Fuel type :') }}</b>
                                                                    </td>
                                                                    <td>
                                                                        <span
                                                                            class="txt_color">{{ getFuelType($vehical->fuel_id) }}
                                                                        </span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <b>{{ trans('app.No of Gears:') }}</b>
                                                                    </td>
                                                                    <td>
                                                                        <span class="txt_color">
                                                                            {{ $vehical->nogears }}</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <b>{{ trans('app.Odometer Reading  :') }}</b>
                                                                    </td>
                                                                    <td>
                                                                        <span class="txt_color">
                                                                            {{ $vehical->odometerreading }}</span>
                                                                    </td>
                                                                </tr>
                                                            </table>


                                                        </div>
                                                        <div
                                                            class="col-md-5 col-sm-12 col-xs-12 member_right table-responsive">
                                                            <table class="table">
                                                                <tr>
                                                                    <td>
                                                                        <b>{{ trans('app.Date Of Manufacturing:') }}</b>
                                                                    </td>
                                                                    <td>
                                                                        <span class="txt_color">
                                                                            @if (!empty($vehical->dom))
                                                                                {{ date(getDateFormat(), strtotime($vehical->dom)) }}
                                                                            @else
                                                                                {{ trans('app.Not Added') }}
                                                                            @endif
                                                                        </span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <b>{{ trans('app.Gear Box:') }}</b>
                                                                    </td>
                                                                    <td>
                                                                        <span class="txt_color">
                                                                            {{ $vehical->gearbox }}</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <b>{{ trans('app.Gear Box No :') }}</b>
                                                                    </td>
                                                                    <td>
                                                                        <span
                                                                            class="txt_color">{{ $vehical->gearboxno }}</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <b>{{ trans('app.Engine No:') }}</b>
                                                                    </td>
                                                                    <td>
                                                                        <span
                                                                            class="txt_color">{{ $vehical->engineno }}</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <b>{{ trans('app.Engine Size:') }}</b>
                                                                    </td>
                                                                    <td>
                                                                        <span class="txt_color">
                                                                            {{ $vehical->enginesize }}</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <b>{{ trans('app.Key No :') }}</b>
                                                                    </td>
                                                                    <td>
                                                                        <span class="txt_color">
                                                                            {{ $vehical->keyno }}</span>
                                                                    </td>
                                                                </tr>
                                                            </table>

                                                        </div>
                                                    </div>


                                                    <!-- More Info Start (Custom Field Data)-->
                                                    @if (!empty($tbl_custom_fields))
                                                        <span class="report_title">
                                                            <span class="fa-stack cutomcircle">
                                                                <i class="fa fa-align-left fa-stack-1x"></i>
                                                            </span>
                                                            <span class="shiptitle">{{ trans('app.More Info') }}</span>
                                                        </span>

                                                        <div class="col-md-5 col-sm-12 col-xs-12 member_right"
                                                            style="border: 1px solid #dedede; margin-left:9px;">

                                                            @foreach ($tbl_custom_fields as $tbl_custom_field)
                                                                <?php
                                                                $tbl_custom = $tbl_custom_field->id;
                                                                $userid = $vehical->id;
                                                                
                                                                $datavalue = getCustomDataVehicle($tbl_custom, $userid);
                                                                ?>

                                                                @if ($tbl_custom_field->type == 'radio')
                                                                    @if ($datavalue != '')
                                                                        <?php
                                                                        $radio_selected_value = getRadioSelectedValue($tbl_custom_field->id, $datavalue);
                                                                        ?>

                                                                        <div class="table_row">
                                                                            <div
                                                                                class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td">
                                                                                <b>{{ $tbl_custom_field->label }}:</b>
                                                                            </div>
                                                                            <div
                                                                                class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td">
                                                                                <span class="txt_color">
                                                                                    {{ $radio_selected_value }}</span>
                                                                            </div>
                                                                        </div>
                                                                    @else
                                                                        <div class="table_row">
                                                                            <div
                                                                                class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td">
                                                                                <b>{{ $tbl_custom_field->label }}:</b>
                                                                            </div>
                                                                            <div
                                                                                class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td">
                                                                                <span class="txt_color">
                                                                                    {{ trans('app.Data not available') }}</span>
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                @else
                                                                    @if ($datavalue != null)
                                                                        <div class="table_row">
                                                                            <div
                                                                                class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td">
                                                                                <b>{{ $tbl_custom_field->label }}:</b>
                                                                            </div>
                                                                            <div
                                                                                class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td">
                                                                                <span class="txt_color">
                                                                                    {{ $datavalue }}</span>
                                                                            </div>
                                                                        </div>
                                                                    @else
                                                                        <div class="table_row">
                                                                            <div
                                                                                class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td">
                                                                                <b>{{ $tbl_custom_field->label }}:</b>
                                                                            </div>
                                                                            <div
                                                                                class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td">
                                                                                <span class="txt_color">
                                                                                    {{ trans('app.Data not available') }}</span>
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                    <!-- More Info Start (Custom Field Data)-->

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- /page content -->


    <!-- Scripts starting -->
    <script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#datatable').DataTable({
                responsive: true,
                "language": {

                    "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/<?php echo getLanguageChange();
                    ?>.json"
                }
            });
        });
        $(document).ready(function() {
            var m = <?php echo $available; ?>;

            for (var i = 0; i < m.length; i++) {
                $('<div class="item"><img src="' + m[i] + '"><div class="carousel-caption"></div>   </div>')
                    .appendTo(
                        '.carousel-inner');

                $('<div class="item"> <div data-target="#carousel" data-slide-to="' + i +
                    '" class="thumb"><img src="' + m[
                        i] + '"></div></div>').appendTo('.carousel-inner-1');

                $('<li data-target="#carousel-example-generic" data-slide-to="' + i + '"></li>').appendTo(
                    '.carousel-indicators')
            }

            $('#thumbcarousel .item').first().addClass('active');
            $('.item').first().addClass('active');
            $('.carousel-indicators > li').first().addClass('active');
            $('#carousel-example-generic').carousel();
        });
    </script>

@endsection
