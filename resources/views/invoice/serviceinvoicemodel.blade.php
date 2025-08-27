<html>

<head>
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
    <script src="{{ URL::asset('vendors/datatables.net/media/js/jquery.dataTables.min.js') }}"></script>

</head>

<body>
    <div id="sales_print">

        <div class="modal-header">
            <h4 id="myLargeModalLabel" class="modal-title">{{ trans('app.Invoice') }}</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <table border="0">
                <tbody>
                    <tr>
                        <td align="right" style="font-size: 14px;">
                            <?php $nowdate = date('y-m-d'); ?>
                            <strong>{{ trans('app.Date') }} : </strong><?php echo date(getDateFormat(), strtotime($nowdate)); ?>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="row">
                <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                    <h3 class="text-center"><?php echo $logo->system_name; ?></h3>
                </div>
                <div class="col-md-7 col-lg-7 col-xl-7 col-xxl-7 col-sm-7 col-xs-7">

                    <div class="col-md-7 col-lg-7 col-xl-7 col-xxl-7 col-sm-7 col-xs-7 printimg position-relative">
                        <img src="{{ URL('public/vehicle/service.png') }}" style="width: 250px; height: 90px;">
                        <img src="{{ url::asset('public/general_setting/' . $logo->logo_image) }}" width="230px"
                            height="70px" class="invoiceviewlogoimage">
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6">
                        <p style="font-size: 14px;">
                            <?php
                            echo $logo->address . ' ';
                            echo '<br>' . getCityName($logo->city_id);
                            echo ', ' . getStateName($logo->state_id);
                            echo ', ' . getCountryName($logo->country_id);
                            echo '<br>' . $logo->email;
                            echo '<br>' . $logo->phone_number;
                            if ($taxName !== null && $taxNumber !== null) {
                                echo '<br> ' . $taxName . ':- ' . $taxNumber;
                            }
                            ?>
                        </p>
                    </div>
                </div>
                <div class="table-responsive col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5">
                    <table class="table">
                        <tr>
                            <td>{{ trans('app.Name:') }}</td>
                            <td><?php echo getCustomerName($tbl_services->customer_id); ?></td>
                        </tr>
                        <tr>
                            <td>{{ trans('app.Address:') }}</td>
                            <td><?php echo $customer->address;
                            echo ', ';
                            echo getCityName("$customer->city_id") != null ? getCityName("$customer->city_id") . ', ' : ''; ?><?php echo getStateName("$customer->state_id,");
                            echo ', ';
                            echo getCountryName($customer->country_id); ?></td>
                        </tr>
                        <tr>
                            <td>{{ trans('app.Contact:') }}</td>
                            <td><?php echo "$customer->mobile_no"; ?></td>
                        </tr>
                        <tr>
                            <td>{{ trans('app.Email :') }}</td>
                            <td><?php echo "$customer->email"; ?></td>
                        </tr>
                        <tr>
                            <td>{{ trans('app.Invoice') }}</td>
                            <td><?php echo getInvoiceNumbersForServiceInvoice($tbl_services->job_no); ?></td>
                        </tr>
                        <tr>
                            <td>{{ trans('app.Status') }}</td>
                            <td>
                                <?php if ($invoice->payment_status == 0) {
                                    echo trans('app.UnPaid');
                                } elseif ($invoice->payment_status == 1) {
                                    echo trans('app.Half Paid');
                                } elseif ($invoice->payment_status == 2) {
                                    echo trans('app.Full Paid');
                                } else {
                                    echo trans('app.UnPaid');
                                }
                                ?>
                            </td>
                        </tr>
                        <?php
                        if($service_tax !== null) {
                        ?>
                        <tr>
                            <td>{{ trans('app.Date') }}</td>
                            <td><?php echo date(getDateFormat(), strtotime($service_tax->date)); ?></td>
                        </tr>
                        <?php
                        }
                         ?>

                    </table>
                </div>
                <hr />
                <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                    <table class="table table-bordered " border="1" style="border-collapse:collapse;"
                        width="100%">
                        <thead>
                            <tr>
                                <th class="cname text-center">{{ trans('app.Jobcard Number') }}</th>
                                <th class="cname text-center">{{ trans('app.Coupon Number') }}</th>
                                <th class="cname text-center">{{ trans('app.Vehicle Name') }}</th>
                                <th class="cname text-center">{{ trans('app.Number Plate') }}</th>
                                <th class="cname text-center">{{ trans('app.In Date') }}</th>
                                <th class="cname text-center" style="width: 230px; border-right-width: 1px;">
                                    {{ trans('app.Out Date') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="cname text-center"><?php echo "$tbl_services->job_no"; ?></td>
                                <td class="cname text-center"><?php if (!empty($job->coupan_no)) {
                                    echo $job->coupan_no;
                                } else {
                                    echo trans('app.Paid Service');
                                } ?></td>
                                <td class="cname text-center"><?php if (!empty($job->vehicle_id)) {
                                    echo getVehicleName($job->vehicle_id);
                                } ?></td>
                                <td class="cname text-center"><?php if (!empty($job)) {
                                    echo getVehicleNumberPlate($job->vehicle_id);
                                } ?></td>
                                <td class="cname text-center"><?php if (!empty($job)) {
                                    echo date(getDateFormat(), strtotime($job->in_date));
                                } ?> </td>
                                <td class="cname text-center" style="width: 230px; border-right-width: 1px;">
                                    <?php if (!empty($job)) {
                                        echo date(getDateFormat(), strtotime($job->out_date));
                                    } ?> </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                    <table class="table table-bordered" border="1" style="border-collapse:collapse;" width="100%">
                        <thead>
                            <tr>
                                <th class="cname text-center">{{ trans('app.Assigned To') }}</th>
                                <th class="cname text-center">{{ trans('app.Repair Category') }}</th>
                                <th class="cname text-center">{{ trans('app.Service Type') }}</th>
                                <th class="cname text-center" style="width: 230px; border-right-width: 1px;">
                                    {{ trans('app.Details') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="cname text-center"><?php echo getAssignedName($tbl_services->assign_to); ?> </td>
                                <td class="cname text-center"><?php echo ucwords($tbl_services->service_category); ?> </td>
                                <td class="cname text-center"><?php echo ucwords($tbl_services->service_type); ?> </td>
                                <td class="cname text-center" style="width: 230px; border-right-width: 1px;">
                                    <?php echo $tbl_services->detail; ?> </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- For Custom Field Of Customer Module (User table)-->
                @if (!empty($tbl_custom_fields_customers))
                    <br />
                    <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                        <table class="table table-bordered" border="1" width="100%"
                            style="border-collapse:collapse;">
                            <tr class="printimg">
                                <td class="cname"><b>{{ trans('app.CUSTOMER OTHER DETAILS') }}</b></td>
                            </tr>
                        </table>
                    </div>
                    <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                        <table class="table table-bordered" border="1" style="border-collapse:collapse;"
                            width="100%">
                            @foreach ($tbl_custom_fields_customers as $tbl_custom_fields_customer)
                                <?php
                                $tbl_custom = $tbl_custom_fields_customer->id;
                                $userid = $tbl_services->customer_id;
                                
                                $datavalue = getCustomData($tbl_custom, $userid);
                                ?>

                                @if ($tbl_custom_fields_customer->type == 'radio')
                                    @if ($datavalue != '')
                                        <?php
                                        $radio_selected_value = getRadioSelectedValue($tbl_custom_fields_customer->id, $datavalue);
                                        ?>
                                        <tr>
                                            <th class="text-center">{{ $tbl_custom_fields_customer->label }} :</th>
                                            <td class="text-center cname">{{ $radio_selected_value }}</td>
                                        </tr>
                                    @else
                                        <tr>
                                            <th class="text-center">
                                                {{ $tbl_custom_fields_customer->label }} :
                                                </td>
                                            <td class="text-center cname">
                                                {{ trans('app.Data not available') }}
                                            </td>
                                        </tr>
                                    @endif
                                @else
                                    @if ($datavalue != null)
                                        <tr>
                                            <th class="text-center">{{ $tbl_custom_fields_customer->label }} :</th>
                                            <td class="text-center cname">{{ $datavalue }}</td>
                                        </tr>
                                    @else
                                        <tr>
                                            <th class="text-center">{{ $tbl_custom_fields_customer->label }} :</td>
                                            <td class="text-center cname">{{ trans('app.Data not available') }}</td>
                                        </tr>
                                    @endif
                                @endif
                            @endforeach
                        </table>
                    </div>
                @endif
                <!-- For Custom Field End Customer Module (User table)-->

                <br />
                <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                    <table class="table table-bordered" border="1" width="100%" style="border-collapse:collapse;">
                        <tr class="printimg">
                            <td class="cname" style="font-size: 14px;"><B>{{ trans('app.SERVICE CHARGES') }}</B>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                    <table class="table table-bordered adddatatable" width="100%" border="1"
                        style="border-collapse:collapse;">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">{{ trans('app.Category') }}</th>
                                <th class="text-center">{{ trans('app.Observation Point') }}</th>
                                <th class="text-center">{{ trans('app.Product Name') }}</th>
                                <th class="text-center">{{ trans('app.Price') }} (<?php echo getCurrencySymbols(); ?>)</th>
                                <th class="text-center">{{ trans('app.Quantity') }} </th>
                                <th class="text-center" style="width: 230px; border-right-width: 1px;">
                                    {{ trans('app.Total Price') }} (<?php echo getCurrencySymbols(); ?>) </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                              $total1=0;
                              $i = 1 ;
                              // echo $service_pro[];
                              // Log::debug($service_pro);
                              if($service_pro === []) {
                                ?>
                            <tr>
                                <td class="cname text-center" colspan="7">
                                    {{ trans('app.No data available in table.') }}</td>
                            </tr>
                            <?php
                              }
                              else{
                              foreach($service_pro as $service_pros)
                              { ?>
                            <tr>
                                <td class="text-center cname"><?php echo $i++; ?></td>
                                <td class="text-center cname"> <?php echo $service_pros->category; ?></td>
                                <td class="text-center cname"> <?php echo $service_pros->obs_point; ?></td>
                                <td class="text-center cname"> <?php echo getProduct($service_pros->product_id); ?></td>
                                <td class="text-center cname"> <?php echo number_format($service_pros->price, 2); ?></td>
                                <td class="text-center cname"><?php echo $service_pros->quantity; ?></td>
                                <td class="text-center cname" style="width: 230px; border-right-width: 1px;">
                                    <?php echo number_format($service_pros->total_price, 2); ?></td>
                                <?php $total1 += $service_pros->total_price; ?>
                            </tr>
                            <?php }}
                              ?>
                        </tbody>
                    </table>
                </div>
                <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                    <table class="table table-bordered" border="1" style="border-collapse:collapse;"
                        width="100%">
                        <tr class="printimg">
                            <td class="cname" style="font-size: 14px;">
                                <b>{{ trans('app.OTHER SERVICE CHARGES') }}</b>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                    <table class="table table-bordered adddatatable" border="1" style="border-collapse:collapse;"
                        width="100%">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">{{ trans('app.Charge for') }}</th>
                                <th class="text-center">{{ trans('app.Product Name') }}</th>
                                <th class="text-center">{{ trans('app.Price') }} (<?php echo getCurrencySymbols(); ?>)</th>
                                <th class="text-center" style="width: 230px; border-right-width: 1px;">
                                    {{ trans('app.Total Price') }} (<?php echo getCurrencySymbols(); ?>) </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                              $total2=0;
                              $i = 1 ;
                              if($service_pro2 == []) {
                                ?>
                            <tr>
                                <td class="cname text-center" colspan="5">
                                    {{ trans('app.No data available in table.') }}</td>
                            </tr>
                            <?php
                              }
                              foreach($service_pro2 as $service_pros)
                              { ?>
                            <tr>
                                <td class="text-center cname"><?php echo $i++; ?></td>
                                <td class="text-center cname">{{ trans('app.Other Charges') }}</td>
                                <td class="text-center cname"><?php echo $service_pros->comment; ?></td>
                                <td class="text-center cname"><?php echo number_format((float) $service_pros->total_price, 2); ?></td>
                                <td class="text-center cname" style="width: 230px; border-right-width: 1px;">
                                    <?php echo number_format((float) $service_pros->total_price, 2); ?></td>
                                <?php $total2 += $service_pros->total_price; ?>
                            </tr>
                            <?php }
                              ?>
                        </tbody>
                    </table>
                </div>

                <!-- MOT Test Service Charge Details Start -->
                <?php  
   
                     $mot_status = $tbl_services->mot_status;
                     $total3=0;
                              
                     if ($mot_status == 1) 
                     {
                     
                  ?>
                <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                    <table class="table table-bordered" border="1" style="border-collapse:collapse;"
                        width="100%">
                        <tr class="printimg">
                            <td class="cname" style="font-size: 14px;">
                                <b>{{ trans('app.MOT TEST SERVICE CHARGE') }}</b>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                    <table class="table table-bordered adddatatable" border="1" style="border-collapse:collapse;"
                        width="100%">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">{{ trans('app.MOT Charge Detail') }}</th>
                                <th class="text-center">{{ trans('app.MOT Test') }}</th>
                                <th class="text-center">{{ trans('app.Price') }} (<?php echo getCurrencySymbols(); ?>)</th>
                                <th class="text-center" style="width: 230px; border-right-width: 1px;">
                                    {{ trans('app.Total Price') }} (<?php echo getCurrencySymbols(); ?>)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center cname">1</td>
                                <td class="text-center cname">{{ trans('app.MOT Testing Charges') }}</td>
                                <td class="text-center cname">{{ trans('app.Completed') }}</td>
                                <td class="text-center cname"><?php echo number_format((float) 0, 2); ?></td>
                                <td class="text-center cname" style="width: 230px; border-right-width: 1px;">
                                    <?php echo number_format((float) 0, 2); ?></td>
                                <?php $total3 += 0; ?>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <?php
                     } 
                  ?>
                <!-- MOT Test Service Charge Details Ebd -->

                <!-- Washbay Service Charge Details Start -->
                <?php                    
                     $total4 = 0;
                              
                     if ($washbay_data != null)
                     {                  
                  ?>
                <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                    <table class="table table-bordered" border="1" style="border-collapse:collapse;"
                        width="100%">
                        <tr class="printimg">
                            <td class="cname" style="font-size: 14px;">
                                <b>{{ trans('app.WASH BAY SERVICE CHARGE') }}</b>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                    <table class="table table-bordered adddatatable" border="1" style="border-collapse:collapse;"
                        width="100%">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">{{ trans('app.Charge for') }}</th>
                                <th class="text-center">{{ trans('app.Price') }} (<?php echo getCurrencySymbols(); ?>)</th>
                                <th class="text-center" style="width: 230px; border-right-width: 1px;">
                                    {{ trans('app.Total Price') }} (<?php echo getCurrencySymbols(); ?>) </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center cname">1</td>
                                <td class="text-center cname">{{ trans('app.Wash Bay Service') }}</td>
                                <td class="text-center cname"><?php echo number_format((float) $washbay_data->price, 2); ?></td>
                                <td class="text-center cname" style="width: 230px; border-right-width: 1px;">
                                    <?php echo number_format((float) $washbay_data->price, 2); ?></td>
                                <?php $total4 += $washbay_data->price; ?>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <?php
                     } 
                  ?>
                <!-- Washbay Service Charge Details End -->

                <!-- For Custom Field Of Invoice Module-->
                @if (!empty($tbl_custom_fields_invoice))
                    <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                        <table class="table table-bordered" border="1" style="border-collapse:collapse;"
                            width="100%">
                            <tr class="printimg">
                                <td class="cname" style="font-size: 14px;">
                                    <b>{{ trans('app.OTHER INFORMATION OF INVOICE') }}</b>
                                </td>
                            </tr>
                        </table>
                    </div>
                    @if(!empty($tbl_custom_fields))
                    <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                        <table class="table table-bordered adddatatable" border="1"
                            style="border-collapse:collapse;" width="100%">
                            @foreach ($tbl_custom_fields_invoice as $tbl_custom_fields_invoices)
                                <?php
                                $tbl_custom = $tbl_custom_fields_invoices->id;
                                $userid = $service_tax->id;
                                
                                $datavalue = getCustomDataInvoice($tbl_custom, $userid);
                                ?>

                                @if ($tbl_custom_fields_invoices->type == 'radio')
                                    @if ($datavalue != '')
                                        <?php
                                        $radio_selected_value = getRadioSelectedValue($tbl_custom_fields_invoices->id, $datavalue);
                                        ?>

                                        <tr>
                                            <th class="text-center">{{ $tbl_custom_fields_invoices->label }} :</th>
                                            <td class="text-center cname">{{ $radio_selected_value }}</td>
                                        </tr>
                                    @else
                                        <tr>
                                            <th class="text-center">{{ $tbl_custom_fields_invoices->label }} :</td>
                                            <td class="text-center cname">{{ trans('app.Data not available') }}</td>
                                        </tr>
                                    @endif
                                @else
                                    @if ($datavalue != null)
                                        <tr>
                                            <th class="text-center">{{ $tbl_custom_fields_invoices->label }} :</th>
                                            <td class="text-center cname">{{ $datavalue }}</td>
                                        </tr>
                                    @else
                                        <tr>
                                            <th class="text-center">{{ $tbl_custom_fields_invoices->label }} :</td>
                                            <td class="text-center cname">{{ trans('app.Data not available') }}</td>
                                        </tr>
                                    @endif
                                @endif
                            @endforeach
                        </table>
                    </div>
                    @endif
                @endif
                <!-- For Custom Field End -->

                <!-- For Custom Field Of Service Module-->
                @if (!empty($tbl_custom_fields_service))
                    <br>
                    <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                        <table class="table table-bordered" border="1" style="border-collapse:collapse;"
                            width="100%">
                            <tr class="printimg">
                                <td class="cname"><b>{{ trans('app.OTHER INFORMATION OF SERVICE') }}</b></td>
                            </tr>
                        </table>
                    </div>
                    <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                        <table class="table table-bordered adddatatable" border="1"
                            style="border-collapse:collapse;" width="100%">
                            @foreach ($tbl_custom_fields_service as $tbl_custom_fields_services)
                                <?php
                                $tbl_custom = $tbl_custom_fields_services->id;
                                $userid = $tbl_services->id;
                                
                                $datavalue = getCustomDataService($tbl_custom, $userid);
                                ?>
                                @if ($tbl_custom_fields_services->type == 'radio')
                                    @if ($datavalue != '')
                                        <?php
                                        $radio_selected_value = getRadioSelectedValue($tbl_custom_fields_services->id, $datavalue);
                                        ?>

                                        <tr>
                                            <th class="text-center">{{ $tbl_custom_fields_services->label }} :</th>
                                            <td class="text-center cname">{{ $radio_selected_value }}</td>
                                        </tr>
                                    @else
                                        <tr>
                                            <th class="text-center">{{ $tbl_custom_fields_services->label }} :</td>
                                            <td class="text-center cname">{{ trans('app.Data not available') }}</td>
                                        </tr>
                                    @endif
                                @else
                                    @if ($datavalue != null)
                                        <tr>
                                            <th class="text-center">{{ $tbl_custom_fields_services->label }} :</th>
                                            <td class="text-center cname">{{ $datavalue }}</td>
                                        </tr>
                                    @else
                                        <tr>
                                            <th class="text-center">{{ $tbl_custom_fields_services->label }} :</td>
                                            <td class="text-center cname">{{ trans('app.Data not available') }}</td>
                                        </tr>
                                    @endif
                                @endif
                            @endforeach
                        </table>
                    </div>
                @endif
                <!-- For Custom Field End -->

                <hr>
                <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                    <table class="table table-bordered" style="border-collapse:collapse;" width="100%">
                        <tr>
                            <td class="text-center cname" style="font-size: 14px;">
                                <b>{{ trans('app.Fix Service Charge') }}<b>
                            </td>
                            <td class="text-center cname" style="font-size: 14px;"><?php $fix = $tbl_services->charge;
                            if (!empty($fix)) {
                                echo number_format($fix, 2);
                            } else {
                                echo 'Free Service';
                            } ?></td>
                        </tr>
                        <tr>
                            <td class="text-right cname" style="font-size: 14px;">
                                <b>{{ trans('app.Total Service Amount') }} (<?php echo getCurrencySymbols(); ?>) :</b>
                            </td>
                            <td class="text-center cname" style="font-size: 14px;"><b><?php $total_amt = $total1 + $total2 + $total3 + $total4 + $fix;
                            echo number_format($total_amt, 2); ?></b></td>
                        </tr>
                        <?php
                    if(!empty($service_tax->discount)) {
                        ?>
                        <tr>
                            <td class="text-right cname" style="font-size: 14px;"><b>{{ trans('app.Discount') }}
                                    (<?php echo $dis = $service_tax->discount . '%'; ?>) :</b></td>
                            <td class="text-center cname" style="font-size: 14px;"><b><?php $dis = $service_tax->discount;
                            $discount = ($total_amt * $dis) / 100;
                            echo number_format($discount, 2); ?></b></td>
                        </tr>
                        <?php
                    }
                     ?>

                        <tr>
                            <td class="text-right cname" style="font-size: 14px;"><b>{{ trans('app.Total') }}
                                    (<?php echo getCurrencySymbols(); ?>) :</b></td>
                            <td class="text-center cname" style="font-size: 14px;">
                                <b><?php $after_dis_total = ($discount != null && $discount != 'null')?$total_amt - $discount:$total_amt;
                                    echo number_format($after_dis_total, 2); ?></b>
                            </td>
                        </tr>
                        <?php 
                           if(!empty($service_taxes))
                           {
                              $all_taxes = 0;
                              $total_tax = 0;
                              $taxName = null;
                              foreach($service_taxes as $ser_tax)
                              {
                                $taxes_to_count = explode(" ", $ser_tax);
                                 if (substr_count($ser_tax, ' ') > 1) {
                                  $taxNumberArray = explode(" ", $ser_tax);
                                  $all_taxes = $after_dis_total*$taxNumberArray[2]/100;  
                                  $taxName = $taxNumberArray[0] ." ". $taxNumberArray[1];
                                } else {
                                  $taxName = $ser_tax;
                                }
                                 
                           ?>
                        <tr>
                            <td class="text-right cname" style="font-size: 14px;"><b><?php echo $taxName; ?> (%) :</b>
                            </td>
                            <td class="text-center cname" style="font-size: 14px;"><b><?php 
                            if($service_taxes !== null) {

                                $all_taxes;
                                echo number_format($all_taxes, 2); 
                            }?></b></td>
                        </tr>
                        <?php $final_grand_total = 0; ?>
                        <?php 
                           }
                           
                           $final_grand_total = $after_dis_total+$all_taxes;
                           }
                           else{
                           $final_grand_total = $after_dis_total;
                           }
                           ?>
                        <tr>
                            <td class="text-right cname" style="font-size: 14px;"><b>{{ trans('app.Grand Total') }}
                                    (<?php echo getCurrencySymbols(); ?>) :</b></td>
                            <td class="text-center cname" style="font-size: 14px;"><b><?php $final_grand_total;
                            echo number_format($final_grand_total, 2); ?></b></td>
                        </tr>
                        <?php
                        if ($service_tax !== null) {
                            $paid_amount = $service_tax->paid_amount;
                        } else {
                            $paid_amount = 0;
                        }
                        
                        // $paid_amount = $service_tax->paid_amount;
                        $Adjustmentamount = $final_grand_total - $paid_amount; ?>
                        <tr>
                            <td class="text-right cname" style="font-size: 14px;">
                                <b>{{ trans('app.Adjustment Amount') }}{{('(Paid Amount)')}}
                                    (<?php echo getCurrencySymbols(); ?>) :</b>
                            </td>
                            <td class="text-center cname" style="font-size: 14px;"><b><?php $invoice->paid_amount;
                            echo number_format($invoice->paid_amount, 2); ?></b></td>
                        </tr>

                        <tr>
                            <td class="text-right cname" style="font-size: 14px;"><b>{{ trans('app.Amount Due') }}
                                    ({{ getCurrencySymbols() }}) :</b>
                            </td>
                            <td class="text-center cname" style="font-size: 14px;"><b><?php $Adjustmentamount;
                            echo number_format($Adjustmentamount, 2); ?></b></td>
                        </tr>

                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="col-md-12 col-sm-12 col-xs-12 mpPayWithCardButtonForSmallDevices">
                @if (Auth::user()->role != 'employee')
                    @if ($Adjustmentamount != 0 && $Adjustmentamount < 999999 && $p_key != null)
                        <script src="https://js.stripe.com/v3/"></script>
                        <form method="post" action="{{ url('invoice/stripe') }}" class="medium" id="medium">
                            <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                            <input type='hidden' name="invoice_amount" value="{{ $Adjustmentamount }}">
                            <input type='hidden' name="invoice_id" value="{{ $service_tax->id }}">
                            <input type='hidden' name="invoice_no" value="{{ $service_tax->invoice_number }}">
                            <input type="submit" class="submit2  btn btn-default text-right"
                                value="{{ trans('app.Pay with card') }}" data-key="<?php echo $p_key; ?>"
                                data-email="{{ $customer->email }}" data-name="{{ $logo->system_name }}"
                                data-description="Invoice Number - {{ $service_tax->invoice_number }}"
                                data-amount="{{ $Adjustmentamount * 100 }}" data-locale="auto"
                                data-currency="{{ strtolower(getCurrencyCode()) }}" />
                            <script src="https://checkout.stripe.com/v2/checkout.js"></script>
                            <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
                            <script>
                                $(document).ready(function() {
                                    $('.submit2').on('click', function(event) {
                                        event.preventDefault();

                                        var $button = $(this),
                                            $form = $button.parents('form');
                                        var opts = $.extend({}, $button.data(), {
                                            token: function(result) {
                                                $form.append($('<input>').attr({
                                                    type: 'hidden',
                                                    name: 'stripeToken',
                                                    value: result.id
                                                })).submit();
                                            }
                                        });
                                        StripeCheckout.open(opts);

                                    });
                                });
                            </script>
                        </form>
                    @endif
                @endif
            </div>
            <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 modal-footer"
                style="text-align:center;">

                <button type="button" class="btn btn-outline-secondary printbtn" id=""
                    onclick="PrintElem('sales_print')">{{ trans('app.Print') }} </button>
                <a href="{{ url('invoice/servicepdf/' . $invoice->id) }}" class="prints tagAforPdfBtn"><button
                        type="button" class="btn btn-outline-secondary pdfButton"
                        style="margin-left: 15px;">{{ trans('app.PDF') }}</button></a>
                <a href="" class="prints tagAforCloseBtn"><button type="button" data-bs-dismiss="modal"
                        class="btn btn-outline-secondary closeButton"
                        style="margin-left: 15px;
                  ">{{ trans('app.Close') }}</button></a>
            </div>
        </div>
        @if ($Adjustmentamount > 999999)
            <br />
            <div class="col-md-12 col-sm-12 col-xs-12">
                <h3 class="text-danger" style="text-align: center;">
                    <b>{{ trans('app.You can not pay more than 999999 using the card.') }}
                </h3>
                </b>
            </div>
        @endif

        @if ($p_key == null)
            <br />

            <div class="col-md-12 col-sm-12 col-xs-12">
                <h4 class="text-danger" style="text-align: center;">
                    <b>{{ trans('app.Please update stripe API key details to take payment directly from the card!') }}
                </h4></b>
            </div>
        @endif
    </div>
    </div>
</body>


</html>
