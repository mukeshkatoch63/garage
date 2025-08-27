@extends('layouts.app')
@section('content')
  <!-- page content start -->
  <div class="right_col"
    role="main">
    <!--gate pass view modal-->
    <div id="myModal-gateview"
      class="modal fade"
      role="dialog">
      <div class="modal-dialog modal-lg modal-xs">

        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <h4 id="myLargeModalLabel"
              class="modal-title">{{ trans('app.Gate Pass') }}</h4>
              <a href="{!! url('/gatepass/list') !!}"
              class="prints"><input type="submit"
                class="btn-close "
                data-bs-dismiss="modal"
                value=""></a>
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
              <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp
                  {{ trans('app.Gate Pass') }}</span></a>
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
            @can('gatepass_view')
              <li class="nav-item">
                <a href="{!! url('/gatepass/list') !!}"
                  class="nav-link active"><span class="visible-xs"></span> <i
                    class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Gatepass List') }}</b></a>
              </li>
            @endcan
            @can('gatepass_add')
              <li class="nav-item">
                <a href="{!! url('/gatepass/add') !!}"
                  class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                    class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Gatepass') }}</b></a>
              </li>
            @endcan
          </ul>
          {{-- nav tabs new code end --}}
          <div class="x_panel table_up_div">
            <table id="datatable"
              class="table table-striped jambo_table"
              style="margin-top:20px;">
              <thead>
                <tr>
                  <th>#</th>
                  <th>{{ trans('app.Gatepass No') }}</th>
                  <th>{{ trans('app.Job No') }}</th>
                  <th>{{ trans('app.Customer Name') }}</th>
                  <th>{{ trans('app.Vehicle Name') }}</th>
                  <th>{{ trans('app.Action') }}</th>
                </tr>
              </thead>
              <tbody>
                <?php $i = 1; ?>

                @foreach ($gatepass as $gatepasss)
                  <tr>
                    <td>{{ $i }}</td>
                    <td>{{ $gatepasss->gatepass_no }}</td>
                    <td>{{ $gatepasss->jobcard_id }}</td>
                    <td>{{ getCustomerName($gatepasss->customer_id) }}</td>
                    <td>{{ getVehicleName($gatepasss->vehicle_id) }}</td>
                    <td>
                      @can('gatepass_view')
                        <button type="button"
                          data-bs-toggle="modal"
                          data-bs-target="#myModal-gateview"
                          serviceid=""
                          class="btn getgetpass btn-round btn-info"
                          getpassid="{{ $gatepasss->jobcard_id }}">{{ trans('app.View') }}</button>
                      @endcan
                      @can('gatepass_edit')
                        <a href="{!! url('/gatepass/list/edit/' . $gatepasss->id) !!}"><button type="button"
                            class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
                      @endcan
                      @can('gatepass_delete')
                        <a url="{!! url('/gatepass/list/delete/' . $gatepasss->id) !!}"
                          class="sa-warning"><button type="button"
                            class="btn btn-round btn-danger">{{ trans('app.Delete') }}</button></a>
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


      $('body').on('click', '.getgetpass', function() {
        var getpassid = $(this).attr('getpassid');
        var url = "<?php echo url('/gatepass/gatepassview'); ?>";

        $.ajax({
          type: 'GET',
          url: url,
          data: {
            getpassid: getpassid
          },
          success: function(response) {
            $('.modal-body').html(response.html);
          },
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
    });
  </script>
@endsection
