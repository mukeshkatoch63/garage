@extends('layouts.app')
@section('content')
    <!-- page content -->
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="nav_menu">
                    <nav>
                        <div class="nav toggle">
                            <a id="menu_toggle"><i class="fa fa-bars"> </i><span class="titleup">&nbsp;
                                    {{ trans('app.Settings') }}</span></a>
                        </div>
                        @include('dashboard.profile')
                    </nav>
                </div>
            </div>
            @include('success_message.message')
            <div class="x_content">
                <ul class="nav nav-tabs">
                    @can('generalsetting_view')
                        <li class="nav-item">
                            <a href="{!! url('setting/general_setting/list') !!}" class="nav-link nav-link-not-active"><span
                                    class="visible-xs"></span> <i
                                    class="fa fa-cogs fa-lg">&nbsp;</i><b>{{ trans('app.General Settings') }}</b></a>
                        </li>
                    @endcan
                    @can('timezone_view')
                        <li class="nav-item">
                            <a href="{!! url('setting/timezone/list') !!}" class="nav-link active"><span class="visible-xs"></span><i
                                    class="fa fa-cog i">&nbsp;</i><b>{{ trans('app.Other Settings') }}</b></a>
                        </li>
                    @endcan
                    @can('accessrights_view')
                        <li class="nav-item">
                            <a href="{!! url('setting/accessrights/show') !!}" class="nav-link nav-link-not-active"><span
                                    class="visible-xs"></span><i
                                    class="fa fa-universal-access ">&nbsp;</i><b>{{ trans('app.Access Rights') }}</b></a>
                        </li>
                    @endcan
                    @can('businesshours_view')
                        <li class="nav-item">
                            <a href="{!! url('setting/hours/list') !!}" class="nav-link nav-link-not-active"><span
                                    class="visible-xs"></span><i
                                    class="fa fa-hourglass-end">&nbsp;</i><b>{{ trans('app.Business Hours') }}</b></a>
                        </li>
                    @endcan
                    @can('stripesetting_view')
                        <li class="nav-item">
                            <a href="{!! url('setting/stripe/list') !!}" class="nav-link nav-link-not-active"><span
                                    class="visible-xs"></span><i
                                    class="fa-brands fa-cc-stripe">&nbsp;</i><b>{{ trans('app.Stripe Settings') }}</b></a>
                        </li>
                    @endcan
                    @can('branchsetting_view')
                        <li class="nav-item">
                            <a href="{!! url('branch_setting/list') !!}" class="nav-link nav-link-not-active"><span
                                    class="visible-xs"></span><i
                                    class="fa fa-university">&nbsp;</i><b>{{ trans('app.Branch Setting') }}</b></a>
                        </li>
                    @endcan
                </ul>
            </div>
            <div class="clearfix"></div>
            <div class="row">
                <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                    <div class="x_panel">
                        <div class="x_content">
                            <form id="other_setting_edit_form" method="post" action="{{ url('setting/currancy/store') }}"
                                enctype="multipart/form-data" class="form-horizontal upperform">

                                @can('timezone_view')
                                    <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 space">
                                        <h4><b>{{ trans('app.Timezone') }}</b></h4>
                                        <p class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 ln_solid"></p>
                                    </div>

                                    <div class="row mt-3 has-feedback">
                                        <label
                                            class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                                            for="Country">{{ trans('app.Select Timezone') }} <label
                                                class="color-danger">*</label>
                                        </label>
                                        <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                                            <select class="form-control" name="timezone" required>

                                                <option value="">Please select timezone</option>
                                                @if (!empty($currancy))
                                                    @foreach ($currancy as $currancys)
                                                        <option value="{{ $currancys->timezone }}" <?php if ($user->timezone == $currancys->timezone) {
                                                            echo 'selected';
                                                        } ?>>
                                                            {{ $currancys->timezone }}</option>
                                                    @endforeach
                                                @endif

                                            </select>
                                        </div>
                                        <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3"></div>
                                    </div>
                                @endcan

                                @can('language_view')
                                    <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 space">
                                        <h4><b>{{ trans('app.Language') }}</b></h4>
                                        <p class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 ln_solid"></p>
                                    </div>

                                    <div class="row mt-3 has-feedback">
                                        <label
                                            class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end"
                                            for="Country">{{ trans('app.Select Language') }} <label
                                                class="color-danger">*</label></label>
                                        <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                                            <select class="form-control" name="language">
                                                <option value="en" <?php if ($user->language == 'en') {
                                                    echo 'selected';
                                                } ?>>English/en</option>
                                                <option value="de" <?php if ($user->language == 'de') {
                                                    echo 'selected';
                                                } ?>>Spanish/de</option>
                                                <option value="gr" <?php if ($user->language == 'gr') {
                                                    echo 'selected';
                                                } ?>>Greek/gr</option>
                                                <option value="ar" <?php if ($user->language == 'ar') {
                                                    echo 'selected';
                                                } ?>>Arabic/ar</option>
                                                <option value="ger" <?php if ($user->language == 'ger') {
                                                    echo 'selected';
                                                } ?>>German/ger</option>
                                                <option value="pt" <?php if ($user->language == 'pt') {
                                                    echo 'selected';
                                                } ?>>Portuguese/pt</option>
                                                <option value="fr" <?php if ($user->language == 'fr') {
                                                    echo 'selected';
                                                } ?>>French/fr</option>
                                                <option value="it" <?php if ($user->language == 'it') {
                                                    echo 'selected';
                                                } ?>>Italian/it</option>
                                                <option value="sv" <?php if ($user->language == 'sv') {
                                                    echo 'selected';
                                                } ?>>Swedish/sv</option>
                                                <option value="dt" <?php if ($user->language == 'dt') {
                                                    echo 'selected';
                                                } ?>>Dutch/dt</option>
                                                <option value="hi" <?php if ($user->language == 'hi') {
                                                    echo 'selected';
                                                } ?>>Hindi/hi</option>
                                                <option value="zhcn" <?php if ($user->language == 'zhcn') {
                                                    echo 'selected';
                                                } ?>>Chinese (Simplified)/zhcn
                                                </option>
                                                <option value="id" <?php if ($user->language == 'id') {
                                                    echo 'selected';
                                                } ?>>Indonesian/id</option>
                                                <option value="ja" <?php if ($user->language == 'ja') {
                                                    echo 'selected';
                                                } ?>>Japanees/ja</option>
                                                <option value="cs" <?php if ($user->language == 'cs') {
                                                    echo 'selected';
                                                } ?>>Czech/cs</option>
                                                <option value="pl" <?php if ($user->language == 'pl') {
                                                    echo 'selected';
                                                } ?>>Polish/pl</option>
                                                <option value="fa" <?php if ($user->language == 'fa') {
                                                    echo 'selected';
                                                } ?>>Persian/fa</option>
                                                <option value="ru" <?php if ($user->language == 'ru') {
                                                    echo 'selected';
                                                } ?>>Russian/ru</option>
                                                <option value="th" <?php if ($user->language == 'th') {
                                                    echo 'selected';
                                                } ?>>Thai/th</option>
                                                <option value="tr" <?php if ($user->language == 'tr') {
                                                    echo 'selected';
                                                } ?>>Turkish/tr</option>
                                                <option value="ca" <?php if ($user->language == 'ca') {
                                                    echo 'selected';
                                                } ?>>Catalan/ca</option>
                                                <option value="da" <?php if ($user->language == 'da') {
                                                    echo 'selected';
                                                } ?>>Danish/da</option>
                                                <option value="ro" <?php if ($user->language == 'ro') {
                                                    echo 'selected';
                                                } ?>>Romanian/ro</option>
                                                <option value="vi" <?php if ($user->language == 'vi') {
                                                    echo 'selected';
                                                } ?>>Vietnamese/vi</option>
                                                <option value="et" <?php if ($user->language == 'et') {
                                                    echo 'selected';
                                                } ?>>Estonian/et</option>
                                                <option value="fi" <?php if ($user->language == 'fi') {
                                                    echo 'selected';
                                                } ?>>Finnish/fi</option>
                                                <option value="he" <?php if ($user->language == 'he') {
                                                    echo 'selected';
                                                } ?>>Hebrew (Israel)/he</option>
                                                <option value="hr" <?php if ($user->language == 'hr') {
                                                    echo 'selected';
                                                } ?>>Croatian/hr</option>
                                                <option value="hu" <?php if ($user->language == 'hu') {
                                                    echo 'selected';
                                                } ?>>Hungarian/hu</option>
                                                <option value="lt" <?php if ($user->language == 'lt') {
                                                    echo 'selected';
                                                } ?>>Lithuanian/lt</option>
                                                <option value="no" <?php if ($user->language == 'no') {
                                                    echo 'selected';
                                                } ?>>Norwegian/no</option>
                                                <option value="gu" <?php if ($user->language == 'gu') {
                                                    echo 'selected';
                                                } ?>>Gujarati/gu</option>
                                                <option value="mr" <?php if ($user->language == 'mr') {
                                                    echo 'selected';
                                                } ?>>Marathi/mr</option>
                                                <option value="ta" <?php if ($user->language == 'ta') {
                                                    echo 'selected';
                                                } ?>>Tamil/Ta</option>
                                                <option value="te" <?php if ($user->language == 'te') {
                                                    echo 'selected';
                                                } ?>>Telugu/Te</option>
                                                <option value="bn" <?php if ($user->language == 'bn') {
                                                    echo 'selected';
                                                } ?>>Bangali/bn</option>
                                                <option value="ur" <?php if ($user->language == 'ur') {
                                                    echo 'selected';
                                                } ?>>urdu/ur</option>
                                                <option value="or" <?php if ($user->language == 'or') {
                                                    echo 'selected';
                                                } ?>>Odia/or</option>
                                                <option value="ps" <?php if ($user->language == 'ps') {
                                                    echo 'selected';
                                                } ?>>Pushto/ps</option>
                                                <option value="hy" <?php if ($user->language == 'hy') {
                                                    echo 'selected';
                                                } ?>>Armenian/hy</option>
                                                <option value="sl" <?php if ($user->language == 'sl') {
                                                    echo 'selected';
                                                } ?>>Slovenia/sl</option>
                                                <option value="az" <?php if ($user->language == 'az') {
                                                    echo 'selected';
                                                } ?>>Azerbaijani/az</option>
                                                <option value="ht" <?php if ($user->language == 'ht') {
                                                    echo 'selected';
                                                } ?>>Haitian creole/ht</option>
                                                <option value="be" <?php if ($user->language == 'be') {
                                                    echo 'selected';
                                                } ?>>Belarusian/be</option>
                                                <option value="bn" <?php if ($user->language == 'bn') {
                                                    echo 'selected';
                                                } ?>>Bangali/bn</option>
                                                <option value="bs" <?php if ($user->language == 'bs') {
                                                    echo 'selected';
                                                } ?>>Bosnian/bs</option>
                                                <option value="khm" <?php if ($user->language == 'khm') {
                                                    echo 'selected';
                                                } ?>>Khmer/khm</option>
                                                <option value="kn" <?php if ($user->language == 'kn') {
                                                    echo 'selected';
                                                } ?>>Kannada/kn</option>
                                                <option value="ml" <?php if ($user->language == 'ml') {
                                                    echo 'selected';
                                                } ?>>Malyalam/ml</option>
                                                <option value="ne" <?php if ($user->language == 'ne') {
                                                    echo 'selected';
                                                } ?>>Nepali/ne</option>
                                                <option value="qu" <?php if ($user->language == 'qu') {
                                                    echo 'selected';
                                                } ?>>Quechua/qu</option>
                                                <option value="sq" <?php if ($user->language == 'sq') {
                                                    echo 'selected';
                                                } ?>>Albanian/sq</option>
                                                <option value="sr" <?php if ($user->language == 'sr') {
                                                    echo 'selected';
                                                } ?>>Serbian/sr</option>
                                                <option value="sw" <?php if ($user->language == 'sw') {
                                                    echo 'selected';
                                                } ?>>Swahili/sw</option>
                                                <option value="yo" <?php if ($user->language == 'yo') {
                                                    echo 'selected';
                                                } ?>>Yoruba/yo</option>
                                                <option value="lb" <?php if ($user->language == 'lb') {
                                                    echo 'selected';
                                                } ?>>Luxermbourgish/lb</option>
                                                <option value="ga" <?php if ($user->language == 'ga') {
                                                    echo 'selected';
                                                } ?>>Irish/ga</option>
                                                <option value="is" <?php if ($user->language == 'is') {
                                                    echo 'selected';
                                                } ?>>Icelandic/is</option>
                                                <option value="fy" <?php if ($user->language == 'fy') {
                                                    echo 'selected';
                                                } ?>>Frisian/fy</option>
                                                <option value="sm" <?php if ($user->language == 'sm') {
                                                    echo 'selected';
                                                } ?>>Samoan/sm</option>
                                                <option value="cy" <?php if ($user->language == 'cy') {
                                                    echo 'selected';
                                                } ?>>Welsh/cy</option>
                                                <option value="gd" <?php if ($user->language == 'gd') {
                                                    echo 'selected';
                                                } ?>>Scots Gaelic/gd</option>
                                                <option value="mt" <?php if ($user->language == 'mt') {
                                                    echo 'selected';
                                                } ?>>Maltese/mt</option>
                                                <option value="es" <?php if ($user->language == 'es') {
                                                    echo 'selected';
                                                } ?>>Castilian/es</option>
                                                <option value="gl" <?php if ($user->language == 'gl') {
                                                    echo 'selected';
                                                } ?>>Galician/gl</option>
                                                <option value="uk" <?php if ($user->language == 'uk') {
                                                    echo 'selected';
                                                } ?>>ukrainian/uk</option>
                                                <option value="sk" <?php if ($user->language == 'sk') {
                                                    echo 'selected';
                                                } ?>>Slovak/sk</option>
                                                <option value="lv" <?php if ($user->language == 'lv') {
                                                    echo 'selected';
                                                } ?>>Latvian/lv</option>
                                                <option value="so" <?php if ($user->language == 'so') {
                                                    echo 'selected';
                                                } ?>>Somali/so</option>
                                                <option value="pa" <?php if ($user->language == 'pa') {
                                                    echo 'selected';
                                                } ?>>Punjabi/pa</option>
                                                <option value="sd" <?php if ($user->language == 'sd') {
                                                    echo 'selected';
                                                } ?>>Sindhi/sd</option>
                                                <option value="kmr" <?php if ($user->language == 'kmr') {
                                                    echo 'selected';
                                                } ?>>Kurdish/kmr</option>
                                                <option value="kk" <?php if ($user->language == 'kk') {
                                                    echo 'selected';
                                                } ?>>Kazak/kk</option>
                                                <option value="ko" <?php if ($user->language == 'ko') {
                                                    echo 'selected';
                                                } ?>>Korean/ko</option>
                                                <option value="ky" <?php if ($user->language == 'ky') {
                                                    echo 'selected';
                                                } ?>>Kyrgyz/ky</option>
                                                <option value="st" <?php if ($user->language == 'st') {
                                                    echo 'selected';
                                                } ?>>Sesotho/st</option>
                                                <option value="mk" <?php if ($user->language == 'mk') {
                                                    echo 'selected';
                                                } ?>>Macedonian/mk</option>
                                                <option value="mg" <?php if ($user->language == 'mg') {
                                                    echo 'selected';
                                                } ?>>Malagasy/mg</option>
                                                <option value="ny" <?php if ($user->language == 'ny') {
                                                    echo 'selected';
                                                } ?>>Chichewa/ny</option>
                                                <option value="ms" <?php if ($user->language == 'ms') {
                                                    echo 'selected';
                                                } ?>>Malay/ms</option>
                                                <option value="mn" <?php if ($user->language == 'mn') {
                                                    echo 'selected';
                                                } ?>>Mongolian/mn</option>
                                                <option value="af" <?php if ($user->language == 'af') {
                                                    echo 'selected';
                                                } ?>>Afrikaans/af</option>
                                                <option value="rw" <?php if ($user->language == 'rw') {
                                                    echo 'selected';
                                                } ?>>Kinyarwanda/rw</option>
                                                <option value="fil" <?php if ($user->language == 'fil') {
                                                    echo 'selected';
                                                } ?>>Filipino/fil</option>
                                                <option value="xh" <?php if ($user->language == 'xh') {
                                                    echo 'selected';
                                                } ?>>Xhosa/xh</option>
                                                <option value="nl" <?php if ($user->language == 'nl') {
                                                    echo 'selected';
                                                } ?>>Suriname/nl</option>
                                                <option value="cmn" <?php if ($user->language == 'cmn') {
                                                    echo 'selected';
                                                } ?>>Chinese (Mandarin)/cmn</option>
                                                <option value="tg" <?php if ($user->language == 'tg') {
                                                    echo 'selected';
                                                } ?>>Tajik/tg</option>
                                                <option value="tk" <?php if ($user->language == 'tk') {
                                                    echo 'selected';
                                                } ?>>Turkmen/tk</option>
                                                <option value="zu" <?php if ($user->language == 'zu') {
                                                    echo 'selected';
                                                } ?>>Zulu/zu</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3"></div>
                                    </div>
                                @endcan

                                <!-- Date and Currency Start -->
                                @can('dateformat_view')
                                    <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 space">
                                        <h4><b>{{ trans('app.Date Format') }}</b></h4>
                                        <p class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 ln_solid"></p>
                                    </div>

                                    <div class="row mt-3 has-feedback">
                                        <label
                                            class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end">{{ trans('app.Select Date Format') }}
                                            <label class="color-danger">*</label>
                                        </label>
                                        <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                                            <select class="form-control" name="dateformat" required>
                                                <option value="">{{ trans('app.Select Date Format') }}</option>
                                                <option value="Y-m-d" <?php if ($tbl_settings->date_format == 'Y-m-d') {
                                                    echo 'selected';
                                                } ?>><?php echo 'yyyy-mm-dd'; ?></option>
                                                <option value="m-d-Y" <?php if ($tbl_settings->date_format == 'm-d-Y') {
                                                    echo 'selected';
                                                } ?>><?php echo 'mm-dd-yyyy'; ?></option>
                                                <option value="d-m-Y" <?php if ($tbl_settings->date_format == 'd-m-Y') {
                                                    echo 'selected';
                                                } ?>><?php echo 'dd-mm-yyyy'; ?></option>
                                                <!-- <option value="M-d-Y" <?php if ($tbl_settings->date_format == 'M-d-Y') {
                                                    echo 'selected';
                                                } ?>><?php echo 'MM-dd-yyyy'; ?></option> -->
                                            </select>
                                        </div>
                                        <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3"></div>
                                    </div>
                                @endcan

                                @can('currency_view')
                                    <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 space">
                                        <h4><b>{{ trans('app.Currency') }}</b></h4>
                                        <p class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 ln_solid"></p>
                                    </div>
                                        <div class="row mt-3 has-feedback">
                                            <label
                                                class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4 checkpointtext text-end">{{ trans('app.Select Currency') }}
                                                <label class="color-danger">*</label>
                                            </label>
                                            <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                                                <select class="form-control" name="Currency" required>
                                                    <option value="">{{ trans('app.Select Currency') }}</option>
                                                    @if (!empty($currencies))
                                                        @foreach ($currencies as $currancyss)
                                                            <option value="{{ $currancyss->id }}" <?php if ($currancyss->id == $tbl_settings->currancy) {
                                                                echo 'selected';
                                                            } ?>>
                                                                {{ $currancyss->country }} - {{ $currancyss->currency }} -
                                                                {{ $currancyss->code }} - {{ $currancyss->symbol }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-3"></div>
                                        </div>
                                @endcan
                                <!-- Date and Currency End -->
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                @canany(['timezone_edit', 'language_edit', 'dateformat_edit', 'currency_edit'])
                                    <div class="row mt-3 space">
                                        <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 text-center">
                                            <a class="btn btn-primary"
                                                href="{{ URL::previous() }}">{{ trans('app.Cancel') }}</a>
                                            <button type="submit"
                                                class="btn btn-success btn_success_margin">{{ trans('app.Update') }}</button>
                                        </div>
                                    </div>
                                @endcanany
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page content end -->

    <script type="text/javascript" src="https://code.jquery.com/jquery-2.1.4.min.js"></script>


    <!-- Form field validation -->
    {!! JsValidator::formRequest('App\Http\Requests\StoreOtherSettingEditFormRequest', '#other_setting_edit_form') !!}
    <script type="text/javascript" src="{{ asset('public/vendor/jsvalidation/js/jsvalidation.js') }}"></script>


@endsection
