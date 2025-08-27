@extends('layouts.app')
@section('content')
<script src="{{ URL::asset('build/js/jquery.min.js') }}"></script>
    <!-- page content -->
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
            
            <div class="clearfix"></div>

            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="x_content">
                        <div class="">
                            <ul class="nav nav-tabs">
                                <li class="nav-item">
                                  @can('observationlibrary_view')
                                    <a href="{!! url('/observation/list') !!}"
                                      class="nav-link nav-link-not-active"><span class="visible-xs"></span> <i
                                        class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Observation List') }}</b></a>
                                  @endcan
                                </li>
                                <li class="nav-item">
                                  @can('observationlibrary_add')
                                    <a href="{!! url('/observation/add') !!}"
                                      class="nav-link active"><span class="visible-xs"></span><i
                                        class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Observation') }}</b></a>
                                  @endcan
                                </li>
                              </ul>
                            <div class="clearfix"></div>
                        </div>

                        <div class="x_panel">
                            <br />
                            <form id="form_add" action="{{ url('/observation/store') }}" method="post"
                                enctype="multipart/form-data" data-parsley-validate
                                class="form-horizontal form-label-left observationAddForm">

                                <div class="row {{ $errors->has('veh_name') ? ' has-error' : '' }}">
                                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                                        for="veh_name">{{ trans('app.Vehicle Model Name') }} <label
                                            class="color-danger">*</label></label>
                                    <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                                        <select required name="veh_name[]"
                                            class="form-select vehical_name" 
                                            multiple="multiple" id="">
                                            @foreach ($vehicle_name as $datas)
                                                <option value="{{ $datas->id }}">{{ $datas->modelname }}</option>
                                            @endforeach
                                            <option value="0">General</option>
                                        </select>
                                        @if ($errors->has('veh_name'))
                                            <span class="help-block">
                                                {{ $errors->first('veh_name') }}
                                            </span>
                                        @endif

                                       
                                    </div>
                                    <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"> </div>
                                </div>

                                <div
                                    class="row mt-3 {{ $errors->has('checkpoint_name1') ? ' has-error' : '' }}">
                                    <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                                        for="checkpoint_name">{{ trans('app.Checkpoint Category') }} <label
                                            class="color-danger">*</label></label>
                                    <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                                        <select name="checkpoint_name1"
                                            class="form-control col-md-7 col-xs-12 category check_cat" id="chkveg"
                                            id="veh_name" required="true" disabled="true">
                                            <option value="">{{ trans('app.Select Category') }}</option>
                                            @foreach ($cat_name as $cat_names)
                                                <option value="{{ $cat_names->checkout_point }}">
                                                    {{ $cat_names->checkout_point }}</option>
                                            @endforeach
                                        </select>

                                        @if ($errors->has('checkpoint_name1'))
                                            <span class="help-block">
                                                {{ $errors->first('checkpoint_name1') }}
                                            </span>
                                        @endif

                                        <input type="hidden" value="" name="checkpoint_name" id="val_app" />
                                    </div>

                                    <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3 addremove">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal"
                                            data-bs-target="#add_category">{{ trans('app.Add Category') }}</button>
                                    </div>
                                </div>

                                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                
                                <div
                                    class="row mt-3 parentClass_1 {{ $errors->has('checkpoint') ? ' has-error' : '' }}">
                                    <label
                                        class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end">{{ trans('app.Check Point') }}<label
                                            class="color-danger">&nbsp;&nbsp;*</label></label>
                                    <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                                        <input id="author_email"
                                            placeholder="{{ trans('app.Enter Checkpoint Name') }}"
                                            name="checkpoint[]" maxlength="30" type="text"
                                            class="form-control checkpoint checkpointsData" required="true"
                                            disabled="true" rowid="1">
                                        <span id="checkpointsData-error_1"
                                            class="help-block error-help-block color-danger d-none">{{ trans('app.Start should be alphabets only after supports alphanumeric, space, dot, @, _, and - are allowed.') }}</span>
                                    </div>
                                    <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3 addremove">
                                        <button type="button" id="add_new_check"
                                            class="btn btn-outline-secondary add_field_button"
                                            url="">{{ trans('app.Add Checkpoint') }}</button>
                                    </div>
                                </div>
                                <div class="checkpointname"></div>

                                <div class="row mt-3">
                                    <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 text-center">
                                        <a class="btn btn-primary"
                                            href="{{ URL::previous() }}">{{ trans('app.Cancel') }}</a>
                                        <button type="submit"
                                            class="btn btn-success v_check observationAddSubmitButton">{{ trans('app.Submit') }}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="add_category" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">{{ trans('app.Add New Checkpoint Category') }}</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row form-group">
                        
                            <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                                for="cat">{{ trans('app.Check Point Category') }}<label
                                    class="text-danger">&nbsp;&nbsp;*</label></label>
                            <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8">
                                <input id="cat" placeholder="{{ trans('app.Enter Checkpoint Category Name') }}"
                                    name="category" type="text" class="form-control add_newcat" value=""
                                    maxlength="25" required />
                            </div>
                    </div>
                    <div class="row mt-3 form-group">
                        <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 text-center">
                            <button type="button" class="btn btn-success add_cat">{{ trans('app.Submit') }}</button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                </div>
            </div>
        </div>
    </div>
    <!-- /page content -->


    <!-- Scripts starting -->
    <script>
        $(document).ready(function() {
 
            $('.vehical_name').select2();
            var msg7 = "{{ trans('app.OK') }}"

            $('.v_check').click(function() {
                var vehical_name = $('.vehical_name').val();

                var msg1 = "{{ trans('app.Select Vehicles') }}";
                var msg2 = "{{ trans('app.Please Select Vehicles Name') }}";

                if (vehical_name == null) {
                    swal({  
                        title: msg1,  
                        text: msg2,  
                        icon: 'warning',
                        cancelButtonColor: '#C1C1C1',
                        buttons: {
                            cancel: msg7,
                        },
                        dangerMode: true,
                    });
                    
                    //alert("Please select vehicle name");
                }
            });



            $('body').on('change', '.check_cat', function() {
                var check_cat = $('.check_cat option:selected').text();
                $('#val_app').val(check_cat);
            });

            var max_fields = 20; //maximum input boxes allowed
            var wrapper = $(".checkpointname"); //Fields wrapper
            var add_button = $(".add_field_button"); //Add button ID
            var x = 1; //initlal text box count
            $(add_button).click(function(e) { //on add input button click
                e.preventDefault();
                if (x < max_fields) { //max input box allowed
                    x++;
                    $(wrapper).append('<div class="row mt-3 parentClass_' + x +
                        '"><label class="control-label checkpointtext col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 text-end">{{ trans('app.Check Point') }}<label class="color-danger">&nbsp;&nbsp;*</label></label>' +
                        '<input class="form-control col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5 addcheckpoint checkpointsData checkpointsDataddmore" maxlength="30" id="chek_pt" type="text" placeholder="{{ trans('app.Enter Checkpoint Name') }}" required="true" name="checkpoint[]" rowid="' +
                        x + '"/>' + 
                        '<a href="#" class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3 remove_field"><i class="fa fa-times mt-1"></a></div>'
                    );
                }
            });

            $(wrapper).on("click", ".remove_field", function(e) {
                e.preventDefault();
                $(this).parent('div').remove();
                x--;
            })




            $('.add_cat').click(function() {

                var url = "<?php echo url('/newcategory'); ?>";
                var category = $('.add_newcat').val();
                var vehical_name = $('.vehical_name').val();

                var msg1 = "{{ trans('app.Select Vehicles') }}";
                var msg2 = "{{ trans('app.Please Select Vehicles Name') }}";
                var msg3 = "{{ trans('app.Enter Category Name') }}";
                var msg4 = "{{ trans('app.Please enter category name') }}";
                var msg5 = "{{ trans('app.Error Message') }}";
                var msg6 = "{{ trans('app.Somthing went wrong') }}";
                var msg40 = "{{ trans('app.Alert') }}";
                var msg41 =
                    "{{ trans('app.Start should be alphabets only after supports alphanumeric, space, dot, @, _, and - are allowed.') }}";
                var msg42 = "{{ trans('app.Successfully Submitted') }}";

                if (vehical_name == null || category == '') {
                    if (vehical_name == null) {

                        swal({  
                            title: msg1,  
                            text: msg2,  
                            icon: 'warning',
                            cancelButtonColor: '#C1C1C1',
                            buttons: {
                                cancel: msg7,
                            },
                            dangerMode: true,
                        });
                    } else if (category == '') {

                        swal({  
                            title: msg3,  
                            text: msg4,  
                            icon: 'warning',
                            cancelButtonColor: '#C1C1C1',
                            buttons: {
                                cancel: msg7,
                            },
                            dangerMode: true,
                        });
                    }
                } else if (!category.match(
                        /^[a-zA-Z0-9\u0621-\u064A\u00C0-\u017F\u0600-\u06FF\u0750-\u077F\uFB50-\uFDFF\uFE70-\uFEFF\u2E80-\u2FD5\u3190-\u319f\u3400-\u4DBF\u4E00-\u9FCC\uF900-\uFAAD\u0900-\u097F\s]*$/
                    )) {
                        swal({  
                            title: msg40,  
                            text: msg41,  
                            icon: 'warning',
                            cancelButtonColor: '#C1C1C1',
                            buttons: {
                                cancel: msg7,
                            },
                            dangerMode: true,
                        });
                    
                } else {
                    $.ajax({
                        type: 'GET',
                        url: url,
                        data: {
                            category: category,
                            vehical_name: vehical_name
                        },
                        success: function(response) {
                            $('.category').append("<option value=" + category + " selected>" +
                                category + "</option>");
                            $('#val_app').val(category);
                            $('.add_newcat').val("");


                            $('#add_category').modal('toggle');

                        },
                        error: function() {

                            swal({  
                                title: msg5,  
                                text: msg6,  
                                icon: 'warning',
                                cancelButtonColor: '#C1C1C1',
                                buttons: {
                                    cancel: msg7,
                                },
                                dangerMode: true,
                            });
                        }
                    });
                }

            });

            /*If vehicle name select is empty then checkpoint category and checkpoint both field are disabled, otherwise both field are unables*/
            $('body').on('change', '.vehical_name', function() {

                var vahicleValue = $(this).val();

                if (vahicleValue != null) {
                    $('.check_cat').attr('disabled', false);
                    $('.checkpoint').attr('disabled', false);
                }
            });

            /*Manually using Jquery to make validation for error time make full div danger color alert*/
            $('body').on('keyup', '.checkpointsData', function() {

                var checkpointValue = $(this).val();
                var regexs =
                    /^[a-zA-Z0-9\u0621-\u064A\u00C0-\u017F\u0600-\u06FF\u0750-\u077F\uFB50-\uFDFF\uFE70-\uFEFF\u2E80-\u2FD5\u3190-\u319f\u3400-\u4DBF\u4E00-\u9FCC\uF900-\uFAAD\u0900-\u097F\s]*$/;

                var ids = $(this).attr("rowid");

                if (!checkpointValue.replace(/\s/g, '').length) {
                    $(this).val("");
                } else if (!regexs.test(checkpointValue)) {
                    $(this).val("");
                    $('#checkpointsData-error_' + ids).css({
                        "display": ""
                    });
                    $('.parentClass_' + ids).addClass('has-error');
                } else if (regexs.test(checkpointValue)) {
                    $('#checkpointsData-error_' + ids).css({
                        "display": "none"
                    });
                    $('.parentClass_' + ids).removeClass('has-error');
                }
            });


            /*If any white space then make empty value of these all field*/
            $('body').on('keyup', '.add_newcat', function() {

                var add_newcat = $(this).val();

                if (!add_newcat.replace(/\s/g, '').length) {
                    $(this).val("");
                }
            });

        });
    </script>

@endsection
