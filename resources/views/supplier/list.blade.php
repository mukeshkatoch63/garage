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
              <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp;
                  {{ trans('app.Supplier') }}</span></a>
            </div>

            @include('dashboard.profile')
          </nav>
        </div>
      </div>
    </div>
    @include('success_message.message')

    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">

        {{-- nav tabs new code start --}}
        <ul class="nav nav-tabs">
          <li class="nav-item">
            @can('supplier_view')
              <a href="{!! url('/supplier/list') !!}"
                class="nav-link active"><span class="visible-xs"></span> <i
                  class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Supplier List') }}</b></a>
            @endcan
          </li>
          <li class="nav-item">
            @can('supplier_add')
              <a href="{!! url('/supplier/add') !!}"
                class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                  class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Supplier') }}</b></a>
            @endcan
          </li>
        </ul>
        {{-- nav tabs new code end --}}

        <div class="x_panel table_up_div">
          <table id="datatable"
            class="table table-striped jambo_table">
            <thead>
              <tr>
                <th>#</th>
                <th>{{ trans('app.Image') }}</th>
                <th>{{ trans('app.First Name') }}</th>
                <th>{{ trans('app.Last Name') }}</th>
                <th>{{ trans('app.Company Name') }}</th>
                <th>{{ trans('app.Email') }}</th>
                <th>{{ trans('app.Product Name') }}</th>
                <th>{{ trans('app.Action') }}</th>
              </tr>
            </thead>
            <tbody>
              <?php $i = 1; ?>
              @foreach ($user as $users)
                <tr>
                  <td>{{ $i }}</td>
                  <td><img src="{{ URL::asset('public/supplier/' . $users->image) }}"
                      width="50px"
                      height="50px"
                      class="rounded-circle"></td>
                  <td>{{ $users->name }}</td>
                  <td>{{ $users->lastname }}</td>
                  <td>{{ $users->company_name }}</td>
                  <td>{{ $users->email }}</td>
                  <td>{{ substr(getProductList($users->id), 0, 100) }}
                    <span class="d-none">{{ getProductList($users->id) }}</span>
                  </td>
                  <td>
                    @can('supplier_view')
                      <a href="{!! url('/supplier/list/' . $users->id) !!}"><button type="button"
                          class="btn btn-round btn-info">{{ trans('app.View') }}</button></a>
                    @endcan

                    @can('supplier_edit')
                      <a href="{!! url('/supplier/list/edit/' . $users->id) !!}"><button type="button"
                          class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
                    @endcan

                    @can('supplier_delete')
                      <a url="{!! url('/supplier/list/delete/' . $users->id) !!}"
                        class="sa-warning buttonOfAtag"><button type="button"
                          id="threeBtnInOneLine"
                          class="btn btn-round btn-danger ">{{ trans('app.Delete') }}</button></a>
                    @endcan
                  </td>
                </tr>
                <?php $i++; ?>
              @endforeach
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
      $('.pagination').addClass('p-2');
      $('#datatable').DataTable({
        responsive: true,
        pagingType: 'simple_numbers',
        "language": {

          "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/<?php echo getLanguageChange(); ?>.json"
        },
        aoColumnDefs: [{
          bSortable: false,
          aTargets: [-1]
        }]
      });
    });

    $('body').on('click', '.sa-warning', function() {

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
  </script>

@endsection
