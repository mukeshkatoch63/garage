@extends('layouts.app')
@section('content')
    <!-- page content -->
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="nav_menu">
                    <nav>
                        <div class="nav toggle">
                            <a id="menu_toggle"><i class="fa fa-bars"> </i><span class="titleup">&nbsp;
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
                          class="nav-link nav-link-not-active"><span class="visible-xs"></span> <i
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
                          class="nav-link active"><span class="visible-xs"></span><i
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

                            @can('stripesetting_view')
                                <form id="stripe_settings_edit_form" method="post" action="{{ url('setting/stripe/store') }}"
                                    enctype="multipart/form-data" class="form-horizontal upperform">

                                    <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                                        <h4><b>{{ trans('app.Stripe API Key Information') }} :
                                                {{ trans('app.Update Your Live Stripe Keys Here!') }} </b></h4>
                                        <p class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 ln_solid"></p>
                                    </div>

                                    <div class="row mt-3 has-feedback">
                                        <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                                            for="publish_key">{{ trans('app.Stripe Publishable key') }} <label
                                                class="color-danger">*</label>
                                        </label>
                                        <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                                            <input type="text" name="publish_key" class="form-control"
                                                placeholder="{{ trans('app.Enter Stripe Publishable Key') }}" required
                                                maxlength="50" value="{{ $settings_data->publish_key }}">
                                            @if ($errors->has('publish_key'))
                                                <span class="help-block">
                                                    <span class="text-danger">{{ $errors->first('publish_key') }}</span>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                                    </div>

                                    <div class="row mt-3 has-feedback">
                                        <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                                            for="secret_key">{{ trans('app.Stripe Secret key') }} <label
                                                class="color-danger">*</label>
                                        </label>
                                        <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                                            <input type="text" name="secret_key" class="form-control"
                                                placeholder="{{ trans('app.Enter Stripe Secret Key') }}" required
                                                value="{{ $settings_data->secret_key }}">
                                            @if ($errors->has('secret_key'))
                                                <span class="help-block">
                                                    <span class="text-danger">{{ $errors->first('secret_key') }}</span>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                                    </div>

                                    <input type="hidden" name="stripe_id" value="{{ $settings_data->stripe_id }}">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                    @can('stripesetting_edit')
                                        <div class="row m-3 has-feedback">
                                            <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 text-center">
                                                <a class="btn btn-primary"
                                                    href="{{ URL::previous() }}">{{ trans('app.Cancel') }}</a>
                                                <input type="submit" class="btn btn-success"
                                                    value="{{ trans('app.Update') }}" />
                                            </div>
                                        </div>
                                    @endcan
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page content end -->

    <script src="{{ URL::asset('vendors/jquery/dist/jquery.min.js') }}"></script>

    <!-- Form field validation -->
    {!! JsValidator::formRequest('App\Http\Requests\StoreStripeSettingEditFormRequest', '#stripe_settings_edit_form') !!}
    <script type="text/javascript" src="{{ asset('public/vendor/jsvalidation/js/jsvalidation.js') }}"></script>

@endsection
