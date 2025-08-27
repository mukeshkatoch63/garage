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
              <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp
                  {{ trans('app.Expense') }}</span></a>
            </div>
            @include('dashboard.profile')
          </nav>
        </div>
      </div>
    </div>
    <div class="x_content">
      <ul class="nav nav-tabs">
        <li class="nav-item">
          @can('expense_view')
            <a href="{!! url('/expense/list') !!}"
              class="nav-link nav-link-not-active"><span class="visible-xs"></span> <i
                class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Expense List') }}</b></a>
          @endcan
        </li>
        <li class="nav-item">
          @can('expense_add')
            <a href="{!! url('/expense/add') !!}"
              class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Expense') }}</b></a>
          @endcan
        </li>
        <li class="nav-item">
          @can('expense_view')
            <a href="{!! url('/expense/month_expense') !!}"
              class="nav-link active"><span class="visible-xs"></span><i
                class="fa fa-list
                 fa-lg">&nbsp;</i><b>{{ trans('app.Monthly Expense Reports') }}</b></a>
          @endcan
        </li>
      </ul>
    </div>
    <div class="row">
      <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
        <div class="x_panel">
          <div class="x_content">
            <form id="expenseMonthReportForm"
              method="post"
              action="{{ url('/expense/expense_report') }}"
              enctype="multipart/form-data"
              class="form-horizontal upperform addMonthExpenseForm">
              <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                <h4><b>{{ trans('app.Expenses Details') }}</b></h4>
                <hr>
                <p class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12"></p>
              </div>

              <div
                class="row  {{ $errors->has('start_date') ? ' has-error' : '' }} my-form-group">
                <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                  for="st_date">{{ trans('app.Start Date') }} <label class="text-danger">*</label>
                </label>

                <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5  date">
                  <input type="text"
                    id="start_date"
                    name="start_date"
                    autocomplete="off"
                    class="form-control expStartDate start_date"
                    value="{{ old('start_date') }}"
                    placeholder="<?php echo getDatepicker(); ?>"
                    onkeypress="return false;"
                    required />
                </div>
                <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                @if ($errors->has('start_date'))
                  <span class="help-block denger"
                    style="margin-left: 27%;">
                    <strong>{{ $errors->first('start_date') }}</strong>
                  </span>
                @endif
              </div>
              <div
                class="row mt-3 {{ $errors->has('end_date') ? ' has-error' : '' }} my-form-group">
                <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                  for="end_date">{{ trans('app.End Date') }} <label class="text-danger">*</label>
                </label>

                <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5 date">
                  <input type="text"
                    id="end_date"
                    name="end_date"
                    autocomplete="off"
                    class="form-control expenseEndDate end_date"
                    placeholder="<?php echo getDatepicker(); ?>"
                    onkeypress="return false;"
                    required />
                </div>
                <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                @if ($errors->has('end_date'))
                  <span class="help-block"
                    style="margin-left: 27%;">
                    <strong>{{ $errors->first('end_date') }}</strong>
                  </span>
                @endif
              </div>
              <input type="hidden"
                name="_token"
                value="{{ csrf_token() }}">

              <div class="row mt-3 ">
                <div class="text-center">
                  <a class="btn btn-primary"
                    href="{{ URL::previous() }}">{{ trans('app.Cancel') }}</a>
                  <button type="submit"
                    class="btn btn-success addMonthExpenseSubmitButton">{{ trans('app.Submit') }}</button>
                </div>
              </div>

            </form>
          </div>
        </div>

      </div>
    </div>
  </div>
  <!-- /page content -->

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

  <script>
    $(document).ready(function() {
      /*datetimepicker*/
      $(".start_date,.input-group-addon").click(function() {
        var dateend = $('.end_date').val('');
      });
      $(".start_date").datetimepicker({
          format: "<?php echo getDatepicker(); ?>",
          minView: 2,
          autoclose: 1,
          language: "{{ getLangCode() }}",
        }).on('changeDate', function(selected) {
          var startDate = new Date(selected.date.valueOf());

          $('.end_date').datetimepicker({
            format: "<?php echo getDatepicker(); ?>",
            minView: 2,
            autoclose: 1,
            language: "{{ getLangCode() }}",
          }).datetimepicker('setStartDate', startDate);
        })
        .on('clearDate', function(selected) {
          $('.end_date').datetimepicker('setStartDate', null);
        })
      $(".start_date").on("dp.change", function (e) {
           $('.end_date').data("DateTimePicker").minDate(e.date);
          
       });
       $(".end_date").on("dp.change", function (e) {
           $('.start_date').data("DateTimePicker").maxDate(e.date);
       });

      $('.end_date').click(function() {

        var date = $('#start_date').val();
        var msg1 = "{{ trans('app.First Select Start Date') }}";
        var msg6 = "{{ trans('app.OK')}}";

        if (date == '') {
          swal({  
                    title: msg1,
                    cancelButtonColor: '#C1C1C1',
                    buttons: {
                      cancel: msg6,
                    },
                    dangerMode: true,
                });
        } else {
          $('.end_date').datetimepicker({
            format: "<?php echo getDatepicker(); ?>",
            maxDate:moment(),
            
          })
        }
      });

      /*If select box have value then error msg and has error class remove*/
      $('.expStartDate').on('change', function() {

        var dateValue = $(this).val();

        if (dateValue != null) {
          $('#start_date-error').css({
            "display": "none"
          });
        }

        if (dateValue != null) {
          $(this).parent().parent().removeClass('has-error');
        }
      });


      $('.expenseEndDate').on('change', function() {

        var dateValue = $(this).val();
        if (dateValue != null) {
          $('#end_date-error').css({
            "display": "none"
          });
        }

        if (dateValue != null) {
          $(this).parent().parent().removeClass('has-error');
        }
      });
    });
  </script>

  <!-- Form field validation -->
  {!! JsValidator::formRequest('App\Http\Requests\StoreExpenseMonthlyReportFormRequest', '#expenseMonthReportForm') !!}
  <script type="text/javascript"
    src="{{ asset('public/vendor/jsvalidation/js/jsvalidation.js') }}"></script>

@endsection
