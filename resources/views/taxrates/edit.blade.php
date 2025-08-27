@extends('layouts.app')
@section('content')
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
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
        @include('success_message.message')
      </div>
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
              @can('taxrate_edit')
                <li class="nav-item">
                  <a href="{!! url('/taxrates/list/edit/' . $editid) !!}"
                    class="nav-link active"><span class="visible-xs"></span><i
                      class="fa fa-edit fa-lg">&nbsp;</i><b>{{ trans('app.Edit Account Tax') }}</b></a>
                </li>
              @endcan
            </ul>
            {{-- nav tabs new code end --}}

            <div class="x_panel">
              <form action="update/{{ $account->id }}"
                method="post"
                enctype="multipart/form-data"
                data-parsley-validate
                class="form-horizontal form-label-left"
                id="tax-rates-add-form">

                <div class="form-group row">
                  <label class="control-label col-md-3 col-sm-3 col-xs-12"
                    for="first-name">{{ trans('app.Tax name') }} <label class="color-danger">*</label></label>
                  <div class="col-md-5 col-sm-5 col-xs-12">
                    <input type="text"
                      required="required"
                      name="taxrate"
                      value="{{ $account->taxname }}"
                      class="form-control col-md-7 col-xs-12"
                      maxlength="20">
                  </div>
                </div>
                <div class="form-group row">
                  <label class="control-label col-md-3 col-sm-3 col-xs-12"
                    for="first-name">{{ trans('app.Tax Number') }} <label class="color-danger">*</label></label>
                  <div class="col-md-5 col-sm-5 col-xs-12">
                    <input type="text"
                      required="required"
                      name="tax_number"
                      placeholder="{{ trans('app.Enter Tax Number') }}"
                      value="{{ $account->tax_number }}"
                      class="form-control col-md-7 col-xs-12"
                      maxlength="20">
                  </div>
                </div>
                <div class="form-group row">
                  <label class="control-label col-md-3 col-sm-3 col-xs-12"
                    for="first-name">
                    {{ trans('app.Tax Rates') }} (%) <label class="color-danger">*</label></label>
                  <div class="col-md-5 col-sm-5 col-xs-12">
                    <input type="text"
                      required="required"
                      name="tax"
                      value="{{ $account->tax }}"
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
                <div class="form-group col-md-12 col-sm-12 col-xs-12">
                  <div class="col-md-9 col-sm-9 col-xs-12 text-center">
                    <a class="btn btn-primary"
                      href="{{ URL::previous() }}">{{ trans('app.Cancel') }}</a>
                    <button type="submit"
                      class="btn btn-success">{{ trans('app.Update') }}</button>
                  </div>
                </div>

              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- page content end-->


  <!-- For form field validate -->
  {!! JsValidator::formRequest('App\Http\Requests\StoreAccountTaxRatesRequest', '#tax-rates-add-form') !!}
  <script type="text/javascript"
    src="{{ asset('public/vendor/jsvalidation/js/jsvalidation.js') }}"></script>

  </script>
@endsection
