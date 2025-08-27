@extends('layouts.app')

@section('content')
    <!-- page content -->
    <div class="right_col" role="main">
        <div id="myModal" class="modal fade" role="dialog">
            <div class="modal-dialog modal-lg" size="xl">
                <!-- Modal content-->
                <div class="modal-content modal_data">
                </div>
            </div>
        </div>

        <!-- Modal for Coupon Data -->
        <div class="modal fade" id="coupaon_data" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content used_coupn_modal_data">

                </div>
            </div>
        </div>
        <!-- End Modal for Coupon Data -->
        <div class="">
            <div class="page-title">
                <div class="nav_menu">
                    <nav>
                        <div class="nav toggle">
                            <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp
                                    {{ trans('app.Service') }}</span></a>
                        </div>
                        @include('dashboard.profile')
                    </nav>
                </div>
            </div>
            @include('success_message.message')
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div>
                        <ul class="nav nav-tabs">
                            <li class="nav-item">
                              @can('service_view')
                                <a href="{!! url('/service/list') !!}"
                                  class="nav-link active"><span class="visible-xs"></span> <i
                                    class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Services List') }}</b></a>
                              @endcan
                            </li>
                            <li class="nav-item">
                              @can('service_add')
                                <a href="{!! url('/service/add') !!}"
                                  class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                                    class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Services') }}</b></a>
                              @endcan
                            </li>
                          </ul>
                    </div>
                    <div class="x_panel table_up_div">
                        <table id="datatable" class="table table-striped jambo_table" style="margin-top:20px;">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ trans('app.Job No') }}</th>
                                    <th>{{ trans('app.Customer Name') }}</th>
                                    <th>{{ trans('app.Date') }}</th>
                                    <th>{{ trans('app.Service Category') }}</th>
                                    <th>{{ trans('app.Assign To') }}</th>
                                    <th>{{ trans('app.Free Service Coupon') }}</th>
                                    <th>{{ trans('app.Number Plate') }}</th>
                                    <th>{{ trans('app.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($service))
                                    <?php $i = 1; ?>
                                    @foreach ($service as $services)
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ $services->job_no }}</td>
                                            <td>{{ getCustomerName($services->customer_id) }}</td>
                                            <?php $date_db = date('Y-m-d', strtotime($services->service_date)); ?>
                                            @if (!empty($current_month) && strpos($available, $date_db) !== false)
                                                <td><span class="label label-danger"
                                                        style="font-size:13px;">{{ date(getDateFormat(), strtotime($date_db)) }}</span>
                                                </td>
                                            @else
                                                <td> {{ date(getDateFormat(), strtotime($date_db)) }}</td>
                                            @endif
                                            <td>{{ $services->service_category }}</td>
                                            <td>{{ getAssignTo($services->assign_to) }}</td>
                                            <?php $coupon = getAllCoupon($services->customer_id, $services->vehicle_id);
                                            ?>
                                            @if ($services->service_type == 'free')
                                                <td style="width:20%">
                                                    @foreach ($coupon as $coup)
                                                        <?php $useddata = getUsedCoupon($services->customer_id, $services->vehicle_id, $coup->job_no);
                                                        ?>
                                                        @if ($useddata == 1)
                                                        <button class="bg-danger badge p-2"
                                                                    disabled>{{ $coup->job_no }}</span>
                                                            
                                                        @elseif($useddata == 'empty')
                                                            <button class="btn btn-warning btn-xs coupon_btn badge p-2"
                                                                data-bs-toggle="modal" data-bs-target="#coupaon_data"
                                                                id="coup_data" coupon_no="{{ $coup->job_no }}"
                                                                servi_id="{{ $services->id }}"
                                                                url="{!! url('/service/used_coupon_data') !!}">{{ $coup->job_no }}</span>
                                                            @elseif($useddata == 0)
                                                                <button class="bg-success badge p-2"
                                                                    disabled>{{ $coup->job_no }}</span>
                                                        @endif
                                                    @endforeach

                                                </td>
                                            @else
                                                <td>{{ trans('app.Paid Service') }}</td>
                                            @endif
                                            <td>{{ getVehicleNumberPlate($services->vehicle_id) ?? trans('app.Not Added') }}</td>
                                            <td>
                                                @can('service_view')
                                                    <button type="button" data-bs-toggle="modal" data-bs-target="#myModal"
                                                        serviceid="{{ $services->id }}" url="{!! url('/service/list/view') !!}"
                                                        class="btn btn-round btn-info save">{{ trans('app.View') }}</button>
                                                @endcan
                                                @can('service_edit')
                                                    <a href="{!! url('/service/list/edit/' . $services->id) !!}"><button type="button"
                                                            class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
                                                @endcan
                                                @can('service_delete')
                                                    <a url="{!! url('/service/list/delete/' . $services->id) !!}" class="sa-warning"><button type="button"
                                                            class="btn btn-round btn-danger mt-1">{{ trans('app.Delete') }}</button></a>
                                                @endcan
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


            $('body').on('click', '.save', function() {
                var servicesid = $(this).attr("serviceid");
                var url = $(this).attr('url');
                var msg10 = "{{ trans('app.An error occurred :') }}";

                $.ajax({
                    type: 'GET',
                    url: url,
                    data: {
                        servicesid: servicesid
                    },
                    success: function(data) {
                        $('.modal_data').html(data.html);
                    },
                    error: function(e) {
                        alert(msg10 + " " + e.responseText);
                        console.log(e);
                    }
                });

            });



            $('body').on('click', '.coupon_btn', function() {
                var coupon_no = $(this).attr('coupon_no');
                var ser_id = $(this).attr('servi_id');
                var url = $(this).attr('url');

                $.ajax({

                    url: url,
                    type: 'GET',
                    data: {
                        coupon_no: coupon_no,
                        ser_id: ser_id
                    },

                    success: function(response) {

                        $('.used_coupn_modal_data').html(response.html);
                    },
                    erro: function(e) {
                        console.log(e);
                    }
                });
            });
        });
    </script>
@endsection
