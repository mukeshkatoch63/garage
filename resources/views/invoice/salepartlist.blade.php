@extends('layouts.app')
@section('content')
    <style>
        .table>thead>tr>th {
            padding: 12px 2px 12px 4px;
        }
    </style>

    <!-- page content -->
    <div class="right_col" role="main">
        <!--invoice modal-->
        <div id="myModal-job" class="modal fade" role="dialog">
            <div class="modal-dialog modal-lg">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 id="myLargeModalLabel" class="modal-title">{{ trans('app.Invoice') }}</h4>
                        <a href=""><button type="button" class="btn-close"></button></a>
                    </div>
                    <div class="modal-body">
                    </div>
                </div>
            </div>
        </div>
        <!--Payment modal-->
        <div id="myModal-payment" class="modal fade" role="dialog">
            <div class="modal-dialog modal-lg">
                <!-- Modal content-->
                <div class="modal-content modal-data">

                </div>
            </div>
        </div>
        <div class="">
            <div class="page-title">
                <div class="nav_menu">
                    <nav>
                        <div class="nav toggle">
                            <a id="menu_toggle">
                                <i class="fa fa-bars"></i><span class="titleup">&nbsp {{ trans('app.Invoice') }}</span>
                            </a>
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
                                @can('invoice_view')
                                    <a href="{!! url('/invoice/list') !!}" class="nav-link nav-link-not-active"><span
                                            class="visible-xs"></span>
                                        <i class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Invoice List') }}</b></a>
                                @endcan
                            </li>
                            <li class="nav-item">
                                @can('invoice_add')
                                    <a href="{!! url('/invoice/add') !!}" class="nav-link nav-link-not-active"><span
                                            class="visible-xs"></span><i
                                            class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Invoice') }}</b></a>
                                @endcan
                            </li>
                            <li class="nav-item">
                                @can('invoice_add')
                                    <a href="{!! url('/invoice/sale_part') !!}" class="nav-link active"><span class="visible-xs"></span><i
                                            class="fa fa-list
                                     fa-lg">&nbsp;</i><b>{{ trans('app.Sold Part Invoice list') }}</b></a>
                                @endcan
                            </li>
                        </ul>
                    </div>
                    <div class="x_panel ">
                        <table id="datatable" class="table table-striped jambo_table" style="margin-top: 20px;">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ trans('app.Invoice Number') }}</th>
                                    <th>{{ trans('app.Customer Name') }}</th>
                                    <th>{{ trans('app.Invoice For') }}</th>
                                    <th>{{ trans('app.Status') }}</th>
                                    <th>{{ trans('app.Total Amount') }} ({{ getCurrencySymbols() }})</th>
                                    <th>{{ trans('app.Paid Amount') }} ({{ getCurrencySymbols() }})</th>
                                    <th>{{ trans('app.Date') }}</th>
                                    <th>{{ trans('app.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; ?>
                                @foreach ($invoice as $invoices)
                                    <tr class="texr-left">
                                        <td>{{ $i }}</td>
                                        <td>{{ $invoices->invoice_number }}</td>
                                        <td>{{ getCustomerName($invoices->customer_id) }}</td>
                                        @if ($invoices->type == 2)
                                            <td>{{ trans('app.Part') }}</td>
                                        @else
                                            <td>
                                                @if (getVehicleName($invoices->job_card) == null)
                                                    {{ $invoices->job_card }}
                                                    @else{{ getVehicleName($invoices->job_card) }}
                                                @endif
                                            </td>
                                        @endif
                                        <td><?php if ($invoices->payment_status == 0) {
                                            echo 'Unpaid';
                                        } elseif ($invoices->payment_status == 1) {
                                            echo 'Partially Paid';
                                        } elseif ($invoices->payment_status == 2) {
                                            echo 'Paid';
                                        } else {
                                            echo 'Unpaid';
                                        }
                                        ?>
                                        </td>
                                        <td>{{ number_format($invoices->grand_total, 2) }}</td>
                                        <td>{{ number_format($invoices->paid_amount, 2) }}</td>

                                        <td>{{ date(getDateFormat(), strtotime($invoices->date)) }}</td>

                                        <td>
                                            @if (getUserRoleFromUserTable(Auth::User()->id) == 'admin' ||
                                                getUserRoleFromUserTable(Auth::User()->id) == 'supportstaff' ||
                                                getUserRoleFromUserTable(Auth::User()->id) == 'accountant' ||
                                                getUserRoleFromUserTable(Auth::User()->id) == 'employee')
                                                @if ($invoices->type != 2)
                                                    @can('invoice_view')
                                                        <button type="button" data-bs-toggle="modal"
                                                            data-bs-target="#myModal-job" type_id="{{ $invoices->type }}"
                                                            serviceid="{{ $invoices->sales_service_id }}"
                                                            auto_id="{{ $invoices->id }}" url="{!! url('/jobcard/modalview') !!}"
                                                            sale_url="{!! url('/sales/list/modal') !!}"
                                                            class="btn btn-round btn-info save">{{ trans('app.View Invoice') }}</button>
                                                    @endcan
                                                @else
                                                    @can('invoice_view')
                                                        <button type="button" data-bs-toggle="modal"
                                                            data-bs-target="#myModal-job" type_id="{{ $invoices->type }}"
                                                            serviceid="{{ $invoices->sales_service_id }}"
                                                            auto_id="{{ $invoices->id }}" url="{!! url('/jobcard/modalview') !!}"
                                                            sale_url="{!! url('/sales_part/list/modal') !!}"
                                                            class="btn btn-round btn-info save">{{ trans('app.View Invoice') }}</button>
                                                    @endcan
                                                @endif
                                                @can('invoice_edit')
                                                    <a href="{!! url('/invoice/list/edit/' . $invoices->id) !!}">
                                                        <button type="button"
                                                            class="btn btn-round btn-success mt-1">{{ trans('app.Edit') }}</button>
                                                    </a>
                                                @endcan
                                                @can('invoice_delete')
                                                @endcan

                                                @if (Gate::allows('invoice_edit') || Gate::allows('invoice_delete'))
                                                    @canany(['invoice_edit', 'invoice_delete'])
                                                        <button type="button" data-bs-toggle="modal"
                                                            data-bs-target="#myModal-payment" invoice_id="{{ $invoices->id }}"
                                                            url="{!! url('/invoice/payment/paymentview') !!}"
                                                            class="btn btn-round btn-info Payment mt-1">
                                                            {{ trans('app.Payment History') }}</button>

                                                        @if ($invoices->grand_total == $invoices->paid_amount)
                                                            <a href="{!! url('/invoice/pay/' . $invoices->id) !!}">
                                                                <button type="button"
                                                                    class="btn btn-round btn-success mt-1">{{ trans('app.Pay') }}</button>
                                                            </a>
                                                        @else
                                                            <a href="{!! url('/invoice/pay/' . $invoices->id) !!}">
                                                                <button type="button"
                                                                    class="btn btn-round btn-success mt-1">{{ trans('app.Pay') }}</button>
                                                            </a>
                                                        @endif
                                                    @endcanany
                                                @endif
                                            @elseif(getUserRoleFromUserTable(Auth::User()->id) == 'Customer')
                                                @can('invoice_view')
                                                    <button type="button" data-toggle="modal" data-target="#myModal-job"
                                                        type_id="{{ $invoices->type }}"
                                                        serviceid="{{ $invoices->sales_service_id }}"
                                                        auto_id="{{ $invoices->id }}" url="{!! url('/jobcard/modalview') !!}"
                                                        sale_url="{!! url('/sales/list/modal') !!}"
                                                        class="btn btn-round btn-info save">{{ trans('app.View Invoice') }}
                                                    </button>
                                                @endcan
                                                @can('invoice_edit')
                                                    <a href="{!! url('/invoice/list/edit/' . $invoices->id) !!}">
                                                        <button type="button"
                                                            class="btn btn-round btn-success">{{ trans('app.Edit') }}</button>
                                                    </a>
                                                @endcan
                                                @can('invoice_delete')
                                                @endcan

                                                <?php
                                                $grand_total = $invoices->grand_total;
                                                $paid_amount = $invoices->paid_amount;
                                                $amountdue = $grand_total - $paid_amount;
                                                ?>

                                                @can('invoice_view')
                                                    <button type="button" data-toggle="modal" data-target="#myModal-payment"
                                                        invoice_id="{{ $invoices->id }}" url="{!! url('/invoice/payment/paymentview') !!}"
                                                        class="btn btn-round btn-info Payment">
                                                        {{ trans('app.Payment History') }}</button>
                                                @endcan

                                                @can('invoice_view')
                                                    @if ($amountdue != 0)
                                                        <script src="https://js.stripe.com/v3/"></script>
                                                        <form method="post" action="{{ url('invoice/stripe') }}"
                                                            class="medium" id="medium">
                                                            <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                                                            <input type='hidden' name="invoice_amount"
                                                                value="{{ $amountdue }}">
                                                            <input type='hidden' name="invoice_id"
                                                                value="{{ $invoices->id }}">
                                                            <input type='hidden' name="invoice_no"
                                                                value="{{ $invoices->invoice_number }}">

                                                            <input type="submit" class="submit2  btn btn-round btn-success"
                                                                value="{{ trans('app.Pay') }}"
                                                                data-key="{{ $updatekey->publish_key }}"
                                                                data-email="{{ getCustomerEmail($invoices->customer_id) }}"
                                                                data-name="{{ $logo->system_name }}"
                                                                data-description="Invoice Number - {{ $invoices->invoice_number }}"
                                                                data-amount="{{ $amountdue * 100 }}" />

                                                            <script src="https://checkout.stripe.com/v2/checkout.js"></script>
                                                            <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
                                                            <script>
                                                                $(document).ready(function() {
                                                                    $('.submit2').on('click', function(event) {
                                                                        event.preventDefault();

                                                                        var $button = $(this),
                                                                            $form = $button.parents('form');
                                                                        var opts = $.extend({}, $button.data(), {
                                                                            token: function(result) {
                                                                                $form.append($('<input>').attr({
                                                                                    type: 'hidden',
                                                                                    name: 'stripeToken',
                                                                                    value: result.id
                                                                                })).submit();
                                                                            }
                                                                        });
                                                                        StripeCheckout.open(opts);
                                                                    });
                                                                });
                                                            </script>
                                                        </form>
                                                    @else
                                                        <input type="submit" class="btn btn-round btn-success"
                                                            value="{{ trans('app.Pay') }}" />
                                                    @endif
                                                @endcan
                                            @endif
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

    <script>
        $(document).ready(function() {
            /*language change in user selected*/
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


            /*Delete invoice*/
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

            //view invoice 
            $('body').on('click', '.save', function() {

                $('.modal-body').html("");
                var type_id = $(this).attr("type_id");
                var serviceid = $(this).attr("serviceid");
                var auto_id = $(this).attr("auto_id");

                if (type_id == 0) {
                    var url = $(this).attr('url');
                } else {
                    var url = $(this).attr('sale_url');
                }

                $.ajax({
                    type: 'GET',
                    url: url,
                    data: {
                        serviceid: serviceid,
                        auto_id: auto_id
                    },
                    success: function(data) {
                        $('.modal-body').html(data.html);
                    },
                    beforeSend: function() {
                        $(".modal-body").html(
                            "<center><h2 class=text-muted><b>Loading...</b></h2></center>");
                    },
                    error: function(e) {
                        alert("An error occurred: " + e.responseText);
                        console.log(e);
                    }
                });
            });

            //view Payment 
            $('body').on('click', '.Payment', function() {

                $('.modal-data').html("");
                var invoice_id = $(this).attr("invoice_id");
                var url = $(this).attr('url');

                $.ajax({
                    type: 'GET',
                    url: url,
                    data: {
                        invoice_id: invoice_id
                    },
                    success: function(data) {
                        $('.modal-data').html(data.html);
                    },
                    beforeSend: function() {
                        $(".modal-data").html(
                            "<center><h2 class=text-muted><b>Loading...</b></h2></center>");
                    },
                    error: function(e) {
                        alert("An error occurred: " + e.responseText);
                        console.log(e);
                    }
                });
            });
        });
    </script>
@endsection
