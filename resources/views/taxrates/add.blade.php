@extends('layouts.app')
@section('content')
  <!-- page content start-->
  <div class="right_col"
    role="main">
    <div class="">
      <div class="page-title">
        <div class="nav_menu">
          <nav>
            <div class="nav toggle">
              <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp;
                  {{ trans('app.Account Tax') }}</span></a>
            </div>
            @include('dashboard.profile')
          </nav>
        </div>
      </div>
      @include('success_message.message')
      <div class="clearfix"></div>
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="x_content">
            {{-- nav tabs new code start --}}
            <ul class="nav nav-tabs">
              @can('taxrate_view')
                <li class="nav-item">
                  <a href="{!! url('/taxrates/list') !!}"
                    class="nav-link nav-link-not-active"><span class="visible-xs"></span> <i
                      class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.List Account Tax') }}</b></a>
                </li>
              @endcan
              @can('taxrate_add')
                <li class="nav-item">
                  <a href="{!! url('/taxrates/add') !!}"
                    class="nav-link active"><span class="visible-xs"></span><i
                      class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Account Tax') }}</b></a>
                </li>
              @endcan
            </ul>
            {{-- nav tabs new code end --}}

            <div class="x_panel">
              <br />
              <form action="{{ url('/taxrates/store') }}"
                method="post"
                enctype="multipart/form-data"
                data-parsley-validate
                class="form-horizontal form-label-left"
                id="tax-rates-add-form">

                <div class="row form-group">
                  <label class="control-label col-md-3 col-sm-3 col-xs-12"
                    for="first-name">{{ trans('app.Tax name') }} <label class="color-danger">*</label>
                  </label>
                  <div class="col-md-5 col-sm-5 col-xs-12">
                    <input type="text"
                      required="required"
                      name="taxrate"
                      placeholder="{{ trans('app.Enter Tax Rate Name') }}"
                      value="{{ old('taxrate') }}"
                      class="form-control col-md-7 col-xs-12"
                      maxlength="20">
                  </div>
                </div>
                <div class="row form-group">
                  <label class="control-label col-md-3 col-sm-3 col-xs-12"
                    for="tax-number">{{ trans('app.Tax Number') }} <label class="color-danger">*</label>
                  </label>
                  <div class="col-md-5 col-sm-5 col-xs-12">
                    <input type="text"
                      required="required"
                      name="tax_number"
                      placeholder="{{ trans('app.Enter Tax Number') }}"
                      value="{{ old('tax_number') }}"
                      class="form-control col-md-7 col-xs-12"
                      maxlength="20">
                  </div>
                </div>
                <div class="row form-group">
                  <label class="control-label col-md-3 col-sm-3 col-xs-12"
                    for="first-name">
                    {{ trans('app.Tax Rates') }} (%) <label class="color-danger">*</label>
                  </label>
                  <div class="col-md-5 col-sm-5 col-xs-12">
                    <input type="text"
                      required="required"
                      name="tax"
                      placeholder="{{ trans('app.Enater Tax') }}"
                      class="form-control col-md-7 col-xs-12">
                    @if ($errors->has('tax'))
                      <span class="help-block">
                        <strong>{{ $errors->first('tax') }}</strong>
                      </span>
                    @endif
                  </div>
                </div>
                <input type="hidden"
                  name="_token"
                  value="{{ csrf_token() }}">
                <div class="mt-3 form-group col-md-12 col-sm-12 col-xs-12">
                  <div class="col-md-9 col-sm-9 col-xs-12 text-center">
                    <a class="btn btn-primary"
                      href="{{ URL::previous() }}">{{ trans('app.Cancel') }}</a>

                    <button type="submit"
                      class="btn btn-success">{{ trans('app.Submit') }}</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- /page content -->


  <!-- Scripts starting -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

  <!-- For form field validate -->
  {!! JsValidator::formRequest('App\Http\Requests\StoreAccountTaxRatesRequest', '#tax-rates-add-form') !!}
  <script type="text/javascript"
    src="{{ asset('public/vendor/jsvalidation/js/jsvalidation.js') }}"></script>

@endsection
