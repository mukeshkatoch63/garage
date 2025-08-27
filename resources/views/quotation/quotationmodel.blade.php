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
<div>
    <div id="sales_print">
        <div class="modal-header">
            <h4 class="modal-title">{{ trans('app.Quotation Service Details') }}</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="">
            <div class="row">
                <div class="modal-body">
                    <div class="row" id="">
                        <h3 class="text-center"><?php echo $logo->system_name; ?></h3>
                        <div class="col-md-7 col-lg-7 col-xl-7 col-xxl-7 col-sm-7 col-xs-7">
                            <div
                                class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6  printimg position-relative">
                                <img src="{{ URL('public/vehicle/service.png') }}" style="width: 250px; height: 90px;">
                                <img src="{{ url::asset('public/general_setting/' . $logo->logo_image) }}"
                                    width="230px" height="70px" class="invoiceviewlogoimage">
                            </div>
                            <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 ">
                                <p>
                                    <?php
                                    
                                    $taxNumber = $taxName = null;
                                    if (!empty($service_taxes)) {
                                        foreach ($service_taxes as $tax) {
                                            $taxName = getTaxNameFromTaxTable($tax);
                                            $taxNumber = getTaxNumberFromTaxTable($tax);
                                        }
                                    }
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
                        <div class="col-md-5 col-lg-5 col-xl-5 col-xxl-5 col-sm-5 col-xs-5 table-responsive">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th>{{ trans('app.Name:') }}</th>
                                        <td class="cname"><?php echo getCustomerName($custo_info->id); ?></td>
                                    </tr>
                                    <tr>
                                        <th>{{ trans('app.Address:') }}</th>
                                        <td class="cname"><?php echo getCustomerAddress($custo_info->id) . ', '; ?> <?php echo getCityName($custo_info->city_id) != null ? getCityName($custo_info->city_id) . ', ' : ''; ?> <?php echo getStateName($custo_info->state_id) . ', ' . getCountryName($custo_info->country_id); ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ trans('app.Contact:') }}</th>
                                        <td class="cname"><?php echo $custo_info->mobile_no; ?></td>
                                    </tr>
                                    <tr>
                                        <th>{{ trans('app.Email :') }}</th>
                                        <td class="cname"><?php echo $custo_info->email; ?></td>
                                    </tr>
                                    @if (getCustomerCompanyName($custo_info->id) != '')
                                        <tr>
                                            <th>{{ trans('app.Company Name') }}:</th>
                                            <td class="cname"><?php echo getCustomerCompanyName($custo_info->id); ?></td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 table-responsive">
                            <table class="table table-bordered adddatatable quotationDetail" width="100%">
                                <thead>
                                    <tr>
                                        <th class="cname text-center">{{ trans('app.Quotation Number') }}</th>
                                        <th class="cname text-center">{{ trans('app.Vehicle Name') }}</th>
                                        <th class="cname text-center">{{ trans('app.Number Plate' ?? '-') }}</th>
                                        <th class="cname text-center">{{ trans('app.Date') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="cname text-center"><?php echo getQuotationNumber($service_data->job_no); ?></td>
                                        <td class="cname text-center"><?php echo getVehicleName($service_data->vehicle_id); ?></td>
                                        <td class="cname text-center"><?php echo getVehicleNumberPlate($service_data->vehicle_id); ?></td>
                                        <td class="cname text-center"><?php echo date(getDateFormat(), strtotime($service_data->service_date)); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 table-responsive">
                            <table class="table table-bordered adddatatable w-100">
                                <thead>
                                    <tr>
                                        <th class="cname text-center">{{ trans('app.Repair Category') }}</th>
                                        <th class="cname text-center">{{ trans('app.Service Type') }}</th>
                                        <th class="cname text-center">{{ trans('app.Details') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="cname text-center"><?php echo ucwords($service_data->service_category); ?></td>
                                        <td class="cname text-center"><?php echo ucwords($service_data->service_type); ?></td>
                                        <td class="cname text-center"><?php echo $service_data->detail; ?></td>
                                    </tr>
                                </tbody>
                            </table>
                            <hr>
                        </div>
                        <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr class="printimg">
                                        <td class="cname">{{ trans('app.OBSERVATION CHARGES') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                            <table class="table table-bordered adddatatable">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">{{ trans('app.Category') }}</th>
                                        <th class="text-center">{{ trans('app.Observation Point') }}</th>
                                        <th class="text-center">{{ trans('app.Product Name') }}</th>
                                        <th class="text-center">{{ trans('app.Price') }} (<?php echo getCurrencySymbols(); ?>)</th>
                                        <th class="text-center">{{ trans('app.Quantity') }} </th>
                                        <th class="text-center">{{ trans('app.Total Price') }}
                                            (<?php echo getCurrencySymbols(); ?>)
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                    $total1=0;
                    $i = 1 ; 
                    if(!empty($all_data))
                    {
                        foreach($all_data as $ser_proc)
                        {
                        ?>
                                    <tr>
                                        <td class="text-center cname"><?php echo $i++; ?></td>
                                        <td class="text-center cname"> <?php echo $ser_proc->category; ?></td>
                                        <td class="text-center cname"> <?php echo $ser_proc->obs_point; ?></td>
                                        <td class="text-center cname"> <?php echo getProduct($ser_proc->product_id); ?></td>
                                        <td class="text-center cname"> <?php echo $ser_proc->price; ?></td>
                                        <td class="text-center cname"><?php echo $ser_proc->quantity; ?></td>
                                        <td class="text-center cname"><?php echo $ser_proc->total_price; ?></td>

                                        <?php if (!empty($ser_proc->total_price)) {
                                            $total1 += $ser_proc->total_price;
                                        } ?>
                                    </tr>
                                    <?php 
                        } 
                    }
                    ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                            <table class="table table-bordered">
                                <tr class="printimg">
                                    <td class="cname" colspan="7">{{ trans('app.OTHER SERVICE CHARGES') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                            <table class="table table-bordered adddatatable">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">{{ trans('app.Charge for') }}</th>
                                        <th class="text-center">{{ trans('app.Product Name') }}</th>
                                        <th class="text-center">{{ trans('app.Price') }} (<?php echo getCurrencySymbols(); ?>)</th>
                                        <th class="text-center">{{ trans('app.Total Price') }}
                                            (<?php echo getCurrencySymbols(); ?>)
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                    $total2=0;
                    $i = 1 ; 
                    if(!empty($all_data2))
                    {
                        foreach($all_data2 as $ser_proc2)
                        {
                        ?>
                                    <tr>
                                        <td class="text-center cname"><?php echo $i++; ?></td>
                                        <td class="text-center cname">{{ trans('app.Other Charges') }}</td>
                                        <td class="text-center cname"><?php echo $ser_proc2->comment; ?></td>
                                        <td class="text-center cname"><?php echo $ser_proc2->total_price; ?></td>
                                        <td class="text-center cname"><?php echo $ser_proc2->total_price; ?></td>
                                        <?php if (!empty($ser_proc2->total_price)) {
                                            $total2 += $ser_proc2->total_price;
                                        } ?>
                                    </tr>
                                    <?php 
                        }
                    }
                    ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- MOT Test Service Charge Details Start -->
                        <?php  
					//$service_data->mot_status
                  	$mot_status = $service_data->mot_status;
                  	$total3=0;
                           
                  	if ($mot_status == 1) 
                  	{
                  
               	?>
                        <div class="row table-responsive">
                            <table class="table table-bordered">
                                <tr class="printimg">
                                    <td class="cname">{{ trans('app.MOT TEST SERVICE CHARGE') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="row table-responsive">
                            <table class="table table-bordered adddatatable">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">{{ trans('app.MOT Charge Detail') }}</th>
                                        <th class="text-center">{{ trans('app.MOT Test') }}</th>
                                        <th class="text-center">{{ trans('app.Price') }} (<?php echo getCurrencySymbols(); ?>)</th>
                                        <th class="text-center">{{ trans('app.Total Price') }} (<?php echo getCurrencySymbols(); ?>)
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center cname">1</td>
                                        <td class="text-center cname">{{ trans('app.MOT Testing Charges') }}</td>
                                        <td class="text-center cname">{{ trans('app.Completed') }}</td>
                                        <td class="text-center cname"><?php echo number_format((float) 0, 2); ?></td>
                                        <td class="text-center cname"><?php echo number_format((float) 0, 2); ?></td>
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
                        <div class="row table-responsive">
                            <table class="table table-bordered">
                                <tr class="printimg">
                                    <td class="cname">{{ trans('app.WASH BAY SERVICE CHARGE') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered adddatatable">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center cname">{{ trans('app.Charge for') }}</th>
                                        <th class="text-center">{{ trans('app.Price') }} (<?php echo getCurrencySymbols(); ?>)</th>
                                        <th class="text-center">{{ trans('app.Total Price') }} (<?php echo getCurrencySymbols(); ?>)
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center cname">1</td>
                                        <td class="text-center cname">{{ trans('app.Wash Bay Service') }}</td>
                                        <td class="text-center cname"><?php echo number_format((float) $washbay_data->price, 2); ?></td>
                                        <td class="text-center cname"><?php echo number_format((float) $washbay_data->price, 2); ?></td>
                                        <?php $total4 += $washbay_data->price; ?>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <?php
                  } 
               ?>
                        <!-- Washbay Service Charge Details End -->
                        <!-- For Custom Field -->
                        @if (!empty($tbl_custom_fields))
                            <div class="table-responsive row">
                                <table class="table table-bordered">
                                    <tr class="printimg">
                                        <td class="cname" colspan="">{{ trans('app.OTHER INFORMATION') }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="table-responsive row">
                                <table class="table table-bordered adddatatable">
                                    @foreach ($tbl_custom_fields as $tbl_custom_field)
                                        <?php
                                        $tbl_custom = $tbl_custom_field->id;
                                        $userid = $service_data->id;
                                        
                                        $datavalue = getCustomDataService($tbl_custom, $userid);
                                        ?>
                                        @if ($tbl_custom_field->type == 'radio')
                                            @if ($datavalue != '')
                                                <?php
                                                $radio_selected_value = getRadioSelectedValue($tbl_custom_field->id, $datavalue);
                                                ?>

                                                <tr>
                                                    <th class="text-center">{{ $tbl_custom_field->label }} :</th>
                                                    <td class="text-center cname">{{ $radio_selected_value }}</td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <th class="text-center">{{ $tbl_custom_field->label }} :</th>
                                                    <td class="text-center cname">
                                                        {{ trans('app.Data not available') }}</td>
                                                </tr>
                                            @endif
                                        @else
                                            @if ($datavalue != null)
                                                <tr>
                                                    <th class="text-center">{{ $tbl_custom_field->label }} :</th>
                                                    <td class="text-center cname">{{ $datavalue }}</td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <th class="text-center">{{ $tbl_custom_field->label }} :</th>
                                                    <td class="text-center cname">
                                                        {{ trans('app.Data not available') }}</td>
                                                </tr>
                                            @endif
                                        @endif
                                    @endforeach
                                </table>
                            </div>
                        @endif
                        <!-- For Custom Field End -->
                        <hr>
                        <div class="table-responsive row">
                            <table class="table table-bordered">
                                <tr>
                                    <td class="text-end cname"><b>{{ trans('app.Fix Service Charge') }}<b></td>
                                    <td class="text-left cname"><b><?php $fix = $service_data->charge;
                                    if (!empty($fix)) {
                                        echo number_format($fix, 2);
                                    } else {
                                        echo 'Free Service';
                                    } ?></b></td>
                                </tr>
                                <tr>
                                    <td class="text-end cname"><b>{{ trans('app.Total Service Amount') }}
                                            (<?php echo getCurrencySymbols(); ?>)
                                            :</b>
                                    </td>
                                    <td class="text-right cname"><b><?php $total_amt = $total1 + $total2 + $total3 + $total4 + $fix;
                                    echo number_format($total_amt, 2); ?></b></td>
                                </tr>
                                <?php 
                    if(!empty($service_taxes))
                    {
                        $all_taxes = 0;
                        $total_tax = 0;
                        foreach($service_taxes as $ser_tax)
                        {
                            $taxes_to_count = getTaxPercentFromTaxTable($ser_tax);
                            $all_taxes = ($total_amt*$taxes_to_count)/100;  
                            $total_tax +=  $all_taxes;

                    ?>
                                <tr>
                                    <td class="text-end cname"><b><?php echo getTaxNameAndPercentFromTaxTable($ser_tax); ?> (%) :</b></td>
                                    <td class="text-right cname"><b><?php $all_taxes;
                                    echo number_format($all_taxes, 2); ?></b></td>
                                </tr>
                                <?php 
                    		}
                    	}
                    	else
                    	{
                    		$total_tax = 0;
                    	}
                    ?>
                                <tr>
                                    <td class="text-end cname"><b>{{ trans('app.Grand Total') }}
                                            (<?php echo getCurrencySymbols(); ?>) :</b></td>
                                    <td class="text-right cname"><b><?php $grd_total = $total_amt + $total_tax;
                                    echo number_format($grd_total, 2); ?></b></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<div class="row modalfooterline m-auto">

    <div
        class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 modal-footer mpPrintPdfCloseButtonForSmallDevices">

        <a href="{{ url('quotation/quotationpdf/' . $service_data->id) }}" class="prints tagAforPdfBtn"><button
                type="button" class="btn btn-outline-secondary pdfButton">{{ trans('app.PDF') }}</button></a>

        <button type="button" class="btn btn-outline-secondary printbtn" id=""
            onclick="PrintElem('sales_print')">{{ trans('app.Print') }} </button>

        <a href="" class="prints tagAforCloseBtn"><button type="button" data-dismiss="modal"
                class="btn btn-outline-secondary closeButton">{{ trans('app.Close') }}</button></a>
    </div>

</div>
</div>

{{-- </html> --}}
