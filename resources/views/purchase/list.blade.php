@extends('layouts.app')
@section('content')
  <!-- page content -->
  <div class="right_col"
    role="main">
    <div id="purchaseview"
      class="modal fade"
      tabindex="-1"
      role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <h4 id="myLargeModalLabel"
              class="modal-title">{{ trans('app.Purchase') }}</h4>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">

          </div>
        </div>
      </div>
    </div>
    <div class="">
      <div class="page-title">
        <div class="nav_menu">
          <nav>
            <div class="nav toggle">
              <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp;
                  {{ trans('app.Purchase') }}</span></a>
            </div>
            @include('dashboard.profile')
          </nav>
        </div>
      </div>
    </div>
    @include('success_message.message')
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12" style="float: none;">
        {{-- nav tabs new code start --}}
        <ul class="nav nav-tabs">
          <li class="nav-item">
            @can('purchase_view')
              <a href="{!! url('/purchase/list') !!}"
                class="nav-link active"><span class="visible-xs"></span> <i
                  class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Purchase List') }}</b></a>
            @endcan
          </li>
          <li class="nav-item">
            @can('purchase_add')
              <a href="{!! url('/purchase/add') !!}"
                class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                  class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Purchase') }}</b></a>
            @endcan
          </li>
        </ul>
        {{-- nav tabs new code end --}}
        <div class="x_panel bgr">
          
          <table id="datatable"
            class="example table table-striped responsive-utilities jambo_table"
            style="margin-top:20px; width:100%;">
            <thead>
              <tr>
                <th>{{ trans('app.#') }}</th>
                <th>{{ trans('app.Purchase Code') }}</th>
                <th>{{ trans('app.Supplier Name') }}</th>
                <th>{{ trans('app.Email') }}</th>
                <th>{{ trans('app.Mobile') }}</th>
                <th>{{ trans('app.Date') }}</th>
                <th>{{ trans('app.Action') }}</th>
              </tr>
            </thead>
            <tbody>
              <?php $i = 1; ?>
              @foreach ($purchase as $purchases)
                <tr>
                  <td>{{ $i }}</td>
                  <td>{{ $purchases->purchase_no }}</td>
                  <td>{{ getCompanyNames($purchases->supplier_id) }}</td>
                  <td>{{ $purchases->email }}</td>
                  <td>{{ $purchases->mobile }}</td>
                  <td>{{ date(getDateFormat(), strtotime($purchases->date)) }}</td>
                  <td>
                    @can('purchase_view')
                      <button type="button"
                        data-bs-toggle="modal"
                        data-bs-target="#purchaseview"
                        purchaseid="{{ $purchases->id }}"
                        url="{!! url('/purchase/list/modalview') !!}"
                        class="btn btn-round btn-info purchasesave">{{ trans('app.View') }}</button>
                    @endcan
                    @can('purchase_edit')
                      <a href="{!! url('/purchase/list/edit/' . $purchases->id) !!}"> <button type="button"
                          class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
                    @endcan

                    @can('purchase_delete')
                      <a url="{!! url('/purchase/list/delete/' . $purchases->id) !!}"
                        class="sa-warning buttonOfAtag"> <button type="button"
                          class="btn btn-round btn-danger threeBtnInOneLine">{{ trans('app.Delete') }}</button></a>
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
  <!-- language change in user selected -->
  <script>
    $(document).ready(function() {
      $('#datatable').DataTable({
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


      $('body').on('click', '.purchasesave', function() {

        $('.modal-body').html("");
        var purchaseid = $(this).attr("purchaseid");
        var url = $(this).attr('url');

        $.ajax({
          type: 'GET',
          url: url,
          data: {
            purchaseid: purchaseid
          },
          success: function(data) {
            $('.modal-body').html(data.html);
          },
          beforeSend: function() {
            $(".modal-body").html("<center><h2 class=text-muted><b>Loading...</b></h2></center>");
          },
          error: function(e) {}
        });
      });
    });
  </script>

@endsection
