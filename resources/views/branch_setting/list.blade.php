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
                                    {{ trans('app.Branch Setting') }}</span></a>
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
                          class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                            class="fa-brands fa-cc-stripe">&nbsp;</i><b>{{ trans('app.Stripe Settings') }}</b></a>
                      </li>
                    @endcan
                    @can('branchsetting_view')
                      <li class="nav-item">
                        <a href="{!! url('branch_setting/list') !!}"
                          class="nav-link active"><span class="visible-xs"></span><i
                            class="fa fa-university">&nbsp;</i><b>{{ trans('app.Branch Setting') }}</b></a>
                      </li>
                    @endcan
                  </ul>
            </div>
            <div class="clearfix"></div>
            <div class="row">
                <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                    <div class="x_panel">
                        <div class="x_content">
                            <form id="branch_setting_edit_form" method="post" action="{{ url('branch_setting/store') }}"
                                enctype="multipart/form-data" class="form-horizontal upperform">

                                @can('branchsetting_view')
                                    <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 space">
                                        <h4><b>{{ trans('app.Branch Setting') }}</b></h4>
                                        <p class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 ln_solid"></p>
                                    </div>

                                    <div class="row mt-3">
                                            <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                                                for="Country">{{ trans('app.Select Branch') }} <label
                                                    class="color-danger">*</label>
                                            </label>
                                            <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                                                <select class="form-control" name="select_branch" required>
                                                    @if (!empty($branchDatas))
                                                        @foreach ($branchDatas as $branchData)
                                                            <option value="{{ $branchData->id }}" <?php if ($branchSettingData->branch_id == $branchData->id) {
                                                                echo 'selected';
                                                            } ?>>
                                                                {{ $branchData->branch_name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                                    </div>
                                @endcan

                                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                @can('branchsetting_edit')
                                    <div class="row mt-3">
                                        <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 text-center">
                                            <a class="btn btn-primary"
                                                href="{{ URL::previous() }}">{{ trans('app.Cancel') }}</a>
                                            <button type="submit"
                                                class="btn btn-success btn_success_margin">{{ trans('app.Update') }}</button>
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

    <script type="text/javascript" src="https://code.jquery.com/jquery-2.1.4.min.js"></script>


    <!-- Form field validation -->
    {!! JsValidator::formRequest('App\Http\Requests\StoreBranchSettingEditFormRequest', '#branch_setting_edit_form') !!}
    <script type="text/javascript" src="{{ asset('public/vendor/jsvalidation/js/jsvalidation.js') }}"></script>


@endsection
