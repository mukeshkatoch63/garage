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
                                    {{ trans('app.Expense') }}</span></a>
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
                              @can('expense_view')
                                <a href="{!! url('/expense/list') !!}"
                                  class="nav-link active"><span class="visible-xs"></span> <i
                                    class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Expense List') }}</b></a>
                              @endcan
                            </li>
                            <li class="nav-item">
                              @can('expense_add')
                                <a href="{!! url('/expense/add') !!}"
                                  class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                                    class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Expense') }}</b></a>
                              @endcan
                            </li>
                            <li class="nav-item">
                              @can('expense_view')
                                <a href="{!! url('/expense/month_expense') !!}"
                                  class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                                    class="fa fa-list
                                     fa-lg">&nbsp;</i><b>{{ trans('app.Monthly Expense Reports') }}</b></a>
                              @endcan
                            </li>
                          </ul>
                    </div>

                    <div class="x_panel table_up_div">
                        <table id="datatable" class="table table-striped jambo_table" style="margin-top:20px;">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ trans('app.Expense Label') }}</th>
                                    <th>
                                        {{ trans('app.Expense Amount') }} (<?php echo getCurrencySymbols(); ?>)
                                    </th>
                                    <th>{{ trans('app.Status') }}</th>
                                    <th>{{ trans('app.Date') }}</th>

                                    <!-- Custom Field Data Label Name-->
                                    @if (!empty($tbl_custom_fields))
                                        @foreach ($tbl_custom_fields as $tbl_custom_field)
                                            <th>{{ $tbl_custom_field->label }}</th>
                                        @endforeach
                                    @endif
                                    <!-- Custom Field Data End -->

                                    @canany(['expense_edit', 'expense_delete'])
                                        <th>{{ trans('app.Action') }}</th>
                                    @endcan

                                </tr>
                            </thead>

                            <tbody>
                                <?php $i = 1; ?>

                                @foreach ($expense as $expenses)
                                    <tr>
                                        <td>{{ $i }}</td>

                                        <td>{{ $expenses->main_label }}</td>

                                        <td>{{ getSumOfExpense($expenses->tbl_expenses_id) }}</td>

                                        @if ($expenses->status == 1)
                                            <td>{{ trans('app.Paid') }}</td>
                                        @elseif($expenses->status == 2)
                                            <td>{{ trans('app.Unpaid') }}</td>
                                        @else($expenses->status==0)
                                            <td>{{ trans('app.Partially Paid') }}</td>
                                        @endif

                                        <td>{{ date(getDateFormat(), strtotime($expenses->date)) }}</td>

                                        <!-- Custom Field Data Value-->
                                        @if (!empty($tbl_custom_fields))
                                            @foreach ($tbl_custom_fields as $tbl_custom_field)
                                                <?php
                                                $tbl_custom = $tbl_custom_field->id;
                                                $userid = $expenses->tbl_expenses_id;
                                                
                                                $datavalue = getCustomDataExpenses($tbl_custom, $userid);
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

                                        @canany(['expense_edit', 'expense_delete'])
                                            <td>
                                                @can('expense_edit')
                                                    <a href="{!! url('/expense/edit/' . $expenses->tbl_expenses_id) !!}"><button type="button"
                                                            class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
                                                @endcan
                                                @can('expense_delete')
                                                    <a url="{!! url('/expense/delete/' . $expenses->tbl_expenses_id) !!}" class="sa-warning">
                                                        <button type="button"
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


            /*delete Expense*/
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
