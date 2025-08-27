@extends('layouts.app')
@section('content')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <!-- page content start-->
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="nav_menu">
                    <nav>
                        <div class="nav toggle">
                            <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp;
                                    {{ trans('app.Payment Method') }}</span></a>
                        </div>
                        @include('dashboard.profile')
                    </nav>
                </div>

            </div>
            @include('success_message.message')
            <div class="clearfix"></div>
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    {{-- nav tabs new code start --}}
                    <ul class="nav nav-tabs">
                        @can('paymentmethod_view')
                        <li class="nav-item">
                            <a href="{!! url('/payment/list') !!}"
                            class="nav-link nav-link-not-active"><span class="visible-xs"></span> <i
                                class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Payment Method List') }}</b></a>
                        </li>
                        @endcan
                        @can('paymentmethod_add')
                        <li class="nav-item">
                            <a href="{!! url('/payment/add') !!}"
                            class="nav-link active"><span class="visible-xs"></span><i
                                class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Payment Method') }}</b></a>
                        </li>
                        @endcan
                    </ul>
                    {{-- nav tabs new code end --}}
                    
                    <div class="x_panel">
                        <div class="x_content">
                            <form action="{{ url('/payment/store') }}" method="post" enctype="multipart/form-data"
                                data-parsley-validate class="form-horizontal form-label-left upperform addPaymentForm"
                                id="paymet-method-add-form">
                                <div class="form-group row">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                        for="first-name">{{ trans('app.Payment Type') }} <label
                                            class="color-danger">*</label></label>
                                    <div class="col-md-5 col-sm-5 col-xs-12">
                                        <input type="text" required="required" name="payment"
                                            placeholder="{{ trans('app.Enter Payment Type') }}"
                                            class="form-control col-md-7 col-xs-12" maxlength="20">
                                    </div>
                                </div>
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <div class="form-group col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-md-9 col-sm-9 col-xs-12 text-center">
                                        <a class="btn btn-primary"
                                            href="{{ URL::previous() }}">{{ trans('app.Cancel') }}</a>
                                        <button type="submit"
                                            class="btn btn-success addPaymentSubmitButton">{{ trans('app.Submit') }}</button>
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
    {!! JsValidator::formRequest('App\Http\Requests\StorePaymentMethodRequest', '#paymet-method-add-form') !!}
    <script type="text/javascript" src="{{ asset('public/vendor/jsvalidation/js/jsvalidation.js') }}"></script>

@endsection
