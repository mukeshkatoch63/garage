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
              class="nav-link  nav-link-not-active"><span class="visible-xs"></span> <i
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
            <form method="post"
              action="{{ url('/expense/expense_report') }}"
              enctype="multipart/form-data"
              class="form-horizontal upperform">
              <div class="col-md-12 col-xs-12 col-sm-12">
                <h4><b>{{ trans('app.Expenses Details') }}</b></h4>
                <hr style="margin-top:0px;">
                <p class="col-md-12 col-xs-12 col-sm-12"></p>
              </div>

              <div class="col-md-12">
                <div class="col-md-2">
                  <b>{{ trans('app.Start Date') }} :</b> {{ date(getDateFormat(), strtotime($start_date)) }}
                </div>
                <div class="col-md-2">
                  <b>{{ trans('app.End Date') }} :</b> {{ date(getDateFormat(), strtotime($end_date)) }}
                </div>
              </div>

              <div class="x_panel table_up_div">
                <table id="datatable1"
                  class="table table-striped jambo_table"
                  style="margin-top:20px;">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>{{ trans('app.Main Label') }}</th>
                      <th>{{ trans('app.Expense Label') }}</th>
                      <th>{{ trans('app.Expense Amount') }} ( <?php echo getCurrencySymbols(); ?> )</th>
                      <th>{{ trans('app.Status') }}</th>
                      <th>{{ trans('app.Date') }}</th>

                    </tr>
                  </thead>

                  <tbody>
                    <?php $i = 1; ?>
                    @if (!empty($month_expense))
                      @foreach ($month_expense as $month_expenses)
                        <tr>
                          <td>{{ $i }}</td>
                          <td>{{ $month_expenses->main_label }}</td>
                          <td>{{ $month_expenses->label_expense }}</td>
                          <td>{{ $month_expenses->expense_amount }}</td>
                          @if ($month_expenses->status == 1)
                            <td>Paid</td>
                          @elseif($month_expenses->status == 2)
                            <td>Unpaid</td>
                          @else($month_expenses->status==0)
                            <td>Partially Paid</td>
                          @endif
                          <td>{{ date(getDateFormat(), strtotime($month_expenses->date)) }}</td>

                        </tr>
                        <?php $i++; ?>
                      @endforeach
                    @endif

                  </tbody>
                </table>
              </div>

              <input type="hidden"
                name="_token"
                value="{{ csrf_token() }}">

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
      /*language change in user selected*/
      $('#datatable1').DataTable({
        responsive: true,
        "language": {

          "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/<?php echo getLanguageChange();
          ?>.json"
        },
        aoColumnDefs: [{
          bSortable: false,
          aTargets: [-1]
        }]
      });



      $('.datepicker').datetimepicker({
        format: "<?php echo getDatepicker(); ?>",
      });
    });
  </script>

@endsection
