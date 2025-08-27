@extends('layouts.app')
@section('content')
    <style>
        .right_side .table_row,
        .member_right .table_row {
            border-bottom: 1px solid #dedede;
            float: left;
            width: 100%;
            padding: 1px 0px 4px 2px;
        }

        .table_row .table_td {
            padding: 8px 8px !important;
        }

        .report_title {
            float: left;
            font-size: 20px;
            width: 100%;
            border-bottom: 2px solid #E6E9ED;
        }
    </style>

    <!-- page content -->
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="nav_menu">
                    <nav>
                        <div class="nav toggle">
                            <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp;
                                    {{ trans('app.Branch') }}</span></a>
                        </div>
                        @include('dashboard.profile')
                    </nav>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                <div class="x_content">
                    <ul class="nav nav-tabs">
                        <li class="nav-item">
                            @can('branch_view')
                                <a href="{!! url('/branch/list') !!}" class="nav-link nav-link-not-active"><span
                                        class="visible-xs"></span> <i
                                        class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Branch List') }}</b></a>
                            @endcan
                        </li>
                        <li class="nav-item">
                            @can('branch_view')
                                <a href="{!! url('/branch/view/' . $branchData->id) !!}" class="nav-link active"><span class="visible-xs"></span><i
                                        class="fa fa-eye fa-lg">&nbsp;</i><b>{{ trans('app.View Branch') }}</b></a>
                            @endcan
                        </li>
                    </ul>
                </div>
                <div class="row">
                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8 main_left">
                        <div class="x_panel">
                            <section class="content invoice">
                                <!-- title row -->
                                <div class="row">
                                    <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 left_side">
                                        <img src="{{ URL::asset('public/img/branch/' . $branchData->branch_image) }}"
                                            class="cimg">
                                    </div>
                                    <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 right_side">
                                        <div class="table_row">
                                            <div class="row">
                                                <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td">
                                                    <i class="fa fa-shopping-cart"></i>
                                                    <b>{{ trans('app.Branch Name') }}</b>
                                                </div>
                                                <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td">
                                                    <span class="txt_color">
                                                        {{ $branchData->branch_name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="table_row">
                                            <div class="row">
                                                <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td">
                                                    <i class="fa fa-envelope"></i>
                                                    <b>{{ trans('app.Email') }}</b>
                                                </div>
                                                <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td">
                                                    <span class="txt_color">{{ $branchData->branch_email }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="table_row">
                                            <div class="row">
                                                <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td"><i
                                                        class="fa fa-phone"></i>
                                                    <b>{{ trans('app.Contact Number') }}</b>
                                                </div>
                                                <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td">
                                                    <span class="txt_color">
                                                        <span class="txt_color">{{ $branchData->contact_number }} </span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="table_row">
                                            <div class="row">
                                                <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td">
                                                    <i class="fa fa-calendar"></i><b> {{ trans('app.Date Of Birth') }}</b>
                                                </div>
                                                <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td"> <span class="txt_color">
                                                        @if (!empty($accountant->birth_date))
                                                            {{ date(getDateFormat(), strtotime($accountant->birth_date)) }}
                                                        @else
                                                            {{ trans('app.Not Added') }}
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="table_row">
                                            <div class="row">
                                                <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td">
                                                    <i class="fa fa-map-marker"></i> <b>{{ trans('app.Address') }}</b>
                                                </div>
                                                <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 table_td">
                                                    <span class="txt_color">
                                                        {{ $branchData->branch_address }},<br />
                                                        <?php echo getCityName($branchData->city_id) != null ? getCityName($branchData->city_id) . ',<br>' : ''; ?>
                                                        {{ getStateName($branchData->state_id) }},
                                                        {{ getCountryName($branchData->country_id) }}.
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>

                    <div class="col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 morinfo">
                        <div class="x_panel">
                            <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 right_side">
                                <span class="report_title mb-3">
                                    <span class="fa-stack cutomcircle">
                                        <i class="fa fa-align-left fa-stack-1x"></i>
                                    </span>
                                    <span class="shiptitle">{{ trans('app.More Info') }}</span>
                                </span>
                                @if (count($tbl_custom_fields) !== 0)
                                    @foreach ($tbl_custom_fields as $tbl_custom_field)
                                        <?php
                                        $tbl_custom = $tbl_custom_field->id;
                                        $userid = $user->id;
                                        
                                        $datavalue = getCustomData($tbl_custom, $userid);
                                        ?>
                                        @if ($tbl_custom_field->type == 'radio')
                                            @if ($datavalue != '')
                                                <?php
                                                $radio_selected_value = getRadioSelectedValue($tbl_custom_field->id, $datavalue);
                                                ?>

                                                <div class="table_row">
                                                    <div class="col-md-6 col-sm-12 table_td">
                                                        <b>{{ $tbl_custom_field->label }}</b>
                                                    </div>
                                                    <div class="col-md-6 col-sm-12 table_td">
                                                        <span class="txt_color">{{ $radio_selected_value }}</span>
                                                    </div>
                                                </div>
                                            @endif
                                        @else
                                            @if ($datavalue != '')
                                                <div class="table_row">
                                                    <div class="col-md-6 col-sm-12 table_td">
                                                        <b>{{ $tbl_custom_field->label }}</b>
                                                    </div>
                                                    <div class="col-md-6 col-sm-12 table_td">
                                                        <span class="txt_color">{{ $datavalue }}</span>
                                                    </div>
                                                </div>
                                            @endif
                                        @endif
                                    @endforeach
                                    @else
                                    <p class="mt-2 text-center">{{ trans('app.Data not available') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
