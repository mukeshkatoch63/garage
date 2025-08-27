@extends('layouts.app')

@section('content')
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="nav_menu">
                    <nav>
                        <div class="nav toggle">
                            <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp;
                                    {{ trans('app.Profile Setting') }}</span></a>
                        </div>
                        @include('dashboard.profile')
                    </nav>
                </div>
            </div>
        </div>
        @include('success_message.message')
        <div class="x_content">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a href="{!! url('/setting/profile') !!}" class="nav-link active"><span class="visible-xs"></span> <i
                            class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Profile Setting') }}</b></a>
                </li>
            </ul>
        </div>
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_content">
                        <form id="profileEditForm" action="profile/update/{{ $profile->id }}" method="post"
                            enctype="multipart/form-data" class="form-horizontal upperform">

                            <div
                                class="row mt-3 has-feedback {{ $errors->has('firstname') ? ' has-error' : '' }}">
                                <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                                    for="first-name">{{ trans('app.First Name') }} <label
                                        class="color-danger">*</label></label>
                                <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                                    <input type="text" name="firstname" placeholder="{{ trans('app.Enter First Name') }}"
                                        maxlength="50" value="{{ $profile->name }}" class="form-control" required>
                                    @if ($errors->has('firstname'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('firstname') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                            </div>

                            <div
                                class="row has-feedback {{ $errors->has('lastname') ? ' has-error' : '' }} mt-3">
                                <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                                    for="last-name">{{ trans('app.Last Name') }} <label class="color-danger">*</label>
                                </label>
                                <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                                    <input type="text" id="lastname" name="lastname"
                                        placeholder="{{ trans('app.Enter Last Name') }}" maxlength="50"
                                        value="{{ $profile->lastname }}" class="form-control">
                                    @if ($errors->has('lastname'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('lastname') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="col-md-3 col-lg-3  col-xl-3 col-xxl-3 col-sm-6 col-xs-3"></div>
                            </div>

                            <div class="row mt-3 has-feedback">
                                <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end">{{ trans('app.Gender') }} <label
                                        class="color-danger">*</label></label>
                                <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5 gender">

                                    <input type="radio" name="gender" value="0" <?php if ($profile->gender == 1) {
                                        echo 'checked';
                                    } ?> checked>
                                    {{ trans('app.Male') }}

                                    <input type="radio" name="gender" value="1" <?php if ($profile->gender == 2) {
                                        echo 'checked';
                                    } ?>>
                                    {{ trans('app.Female') }}

                                </div>
                                <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3">
                            </div>

                            <div
                                class="row mt-3 {{ $errors->has('dob') ? ' has-error' : '' }}">
                                <label
                                    class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end">{{ trans('app.Date Of Birth') }}</label>
                                <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5 date">
                                    <?php
                                    if ($profile->birth_date != '0000-00-00') {
                                        $dob = date(getDateFormat(), strtotime($profile->birth_date));
                                    } else {
                                        $dob = '';
                                    }
                                    ?>
                                    <input type="text" id="datepicker" class="form-control datepicker1"
                                        placeholder="<?php echo getDatepicker(); ?>" value="{{ $dob; }}" name="dob"
                                        onkeypress="return false;"> 
                                </div>
                                @if ($errors->has('dob'))
                                    <span class="help-block">
                                        <strong style="margin-left:27%;">{{ $errors->first('dob') }}</strong>
                                    </span>
                                @endif
                                <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                            </div>

                            <div
                                class="row mt-3 has-feedback {{ $errors->has('email') ? ' has-error' : '' }}">
                                <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                                    for="Email">{{ trans('app.Email') }} <label class="color-danger">*</label>
                                </label>
                                <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                                    <input type="text" name="email" placeholder="{{ trans('app.Enter Email') }}"
                                        value="{{ $profile->email }}" class="form-control " maxlength="50" required>
                                    @if ($errors->has('email'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                            </div>

                            <div
                                class="row mt-3 has-feedback {{ $errors->has('password') ? ' has-error' : '' }}">
                                <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                                    for="Password">{{ trans('app.New Password') }} </label>
                                <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                                    <input type="password" name="password" placeholder="{{ trans('app.Enter Password') }}"
                                        maxlength="20" class="form-control col-md-7 col-xs-12">
                                    @if ($errors->has('password'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('password') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3">
                            </div>

                            <div
                                class="row mt-3 {{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
                                <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end" for="Password">
                                    {{ trans('app.Confirm Password') }}</label>
                                <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                                    <input type="password" name="password_confirmation"
                                        placeholder="{{ trans('app.Enter Confirm Password') }}" maxlength="20"
                                        class="form-control col-md-7 col-xs-12">
                                    @if ($errors->has('password_confirmation'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('password_confirmation') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                            </div>

                            <div
                                class="row mt-3 has-feedback {{ $errors->has('mobile') ? 'has-error' : '' }}">
                                <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                                    for="mobile">{{ trans('app.Mobile No') }}</label>
                                <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                                    <input type="text" name="mobile"
                                        placeholder="{{ trans('app.Enter Mobile No') }}"
                                        value="{{ $profile->mobile_no }}" min="6" max="16"
                                        class="form-control">
                                    @if ($errors->has('mobile'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('mobile') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                            </div>

                            <div
                                class="row mt-3 has-feedback {{ $errors->has('image') ? 'has-error' : '' }}">
                                <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                                    for="image">{{ trans('app.Image') }}
                                </label>
                                <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                                    <input type="file" id="image" name="image"
                                        class="form-control chooseImage">
                                    @if ($profile->role == 'admin')
                                        <img src="{{ url('public/admin/' . $profile->image) }}" width="50px"
                                            id="imagePreview" height="50px" class="rounded-circle imageHideShow mt-2">
                                    @elseif($profile->role == 'Customer')
                                        <img src="{{ url('public/customer/' . $profile->image) }}" width="50px"
                                            id="imagePreview" height="50px" class="rounded-circle imageHideShow mt-2">
                                    @elseif($profile->role == 'employee')
                                        <img src="{{ url('public/employee/' . $profile->image) }}" width="50px"
                                            id="imagePreview" height="50px" class="rounded-circle imageHideShow mt-2">
                                    @elseif($profile->role == 'supportstaff')
                                        <img src="{{ url('public/supportstaff/' . $profile->image) }}" width="50px"
                                            id="imagePreview" height="50px" class="rounded-circle imageHideShow mt-2">
                                    @elseif($profile->role == 'accountant')
                                        <img src="{{ url('public/accountant/' . $profile->image) }}" width="50px"
                                            id="imagePreview" height="50px" class="rounded-circle imageHideShow mt-2">
                                    @endif
                                    @if ($errors->has('image'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('image') }}</strong>
                                        </span>
                                    @endif

                                </div>
                                <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3 col-xs-3"></div>
                            </div>
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <div class="row mt-3">
                                <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 text-center">
                                    <a class="btn btn-primary"
                                        href="{{ URL::previous() }}">{{ trans('app.Cancel') }}</a>
                                    <button type="submit" class="btn btn-success">{{ trans('app.Update') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /page content -->


    <!-- Scripts starting -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>


    <script>
        $(document).ready(function() {
          $(".datepicker1").datetimepicker({
        format: "<?php echo getDatepicker(); ?>",
        maxDate: new Date(),
        todayBtn:true,
        autoclose: 1,
        minView: 2,
        endDate: new Date(),
        language: "{{ getLangCode() }}",
      });

            /******** For image preview at selected image *******/
            function readUrl(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $('#imagePreview').attr('src', e.target.result);
                    }

                    reader.readAsDataURL(input.files[0]);
                }
            }

            $('body').on('change', '.chooseImage', function() {
                var imageName = $(this).val();
                var imageExtension = /(\.jpg|\.jpeg|\.png)$/i;

                if (imageExtension.test(imageName)) {
                    $('.imageHideShow').css({
                        "display": ""
                    });
                } else {
                    $('.imageHideShow').css({
                        "display": "none"
                    });
                }
            });


            $("#image").change(function() {
                readUrl(this);
                $("#imagePreview").css("display", "block");
            });

        });
    </script>


    <!-- Form field validation -->
    {!! JsValidator::formRequest('App\Http\Requests\StoreProfileSettingEditFormRequest', '#profileEditForm') !!}
    <!-- <script type="text/javascript" src="{{ asset('public/vendor/jsvalidation/js/jsvalidation.js') }}"></script> -->
@endsection
