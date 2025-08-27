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
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
          {{-- nav tabs new code start --}}
          <ul class="nav nav-tabs">
            @can('taxrate_view')
              <li class="nav-item">
                <a href="{!! url('/taxrates/list') !!}"
                  class="nav-link active"><span class="visible-xs"></span> <i
                    class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.List Account Tax') }}</b></a>
              </li>
            @endcan
            @can('taxrate_add')
              <li class="nav-item">
                <a href="{!! url('/taxrates/add') !!}"
                  class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                    class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Account Tax') }}</b></a>
              </li>
            @endcan
          </ul>
          {{-- nav tabs new code end --}}

          <div class="x_panel">
            <table id="datatable"
              class="table table-striped jambo_table"
              style="margin-top:20px;">
              <thead>
                <tr>
                  <th>#</th>
                  <th>{{ trans('app.Account Tax Name') }}
                  <th>{{ trans('app.Tax Rates') }}(%)</th>
                  <th>{{ trans('app.Tax Number') }}</th>

                  @canany(['taxrate_edit', 'taxrate_delete'])
                    <th>{{ trans('app.Action') }}</th>
                  @endcanany

                </tr>
              </thead>
              <tbody>
                <?php $i = 1; ?>
                @foreach ($account as $accounts)
                  <tr>
                    <td>{{ $i }}</td>
                    <td>{{ $accounts->taxname }}</td>
                    <td>{{ $accounts->tax }}</td>
                    <td>{{ $accounts->tax_number }}</td>

                    @canany(['taxrate_edit', 'taxrate_delete'])
                      <td>
                        @can('taxrate_edit')
                          <a href="{!! url('/taxrates/list/edit/' . $accounts->id) !!}"> <button type="button"
                              class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
                        @endcan
                        @can('taxrate_delete')
                          <a url="{!! url('/taxrates/list/delete/' . $accounts->id) !!}"
                            class="sa-warning"> <button type="button"
                              class="btn btn-round btn-danger dgr">{{ trans('app.Delete') }}</button></a>
                        @endcan
                      </td>
                    @endcanany
                  </tr>
                  <?php $i++; ?>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- /page content -->

  <!-- Scripts starting -->
  <script src="{{ URL::asset('vendors/jquery/dist/jquery.min.js') }}"></script>
  <!-- language change in user selected -->
  <script>
    $(document).ready(function() {
      $('#datatable').DataTable({
        responsive: true,
        sDom: "<'row'<'col-md-6'l><'col-md-6'f>r>t<'row'<'col-md-6'i><'col-md-6'p>>",
        "language": {

          "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/<?php echo getLanguageChange();
          ?>.json"
        },
        aoColumnDefs: [{
          bSortable: false,
          aTargets: [-1]
        }]
      });


      /*delete taxrates*/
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
        
    });
  </script>
@endsection
