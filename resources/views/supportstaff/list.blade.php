@extends('layouts.app')
@section('content')
  <!-- Start page content -->
  <div class="right_col"
    role="main">
    <div class="">
      <div class="page-title">
        <div class="nav_menu">
          <nav>
            <div class="nav toggle">
              <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp;
                  {{ trans('app.Support Staff') }}</span></a>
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
          @can('supportstaff_view')
            <li class="nav-item">
              <a href="{!! url('/supportstaff/list') !!}"
                class="nav-link active"><span class="visible-xs"></span> <i
                  class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Supportstaff List') }}</b></a>
            </li>
          @endcan
          @can('supportstaff_add')
            <li class="nav-item">
              <a href="{!! url('/supportstaff/add') !!}"
                class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                  class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Supportstaff') }}</b></a>
            </li>
          @endcan
        </ul>
        {{-- nav tabs new code end --}}

        <div class="x_panel bgr">
          <table id="datatable"
            class="table table-striped jambo_table"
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
                @elseif(getUserRoleFromUserTable(Auth::User()->id) == 'Customer')
                  @if (Gate::allows('supportstaff_add') || Gate::allows('supportstaff_edit') || Gate::allows('supportstaff_delete'))
                    <th>{{ trans('app.Action') }}</th>
                  @endif
                @endif
              </tr>
            </thead>
            <tbody>
              <?php $i = 1; ?>
              @foreach ($supportstaff as $supportstaffs)
                <tr>
                  <td>{{ $i }}</td>
                  <td>
                    <img src="{{ url('public/supportstaff/' . $supportstaffs->image) }}"
                      width="50px"
                      height="50px"
                      class="rounded-circle">
                  </td>
                  <td>{{ $supportstaffs->name }}</td>
                  <td>{{ $supportstaffs->lastname }}</td>
                  <td>{{ $supportstaffs->email }}</td>
                  <td>{{ $supportstaffs->mobile_no }}</td>

                  @if (getUserRoleFromUserTable(Auth::User()->id) != 'Customer')
                    <td>
                      @if (getUserRoleFromUserTable(Auth::User()->id) == 'admin' || getUserRoleFromUserTable(Auth::User()->id) == 'supportstaff' || getUserRoleFromUserTable(Auth::User()->id) == 'accountant' || getUserRoleFromUserTable(Auth::User()->id) == 'employee' || getUserRoleFromUserTable(Auth::User()->id) == 'branch_admin')
                        @can('supportstaff_view')
                          <a href="{!! url('/supportstaff/list/' . $supportstaffs->id) !!}"><button type="button"
                              class="btn btn-round btn-info">{{ trans('app.View') }}</button></a>
                        @endcan
                        @can('supportstaff_edit')
                          <a href="{!! url('/supportstaff/list/edit/' . $supportstaffs->id) !!}"><button type="button"
                              class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
                        @endcan
                        @can('supportstaff_delete')
                          @if (Auth::User()->id !== $supportstaffs->id)
                            <a url="{!! url('/supportstaff/list/delete/' . $supportstaffs->id) !!}"
                              class="sa-warning"><button type="button"
                                class="btn btn-round btn-danger">{{ trans('app.Delete') }}</button></a>
                          @endif
                        @endcan

                        @if (Auth::User()->id == $supportstaffs->id)
                          @if (!Gate::allows('supportstaff_edit'))
                            @can('supportstaff_owndata')
                              <a href="{!! url('/supportstaff/list/edit/' . $supportstaffs->id) !!}"><button type="button"
                                  class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
                            @endcan
                          @endif
                        @endif
                      @endif
                    </td>
                  @endif

                  @if (getUserRoleFromUserTable(Auth::User()->id) == 'Customer')
                    @if (Gate::allows('supportstaff_add') || Gate::allows('supportstaff_edit') || Gate::allows('supportstaff_delete'))
                      <td>
                        @can('supportstaff_view')
                          <a href="{!! url('/supportstaff/list/' . $supportstaffs->id) !!}"><button type="button"
                              class="btn btn-round btn-info">{{ trans('app.View') }}</button></a>
                        @endcan
                        @can('supportstaff_edit')
                          <a href="{!! url('/supportstaff/list/edit/' . $supportstaffs->id) !!}"><button type="button"
                              class="btn btn-round btn-success">{{ trans('app.Edit') }}</button></a>
                        @endcan
                        @can('supportstaff_delete')
                          <a url="{!! url('/supportstaff/list/delete/' . $supportstaffs->id) !!}"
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
    });
  </script>

@endsection
