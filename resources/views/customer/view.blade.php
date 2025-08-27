@extends('layouts.app')
@section('content')
<?php if (getLangCode() == 'pl') {
?>
  <style>
    @media (max-width: 320px) {
      ul.bar_tabs>li.active {
        margin-top: 0px !important;
        margin-left: 8px !important;
      }

      .x_panel {
        margin-top: 40px !important;
      }
    }

    @media (max-width: 30px) {
      ul.bar_tabs>li.active {
        margin-top: 0px !important;
        margin-left: 8px !important;
      }

      .x_panel {
        margin-top: 40px !important;
      }
    }
  </style>
<?php
} ?>
<?php if (
  getLangCode() == 'gr' ||
  getLangCode() == 'it' ||
  getLangCode() == 'id' ||
  getLangCode() == 'tr' ||
  getLangCode() == 'ro' ||
  getLangCode() == 'hr' ||
  getLangCode() == 'hu'
) {
?>
  <style>
    @media (max-width: 320px) {
      ul.bar_tabs>li.active {
        margin-top: 0px !important;
        margin-left: 0px !important;
      }

      .x_panel {
        margin-top: 40px !important;
      }
    }

    @media (max-width: 30px) {
      ul.bar_tabs>li.active {
        margin-top: 0px !important;
        margin-left: 0px !important;
      }

      .x_panel {
        margin-top: 40px !important;
      }
    }
  </style>
<?php
} ?>
<?php if (getlangCode() == 'ta') {
?>
  <style>
    @media (max-width: 320px) {
      ul.bar_tabs>li.active {
        margin-top: 0px !important;
        margin-left: 0px !important;
      }

      .x_panel {
        margin-top: 60px !important;
      }
    }

    @media (max-width: 30px) {
      ul.bar_tabs>li.active {
        margin-top: 0px !important;
        margin-left: 0px !important;
      }

      .x_panel {
        margin-top: 60px !important;
      }
    }

    @supports (-webkit-touch-callout: none) {
      ul.bar_tabs>li.active {
        margin-top: 1px !important;
        margin-left: 0px !important;
      }

      .x_panel {
        margin-top: 40px !important;
      }
    }
  </style>
<?php
} ?>
<?php if (
  getLangCode() == 'cs' ||
  getLangCode() == 'ru' ||
  getLangCode() == 'vi'
) {
?>
  <style>
    @media (max-width: 320px) {
      ul.bar_tabs>li.active {
        margin-top: 0px !important;
        margin-left: 0px !important;
      }

      .x_panel {
        margin-top: 40px !important;
      }
    }

    @media (max-width: 30px) {
      ul.bar_tabs>li.active {
        margin-top: 0px !important;
        margin-left: 0px !important;
      }

      .x_panel {
        margin-top: 40px !important;
      }
    }

    @supports (-webkit-touch-callout: none) {
      ul.bar_tabs>li.active {
        margin-top: 1px !important;
        margin-left: 0px !important;
      }

      .x_panel {
        margin-top: 40px !important;
      }
    }
  </style>
<?php
} ?>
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
  }

  @media (min-width: 320px) {
    .ul.bar_tabs>li.active {
      margin-left: 4px !important;
    }
  }
</style>

<!-- page content -->
<div class="right_col" role="main">
  <!-- free service  model-->
  <div id="myModal-free-open" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg modal-xs">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <h4 id="myLargeModalLabel" class="modal-title"> {{ trans('app.Free Service Details') }}</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

        </div>
      </div>
    </div>
  </div>
  <!-- Paid Service view -->
  <div id="myModal-paid-service" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg modal-xs">

      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <h4 id="myLargeModalLabel" class="modal-title">{{ trans('app.Paid Service Details') }}</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

        </div>
      </div>
    </div>
  </div>
  <!--  Repeat job service view -->
  <div id="myModal-repeatjob" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg modal-xs">

      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <h4 id="myLargeModalLabel" class="modal-title">{{ trans('app.Repeat Job Service Details') }}</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

        </div>
      </div>
    </div>
  </div>
  <!--  Free service customer view -->
  <div id="myModal-customer-modal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg modal-xs">
      <!-- Modal content-->
      <div class="modal-content">

        <div class="modal-body">

        </div>
      </div>
    </div>
  </div>
  <div class="">
    <div class="page-title">
      <div class="nav_menu">
        <nav>
          <div class="nav toggle">
            <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp
                {{ trans('app.Customers') }}</span></a>
          </div>
          @include('dashboard.profile')
        </nav>
      </div>
    </div>
  </div>
  @if (session('message'))
  <div class="row massage">
    <div class="col-md-12 col-sm-12 col-xs-12">
      <div class="checkbox checkbox-success checkbox-circle mb-2 alert alert-success alert-dismissible fade show">
        <input id="checkbox-10" type="checkbox" checked="">
        <label for="checkbox-10 colo_success" style="margin-left: 20px;font-weight: 600;"> {{ session('message') }} </label>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 1rem 0.75rem;"></button>
      </div>
    </div>
  </div>
  @endif
  <div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12 ">

      {{-- nav tabs new code start --}}
      <ul class="nav nav-tabs">
        @can('customer_view')
        <li class="nav-item">
          <a href="{!! url('/customer/list') !!}" class="nav-link nav-link-not-active"><span class="visible-xs"></span> <i class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Customer List') }}</b></a>
        </li>
        @endcan
        @can('customer_view')
        <li class="nav-item">
          <a href="{!! url('/customer/list/' . $viewid) !!}" class="nav-link active"><span class="visible-xs"></span><i class="fa fa-eye fa-lg">&nbsp;</i><b>{{ trans('app.View Customer') }}</b></a>
        </li>
        @endcan
      </ul>
      {{-- nav tabs new code end --}}

      <div class="row">
        <div class="col-md-8 col-sm-12 col-xs-12">


          <div class="x_panel">
            <section class="content invoice">
              <!-- title row -->
              <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12 left_side">
                  <img src="{{ URL::asset('public/customer/' . $customer->image) }}" class="cimg">

                </div>
                <div class="col-md-6 col-sm-6 col-xs-12 right_side">
                  <div class="table_row">
                    <div class="row">
                      <div class="col-md-5 col-sm-6 col-xs-12 table_td">
                        <i class="fa fa-user"></i>
                        <b>{{ trans('app.Name') }}</b>
                      </div>
                      <div class="col-md-7 col-sm-6 col-xs-12 table_td">
                        <span class="txt_color">
                          {{ $customer->name . ' ' . $customer->lastname }}
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="table_row">
                    <div class="row">
                      <div class="col-md-5 col-sm-6 col-xs-12 table_td">
                        <i class="fa fa-envelope"></i>
                        <b>{{ trans('app.Email') }}</b>
                      </div>
                      <div class="col-md-7 col-sm-6 col-xs-12 table_td">
                        <span class="txt_color">{{ $customer->email }}</span>
                      </div>
                    </div>
                  </div>
                  <div class="table_row">
                    <div class="row">
                      <div class="col-md-5 col-sm-6 col-xs-12 table_td"><i class="fa fa-phone"></i>
                        <b>{{ trans('app.Mobile No') }}</b>
                      </div>
                      <div class="col-md-7 col-sm-6 col-xs-12 table_td">
                        <span class="txt_color">
                          <span class="txt_color">{{ $customer->mobile_no }} </span>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="table_row">
                    <div class="row">
                      <div class="col-md-5 col-sm-6 col-xs-12 table_td">
                        <i class="fa fa-calendar"></i><b> {{ trans('app.Date Of Birth') }}</b>
                      </div>
                      <div class="col-md-7 col-sm-6 col-xs-12 table_td">
                        <span class="txt_color">
                          @if (!empty($customer->birth_date))
                          {{ date(getDateFormat(), strtotime($customer->birth_date)) }}
                          @else
                          {{ trans('app.Not Added') }}
                          @endif
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="table_row">
                    <div class="row">
                      <div class="col-md-5 col-sm-6 col-xs-12 table_td">
                        <i class="fa fa-mars"></i> <b>{{ trans('app.Gender') }} </b>
                      </div>
                      <div class="col-md-7 col-sm-6 col-xs-12 table_td">
                        <span class="txt_color">
                          @if ($customer->gender == '0')
                          <?php echo trans('app.Male'); ?>
                          @else
                          <?php echo trans('app.Female'); ?>
                          @endif
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="table_row">
                    <div class="row">
                      <div class="col-md-5 col-sm-6 col-xs-12 table_td">
                        <i class="fa fa-map-marker"></i> <b>{{ trans('app.Address') }}</b>
                      </div>
                      <div class="col-md-7 col-sm-6 col-xs-12 table_td">
                        <span class="txt_color">
                          {{ $customer->address }},<br />
                          <?php echo getCityName($customer->city_id) != null ? getCityName($customer->city_id) . ',<br>' : ''; ?>
                          {{ getStateName($customer->state_id) }},
                          {{ getCountryName($customer->country_id) }}.
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
          </div>
        </div>

        <div class="col-md-4 col-sm-12 col-xs-12 morinfo">
          <div class="x_panel">
            <div class="col-md-12 col-sm-12 col-xs-12 right_side">
              <span class="report_title mb-3" style="border-bottom: 2px solid #E6E9ED;padding: 1px 5px 6px;">
                <span class="fa-stack cutomcircle">
                  <i class="fa fa-align-left fa-stack-1x"></i>
                </span>
                <span class="shiptitle">{{ trans('app.More Info') }}</span>
              </span>

              @if ($tbl_custom_fields === null)
              @foreach ($tbl_custom_fields as $tbl_custom_field)
              <?php
              $tbl_custom = $tbl_custom_field->id;
              $userid = $customer->id;

              $datavalue = getCustomData($tbl_custom, $userid);

              ?>

              @if ($tbl_custom_field->type == 'radio')
              @if ($datavalue != '')
              <?php
              $radio_selected_value = getRadioSelectedValue($tbl_custom_field->id, $datavalue);
              ?>

              <div class="table_row">
                <div class="row">
                  <div class="col-md-6 col-sm-12 table_td">
                    <b>{{ $tbl_custom_field->label }}</b>
                  </div>
                  <div class="col-md-6 col-sm-12 table_td">
                    <span class="txt_color">{{ $radio_selected_value }}</span>
                  </div>
                </div>
              </div>
              @endif
              @else
              @if ($datavalue != '')
              <div class="table_row">
                <div class="row">
                  <div class="col-md-6 col-sm-12 table_td">
                    <b>{{ $tbl_custom_field->label }}</b>
                  </div>
                  <div class="col-md-6 col-sm-12 table_td">
                    <span class="txt_color">{{ $datavalue }}</span>
                  </div>
                </div>
              </div>
              @endif
              @endif
              @endforeach
              @else
              <p class="text-center">{{ trans('app.Data not available') }}</p>
              @endif
            </div>
          </div>

          <div class="x_panel h-50">
            <div class="col-md-12 col-sm-12 col-xs-12 right_side">
              <span class="report_title mb-3 ">
                <span class="fa-stack cutomcircle">
                  <i class="fa fa-align-left fa-stack-1x"></i>
                </span>
                <span class="shiptitle">{{ trans('Vehicle Details') }}</span>
              </span>

              @if(count($tbl_vehicles) !== 0)
              <p class="mx-5">{{ getVehicles($viewid) }}</p>
              <!-- Button trigger modal -->
              <div class="text-center">
                <button type="button" class="btn btn-default1 freeservice" data-bs-toggle="modal" data-bs-target="#exampleModal">
                  View Details
                </button>
              </div>
              @else
              <p class="text-center">{{ trans('app.Data not available') }}</p>
              @endif
              <!-- Modal -->
              <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel">Vehicle Details</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <?php $i = 1; ?>
                      @foreach ($tbl_vehicles as $tbl_vehicless)
                      <p class="h6 text-center">{{trans('Vehicle')}} - {{ $i }}</p>
                      <div class="table_row">
                        <div class="row">
                          <div class="col-md-7 col-sm-6 col-xs-12 table_td">
                            <b>{{ trans('Vehicle Type') }}</b>
                          </div>
                          <div class="col-md-5 col-sm-6 col-xs-12 table_td">
                            <span class="txt_color">
                              {{ getVehicleType($tbl_vehicless->vehicletype_id) }}
                            </span>
                          </div>
                        </div>
                      </div>

                      <div class="table_row">
                        <div class="row">
                          <div class="col-md-7 col-sm-6 col-xs-12 table_td">
                            <b>{{ trans('Vehicle Brand') }}</b>
                          </div>
                          <div class="col-md-5 col-sm-6 col-xs-12 table_td">
                            <span class="txt_color">
                              {{ getVehicleBrand($tbl_vehicless->vehiclebrand_id) }}
                            </span>
                          </div>
                        </div>
                      </div>

                      <div class="table_row">
                        <div class="row">
                          <div class="col-md-7 col-sm-6 col-xs-12 table_td">
                            <b>{{ trans('Model Name') }}</b>
                          </div>
                          <div class="col-md-5 col-sm-6 col-xs-12 table_td">
                            <span class="txt_color">
                              {{ $tbl_vehicless->modelname }}
                            </span>
                          </div>
                        </div>
                      </div>

                      <div class="table_row">
                        <div class="row">
                          <div class="col-md-7 col-sm-6 col-xs-12 table_td">
                            <b>{{ trans('Number Plate') }}</b>
                          </div>
                          <div class="col-md-5 col-sm-6 col-xs-12 table_td">
                            <span class="txt_color">
                              {{ $tbl_vehicless->number_plate }}
                            </span>
                          </div>
                        </div>
                      </div>

                      <div class="table_row">
                        <div class="row">
                          <div class="col-md-7 col-sm-6 col-xs-12 table_td">
                            <b>{{ trans('Fuel Type') }}</b>
                          </div>
                          <div class="col-md-5 col-sm-6 col-xs-12 table_td">
                            <span class="txt_color">
                              {{ getFuelType($tbl_vehicless->vehicletype_id) }}
                            </span>
                          </div>
                        </div>
                      </div>

                      <div class="table_row">
                        <div class="row">
                          <div class="col-md-7 col-sm-6 col-xs-12 table_td">
                            <b>{{ trans('Date of manufacturing') }}</b>
                          </div>
                          <div class="col-md-5 col-sm-6 col-xs-12 table_td">
                            <span class="txt_color">
                              @if (!empty($tbl_vehicless->dom))
                              {{ $tbl_vehicless->dom }}
                              @else
                              {{ trans('app.Not Added') }}
                              @endif
                            </span>
                          </div>
                        </div>
                      </div>
                      <?php $i++; ?>
                      @endforeach
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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


  <div class="row">
    <div class="col-md-4 col-sm-12 col-xs-12">
      <div class="x_panel">
        <div class="x_title">
          <h2 style="overflow: visible">{{ trans('app.Free Service Details') }}</h2>
          <ul class="nav navbar-right panel_toolbox">
            <li>
              <form method="get" action="{{ action('JobCardcontroller@index') }}">
                <input type="hidden" name="free" value="<?php echo 'free'; ?>" />
                <button type="submit" class="btn  btn-default1 freeservice">{{ trans('app.View All') }}</button>
              </form>
            </li>
          </ul>
          <div class="clearfix"></div>
        </div>
        @if (count($freeservice) !== 0)
        @foreach ($freeservice as $saless)
        <div class="x_content">
          <?php
          $date = $saless->service_date;
          $month = date('M', strtotime($date));
          $day = date('d', strtotime($date));
          ?>
          <article class="media event">
            <a class="float-start date">
              <p class="month"><?php echo $month; ?></p>
              <p class="day"><?php echo $day; ?></p>
            </a>

            <?php $view_data = getInvoiceStatus($saless->job_no); ?>
            @if ($view_data == 'Yes')
            <a href="" data-bs-toggle="modal" f_serviceid="{{ $saless->id }}" url="{!! url('/customer/free-open') !!}" data-bs-target="#myModal-free-open" print="20" class="freeserviceopen">
              @else
              @if (!empty(getCustomersactive(Auth::User()->id) == 'yes'))
              <a href="" data-bs-toggle="modal" open_customer_id="{{ $saless->id }}" url="{!! url('/service/list/view') !!}" data-bs-target="#myModal-customer-modal" print="20" class="customeropenmodel">
                @else
                <a href="{!! url('/jobcard/list/' . $saless->id) !!}">
                  @endif
                  @endif

                  <div class="media-body">
                    <?php $dateservicefree = date('Y-m-d', strtotime($saless->service_date)); ?>
                    <span class="jobdetails">{{ $saless->job_no }} |
                      {{ date(getDateFormat(), strtotime($dateservicefree)) }}</span></br>
                    <span> {{ getCustomerName($saless->customer_id) }} |
                      {{ getRegistrationNo($saless->vehicle_id) }}
                      | {{ getVehicleName($saless->vehicle_id) }}</span>
                  </div>

                  @if ($view_data == 'Yes')
                  <i class="fa fa-eye eye" style="color:#5FCE9B;" aria-hidden="true"></i>
                </a>
                @else
                <i class="fa fa-eye eye" style="color:#f0ad4e;" aria-hidden="true"></i></a>
              @endif
          </article>
        </div>
        @endforeach
        @else
        <p style="text-align: center;">{{ trans('app.Data not available') }}</p>
        @endif
      </div>
    </div>



    <div class="col-md-4 col-sm-12 col-xs-12">
      <div class="x_panel">
        <div class="x_title">

          <h2 style="overflow: visible">{{ trans('app.Paid Service Details') }}</h2>
          <ul class="nav navbar-right panel_toolbox">

            <li>
              <form method="get" action="{{ action('JobCardcontroller@index') }}">

                <input type="hidden" name="paid" value="<?php echo 'paid'; ?>" />

                <button type="submit" class="btn  btn-default1 freeservice">{{ trans('app.View All') }}</button>
              </form>
            </li>

          </ul>
          <div class="clearfix"></div>
        </div>
        @if (count($paidservice) !== 0)
        @foreach ($paidservice as $saless)
        <div class="x_content">

          <?php
          $date = $saless->service_date;
          $month = date('M', strtotime($date));
          $day = date('d', strtotime($date));

          ?>

          <article class="media event">
            <a class="float-start date">
              <p class="month"><?php echo $month; ?></p>
              <p class="day"><?php echo $day; ?></p>
            </a>
            <?php $view_data = getInvoiceStatus($saless->job_no); ?>
            @if ($view_data == 'Yes')
            <a href="" data-bs-toggle="modal" p_serviceid="{{ $saless->id }}" url="{!! url('/customer/paid-open') !!}" data-bs-target="#myModal-paid-service" print="20" class="paidservice">
              @else
              @if (!empty(getCustomersactive(Auth::User()->id) == 'yes'))
              <a href="" data-bs-toggle="modal" open_customer_id="{{ $saless->id }}" url="{!! url('/service/list/view') !!}" data-bs-target="#myModal-customer-modal" print="20" class="customeropenmodel">
                @else
                <a href="{!! url('/jobcard/list/' . $saless->id) !!}">
                  @endif
                  @endif
                  <div class="media-body">
                    <?php $dateservicepaid = date('Y-m-d', strtotime($saless->service_date)); ?>
                    <span class="jobdetails">{{ $saless->job_no }} |
                      {{ date(getDateFormat(), strtotime($dateservicepaid)) }} </span></br>
                    <span> {{ getCustomerName($saless->customer_id) }} |
                      {{ getRegistrationNo($saless->vehicle_id) }}
                      |
                      {{ getVehicleName($saless->vehicle_id) }}</span>
                  </div>
                  @if ($view_data == 'Yes')
                  <i class="fa fa-eye eye" style="color:#5FCE9B;" aria-hidden="true"></i>
                </a>
                @else
                <i class="fa fa-eye eye" style="color:#f0ad4e;" aria-hidden="true"></i></a>
              @endif
          </article>
        </div>
        @endforeach
        @else
        <p style="text-align: center;">{{ trans('app.Data not available') }}</p>
        @endif
      </div>
    </div>


    <div class="col-md-4 col-sm-12 col-xs-12">
      <div class="x_panel">
        <div class="x_title">

          <h2 style="overflow: visible">{{ trans('app.Repeat Job Service Details') }}</h2>
          <ul class="nav navbar-right panel_toolbox">

            <li>
              <form method="get" action="{{ action('JobCardcontroller@index') }}">

                <input type="hidden" name="repeatjob" value="<?php echo 'repeat job'; ?>" />
                <button type="submit" class="btn  btn-default1 freeservice">{{ trans('app.View All') }}</button>
              </form>
            </li>

          </ul>
          <div class="clearfix"></div>
        </div>
        @if (count($repeatjob) !== 0)
        @foreach ($repeatjob as $saless)
        <div class="x_content">

          <?php
          $date = $saless->service_date;
          $month = date('M', strtotime($date));
          $day = date('d', strtotime($date));

          ?>

          <article class="media event">
            <a class="float-start date">
              <p class="month"><?php echo $month; ?></p>
              <p class="day"><?php echo $day; ?></p>
            </a>
            <?php $view_data = getInvoiceStatus($saless->job_no); ?>
            @if ($view_data == 'Yes')
            <a href="" data-bs-toggle="modal" r_service="{{ $saless->id }}" url="{!! url('/customer/Repeatjob-modal') !!}" data-bs-target="#myModal-repeatjob" print="20" class="repeatjobservice">
              @else
              @if (!empty(getCustomersactive(Auth::User()->id) == 'yes'))
              <a href="" data-bs-toggle="modal" open_customer_id="{{ $saless->id }}" url="{!! url('/service/list/view') !!}" data-bs-target="#myModal-customer-modal" print="20" class="customeropenmodel">
                @else
                <a href="{!! url('/jobcard/list/' . $saless->id) !!}">
                  @endif
                  @endif
                  <div class="media-body">
                    <?php $dateservicerepeat = date('Y-m-d', strtotime($saless->service_date)); ?>
                    <span class="jobdetails">{{ $saless->job_no }} |
                      {{ date(getDateFormat(), strtotime($dateservicerepeat)) }} </span></br>
                    <span> {{ getCustomerName($saless->customer_id) }} |
                      {{ getRegistrationNo($saless->vehicle_id) }}
                      |
                      {{ getVehicleName($saless->vehicle_id) }}</span>
                  </div>
                  @if ($view_data == 'Yes')
                  <i class="fa fa-eye eye" style="color:#5FCE9B;" aria-hidden="true"></i>
                </a>
                @else
                <i class="fa fa-eye eye" style="color:#f0ad4e;" aria-hidden="true"></i></a>
              @endif
          </article>
        </div>
        @endforeach
        @else
        <p style="text-align: center;">{{ trans('app.Data not available') }}</p>
        @endif
      </div>
    </div>
  </div>
</div>
<!-- Page content end -->



<!-- Scripts starting -->
<script src="{{ URL::asset('vendors/jquery/dist/jquery.min.js') }}"></script>

<script type="text/javascript">
  /****** Free Service only *******/
  $(document).ready(function() {
    $(".freeserviceopen").click(function() {
      $('.modal-body').html("");

      var f_serviceid = $(this).attr("f_serviceid");
      var url = $(this).attr('url');

      $.ajax({
        type: 'GET',
        url: url,
        data: {
          f_serviceid: f_serviceid
        },
        success: function(data) {
          $('.modal-body').html(data.html);
        },
        beforeSend: function() {
          $(".modal-body").html(
            "<center><h2 class=text-muted><b>Loading...</b></h2></center>");
        },
        error: function(e) {
          alert("An error occurred: " + e.responseText);
          console.log(e);
        }
      });
    });


    /****** Paid Service only *******/
    $(".paidservice").click(function() {
      $('.modal-body').html("");

      var p_serviceid = $(this).attr("p_serviceid");
      var url = $(this).attr('url');

      $.ajax({
        type: 'GET',
        url: url,
        data: {
          p_serviceid: p_serviceid
        },
        success: function(data) {
          $('.modal-body').html(data.html);
        },
        beforeSend: function() {
          $(".modal-body").html(
            "<center><h2 class=text-muted><b>Loading...</b></h2></center>");
        },
        error: function(e) {
          alert("An error occurred: " + e.responseText);
          console.log(e);
        }
      });
    });

    /******* Repeat job  Service only *******/
    $(".repeatjobservice").click(function() {
      $('.modal-body').html("");

      var r_service = $(this).attr("r_service");
      var url = $(this).attr('url');

      $.ajax({
        type: 'GET',
        url: url,
        data: {
          r_service: r_service
        },
        success: function(data) {
          $('.modal-body').html(data.html);
        },
        beforeSend: function() {
          $(".modal-body").html(
            "<center><h2 class=text-muted><b>Loading...</b></h2></center>");
        },
        error: function(e) {
          alert("An error occurred: " + e.responseText);
          console.log(e);
        }
      });
    });

    /******* Free cusomer model service *******/
    $(".customeropenmodel").click(function() {
      $('.modal-body').html("");
      var open_customer_id = $(this).attr("open_customer_id");
      var url = $(this).attr('url');

      $.ajax({
        type: 'GET',
        url: url,
        data: {
          servicesid: open_customer_id
        },
        success: function(data) {
          $('.modal-body').html(data.html);
        },
        beforeSend: function() {
          $(".modal-body").html(
            "<center><h2 class=text-muted><b>Loading...</b></h2></center>");
        },
        error: function(e) {
          alert("An error occurred: " + e.responseText);
          console.log(e);
        }
      });
    });
  });
</script>
@endsection