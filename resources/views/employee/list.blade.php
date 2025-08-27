@extends('layouts.app')
@section('content')
  <style>
    .col-sm-12 {
      float: none;
    }
  </style>

  <!-- page content -->
  <div class="right_col"
    role="main">
    <div class="">
      <div class="page-title">
        <div class="nav_menu">
          <nav>
            <div class="nav toggle">
              <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp
                  {{ trans('app.Employee') }}</span></a>
            </div>
            @include('dashboard.profile')
          </nav>
        </div>
      </div>
    </div>
    @include('success_message.message')
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        {{-- nav tabs new code start --}}
        <ul class="nav nav-tabs">
          @can('employee_view')
            <li class="nav-item">
              <a href="{!! url('/employee/list') !!}"
                class="nav-link active"><span class="visible-xs"></span> <i
                  class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Employee List') }}</b></a>
            </li>
          @endcan
          @can('employee_add')
            <li class="nav-item">
              <a href="{!! url('/employee/add') !!}"
                class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                  class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Employee') }}</b></a>
            </li>
          @endcan
        </ul>
        {{-- nav tabs new code end --}}
        <div class="x_panel">
          <table id="datatable"
            class="table table-striped  jambo_table"
            style="margin-top:20px;">
            <thead>


              <tr>
                <th>#</th>
                <th>{{ trans('app.Image') }}</th>
                <th>{{ trans('app.First Name') }}</th>
                <th>{{ trans('app.Last Name') }}</th>
                <th>{{ trans('app.Email') }}</th>
                <th>{{ trans('app.Mobile Number') }}</th>

                @if (getUserRoleFromUserTable(Auth::User()->id) != 'Customer')
                  <th>{{ trans('app.Action') }}</th>
                @endif

                @if (getUserRoleFromUserTable(Auth::User()->id) == 'Customer')
                  @if (Gate::allows('employee_add') || Gate::allows('employee_edit') || Gate::allows('employee_delete'))
                    <th>{{ trans('app.Action') }}</th>
                  @endif
                @endif
              </tr>

            </thead>
            <tbody>
              <?php $i = 1; ?>
              @foreach ($user as $users)
                <tr>
                  <td>{{ $i }}</td>
                  <td><img src="{{ URL::asset('public/employee/' . $users->image) }}"
                      width="50px"
                      height="50px"
                      class="rounded-circle"></td>
                  <td>{{ $users->name }}</td>
                  <td>{{ $users->lastname }}</td>
                  <td>{{ $users->email }}</td>
                  <td>{{ $users->mobile_no }}</td>

                  @if (getUserRoleFromUserTable(Auth::User()->id) != 'Customer')
                    <td>
                      @if (getUserRoleFromUserTable(Auth::User()->id) == 'admin' || getUserRoleFromUserTable(Auth::User()->id) == 'supportstaff' || getUserRoleFromUserTable(Auth::User()->id) == 'accountant' || getUserRoleFromUserTable(Auth::User()->id) == 'employee' || getUserRoleFromUserTable(Auth::User()->id) == 'branch_admin')
                        @can('employee_view')
                          <a href="{!! url('/employee/view/' . $users->id) !!}"><button type="button"
                              class="btn btn-round btn-info">{{ trans('app.View') }}</button></a>
                        @endcan
                        @can('employee_edit')
                          <a href="{!! url('/employee/edit/' . $users->id) !!}"><button type="button"
                              class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
                        @endcan
                        @can('employee_delete')
                          @if (Auth::User()->id !== $users->id)
                            <a url="{!! url('/employee/list/delete/' . $users->id) !!}"
                              class="sa-warning"><button type="button"
                                class="btn btn-round btn-danger">{{ trans('app.Delete') }}</button></a>
                          @endif
                        @endcan
                      @endif

                      @if (Auth::User()->id == $users->id)
                        @if (!Gate::allows('employee_edit'))
                          @can('employee_owndata')
                            <a href="{!! url('/employee/edit/' . $users->id) !!}"><button type="button"
                                class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
                          @endcan
                        @endif
                      @endif
                    </td>
                  @endif

                  @if (getUserRoleFromUserTable(Auth::User()->id) == 'Customer')
                    @if (Gate::allows('employee_add') || Gate::allows('employee_edit') || Gate::allows('employee_delete'))
                      <td>
                        @can('employee_view')
                          <a href="{!! url('/employee/view/' . $users->id) !!}"><button type="button"
                              class="btn btn-round btn-info">{{ trans('app.View') }}</button></a>
                        @endcan
                        @can('employee_edit')
                          <a href="{!! url('/employee/edit/' . $users->id) !!}"><button type="button"
                              class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
                        @endcan
                        @can('employee_delete')
                          <a url="{!! url('/employee/list/delete/' . $users->id) !!}"
                            class="sa-warning"><button type="button"
                              class="btn btn-round btn-danger">{{ trans('app.Delete') }}</button></a>
                        @endcan
                      </td>
                    @endif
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
  <!-- /page content -->


  <!-- Scripts starting -->
  <script src="{{ URL::asset('vendors/jquery/dist/jquery.min.js') }}"></script>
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


      /******* Delete Employee ******/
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
