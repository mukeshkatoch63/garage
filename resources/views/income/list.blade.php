@extends('layouts.app')
@section('content')
    <!-- page content -->
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="nav_menu">
                    <nav>
                        <div class="nav toggle">
                            <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp
                                    {{ trans('app.Income') }}</span></a>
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
                        @can('income_view')
                            <li class="nav-item">
                                <a href="{!! url('/income/list') !!}" class="nav-link active"><span class="visible-xs"></span> <i
                                        class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Income List') }}</b></a>
                            </li>
                        @endcan
                        @can('income_add')
                            <li class="nav-item">
                                <a href="{!! url('/income/add') !!}" class="nav-link nav-link-not-active"><span
                                        class="visible-xs"></span><i
                                        class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Income') }}</b></a>
                            </li>
                        @endcan
                        @can('income_view')
                            <li class="nav-item">
                                <a href="{!! url('/income/month_income') !!}" class="nav-link nav-link-not-active"><span
                                        class="visible-xs"></span><i
                                        class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Monthly Income Reports') }}</b></a>
                            </li>
                        @endcan
                    </ul>
                    {{-- nav tabs new code end --}}
                    <div class="x_panel table_up_div">
                        <table id="datatable" class="table table-striped jambo_table" style="margin-top:20px;">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ trans('app.Customer Name') }}</th>
                                    <th>{{ trans('app.Invoice Number') }}</th>
                                    <th>{{ trans('app.Amount') }} (<?php echo getCurrencySymbols(); ?>)</th>
                                    <th>{{ trans('app.Payment Type') }}</th>
                                    <th>{{ trans('app.Date') }}</th>
                                    <th>{{ trans('app.Main Label') }}</th>

                                    <!-- Custom Field Data Label Name-->
                                    @if (!empty($tbl_custom_fields))
                                        @foreach ($tbl_custom_fields as $tbl_custom_field)
                                            <th>{{ $tbl_custom_field->label }}</th>
                                        @endforeach
                                    @endif
                                    <!-- Custom Field Data End -->

                                    @canany(['income_edit', 'income_delete'])
                                        <th>{{ trans('app.Action') }}</th>
                                    @endcanany
                                </tr>
                            </thead>

                            <tbody>
                                <?php $i = 1; ?>

                                @foreach ($income as $incomes)
                                    @if (getSumOfIncome($incomes->tbl_income_id) != 0)
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ getCustomerName($incomes->customer_id) }}</td>
                                            <td>{{ $incomes->invoice_number }}</td>
                                            <td>{{ number_format(getSumOfIncome($incomes->tbl_income_id), 2) }}</td>
                                            <td>{{ GetPaymentMethod($incomes->payment_type) }}</td>
                                            <td>{{ date(getDateFormat(), strtotime($incomes->date)) }}</td>
                                            <td>{{ $incomes->main_label }}</td>

                                            <!-- Custom Field Data Value-->
                                            @if (!empty($tbl_custom_fields))
                                                @foreach ($tbl_custom_fields as $tbl_custom_field)
                                                    <?php
                                                    $tbl_custom = $tbl_custom_field->id;
                                                    $userid = $incomes->tbl_income_id;
                                                    
                                                    $datavalue = getCustomDataIncome($tbl_custom, $userid);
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

                                            <!-- Have Access Right then do it -->
                                            @canany(['income_edit', 'income_delete'])
                                                <td>
                                                    @can('income_edit')
                                                        <a href="{!! url('/income/edit/' . $incomes->tbl_income_id) !!}"><button type="button"
                                                                class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
                                                    @endcan
                                                    @can('income_delete')
                                                        <a url="{!! url('/income/delete/' . $incomes->tbl_income_id) !!}" class="sa-warning"><button type="button"
                                                                class="btn btn-round btn-danger dgr">{{ trans('app.Delete') }}</button></a>
                                                    @endcan
                                                </td>
                                            @endcanany

                                        </tr>
                                        <?php $i++; ?>
                                    @endif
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


            /*delete income*/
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
