@extends('layouts.app')
@section('content')
<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="nav_menu">
        <nav>
          <div class="nav toggle">
            <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp;
                {{ trans('app.Vehicle') }}</span></a>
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
          @can('vehicle_view')
          <li class="nav-item">
            <a href="{!! url('/vehicle/list') !!}" class="nav-link active"><span class="visible-xs"></span> <i class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Vehicle List') }}</b></a>
          </li>
          @endcan
          @can('vehicle_add')
          <li class="nav-item">
            <a href="{!! url('/vehicle/add') !!}" class="nav-link nav-link-not-active"><span class="visible-xs"></span><i class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Vehicle') }}</b></a>
          </li>
          @endcan
        </ul>
        {{-- nav tabs new code end --}}
        <div class="x_panel">
          <table id="datatable" class="table table-striped jambo_table" style="margin-top:20px;">
            <thead>
              <tr>
                <th>#</th>
                <th>{{ trans('app.Image') }}</th>
                <th>{{ trans('app.Model Name') }}</th>
                <th>{{ trans('app.Type') }}</th>
                <th>{{ trans('app.Price') }} (<?php echo getCurrencySymbols(); ?>)</th>
                <th>{{ trans('app.Date Of Manufacturing') }}</th>
                <th>{{ trans('app.Engine No') }}</th>
                <th>{{ trans('app.Number Plate') }}</th>
                <th>{{ trans('Customer Name') }}</th>
                <?php if(Auth::User()->role_id=='1'){?>  <th>Branch</th> <?php }?>
                <th>{{ trans('app.Action') }}</th>
              </tr>
            </thead>
            <tbody>
              <?php $i = 1; ?>
              @if (!empty($vehical))
              @foreach ($vehical as $vehicals)
              @if ($vehicals->transfer_request_status=='3' || $vehicals->transfer_request_status=='1')
              <tr>
             
                <td>{{ $i }}</td>
                <?php $vehicleimage = getVehicleImage($vehicals->id); ?>
                <td><img src="{{ URL::asset('public/vehicle/' . $vehicleimage) }}" width="50px" height="50px" class="rounded-circle"></td>
                <td>{{ $vehicals->modelname }}</td>
                <td>{{ getVehicleType($vehicals->vehicletype_id) }}</td>
                <td>{{ $vehicals->price }}</td>
                <td>
                  @if (!empty($vehicals->dom))
                  {{ date(getDateFormat(), strtotime($vehicals->dom)) }}
                  @else
                  {{ trans('app.Not Added') }}
                  @endif
                </td>
                <td>{{ $vehicals->engineno ?? trans('app.Not Added') }}</td>
                <td>{{ $vehicals->number_plate ?? trans('app.Not Added') }}</td>
                <td>{{ getCustomerName($vehicals->customer_id) }}</td>
                <?php if(Auth::User()->role_id=='1'){?> <td>{{ getBranchName($vehicals->branch_id) }}</td><?php }?>
                <td>

                  @can('vehicle_view')
                  <a href="{!! url('/vehicle/list/view/' . $vehicals->id) !!}"><button type="button" class="btn btn-round btn-info">{{ trans('app.View') }}</button></a>
                  @endcan

                  @can('vehicle_edit')
                  <a href="{!! url('/vehicle/list/edit/' . $vehicals->id) !!}"> <button type="button" class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
                  @endcan

                  @if ($vehicals->transfer_request_status=='3')
                  <button type="button" onclick="get_vehicle_id(<?php echo $vehicals->id; ?>,<?php echo $currentBranchUser;?>)" class="btn btn-outline-secondary btn-sm"
                                            data-bs-target="#responsive-modal-vehicle-transfer"
                    
                                            data-bs-toggle="modal">Transfer</button>
                                            @else
                                            <button type="button" onclick="get_vehicle_id(<?php echo $vehicals->id; ?>,<?php echo $currentBranchUser;?>)" class="btn btn-outline-secondary btn-sm"
                                            data-bs-target="#responsive-modal-vehicle-transfer"
                    
                                            data-bs-toggle="modal">Transfer</button>
                      @endif

                  @can('vehicle_delete')
                  <a url="{!! url('/vehicle/list/delete/' . $vehicals->id) !!}" class="sa-warning buttonOfAtag"> <button type="button" class="btn btn-round btn-danger">{{ trans('app.Delete') }}</button></a>
                  @endcan
                </td>
              </tr>
              <?php $i++; ?>
              @endif
              @endforeach
              
              @endif
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- /page content -->

   <!-- Fuel Type -->
   <div class="col-md-6">
                    <div id="responsive-modal-vehicle-transfer" class="modal fade" tabindex="-1" role="dialog"
                        aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">{{ trans('Transfer Vehicle') }}</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-hidden="true"></button>
                                </div>
                                <div class="modal-body">
                                    <form class="form-horizontal" action="" method="post">
                                     
                                        <div class="row">
                                            <div class="col-md-8 form-group data_popup">
                                                <label>{{ trans('Branch List:') }} <span
                                                        class="color-danger">*</span></label>
                                             
                                            <select class="form-control select_vehicaltype" name="branch_id" id="branch_id"
                                            vehicalurl="{!! url('/vehicle/vehicaltypefrombrand') !!}" required>
                                            <option value=""> Select Branch Type</option>
                                            @if (!empty($all_branch))
                                                @foreach ($all_branch as $branch)
                                                    <option value="{{ $branch['id'] }}">
                                                        {{ $branch['branch_name'] }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                            </div>
                                            <input type="hidden" class="form-control" name="vehicle_id"
                                                    id="vehicle_id"
                                                    maxlength="20"  />
                                                    <input type="hidden" class="form-control" name="currenct_branch_id"
                                                    id="currenct_branch_id"
                                                    maxlength="20"  />
                                            <div class="col-md-4 form-group data_popup mt-3">

                                                <button type="button" class="btn btn-success vehicletypetransfer"
                                                    url="{!! url('/vehicle/vehicle_transfer') !!}">{{ trans('app.Submit') }}</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end Fuel Type -->


<!-- Scripts starting -->
<script src="{{ URL::asset('vendors/jquery/dist/jquery.min.js') }}"></script>
<!-- language change in user selected -->
<script>
   var msg35 = "{{ trans('app.OK') }}";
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


    /*delete vehical*/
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

    $('.vehicletypetransfer').click(function() {
      
      var branch_id = $('#branch_id').val();
      var vehicle_id = $('#vehicle_id').val();
      var currenct_branch_id = $('#currenct_branch_id').val();
      
                var url = $(this).attr('url');
                // alert(vehical_type);
                var msg13 = "{{ trans('app.Please Select Branch type') }}";
                var msg16 = "vehicle transfer request sucessfully";
      
                if (branch_id == "") {
                
                    swal({
                        title: msg13,
                        cancelButtonColor: '#C1C1C1',
                        buttons: {
                            cancel: msg35,
                        },
                        dangerMode: true,
                    });

                }else{

                  $.ajax({
                        type: 'GET',
                        url: url,

                        data: {
                          branch_id: branch_id,vehicle_id:vehicle_id,currenct_branch_id:currenct_branch_id
                        },

                        beforeSend: function() {
                            $("#branch_id").prop('disabled', true);
                        },

                        success: function(data) {

                            var newd = $.trim(data);
                            var classname = 'del-' + newd;

                            if (newd) {
                                swal({
                                    title: msg16,
                                    cancelButtonColor: '#C1C1C1',
                                    buttons: {
                                        cancel: msg35,
                                    },
                                    dangerMode: true,
                                });
                            } else {
                                
                            }
                            window.location.href = url;
                            // $(".vehicaltypeadd").prop('disabled', false);
                            // return false;
                        },
                    });
                }
    });

    

   
  });

  function get_vehicle_id(id,current_branch_id){
      
    $('#vehicle_id').val(id);
    $('#currenct_branch_id').val(current_branch_id);
    
    }
</script>

@endsection