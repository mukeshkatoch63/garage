@extends('layouts.app')
@section('content')
    <!-- page content -->
    <div class="right_col" role="main">
        <div id="myModal" class="modal fade" role="dialog">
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
        <div>
            <div class="page-title">
                <div class="nav_menu">
                    <nav>
                        <div class="nav toggle">
                            @if (getActiveCustomer(Auth::user()->id) == 'yes' || getActiveEmployee(Auth::user()->id) == 'yes')
                                <a id="menu_toggle"><i class="fa fa-bars"> </i><span class="titleup">&nbsp;
                                        {{ trans('app.Part Sales') }}</span></a>
                            @else
                                <a id="menu_toggle"><i class="fa fa-bars"> </i><span class="titleup">&nbsp;
                                        {{ trans('app.Purchase') }}</span></a>
                            @endif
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
                            @if (getActiveCustomer(Auth::user()->id) == 'yes' || getActiveEmployee(Auth::user()->id) == 'yes')
                                <li class="nav-item">
                                    @can('salespart_view')
                                        <a href="{!! url('/sales_part/list') !!}" class="nav-link active"><span
                                                class="visible-xs"></span> <i
                                                class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.List Of Part Sales') }}</b></a>
                                    @endcan
                                </li>
                                <li class="nav-item">
                                    @can('salespart_add')
                                        <a href="{!! url('/sales_part/add') !!}" class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                                                class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Part Sales') }}</b></a>
                                    @endcan
                                </li>
                            @elseif(getCustomersactive(Auth::user()->id) == 'yes')
                                <li class="nav-item">
                                    @can('salespart_view')
                                        <a href="{!! url('/sales_part/list') !!}" class="nav-link active"><span
                                                class="visible-xs"></span> <i
                                                class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.List Of Part Sales') }}</b></a>
                                    @endcan
                                </li>
                                <li class="nav-item">
                                    @can('salespart_add')
                                        <a href="{!! url('/sales_part/add') !!}" class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                                                class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Part Sales') }}</b></a>
                                    @endcan
                                </li>
                            @endif
                        </ul>
                        
                    </div>
                    <div class="x_panel table_up_div">
                        <table id="datatable" class="table table-striped jambo_table mt-3">
                            <thead>
                                <tr>
                                    <th>{{ trans('app.#') }}</th>
                                    <th>{{ trans('app.Bill Number') }}</th>
                                    <th>{{ trans('app.Customer Name') }}</th>
                                    <th>{{ trans('app.Date') }}</th>
                                    <th>{{ trans('app.Part Brand') }}</th>
                                    <th>{{ trans('app.Salesman') }}</th>
                                    <th>{{ trans('app.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; ?>
                                @foreach ($sales as $sale)
                                    <tr>
                                        <td>{{ $i }}</td>
                                        <td>{{ $sale->bill_no }}</td>
                                        <td>{{ getCustomerName($sale->customer_id) }}</td>
                                        <td>{{ date(getDateFormat(), strtotime($sale->date)) }}</td>
                                        <td>{{ getPart($sale->product_id)->name ?? '' }}</td>
                                        <td>{{ getAssignedName($sale->salesmanname) }}</td>
                                        <td>
                                            @if (getUserRoleFromUserTable(Auth::User()->id) == 'admin' || getUserRoleFromUserTable(Auth::User()->id) == 'supportstaff' || getUserRoleFromUserTable(Auth::User()->id) == 'accountant' || getUserRoleFromUserTable(Auth::User()->id) == 'employee' || getUserRoleFromUserTable(Auth::User()->id) == 'branch_admin')
                                                <?php $sales_invoice = getInvoiceNumbers($sale->id); ?>

                                                @if ($sales_invoice == 'No data')
                                                    @if (Gate::allows('salespart_add'))
                                                        @can('salespart_add')
                                                            <a href="{!! url('invoice/sale_part_invoice/add/' . $sale->id) !!}"><button type="button"
                                                                    class="btn btn-round btn-info">{{ trans('app.Create Invoice') }}</button></a>
                                                        @endcan
                                                    @else
                                                        @can('salespart_view')
                                                            <a href="{!! url('invoice/add/') !!}"><button type="button"
                                                                    class="btn btn-round btn-info"
                                                                    disabled>{{ trans('app.View Invoices') }}</button></a>
                                                        @endcan
                                                    @endif
                                                @else
                                                    @can('salespart_view')
                                                        <button type="button" data-bs-toggle="modal" data-bs-target="#myModal"
                                                            saleid="{{ $sale->id }}"
                                                            invoice_number="{{ getInvoiceNumbers($sale->id) }}"
                                                            url="{!! url('/sales_part/list/modal') !!}"
                                                            class="btn btn-round btn-info save">{{ trans('app.View Invoices') }}</button>
                                                    @endcan
                                                @endif

                                                @can('salespart_edit')
                                                    <a href="{!! url('sales_part/edit/' . $sale->id) !!}"><button type="button"
                                                            class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
                                                @endcan
                                            @else
                                                <?php $sales_invoice = getInvoiceNumbers($sale->id); ?>
                                                @if ($sales_invoice == 'No data')
                                                    @if (Gate::allows('salespart_add'))
                                                        @can('salespart_add')
                                                            <a href="{!! url('invoice/sale_part_invoice/add/' . $sale->id) !!}"><button type="button"
                                                                    class="btn btn-round btn-info">{{ trans('app.Create Invoice') }}</button></a>
                                                        @endcan
                                                    @else
                                                        @can('salespart_view')
                                                            <a href="{!! url('invoice/add/') !!}"><button type="button"
                                                                    class="btn btn-round btn-info"
                                                                    disabled>{{ trans('app.View Invoices') }}</button></a>
                                                        @endcan
                                                    @endif
                                                @else
                                                    @can('salespart_view')
                                                        <button type="button" data-bs-toggle="modal" data-bs-target="#myModal"
                                                            saleid="{{ $sale->id }}"
                                                            invoice_number="{{ getInvoiceNumbers($sale->id) }}"
                                                            url="{!! url('/sales_part/list/modal') !!}"
                                                            class="btn btn-round btn-info save">{{ trans('app.View Invoices') }}</button>
                                                    @endcan
                                                @endif

                                                @can('salespart_edit')
                                                    <a href="{!! url('sales_part/edit/' . $sale->id) !!}"><button type="button"
                                                            class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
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

                $('.modal-body').html("");
                var saleid = $(this).attr("saleid");
                var invoice_number = $(this).attr("invoice_number");
                var url = $(this).attr('url');

                var msg14 = "{{ trans('app.An error occurred :') }}";

                $.ajax({
                    type: 'GET',
                    url: url,
                    data: {
                        saleid: saleid,
                        invoice_number: invoice_number
                    },
                    success: function(data) {
                        $('.modal-body').html(data.html);
                    },
                    beforeSend: function() {
                        $(".modal-body").html(
                            "<center><h2 class=text-muted><b>Loading...</b></h2></center>");
                    },
                    error: function(e) {
                        alert(msg14 + " " + e.responseText);
                        console.log(e);
                    }
                });
            });
        });
    </script>
@endsection
