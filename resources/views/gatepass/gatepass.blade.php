  @extends('layouts.app')
  @section('content')
    <!-- page content starting -->
    <?php
    $customer = isset($user) ? $user->id : '';
    ?>

    <div class="right_col"
      role="main">
      <div class="page-title">
        <div class="nav_menu">
          <nav>
            <div class="nav toggle">
              <a id="menu_toggle"><i class="fa fa-bars"> </i><span class="titleup">&nbsp
                  {{ trans('app.Gate Pass') }}</span></a>
            </div>
            @include('dashboard.profile')
          </nav>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">

          {{-- nav tabs new code start --}}
          <ul class="nav nav-tabs">
            @can('gatepass_view')
              <li class="nav-item">
                <a href="{!! url('/gatepass/list') !!}"
                  class="nav-link nav-link-not-active"><span class="visible-xs"></span> <i
                    class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Gatepass List') }}</b></a>
              </li>
            @endcan
            @can('gatepass_add')
              <li class="nav-item">
                <a href="{!! url('/gatepass/add') !!}"
                  class="nav-link active"><span class="visible-xs"></span><i
                    class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Gatepass') }}</b></a>
              </li>
            @endcan
          </ul>
          {{-- nav tabs new code end --}}

          <div class="x_panel">
            <div class="x_content">
              <form id="demo-form2"
                action="{!! url('/gatepass/store') !!}"
                method="post"
                enctype="multipart/form-data"
                data-parsley-validate
                class="form-horizontal form-label-left input_mask gatepassAddForm">
                <input type="hidden"
                  name="_token"
                  value="{{ csrf_token() }}">

                <div class="col-md-12 col-xs-12 col-sm-12 space">
                  <h4><b>{{ trans('app.Customer Information') }}</b></h4>
                  <p class="col-md-12 col-xs-12 col-sm-12 ln_solid"></p>
                </div>

                <div class="row">
                  <div
                    class="row col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 form-group has-feedback {{ $errors->has('jobcard') ? ' has-error' : '' }} my-form-group">
                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                      for="jobcard">{{ trans('app.JobCard No. ') }} <label class="color-danger">*</label> </label>
                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8">
                      <select name="jobcard"
                        class="form-control"
                        id="selectjobcard"
                        url="{!! url('/gatepass/gatedata') !!}"
                        required>
                        <option value="">{{ trans('app.Select JobCard No') }}</option>
                        @if (!empty($jobno))
                          @foreach ($jobno as $jobnos)
                            <option value="{{ $jobnos->job_card }}">{{ $jobnos->job_card }}
                          @endforeach
                        @endif
                      </select>
                    </div>
                  </div>

                  <div
                    class="row col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 form-group has-feedback {{ $errors->has('gatepass_no') ? ' has-error' : '' }}">
                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                      for="gatepass_no">{{ trans('app.Gate_no') }} <label class="color-danger">*</label>

                    </label>
                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8">
                      <input type="text"
                        id="gatepass_no"
                        name="gatepass_no"
                        class="form-control"
                        value="{{ $code }}"
                        placeholder="{{ trans('app.Auto Generated Gate Pass Number') }}"
                        readonly />

                    </div>
                  </div>
                </div>

                <div class="row">
                  <div
                    class="row col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 form-group has-feedback {{ $errors->has('firstname') ? ' has-error' : '' }} my-form-group">
                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                      for="firstname">{{ trans('app.First Name') }} <label class="color-danger">*</label></label>
                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8">
                      <input type="text"
                        id="customer"
                        name="Customername"
                        value="{{ $customer }}"
                        placeholder="{{ trans('app.Enter First Name') }}"
                        class="form-control jobcard"
                        required
                        readonly>
                    </div>
                  </div>

                  <div
                    class="row col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 form-group has-feedback {{ $errors->has('lastname') ? ' has-error' : '' }} my-form-group">
                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                      for="lastname">{{ trans('app.Last Name') }} <label class="color-danger">*</label></label>
                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8">
                      <input type="text"
                        id="lastname"
                        name="lastname"
                        value=""
                        placeholder="{{ trans('app.Enter Last Name') }}"
                        class="form-control jobcard"
                        readonly>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div
                    class="row col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 form-group has-feedback {{ $errors->has('email') ? ' has-error' : '' }} my-form-group">
                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                      for="email">{{ trans('app.Email') }} <label class="color-danger">*</label></label>
                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8">
                      <input type="text"
                        id="email"
                        name="email"
                        value=""
                        placeholder="{{ trans('app.Enter Email') }}"
                        class="form-control jobcard"
                        readonly>
                    </div>
                  </div>

                  <div
                    class="row col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 form-group has-feedback {{ $errors->has('mobile') ? ' has-error' : '' }} my-form-group">
                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                      for="mobile">{{ trans('app.Mobile No') }} <label class="color-danger">*</label>
                    </label>
                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8">
                      <input type="text"
                        id="mobile"
                        name="mobile"
                        value=""
                        placeholder="{{ trans('app.Enter Mobile No') }}"
                        class="form-control jobcard"
                        readonly>
                    </div>
                  </div>
                </div>

                <div class="col-md-12 col-xs-12 col-sm-12 space">
                  <h4><b>{{ trans('app.Vehicle Information') }}</b></h4>
                  <p class="col-md-12 col-xs-12 col-sm-12 ln_solid"></p>
                </div>

                <div class="row">
                  <div
                    class="row col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 form-group has-feedback {{ $errors->has('model_name') ? ' has-error' : '' }} my-form-group">
                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                      for="model_name">{{ trans('app.Vehicle Name') }} <label class="color-danger">*</label></label>
                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8">
                      <input type="text"
                        id="vehicle"
                        name="vehiclename"
                        value=""
                        placeholder="{{ trans('app.Enter Vehicle Name') }}"
                        class="form-control jobcard"
                        readonly>
                    </div>
                  </div>

                  <div
                    class="row col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 form-group has-feedback {{ $errors->has('veh_type') ? ' has-error' : '' }} my-form-group">
                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                      for="veh_type">{{ trans('app.Vehicle Type') }} <label class="color-danger">*</label>
                    </label>
                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8">
                      <input type="text"
                        id="veh_type"
                        name="veh_type"
                        value=""
                        placeholder="{{ trans('app.Enter Vehicle Type') }}"
                        class="form-control jobcard"
                        readonly>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div
                    class="row col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 form-group has-feedback {{ $errors->has('chassis') ? ' has-error' : '' }}">
                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                      for="chassis">{{ trans('app.Chassis') }} </label>
                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8">
                      <input type="text"
                        id="chassis"
                        name="chassis"
                        value=""
                        placeholder="{{ trans('app.Enter Chassis No.') }}"
                        class="form-control jobcard"
                        readonly>
                    </div>
                  </div>

                  <div
                    class="row col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 form-group has-feedback {{ $errors->has('kms') ? ' has-error' : '' }} my-form-group">
                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                      for="kms">{{ trans('app.KMs.Run') }} <label class="color-danger">*</label></label>
                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8">
                      <input type="text"
                        id="kms"
                        name="kms"
                        placeholder="{{ trans('app.Enter Kms. Run') }}"
                        class="form-control jobcard"
                        readonly
                        maxlength="10">
                    </div>
                  </div>
                </div>

                <div class="col-md-12 col-xs-12 col-sm-12 space">
                  <h4><b>{{ trans('app.Other Information') }}</b></h4>
                  <p class="col-md-12 col-xs-12 col-sm-12 ln_solid"></p>
                </div>

                <div class="row">
                  <div
                    class="row col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 form-group {{ $errors->has('out_date') ? ' has-error' : '' }} my-form-group">
                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 currency"
                      for="servie_out_date">{{ trans('app.Vehicle Out Date') }} <label
                        class="color-danger">*</label></label>
                    <!-- today date in hidden type -->
                    <?php $currendate = date('Y-m-d H:i:s'); ?>
                    <input type="hidden"
                      id=""
                      name="today"
                      placeholder="YYYY-MM:DD hh:mm:ss"
                      class="form-control"
                      value="{{ $currendate }}">
                    <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8 date">
                      <input type="text"
                        id="outdate_gatepass"
                        name="out_date"
                        autocomplete="off"
                        placeholder="yyyy-mm-dd hh:mm:ss"
                        class="form-control gatepassOutdate datepicker"
                        onkeypress="return false;"
                        required>
                    </div>
                  </div>
                </div>

                <div class="mt-3 form-group col-md-12 col-sm-12 col-xs-12">
                  <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                    <a class="btn btn-primary"
                      href="{{ URL::previous() }}">{{ trans('app.Cancel') }}</a>
                    <button type="submit"
                      class="btn btn-success addGatepassSubmitButton">{{ trans('app.Submit') }}</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- /page content -->


    <!-- Scripts starting -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

    <script>
      $(document).ready(function() {
        /*datetimepicker*/
        $('.datepicker').datetimepicker({
          format: "{{ getDatetimepicker() }}",
          todayBtn: true,
          autoclose: 1,
          startDate: new Date(),
          language: "{{ getLangCode() }}",
        });


        /*select jobcard no fill the data*/
        $('body').on('change', '#selectjobcard', function() {
          var jobcard = $(this).val();

          var url = $(this).attr('url');

          $.ajax({
            type: 'GET',
            url: url,
            data: {
              jobcard: jobcard
            },
            success: function(data) {
              var gaterecord = jQuery.parseJSON(data);

              $('#customer').attr('value', gaterecord.name);
              $('#lastname').attr('value', gaterecord.lastname);
              $('#email').attr('value', gaterecord.email);
              $('#mobile').attr('value', gaterecord.mobile_no);
              $('#vehicle').attr('value', gaterecord.modelname);
              $('#veh_type').attr('value', gaterecord.vehicle_type);
              $('#chassis').attr('value', gaterecord.chassisno);
              $('#kms').attr('value', gaterecord.kms_run);
            }

          });
        });



        $('body').on('click', '.jobcard', function() {
          var f_name = $('#customer').val();
          var l_name = $('#lastname').val();

          var msg1 = "{{ trans('app.Gate Pass') }}";
          var msg2 = "{{ trans('app.Please select JobCard No!') }}";
          var msg6 = "{{ trans('app.OK')}}";

          if (f_name == "" || l_name == "") {
            swal({
              title: msg1,
              text: msg2,
              confirmButtonColor: "#297FCA",
              confirmButtonText: msg6,
            });
            return false;
          }
        });


        /*If date field have value then error msg and has error class should remove*/
        $('body').on('change', '.gatepassOutdate', function() {

          var outDateValue = $(this).val();

          if (outDateValue != null) {
            $('#outdate_gatepass-error').css({
              "display": "none"
            });
          }

          if (outDateValue != null) {
            $(this).parent().parent().removeClass('has-error');
          }
        });
      });
    </script>


    <!-- Form field validation -->
    {!! JsValidator::formRequest('App\Http\Requests\StoreGatepassAddEditFormRequest', '#demo-form2') !!}
    <script type="text/javascript"
        src="{{ asset('public/vendor/jsvalidation/js/jsvalidation.js') }}"></script>

  @endsection
