@extends('layouts.app')
@section('content')
    <script src="{{ URL::asset('vendors/jquery/dist/jquery.min.js') }}"></script>
    <!-- page content -->
    <style>
        .panel-title {
            background-color: #f5f5f5;
            padding: 10px 15px;
        }
    </style>
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="nav_menu">
                    <nav>
                        <div class="nav toggle">
                            <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp;
                                    {{ trans('app.Observation') }}</span></a>
                        </div>
                        @include('dashboard.profile')
                    </nav>
                </div>
            </div>
            @include('success_message.message')

            <div class="row massage" style="display: none">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div
                        class="checkbox checkbox-success checkbox-circle mb-2 alert alert-success alert-dismissible fade show">
                        <label for="checkbox-10 colo_success" style="margin-left: 20px;font-weight: 600;">
                            {{ trans('app.Successfully Updated') }} </label>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"
                            style="padding: 1rem 0.75rem;"></button>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="x_content">
                        <ul class="nav nav-tabs">
                            <li class="nav-item">
                                @can('observationlibrary_view')
                                    <a href="{!! url('/observation/list') !!}" class="nav-link active"><span class="visible-xs"></span>
                                        <i class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Observation List') }}</b></a>
                                @endcan
                            </li>
                            <li class="nav-item">
                                @can('observationlibrary_add')
                                    <a href="{!! url('/observation/add') !!}" class="nav-link nav-link-not-active"><span
                                            class="visible-xs"></span><i
                                            class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Observation') }}</b></a>
                                @endcan
                            </li>
                        </ul>
                    </div>
                    <div class="x_panel table_up_div">
                        <div class="panel-heading addpoint">
                            @if (count($check_data) !== 0)
                                @foreach ($check_data as $check_datas)
                                    <div class="panel-group " id="accordion1">
                                        <div class="panel panel-default">
                                            <div class="panel-heading">
                                                <h4 class="panel-title">
                                                    <a data-bs-toggle="collapse" data-bs-parent="#accordion1"
                                                        href="#collapseTwo-<?php echo $check_datas->vehicle_id; ?>" class="emailacordin">
                                                        <i class="plus-minus fa fa-plus plsmins"> </i>
                                                        @if ($check_datas->vehicle_id == '0')
                                                            {{ 'General' }}
                                                        @else
                                                            {{ getVehicleName($check_datas->vehicle_id) }}
                                                    </a>
                                @endif
                                </a>
                                </h4>
                        </div>
                        <div id="collapseTwo-<?php echo $check_datas->vehicle_id; ?>" class="panel-collapse collapse inplus">
                            <div class="panel-body">
                                <!-- Here we insert another nested accordion -->
                                <div class="panel-group" id="accordion2">
                                    <div class="panel panel-default">
                                        <?php
                                    $vehiclepopints = Getvehiclecheckpoint($check_datas->vehicle_id); 
                                       
                                    foreach($vehiclepopints as $vehiclepopintss)
                                    {                                             
                                      ?>
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-bs-toggle="collapse" data-parent="#accordion2"
                                                    href="#collapseInnerTwo-<?php echo $vehiclepopintss->id; ?>"
                                                    class="emailacordin d-inline plsmins<?php echo $vehiclepopintss->id; ?>"><i
                                                        class="plus-minus fa fa-plus">
                                                    </i>
                                                    <p class="d-inline ms-1">{{ $vehiclepopintss->checkout_point }}</p>
                                                </a>
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="collapseInnerTwo-<?php echo $vehiclepopintss->id; ?>"
                                            class="panel-collapse collapse inplus">
                                            <div class="panel-body">
                                                <div class="form-group table-responsive">
                                                    @php
                                                        $i = 1;
                                                        $subcategory = getCheckPointSubCategory($vehiclepopintss->checkout_point, $check_datas->vehicle_id);
                                                    @endphp
                                                    @if ($subcategory !== null)
                                                        <table class="table table-striped ">
                                                            <thead>
                                                                <tr>
                                                                    <td><b>#</b></td>
                                                                    <td><b>{{ trans('app.Checkpoints') }}</b></td>
                                                                    @canany(['observationlibrary_edit',
                                                                        'observationlibrary_delete'])
                                                                        <td><b>{{ trans('app.Action') }}</b></td>
                                                                    @endcanany
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                      
                                                      if($subcategory !== null)
                                                        {
                                                        foreach($subcategory as $subcategorys)
                                                        { 
                                                          ?>
                                                                <tr class="id{{ $subcategorys->checkout_point }}">
                                                                    <td><?php echo $i++; ?></td>
                                                                    <td class="row{{ $subcategorys->checkout_point }}">
                                                                        <?php echo $subcategorys->checkout_point . '<br>'; ?>
                                                                    </td>
                                                                    @canany(['observationlibrary_edit',
                                                                        'observationlibrary_delete'])
                                                                        <td>
                                                                            @can('observationlibrary_edit')
                                                                                <button type="button"
                                                                                    class="btn btn-round btn-success btn_edit"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#updateform"
                                                                                    edit_id="{{ $subcategorys->id }}">
                                                                                    {{ trans('app.Edit') }} </button></a>
                                                                            @endcan
                                                                            @can('observationlibrary_delete')
                                                                                <a url="{{ url('deleteuser/') }}" class="btn_del"
                                                                                    data-id="{{ $subcategorys->id }}">
                                                                                    <button type="button" id="setMarginOfDeleteBtn"
                                                                                        class="btn btn-round btn-danger  dgr1"
                                                                                        data-id="{{ $subcategorys->id }}">{{ trans('app.Delete') }}</button></a>
                                                                            @endcan
                                                                        </td>
                                                                    @endcanany
                                                                </tr>
                                                                <?php   
                                                        }
                                                      } 
                                                      ?>
                                                            </tbody>
                                                        </table>
                                                    @else
                                                        <p class="text-center">{{ trans('app.Data not available') }}</p>
                                                    @endif

                                                </div>
                                            </div>
                                        </div>

                                        <script>
                                            $(document).ready(function() {
                                                var i = 0;
                                                $('.plsmins{{ $vehiclepopintss->id }}').click(function() {
                                                    i = i + 1;
                                                    if (i % 2 != 0) {
                                                        $(this).parent().find(".fa-plus:first").removeClass("fa-plus").addClass(
                                                            "fa-minus");
                                                    } else {
                                                        $(this).parent().find(".fa-minus:first").removeClass("fa-minus").addClass(
                                                            "fa-plus");
                                                    }
                                                });
                                            });
                                        </script>

                                        <?php
                                      }
                                    ?>
                                    </div>
                                </div>
                                <!-- Inner accordion ends here -->
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <p class="text-center">{{ trans('app.Data not available') }}</p>
                @endif
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>



    <!-- Modal for edit category -->
    <div id="updateform" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">{{ trans('app.Edit Chekpoint') }}</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                </div>

                <div class="modal-footer border-top-0">
                    <button class="btn btn-success submit_edit">{{ trans('app.Update') }}</button>
                </div>
            </div>
        </div>
    </div>


    <script src="{{ URL::asset('vendors/jquery/dist/jquery.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.btn_del').click(function() {
                var url = $(this).attr('url');
                var id = $(this).attr('data-id');
                var deleteMsg = $('.msgDelete').val();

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

                        $.ajax({
                            type: 'get',
                            url: url,
                            data: {
                                id: id
                            },

                            success: function(data) {
                                window.location.href = url;
                                window.location.href = '{{ url('observation/list') }}';
                            },
                        });
                    }
                });

            });





            $('.btn_edit').click(function() {

                var url = "<?php echo url('/editcheckpoin'); ?>"
                var id = $(this).attr('edit_id');

                var msg5 = "{{ trans('app.Somthing went wrong') }}";

                $.ajax({
                    type: 'GET',
                    url: url,
                    data: {
                        id: id
                    },

                    success: function(response) {
                        $('.modal-body').html(response.html);
                    },
                    error: function() {
                        alert(msg5);
                    }
                });
            });



            $('body').on('click', '.submit_edit', function() {

                var url = "<?php echo url('/submitnewname'); ?>"
                var id = $('.check_point_id').val();
                var subpoints = $("input[name='checkpoint[]']")
                    .map(function() {
                        return $(this).val();
                    }).get();

                var updateMsg = $('.msgUpdate').val();
                var checkpointValue = $('#sub_ch').val();
                var regexs =
                    /^[a-zA-Z0-9\u0621-\u064A\u00C0-\u017F\u0600-\u06FF\u0750-\u077F\uFB50-\uFDFF\uFE70-\uFEFF\u2E80-\u2FD5\u3190-\u319f\u3400-\u4DBF\u4E00-\u9FCC\uF900-\uFAAD\u0900-\u097F\s]*$/;

                if (checkpointValue == null || checkpointValue == "") {
                    $('.chekpoint_sub').val("");
                    $('#checkpoints_edit_error1').css({
                        "display": ""
                    });
                    $('.form_group_error').addClass('has-error');
                    $('#checkpoints_edit_error').css({
                        "display": "none"
                    });
                } else if (!regexs.test(checkpointValue)) {
                    //$('.chekpoint_sub').val("");
                    $('#checkpoints_edit_error').css({
                        "display": ""
                    });
                    $('.form_group_error').addClass('has-error');
                    $('#checkpoints_edit_error1').css({
                        "display": "none"
                    });
                } else {

                    $('#checkpoints_edit_error').css({
                        "display": "none"
                    });
                    $('.form_group_error').removeClass('has-error');
                    $('#checkpoints_edit_error1').css({
                        "display": "none"
                    });

                    $('.modal').modal('hide');

                    $.ajax({
                        type: 'GET',
                        url: url,
                        data: {
                            id: id,
                            subpoints: subpoints
                        },
                        success: function(response) {
                            window.location.href = '{{ url('observation/list') }}';
                            $(".massage").css("display", "");
                        },
                    });
                }
            })

            var max_fields = 20; //maximum input boxes allowed
            var wrapper = $(".items"); //Fields wrapper
            var add_button = $(".add_field_button"); //Add button ID      
            var x = 1; //initlal text box count
            $('body').on('click', '.add_field_button', function(e) {


                e.preventDefault();
                if (x < max_fields) { //max input box allowed
                    x++;
                    $(wrapper).append(
                        '<div class="form-group"><label class="control-label col-md-4 col-sm-3 col-xs-12">{{ trans('app.Check Point') }}<label class="">&nbsp;&nbsp;*</label></label>' +
                        '<input class="form-control col-md-7 col-xs-12" idid="chek_pt" type="text" placeholder="{{ trans('app.Enter Checkpoint Name') }}" name="checkpoint[]" required="true"/>' +
                        '&nbsp;&nbsp;' +
                        '<a href="#" class="remove_field"><i class="fa fa-times mt-1"></a></div>'
                    );
                }
            });

            $(wrapper).on("click", ".remove_field", function(e) {
                e.preventDefault();
                $(this).parent('div').remove();
                x--;
            });


            $(function() {

                function toggleIcon(e) {
                    $(e.target)
                        .prev('.panel-heading')
                        .find(".plus-minus")
                        .toggleClass('glyphicon-plus glyphicon-minus');
                }
                $('.panel-group').on('hidden.bs.collapse', toggleIcon);
                $('.panel-group').on('shown.bs.collapse', toggleIcon);
            });

            $('body').on('keyup', '#sub_ch', function() {

                var editValue = $(this).val();
                var regexs =
                    /^[a-zA-Z0-9\u0621-\u064A\u00C0-\u017F\u0600-\u06FF\u0750-\u077F\uFB50-\uFDFF\uFE70-\uFEFF\u2E80-\u2FD5\u3190-\u319f\u3400-\u4DBF\u4E00-\u9FCC\uF900-\uFAAD\u0900-\u097F\s]*$/;

                if (!editValue.replace(/\s/g, '').length) {
                    $(this).val("");
                    $('#checkpoints_edit_error1').css({
                        "display": ""
                    });
                    $('.form_group_error').addClass('has-error');
                    $('#checkpoints_edit_error').css({
                        "display": "none"
                    });
                } else if (!regexs.test(editValue)) {
                    $('#checkpoints_edit_error').css({
                        "display": ""
                    });
                    $('.form_group_error').addClass('has-error');
                    $('#checkpoints_edit_error1').css({
                        "display": "none"
                    });
                } else if (regexs.test(editValue)) {
                    $('#checkpoints_edit_error').css({
                        "display": "none"
                    });
                    $('.form_group_error').removeClass('has-error');
                    $('#checkpoints_edit_error1').css({
                        "display": "none"
                    });
                }

            });

        });
    </script>
@endsection
