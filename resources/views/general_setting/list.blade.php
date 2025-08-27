@extends('layouts.app')
@section('content')
  <!-- page content -->
  <div class="right_col"
    role="main">
    <div class="">
      <div class="page-title">
        <div class="nav_menu">
          <nav>
            <div class="nav toggle">
              <a id="menu_toggle"><i class="fa fa-bars"> </i><span class="titleup">&nbsp
                  {{ trans('app.General Settings') }}</span></a>
            </div>
            @include('dashboard.profile')
          </nav>
        </div>
      </div>
      @include('success_message.message')
      <div class="x_content">
        <ul class="nav nav-tabs">
          @can('generalsetting_view')
            <li class="nav-item">
              <a href="{!! url('setting/general_setting/list') !!}"
                class="nav-link active"><span class="visible-xs"></span> <i
                  class="fa fa-cogs fa-lg">&nbsp;</i><b>{{ trans('app.General Settings') }}</b></a>
            </li>
          @endcan
          @can('timezone_view')
            <li class="nav-item">
              <a href="{!! url('setting/timezone/list') !!}"
                class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                  class="fa fa-cog i">&nbsp;</i><b>{{ trans('app.Other Settings') }}</b></a>
            </li>
          @endcan
          @can('accessrights_view')
            <li class="nav-item">
              <a href="{!! url('setting/accessrights/show') !!}"
                class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                  class="fa fa-universal-access ">&nbsp;</i><b>{{ trans('app.Access Rights') }}</b></a>
            </li>
          @endcan
          @can('businesshours_view')
            <li class="nav-item">
              <a href="{!! url('setting/hours/list') !!}"
                class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                  class="fa fa-hourglass-end">&nbsp;</i><b>{{ trans('app.Business Hours') }}</b></a>
            </li>
          @endcan
          @can('stripesetting_view')
            <li class="nav-item">
              <a href="{!! url('setting/stripe/list') !!}"
                class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                  class="fa-brands fa-cc-stripe">&nbsp;</i><b>{{ trans('app.Stripe Settings') }}</b></a>
            </li>
          @endcan
          @can('branchsetting_view')
            <li class="nav-item">
              <a href="{!! url('branch_setting/list') !!}"
                class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                  class="fa fa-university">&nbsp;</i><b>{{ trans('app.Branch Setting') }}</b></a>
            </li>
          @endcan
        </ul>
        
      </div>
      <div class="row">
        <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
          <div class="x_panel">
            <div class="x_content">
              <form id="general_setting_edit_form"
                method="post"
                action="{{ url('setting/general_setting/store') }}"
                enctype="multipart/form-data"
                class="form-horizontal upperform">

                <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                  <h4><b>{{ trans('app.Business Information') }} </b></h4>
                  <p class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 ln_solid"></p>
                </div>

                <div class="row mt-3 has-feedback">
                  <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                    for="System_Name">{{ trans('app.System Name') }} <label class="color-danger">*</label>
                  </label>
                  <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                    <input type="text"
                      name="System_Name"
                      class="form-control"
                      placeholder="{{ trans('app.Enter System Name/Title') }}"
                      required
                      maxlength="50"
                      value="{{ $settings_data->system_name }}">
                    @if ($errors->has('System_Name'))
                      <span class="help-block">
                        <span class="text-danger">{{ $errors->first('System_Name') }}</span>
                      </span>
                    @endif
                  </div>
                  <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                </div>

                <div class="row mt-3">
                  <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                    for="start_year">{{ trans('app.Starting Year') }} </label>
                  <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5 date">
                    <input type="text"
                      name="start_year"
                      class="form-control datepicker1"
                      id=""
                      value="{{ $settings_data->starting_year }}">
                  </div>
                </div>

                <div class="row mt-3 has-feedback">
                  <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                    for="Phone_Number">{{ trans('app.Phone Number') }} <label class="color-danger">*</label>
                  </label>
                  <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                    <input type="text"
                      name="Phone_Number"
                      class="form-control"
                      placeholder="{{ trans('app.Enter Phone Number') }}"
                      required
                      maxlength="16"
                      minlength="6"
                      value="{{ $settings_data->phone_number }}">
                    @if ($errors->has('Phone_Number'))
                      <span class="help-block">
                        <span class="text-danger">{{ $errors->first('Phone_Number') }}</span>
                      </span>
                    @endif
                  </div>
                  <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                </div>

                <div class="row mt-3 has-feedback">
                  <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                    for="Email">{{ trans('app.Email') }} <label class="color-danger">*</label>
                  </label>
                  <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                    <input type="text"
                      name="Email"
                      class="form-control"
                      placeholder="{{ trans('app.Enter Email Address') }}"
                      required
                      value="{{ $settings_data->email }}"
                      maxlength="50">
                    @if ($errors->has('Email'))
                      <span class="help-block">
                        <span class="text-danger">{{ $errors->first('Email') }}</span>
                      </span>
                    @endif
                  </div>
                  <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                </div>

                <div class="row mt-3 has-feedback">
                  <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                    for="address">{{ trans('app.Address') }} <label class="color-danger">*</label>
                  </label>
                  <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                    <textarea name="address"
                      class="form-control addressTextarea"
                      rows="4"
                      placeholder="{{ trans('app.Enter Address') }}"
                      maxlength="100"
                      required>{{ $settings_data->address }}</textarea>
                  </div>
                  <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                </div>

                <div class="row mt-3 has-feedback">
                  <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                    for="Country">{{ trans('app.Country') }} <label class="color-danger">*</label>
                  </label>
                  <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                    <select class="form-control  select_country"
                      name="country_id"
                      countryurl="{!! url('/getstatefromcountry') !!}"
                      required>
                      <option value="">Select Country</option>
                      @foreach ($country as $countrys)
                        <option value="{{ $countrys->id }}"
                          <?php if ($settings_data->country_id == $countrys->id) {
                              echo 'selected';
                          } ?>>{{ $countrys->name }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                </div>

                <div class="row mt-3 has-feedback">
                  <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                    for="state">{{ trans('app.State') }}</label>
                  <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                    <select class="form-control  state_of_country"
                      name="state_id"
                      stateurl="{!! url('/getcityfromstate') !!}">
                      <!-- <option value="">Select State</option> -->
                      @if (count($state) > 0)
                        @foreach ($state as $states)
                          <option value="{!! $states->id !!}"
                            <?php if ($settings_data->state_id == $states->id) {
                                echo 'selected';
                            } ?>>{!! $states->name !!}</option>
                        @endforeach
                      @endif
                    </select>
                  </div>
                  <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                </div>

                <div class="row mt-3 has-feedback">
                  <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                    for="city">{{ trans('app.City') }} </label>
                  <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                    <select class="form-control  city_of_state"
                      name="city">
                      <!-- <option value="">Select City</option> -->
                      @if (count($city) > 0)
                        @foreach ($city as $citys)
                          <option value="{!! $citys->id !!}"
                            <?php if ($settings_data->city_id == $citys->id) {
                                echo 'selected';
                            } ?>>{!! $citys->name !!}</option>
                        @endforeach
                      @endif
                    </select>
                  </div>
                  <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                </div>
                <?php
                if(isAdmin(Auth::User()->role_id))
                {
                  ?>
                  <div class="row mt-3">
                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                      for="image">{{ trans('app.Logo Image') }}</label>
                    <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                      <input type="file"
                        id="input-file-max-fs"
                        name="Logo_Image"
                        class="form-control dropify"
                        data-max-file-size="5M">
                      @if ($errors->has('Logo_Image'))
                        <span class="help-block">
                          <span class="text-danger">{{ $errors->first('Logo_Image') }}</span>
                        </span>
                      @endif
                      <div class="col-md-12 col-sm-12 col-xs-12 printimg">
                        <img src="{{ url('public/general_setting/' . $settings_data->logo_image) }}"
                          class="logo_img">
                      </div>
                      <div class="dropify-preview">
                        <span class="dropify-render"></span>
                        <div class="dropify-infos">
                          <div class="dropify-infos-inner">
                            <p class="dropify-filename">
                              <span class="file-icon"></span>
                              <span class="dropify-filename-inner"></span>
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                  </div>
                  <?php
                }
                 ?>
                

                <div class="row mt-3">
                  <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                    for="image">{{ trans('app.Cover Image') }}</label>
                  <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                    <input type="file"
                      id="input-file-max-fs"
                      name="Cover_Image"
                      class="form-control dropify"
                      data-max-file-size="5M">
                    @if ($errors->has('Cover_Image'))
                      <span class="help-block">
                        <span class="text-danger">{{ $errors->first('Cover_Image') }}</span>
                      </span>
                    @endif

                    <img src="{{ url('public/general_setting/' . $settings_data->cover_image) }}"
                      class="cov_img"
                      height="250px"
                      width="100%">

                    <div class="dropify-preview ">
                      <span class="dropify-render"></span>
                      <div class="dropify-infos">
                        <div class="dropify-infos-inner">
                          <p class="dropify-filename">
                            <span class="file-icon"></span>
                            <span class="dropify-filename-inner"></span>
                          </p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                </div>

                <div class="row mt-3 has-feedback">
                  <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                    for="Paypal_Id">{{ trans('app.Paypal Email Id') }}
                  </label>
                  <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                    <input type="text"
                      name="Paypal_Id"
                      class="form-control"
                      placeholder="{{ trans('app.Enter Paypal Email Address') }}"
                      maxlength="50"
                      value="{{ $settings_data->paypal_id }}">
                    @if ($errors->has('Paypal_Id'))
                      <span class="help-block">
                        <span class="text-danger">{{ $errors->first('Paypal_Id') }}</span>
                      </span>
                    @endif
                  </div>
                  <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                </div>
                <input type="hidden"
                  name="_token"
                  value="{{ csrf_token() }}">

                @can('generalsetting_edit')
                  <div class="row mt-3 has-feedback">
                    <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 text-center">
                      <a class="btn btn-primary"
                        href="{{ URL::previous() }}">{{ trans('app.Cancel') }}</a>
                      <input type="submit"
                        class="btn btn-success"
                        value="{{ trans('app.Update') }}" />
                    </div>
                  </div>
                @endcan
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- page content end -->

  <script src="{{ URL::asset('vendors/jquery/dist/jquery.min.js') }}"></script>

  <script>
    $(document).ready(function() {

      $('.select_country').change(function() {

        countryid = $(this).val();
        var url = $(this).attr('countryurl');

        $.ajax({
          type: 'GET',
          url: url,
          data: {
            countryid: countryid
          },
          success: function(response) {
            $('.state_of_country').html(response);
          }
        });
      });

      $('body').on('change', '.state_of_country', function() {
        stateid = $(this).val();

        var url = $(this).attr('stateurl');
        $.ajax({
          type: 'GET',
          url: url,
          data: {
            stateid: stateid
          },
          success: function(response) {
            $('.city_of_state').html(response);
          }
        });
      });


      /*datetimepicker in starting_year*/
      $('.datepicker1').datetimepicker({
        format: "yyyy",
        endDate: new Date(),
        minView: 4,
        autoclose: true,
        startView: 4,
        language: "{{ getLangCode() }}",
      });


      // Basic
      $('.dropify').dropify();

      // Translated
      $('.dropify-fr').dropify({
        messages: {
          default: 'Glissez-déposez un fichier ici ou cliquez',
          replace: 'Glissez-déposez un fichier ou cliquez pour remplacer',
          remove: 'Supprimer',
          error: 'Désolé, le fichier trop volumineux'
        }
      });

      // Used events
      var drEvent = $('#input-file-events').dropify();

      drEvent.on('dropify.beforeClear', function(event, element) {
        return confirm("Do you really want to delete \"" + element.file.name + "\" ?");
      });

      drEvent.on('dropify.afterClear', function(event, element) {
        var msg1 = "{{ trans('app.File deleted') }}";

        alert(msg1);
      });

      drEvent.on('dropify.errors', function(event, element) {
        console.log('Has Errors');
      });

      var drDestroy = $('#input-file-to-destroy').dropify();
      drDestroy = drDestroy.data('dropify')
      $('#toggleDropify').on('click', function(e) {
        e.preventDefault();
        if (drDestroy.isDropified()) {
          drDestroy.destroy();
        } else {
          drDestroy.init();
        }
      })


      /*If address have any white space then make empty address value*/
      $('body').on('keyup', '.addressTextarea', function() {

        var addressValue = $(this).val();

        if (!addressValue.replace(/\s/g, '').length) {
          $(this).val("");
        }
      });
    });
  </script>

  <!-- Form field validation -->
  {!! JsValidator::formRequest('App\Http\Requests\StoreGeneralSettingEditFormRequest', '#general_setting_edit_form') !!}
  <script type="text/javascript"
    src="{{ asset('public/vendor/jsvalidation/js/jsvalidation.js') }}"></script>

@endsection
