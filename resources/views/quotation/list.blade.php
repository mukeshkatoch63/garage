@extends('layouts.app')
@section('content')
    <!-- page content -->
    <div class="right_col" role="main">
        <div id="myModal" class="modal fade" role="dialog">
            <div class="modal-dialog modal-lg">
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
                                    {{ trans('app.Quotation') }}</span></a>
                        </div>
                        @include('dashboard.profile')
                    </nav>
                </div>
            </div>
            @include('success_message.message')
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="x_content">
                        <ul class="nav nav-tabs">
                            <li class="nav-item">
                              @can('quotation_view')
                                <a href="{!! url('/quotation/list') !!}"
                                  class="nav-link active"><span class="visible-xs"></span> <i
                                    class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Quotation List') }}</b></a>
                              @endcan
                            </li>
                            <li class="nav-item">
                              @can('quotation_add')
                                <a href="{!! url('/quotation/add') !!}"
                                  class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                                    class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Quotation') }}</b></a>
                              @endcan
                            </li>
                          </ul>
                    </div>
                    <div class="x_panel table_up_div">
                        <table id="datatable" class="table table-striped jambo_table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ trans('app.Quotation No') }}</th>
                                    <th>{{ trans('app.Customer Name') }}</th>
                                    <th>{{ trans('app.Date') }}</th>
                                    <th>{{ trans('app.Service Category') }}</th>
                                    <!-- <th>{{ trans('app.Assign To') }}</th> -->
                                    <th>{{ trans('app.Number Plate') }}</th>
                                    <th>{{ trans('app.Price') }} ({{ getCurrencySymbols() }})</th>
                                    <!-- <th>{{ trans('app.Customer Accepted Status') }}</th> -->
                                    <th>{{ trans('app.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($service))
                                    <?php $i = 1; ?>
                                    @foreach ($service as $services)
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ getQuotationNumber($services->job_no) }}</td>
                                            <td>{{ getCustomerName($services->customer_id) }}</td>
                                            <?php $date_db = date('Y-m-d', strtotime($services->service_date)); ?>
                                            @if (!empty($current_month) && strpos($available, $date_db) !== false)
                                                <td><span class="label label-danger">{{ date(getDateFormat(), strtotime($date_db)) }}</span>
                                                </td>
                                            @else
                                                <td> {{ date(getDateFormat(), strtotime($date_db)) }}</td>
                                            @endif
                                            <td>{{ $services->service_category }}</td>
                                            <!-- <td>{{ getAssignTo($services->assign_to) }}</td> -->
                                            <td>{{ getVehicleNumberPlate($services->vehicle_id) ?? trans('app.Not Added') }}
                                            </td>
                                            <td>{{ getTotalPriceOfQuotation($services->id) }}</td>
                                            <?php $coupon = getAllCoupon($services->customer_id, $services->vehicle_id);
                                            ?>
                                            <td>
                                                @can('quotation_view')
                                                    <!-- <button type="button" data-toggle="modal" data-target="#myModal" serviceid="{{ $services->id }}" url="{!! url('/service/list/view') !!}" class="btn btn-round btn-info save">{{ trans('app.View') }}</button> -->
                                                    <button type="button" data-bs-toggle="modal" data-bs-target="#myModal"
                                                        serviceid="{{ $services->id }}" url="{!! url('/quotation/list/view') !!}"
                                                        class="btn btn-round btn-info save">{{ trans('app.View') }}</button>
                                                @endcan
                                                @can('quotation_edit')
                                                    <!-- <a href="{!! url('/service/list/edit/' . $services->id) !!}" ><button type="button" class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a> -->

                                                    @if ($services->quotation_modify_status == 2)
                                                        <a href="{!! url('/quotation/list/edit/' . $services->id) !!}"><button type="button"
                                                                class="btn btn-round btn-success"
                                                                disabled>{{ trans('app.Edit') }}</button></a>
                                                    @else
                                                        <a href="{!! url('/quotation/list/edit/' . $services->id) !!}"><button type="button"
                                                                class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
                                                    @endif
                                                    @if ($services->quotation_modify_status == 1)
                                                        <a href="{{ url('quotation/list/modify/' . $services->id) }}"><button
                                                                type="button"
                                                                class="btn btn-round btn-success mt-1">{{ trans('app.Quotation Process') }}</button></a>
                                                    @elseif($services->quotation_modify_status == 2)
                                                        <a href="{{ url('quotation/list/modify/' . $services->id) }}"><button
                                                                type="button" class="btn btn-round btn-success mt-1"
                                                                disabled>{{ trans('app.Quotation Process') }}</button></a>
                                                    @endif
                                                @endcan
                                                @can('quotation_delete')
                                                    <a url="{!! url('/quotation/list/delete/' . $services->id) !!}" class="sa-warning"><button type="button"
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


            /*delete service*/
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
                var msg10 = "{{ trans('app.An error occurred :') }}";
                var url = $(this).attr('url');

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
