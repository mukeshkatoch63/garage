@extends('layouts.app')
@section('content')
  
  <!-- page content -->
  <div class="right_col"
    role="main">
    <div id="myModal-job"
      class="modal fade setTableSizeForSmallDevices"
      role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content modal-body-data">
        </div>
      </div>
    </div>
    <!--gate pass-->

    <div id="myModal-gate"
      class="modal fade"
      role="dialog">
      <div class="modal-dialog modal-lg modal-xs">

        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <h4 id="myLargeModalLabel"
            class="modal-title">{{ trans('app.Gate Pass') }}</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">

          </div>
        </div>
      </div>
    </div>

    <script type="text/javascript">
      function PrintElem(elem) {
        Popup($(elem).html());
      }

      function Popup(data) {
        var mywindow = window.open('', 'Print Expense Invoice', 'height=600,width=1000');

        mywindow.document.write(data);


        mywindow.document.close();
        mywindow.focus();

        mywindow.print();
        mywindow.close();

        return true;
      }
    </script>
    <!--end of gate pass-->

    <div class="">
      <div class="page-title">
        <div class="nav_menu">
          <nav>
            <div class="nav toggle">
              <a id="menu_toggle">
                <i class="fa fa-bars"></i><span class="titleup">&nbsp {{ trans('app.JobCard') }}</span>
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
                @can('jobcard_view')
                  <a href="{!! url('/jobcard/list') !!}"
                    class="nav-link active"><span class="visible-xs"></span> <i
                      class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.List Of Job Cards') }}</b></a>
                @endcan
              </li>
              <li class="nav-item">
                @can('jobcard_add')
                  <a href="{!! url('/service/add') !!}"
                    class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                      class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add JobCard') }}</b></a>
                @endcan
              </li>
            </ul>
          </div>
          <div class="x_panel table_up_div">
            <table id="datatable"
              class="table table-striped jambo_table"
              style="margin-top:20px;">
              <thead>
                <tr>
                  <th>{{ trans('app.#') }}</th>
                  <th>{{ trans('app.Job Card No') }}</th>
                  <th>{{ trans('app.Service Type') }}</th>
                  <th>{{ trans('app.Customer Name') }}</th>
                  <th>{{ trans('app.Service Date') }}</th>
                  <th>{{ trans('app.Status') }}</th>
                  <th>{{ trans('app.Action') }}</th>
                </tr>
              </thead>
              <tbody>
                @if (!empty($services))
                  <?php $i = 1; ?>
                  @foreach ($services as $servicess)
                    <tr>
                      <td>{{ $i }}</td>
                      <td>{{ $servicess->job_no }}</td>
                      <td>
                        {{ trans('app.' . ucwords($servicess->service_type)) }}
                      </td>
                      <td>{{ getCustomerName($servicess->customer_id) }}</td>
                      <?php $dateservice = date('Y-m-d', strtotime($servicess->service_date)); ?>
                      @if (strpos($available, $dateservice) !== false)
                        <td><span class="label  label-danger"
                            style="font-size:13px;">{{ date(getDateFormat(), strtotime($dateservice)) }}</span></td>
                      @else
                        <td>{{ date(getDateFormat(), strtotime($dateservice)) }}</td>
                      @endif
                      <td><?php if ($servicess->done_status == 0) {
                          echo trans('app.Open');
                      } elseif ($servicess->done_status == 1) {
                          echo trans('app.Completed');
                      } elseif ($servicess->done_status == 2) {
                          echo trans('app.Progress');
                      } ?>
                      </td>

                      <td>

                        @if (getUserRoleFromUserTable(Auth::User()->id) == 'admin' || getUserRoleFromUserTable(Auth::User()->id) == 'supportstaff' || getUserRoleFromUserTable(Auth::User()->id) == 'accountant' || getUserRoleFromUserTable(Auth::User()->id) == 'employee' || getUserRoleFromUserTable(Auth::User()->id) == 'branch_admin')
                          @if (Gate::allows('jobcard_view') && Gate::allows('jobcard_edit') && Gate::allows('jobcard_add'))
                            @can('jobcard_view')
                              <?php
													$view_data = getInvoiceStatus($servicess->job_no);
												
													if($view_data == "No")
													{
														if($servicess->done_status == '1')
														{
														?>
                              <a href="{{ url('invoice/add/' . $servicess->id) }}"><button type="button"
                                  class="btn btn-round btn-info">{{ trans('app.Create Invoice') }} </button></a>
                              <?php 
														}
														elseif($servicess->done_status != '1'  )
														{		
														?>
                              <a ><button type="button"
                                  class="btn btn-round btn-info"
                                  disabled>{{ trans('app.Create Invoice') }} </button></a>
                              <?php
														}
													}
													else
													{ 
													?>
                              <button type="button"
                                data-bs-toggle="modal"
                                data-bs-target="#myModal-job"
                                serviceid="{{ $servicess->id }}"
                                job_no = "{{ $servicess->job_no }}"
                                url="{!! url('/jobcard/modalview') !!}"
                                class="btn btn-round btn-info save">{{ trans('app.View Invoice') }} </button>
                              <?php
													}	
													?>
                            @endcan

                            <?php $jobcard = getJobcardStatus($servicess->job_no);
                            $view_data = getInvoiceStatus($servicess->job_no);
                            ?>

                            @can('jobcard_edit')
                              @if ($jobcard == 1)
                                <a href="{{ url('jobcard/list/' . $servicess->id) }}"><button type="button"
                                    class="btn btn-round btn-success mt-1"
                                    disabled>{{ trans('app.Process Job') }}</button></a>
                              @elseif($view_data == 'Yes')
                                <a href="{{ url('jobcard/list/' . $servicess->id) }}"><button type="button"
                                    class="btn btn-round btn-success mt-1"
                                    disabled>{{ trans('app.Process Job') }}</button></a>
                              @else
                                <a href="{{ url('jobcard/list/' . $servicess->id) }}"><button type="button"
                                    class="btn btn-round btn-success mt-1">{{ trans('app.Process Job') }}</button></a>
                              @endif

                              @if (getAlreadypasss($servicess->job_no) == 0 && $view_data == 'Yes')
                                <a href="{!! url('/jobcard/gatepass/' . $servicess->id) !!}"><button type="button"
                                    class="btn btn-round btn-success mt-1">{{ trans('app.Gate Pass') }}</button></a>
                              @elseif($view_data == 'No')
                                <a><button type="button"
                                    class="btn btn-round btn-success mt-1"
                                    disabled>{{ trans('app.Gate Pass') }}</button></a>
                              @elseif(getAlreadypasss($servicess->job_no) == 1)
                                <button type="button"
                                  data-bs-toggle="modal"
                                  data-bs-target="#myModal-gate"
                                  serviceid=""
                                  class="btn getgetpass btn-round btn-info mt-1"
                                  getid="{{ $servicess->job_no }}">{{ trans('app.Gate Receipt') }}</button>
                              @endif
                            @endcan
                          @elseif(getUserRoleFromUserTable(Auth::User()->id) == 'supportstaff' || getUserRoleFromUserTable(Auth::User()->id) == 'accountant' || getUserRoleFromUserTable(Auth::User()->id) == 'employee')
                            @can('jobcard_view')
                              <?php
													$view_data = getInvoiceStatus($servicess->job_no);
												
													if($view_data == "Yes")
													{	
													?>
                              <button type="button"
                                data-bs-toggle="modal"
                                data-bs-target="#myModal-job"
                                serviceid="{{ $servicess->id }}"
                                url="{!! url('/jobcard/modalview') !!}"
                                class="btn btn-round btn-info save">{{ trans('app.View Invoice') }} </button>
                              <?php
													}
													else{
													?>
                              <button type="button"
                                data-bs-toggle="modal"
                                data-bs-target="#myModal-job"
                                serviceid="{{ $servicess->id }}"
                                url="{!! url('/jobcard/modalview') !!}"
                                class="btn btn-round btn-info save"
                                disabled>{{ trans('app.View Invoice') }} </button>
                              <?php 
													}
													?>
                            @endcan

                            <?php
                            $jobcard = getJobcardStatus($servicess->job_no);
                            $view_data = getInvoiceStatus($servicess->job_no);
                            ?>

                            @can('jobcard_edit')
                              @if ($jobcard == 1)
                                <a href="{{ url('jobcard/list/' . $servicess->id) }}"><button type="button"
                                    class="btn btn-round btn-success"
                                    disabled>{{ trans('app.Process Job') }}</button></a>
                              @elseif($view_data == 'Yes')
                                <a href="{{ url('jobcard/list/' . $servicess->id) }}"><button type="button"
                                    class="btn btn-round btn-success"
                                    disabled>{{ trans('app.Process Job') }}</button></a>
                              @else
                                <a href="{{ url('jobcard/list/' . $servicess->id) }}"><button type="button"
                                    class="btn btn-round btn-success">{{ trans('app.Process Job') }}</button></a>
                              @endif

                              @if (getAlreadypasss($servicess->job_no) == 0 && $view_data == 'Yes')
                                <a href="{!! url('/jobcard/gatepass/' . $servicess->id) !!}"><button type="button"
                                    class="btn btn-round btn-success">{{ trans('app.Gate Pass') }}</button></a>
                              @elseif($view_data == 'No')
                                <a href="{!! url('/jobcard/gatepass/' . $servicess->id) !!}"><button type="button"
                                    class="btn btn-round btn-success"
                                    disabled>{{ trans('app.Gate Pass') }}</button></a>
                              @elseif(getAlreadypasss($servicess->job_no) == 1)
                                <button type="button"
                                  data-bs-toggle="modal"
                                  data-bs-target="#myModal-gate"
                                  serviceid=""
                                  class="btn getgetpass btn-round btn-info"
                                  getid="{{ $servicess->job_no }}">{{ trans('app.Gate Receipt') }}</button>
                              @endif
                            @endcan
                          @endif
                        @elseif(getUserRoleFromUserTable(Auth::User()->id) == 'Customer')
                          @if (Gate::allows('jobcard_view') && Gate::allows('jobcard_add') && Gate::allows('jobcard_edit'))
                            @can('jobcard_view')
                              <?php
													$view_data = getInvoiceStatus($servicess->job_no);
												
													if($view_data == "No")
													{
														if($servicess->done_status == '1')
														{
														?>
                              <a href="{{ url('invoice/add/' . $servicess->id) }}"><button type="button"
                                  class="btn btn-round btn-info">{{ trans('app.Create Invoice') }} </button></a>

                              <?php 
														}
														elseif($servicess->done_status != '1'  )
														{		
														?>
                              <a href="{{ url('invoice/add/' . $servicess->id) }}"><button type="button"
                                  class="btn btn-round btn-info"
                                  disabled>{{ trans('app.Create Invoice') }} </button></a>
                              <?php
														}
													}
													else
													{ 
													?>
                              <button type="button"
                                data-bs-toggle="modal"
                                data-bs-target="#myModal-job"
                                serviceid="{{ $servicess->id }}"
                                url="{!! url('/jobcard/modalview') !!}"
                                class="btn btn-round btn-info save">{{ trans('app.View Invoice') }} </button>
                              <?php
													}	
													?>
                            @endcan

                            <?php $jobcard = getJobcardStatus($servicess->job_no);
                            $view_data = getInvoiceStatus($servicess->job_no);
                            ?>

                            @can('jobcard_edit')
                              @if ($jobcard == 1)
                                <a href="{{ url('jobcard/list/' . $servicess->id) }}"><button type="button"
                                    class="btn btn-round btn-success"
                                    disabled>{{ trans('app.Process Job') }}</button></a>
                              @elseif($view_data == 'Yes')
                                <a href="{{ url('jobcard/list/' . $servicess->id) }}"><button type="button"
                                    class="btn btn-round btn-success"
                                    disabled>{{ trans('app.Process Job') }}</button></a>
                              @else
                                <a href="{{ url('jobcard/list/' . $servicess->id) }}"><button type="button"
                                    class="btn btn-round btn-success">{{ trans('app.Process Job') }}</button></a>
                              @endif

                              @if (getAlreadypasss($servicess->job_no) == 0 && $view_data == 'Yes')
                                <a href="{!! url('/jobcard/gatepass/' . $servicess->id) !!}"><button type="button"
                                    class="btn btn-round btn-success">{{ trans('app.Gate Pass') }}</button></a>
                              @elseif($view_data == 'No')
                                <a href="{!! url('/jobcard/gatepass/' . $servicess->id) !!}"><button type="button"
                                    class="btn btn-round btn-success"
                                    disabled>{{ trans('app.Gate Pass') }}</button></a>
                              @elseif(getAlreadypasss($servicess->job_no) == 1)
                                <button type="button"
                                  data-bs-toggle="modal"
                                  data-bs-target="#myModal-gate"
                                  serviceid=""
                                  class="btn getgetpass btn-round btn-info"
                                  getid="{{ $servicess->job_no }}">{{ trans('app.Gate Receipt') }}</button>
                              @endif
                            @endcan
                          @else
                            @can('jobcard_view')
                              <?php

													$view_data = getInvoiceStatus($servicess->job_no);
													
													if($view_data == "Yes")
													{	
													?>
                              <button type="button"
                                data-bs-toggle="modal"
                                data-bs-target="#myModal-job"
                                serviceid="{{ $servicess->id }}"
                                url="{!! url('/jobcard/modalview') !!}"
                                class="btn btn-round btn-info save">{{ trans('app.View Invoice') }} </button>
                              <?php
													}
													else{
													?>
                              <button type="button"
                                data-bs-toggle="modal"
                                data-bs-target="#myModal-job"
                                serviceid="{{ $servicess->id }}"
                                url="{!! url('/jobcard/modalview') !!}"
                                class="btn btn-round btn-info save"
                                disabled>{{ trans('app.View Invoice') }} </button>
                              <?php 
													}
													?>
                            @endcan

                            <?php $jobcard = getJobcardStatus($servicess->job_no);
                            $view_data = getInvoiceStatus($servicess->job_no);
                            ?>

                            @can('jobcard_edit')
                              @if ($jobcard == 1)
                                <a href="{{ url('jobcard/list/' . $servicess->id) }}"><button type="button"
                                    class="btn btn-round btn-success"
                                    disabled>{{ trans('app.Process Job') }}</button></a>
                              @elseif($view_data == 'Yes')
                                <a href="{{ url('jobcard/list/' . $servicess->id) }}"><button type="button"
                                    class="btn btn-round btn-success"
                                    disabled>{{ trans('app.Process Job') }}</button></a>
                              @else
                                <a href="{{ url('jobcard/list/' . $servicess->id) }}"><button type="button"
                                    class="btn btn-round btn-success">{{ trans('app.Process Job') }}</button></a>
                              @endif

                              @if (getAlreadypasss($servicess->job_no) == 0 && $view_data == 'Yes')
                                <a href="{!! url('/jobcard/gatepass/' . $servicess->id) !!}"><button type="button"
                                    class="btn btn-round btn-success">{{ trans('app.Gate Pass') }}</button></a>
                              @elseif($view_data == 'No')
                                <a href="{!! url('/jobcard/gatepass/' . $servicess->id) !!}"><button type="button"
                                    class="btn btn-round btn-success"
                                    disabled>{{ trans('app.Gate Pass') }}</button></a>
                              @elseif(getAlreadypasss($servicess->job_no) == 1)
                                <button type="button"
                                  data-bs-toggle="modal"
                                  data-bs-target="#myModal-gate"
                                  serviceid=""
                                  class="btn getgetpass btn-round btn-info"
                                  getid="{{ $servicess->job_no }}">{{ trans('app.Gate Receipt') }}</button>
                              @endif
                            @endcan
                          @endif
                        @endif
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


      $('body').on('click', '.getgetpass', function() {
        var getid = $(this).attr('getid');
        var url = "<?php echo url('/getpassdetail'); ?>";
        $.ajax({
          type: 'GET',
          url: url,
          data: {
            getid: getid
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


      /*Gate Pass Script*/
      function PrintElem(elem) {
        Popup($(elem).html());
      }

      function Popup(data) {
        var mywindow = window.open('', 'Print Expense Invoice', 'height=600,width=1000');

        mywindow.document.write(data);
        mywindow.document.close();
        mywindow.focus();
        mywindow.print();
        mywindow.close();

        return true;
      }


      /*End Of Gate Pass Script*/
      $('body').on('click', '.save', function() {

        $('.modal-body-data').html("");
        var serviceid = $(this).attr("serviceid");
        var job_no = $(this).attr("job_no");
        var url = $(this).attr('url');

        $.ajax({
          type: 'GET',
          url: url,
          data: {
            serviceid: serviceid,
            job_no: job_no,
          },
          success: function(data) {
            // console.log(data.html);
            $('.modal-body-data').html(data.html);
          },
          beforeSend: function() {
            $(".modal-body-data").html("<center><h2 class=text-muted><b>Loading...</b></h2></center>");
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
