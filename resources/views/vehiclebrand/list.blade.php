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
                  {{ trans('app.Vehicle Brand') }}</span></a>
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
            @can('vehiclebrand_view')
              <li class="nav-item">
                <a href="{!! url('/vehiclebrand/list') !!}"
                  class="nav-link active"><span class="visible-xs"></span> <i
                    class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.VehicleBrand List') }}</b></a>
              </li>
            @endcan
            @can('vehiclebrand_add')
              <li class="nav-item">
                <a href="{!! url('/vehiclebrand/add') !!}"
                  class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                    class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add VehicleBrand') }}</b></a>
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
                  <th>{{ trans('app.Vehicle Type') }}
                  <th>{{ trans('app.Vehicle Brand') }}</th>

                  <!-- Custom Field Data Label Name-->
                  @if (!empty($tbl_custom_fields))
                    @foreach ($tbl_custom_fields as $tbl_custom_field)
                      <th>{{ $tbl_custom_field->label }}</th>
                    @endforeach
                  @endif
                  <!-- Custom Field Data End -->

                  @canany(['vehiclebrand_edit', 'vehiclebrand_delete'])
                    <th>{{ trans('app.Action') }}</th>
                  @endcanany
                </tr>
              </thead>
              <tbody>
                <?php $i = 1; ?>
                @foreach ($vehicalbrand as $vehicalbrands)
                  <tr>
                    <td>{{ $i }}</td>
                    <td>{{ getVehicleBrand($vehicalbrands->vehicle_id) }}</td>
                    <td>{{ $vehicalbrands->vehicle_brand }}</td>

                    <!-- Custom Field Data Value-->
                    @if (!empty($tbl_custom_fields))
                      @foreach ($tbl_custom_fields as $tbl_custom_field)
                        <?php
                        $tbl_custom = $tbl_custom_field->id;
                        $userid = $vehicalbrands->id;
                        
                        $datavalue = getCustomDataVehicleBrand($tbl_custom, $userid);
                        ?>
                        @if ($tbl_custom_field->type == 'radio')
                          @if ($datavalue != '')
                            <?php
                            $radio_selected_value = getRadioSelectedValue($tbl_custom_field->id, $datavalue);
                            ?>
                            <td>{{ $radio_selected_value }}</td>
                          @else
                            <td>{{ trans('app.Data not available') }}</td>
                          @endif
                        @else
                          @if ($datavalue != null)
                            <td>{{ $datavalue }}</td>
                          @else
                            <td>{{ trans('app.Data not available') }}</td>
                          @endif
                        @endif
                      @endforeach
                    @endif
                    <!-- Custom Field Data End -->

                    @if (Gate::allows('vehiclebrand_edit') || Gate::allows('vehiclebrand_delete'))
                      <td>
                        @can('vehiclebrand_edit')
                          <a href="{!! url('/vehiclebrand/list/edit/' . $vehicalbrands->id) !!}"> <button type="button"
                              class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
                        @endcan
                        @can('vehiclebrand_delete')
                          <a url="{!! url('/vehiclebrand/list/delete/' . $vehicalbrands->id) !!}"
                            class="sa-warning"> <button type="button"
                              class="btn btn-round btn-danger dgr mt-1">{{ trans('app.Delete') }}</button></a>
                        @endcan
                      </td>
                    @endif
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


      /*delete vehicalbrand*/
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
