@extends('layouts.app')
@section('content')
<?php if (
  getLangCode() == 'de' ||
  getLangCode() == 'gr' ||
  getLangCode() == 'ger' ||
  getLangCode() == 'pt' ||
  getLangCode() == 'fr' ||
  getLangCode() == 'cs'
) {
?>
  <style>
    @media (max-width: 320px) {
      ul.bar_tabs>li {
        margin-top: 1px !important;
        margin-left: 0px !important;
      }

      .x_panel {
        margin-top: 40px !important;
      }
    }

    @media (max-width: 360px) {
      ul.bar_tabs>li {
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
  getLangCode() == 'id' ||
  getLangCode() == 'ru' ||
  getLangCode() == 'vi' ||
  getlangCode() == 'ta'
) {
?>
  <style>
    @supports (-webkit-touch-callout: none) {
      ul.bar_tabs>li {
        margin-top: 1px !important;
        margin-left: 0px !important;
      }

      .x_panel {
        margin-top: 40px !important;
      }
    }

    @media (max-width: 320px) {
      ul.bar_tabs>li {
        margin-top: 1px !important;
        margin-left: 0px !important;
      }

      .x_panel {
        margin-top: 40px !important;
      }
    }

    @media (max-width: 360px) {
      ul.bar_tabs>li {
        margin-top: 1px !important;
        margin-left: 0px !important;
      }

      .x_panel {
        margin-top: 40px !important;
      }
    }
  </style>
<?php
}
?>
<style>
  .col-sm-12 {
    float: none;
  }
</style>

<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="nav_menu">
        <nav>
          <div class="nav toggle">
            <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp;
                {{ trans('app.Customers') }}</span></a>
          </div>
          @include('dashboard.profile')
        </nav>
      </div>
    </div>
  </div>
  @include('success_message.message')
  {{-- @if (session('message'))
      <div class="row massage">
        <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="checkbox checkbox-success checkbox-circle mb-2">
            @if (session('message') == 'Successfully Submitted')
              <label for="checkbox-10 colo_success"> {{ trans('app.Successfully Submitted') }} </label>
  @elseif(session('message') == 'Successfully Updated')
  <label for="checkbox-10 colo_success"> {{ trans('app.Successfully Updated') }} </label>
  @elseif(session('message') == 'Successfully Deleted')
  <label for="checkbox-10 colo_success"> {{ trans('app.Successfully Deleted') }} </label>
  @endif
</div>
</div>
</div>
@endif --}}
<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
    {{-- <div class="x_content">
          <ul class="nav nav-tabs bar_tabs"
            role="tablist">
            @can('customer_view')
              <li role="presentation"
                class="active"><a href="{!! url('/customer/list') !!}"><span class="visible-xs"></span><i
                    class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Customer List') }}</b></a></li>
    @endcan

    @can('customer_add')
    <li role="presentation" class=""><a href="{!! url('/customer/add') !!}"><span class="visible-xs"></span><i class="fa fa-plus-circle fa-lg">&nbsp;</i> {{ trans('app.Add Customer') }}</a></li>
    @endcan

    </ul>
  </div> --}}

  {{-- nav tabs new code start --}}
  <ul class="nav nav-tabs">
    @can('customer_view')
    <li class="nav-item">
      <a href="{!! url('/customer/list') !!}" class="nav-link active"><span class="visible-xs"></span> <i class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Customer List') }}</b></a>
    </li>
    @endcan
    @can('customer_add')
    <li class="nav-item">
      <a href="{!! url('/customer/add') !!}" class="nav-link nav-link-not-active"><span class="visible-xs"></span><i class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Customer') }}</b></a>
    </li>
    @endcan
  </ul>
  {{-- nav tabs new code end --}}

  <div class="x_panel bgr">
    <table id="datatable" class="table datatable responsive table-striped jambo_table" style="margin-top:20px; width:100%;">
      <thead>
        <tr>
          <th>#</th>
          <th>{{ trans('app.Image') }}</th>
          <th>{{ trans('app.First Name') }}</th>
          <th>{{ trans('app.Last Name') }}</th>
          <th>{{ trans('app.Email') }}</th>
          <th>{{ trans('app.Mobile Number') }}</th>
          <th>{{ trans('Vehicle List') }}</th>
          <th>{{ trans('Branch') }}</th>
          <th>{{ trans('app.Action') }}</th>
        </tr> 
      </thead>
      <tbody>
        <?php $i = 1; ?>
        @if (!empty($customer))
        @foreach ($customer as $customers)
        <tr>
          <td>{{ $i }}</td>
          <td><img src="{{ url('public/customer/' . $customers->image) }}" width="50px" height="50px" class="rounded-circle"></td>
          <td>{{ $customers->name }}</td>
          <td>{{ $customers->lastname }}</td>
          <td>{{ $customers->email }}</td>
          <td>{{ $customers->mobile_no }}</td>
          <td>
            <pre>{{ getVehicles($customers->id) }}</pre>
          </td>
          <td>{{ getBranchName($customers->branch_id) }}</td>
          <td>
            @can('customer_view')
            <a href="{!! url('/customer/list/' . $customers->id) !!}"><button type="button" class="btn btn-round btn-info">{{ trans('app.View') }}</button></a>
            @endcan

            @can('customer_edit')
            <a href="{!! url('/customer/list/edit/' . $customers->id) !!}"> <button type="button" class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
            @endcan

            @can('customer_delete')
            <a url="{!! url('/customer/list/delete/' . $customers->id) !!}" class="deletecustomers"> <button type="button" class="btn btn-round btn-danger">{{ trans('app.Delete') }}</button></a>
            @endcan

            @if (getUserRoleFromUserTable(Auth::User()->id) == 'Customer')
            @if (!Gate::allows('customer_edit'))
            @can('customer_owndata')
            <a href="{!! url('/customer/list/edit/' . $customers->id) !!}"> <button type="button" class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
            @endcan
            @endif
            @endif
          </td>
        </tr>
        <?php $i++; ?>
        @endforeach
        @endif

      </tbody>
    </table>
  </div>
</div>
</div>
</div>
<!-- /page content -->


<!-- Scripts starting -->
<script src="{{ URL::asset('vendors/jquery/dist/jquery.min.js') }}"></script>

<script>
  $(document).ready(function() {
    $('#datatable').DataTable({
      // responsive: true,
      "language": {
        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/<?php echo getLanguageChange(); ?>.json"
      },
      aoColumnDefs: [{
        bSortable: false,
        aTargets: [-1]
      }]
    });


    $('body').on('click', '.deletecustomers', function() {
      var url = $(this).attr('url');
      var msg1 = "{{ trans('app.Are You Sure?') }}";
      var msg2 = "{{ trans('app.You will not be able to recover this data afterwards!') }}";
      var msg3 = "{{ trans('app.Cancel') }}";
      var msg4 = "{{ trans('app.Yes, delete!') }}";

      swal({
        title: msg1,
        text: msg2,
        icon: 'warning',
        cancelButtonColor: '#C1C1C1',
        buttons: [msg3, msg4],
        dangerMode: true,
      }).then((willDelete) => {
        if (willDelete) {
          window.location.href = url;
        }
      });
    });

  });
</script>
@endsection