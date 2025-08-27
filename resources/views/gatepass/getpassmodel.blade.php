<script language="javascript">
    function PrintElem(el) {

        var restorepage = $('body').html();
        var printcontent = $('#' + el).clone();
        $('body').empty().html(printcontent);
        window.print();
        $('body').html(restorepage);
        window.location.reload();

    }
</script>
</head>

<body>
    <div id="getpassprint" style="margin-left:10px;">

        <div class="row">
            <span class="printimg position-relative">
                <img src="..//public/general_setting/<?php echo $setting->logo_image; ?>" width="230px" height="70px"
                    style="position: absolute; " class="">
            </span>
        </div>
        <div class="row mt-5">
            <h3 class="modal-title text-center mt-3"><?php echo $setting->system_name; ?> </h3>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-6 col-xl-6 col-xxl-6 col-lg-6">
            <div class=""> <?php echo $setting->address; ?></div>
            <div class="">{{ trans('app.Gate Pass No. :') }}
                <?php echo $getpassdata->gatepass_no; ?></div>
        </div>
        <hr />
        <div class="modal-body">
            <table class="table table-bordered" width="100%" border="1" style="border-collapse:collapse;">

                <tbody>
                    <tr>
                        <h3 align="center"><u>{{ trans('app.Gate Pass') }}</u></h3><br>
                    </tr>

                    <tr class="printimg">
                        <td color="white" align="center" class="p-0" colspan="2"><b>
                                <h4 class="mt-2">{{ trans('app.Gate Pass Details') }}</h4>
                            </b></td>
                    </tr>

                    <tr>
                        <td class="cname">{{ trans('app.Name:') }}</td>
                        <td class="cname"> <?php echo $getpassdata->name . ' ' . $getpassdata->lastname; ?></td>
                    </tr>

                    <tr>
                        <td class="cname">{{ trans('app.Jobcard Number:') }}</td>
                        <td class="cname"> <?php echo $getpassdata->jobcard_id; ?></td>
                    </tr>

                    <tr>
                        <td class="cname">{{ trans('app.Vehicle Name:') }}</td>
                        <td class="cname"><?php echo $getpassdata->modelname; ?></td>
                    </tr>

                    <tr>
                        <td class="cname">{{ trans('app.Service Date:') }}</td>
                        <td class="cname"> {{ date(getDateFormat(), strtotime($getpassdata->service_date)) }}</td>
                    </tr>

                    <tr>
                        <td class="cname">{{ trans('app.Vehicle Out Date:') }}</td>
                        <td class="cname">{{ date(getDateFormat(), strtotime($getpassdata->service_out_date)) }}</td>
                    </tr>

                    <tr>
                        <td class="cname"> {{ trans('app.Created On:') }}</td>
                        <td class="cname">{{ date(getDateFormat(), strtotime($getpassdata->created_at)) }}</td>
                    </tr>

                    <tr>
                        <td class="cname">{{ trans('app.Created By:') }}</td>
                        <td class="cname"><?php echo getAssignTo($getpassdata->create_by); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary printbtn" id=""
            onclick="PrintElem('getpassprint')">{{ trans('app.Print') }} </button>
        <a href="" class="prints"><button type="button" data-bs-dismiss="modal"
                class="btn btn-outline-secondary">{{ trans('app.Close') }}</button></a>
    </div>
