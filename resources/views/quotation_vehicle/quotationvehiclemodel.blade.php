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
                                        <td class="cname"><?php echo $service_data->customer_name; ?></td>
                                    </tr>
                                    <tr>
                                        <th>{{ trans('app.Address:') }}</th>
                                        <td class="cname"><?php echo $service_data->address . ', '; ?> <?php echo getCityName($service_data->city_id) != null ? getCityName($service_data->city_id) . ', ' : ''; ?> <?php echo getStateName($service_data->state_id) . ', ' . getCountryName($service_data->country_id); ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ trans('app.Contact:') }}</th>
                                        <td class="cname"><?php echo $service_data->mobile_no; ?></td>
                                    </tr>
                                    <tr>
                                        <th>{{ trans('app.Email :') }}</th>
                                        <td class="cname"><?php echo $service_data->email; ?></td>
                                    </tr>
                                    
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
                                        <th class="cname text-center">Vehicle Model No</th>
                                        <th class="cname text-center">{{ trans('app.Date') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="cname text-center"><?php echo $service_data->Quo_no; ?></td>
                                        <td class="cname text-center"><?php echo $service_data->vehicle_name; ?></td>
                                        <td class="cname text-center"><?php echo $service_data->vehicle_model_no; ?></td>
                                        <td class="cname text-center"><?php echo date(getDateFormat(), strtotime($service_data->service_date)); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                       
                   
                        <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                            <table class="table table-bordered">
                                <tr class="printimg">
                                    <td class="cname" colspan="7"> ALL DETAILS</td>
                                </tr>
                            </table>
                        </div>
                        <div class="table-responsive col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
                            <table class="table table-bordered adddatatable">
                                <thead>
                                    <tr>
                                      
                                        <th class="text-center">Insurance</th>
                                        <th class="text-center">RTO</th>
                                        <th class="text-center">TLS</th>
                                        <th class="text-center">Accessories</th>
                                        <th class="text-center">Other</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <tr>
                                        
                                        <td class="text-center cname"> <?php echo $service_data->insurance; ?></td>
                                        <td class="text-center cname"> <?php echo $service_data->RTO; ?></td>
                                        <td class="text-center cname"> <?php echo $service_data->TCS; ?></td>
                                        <td class="text-center cname"> <?php echo $service_data->accessories; ?></td>
                                        <td class="text-center cname"><?php echo $service_data->other; ?></td>
                                        

                                        
                                    </tr>
                                  
                                </tbody>
                            </table>
                        </div>

                        <!-- MOT Test Service Charge Details Start -->
                    
                        <!-- MOT Test Service Charge Details Ebd -->
                      
                        <hr>
                        <div class="table-responsive row">
                            <table class="table table-bordered">
                               
                                <tr>
                                    <td class="text-end cname"><b>EX Showroom Price
                                           
                                            :</b>
                                    </td>
                                    <td class="text-right cname"><b><?php echo $service_data->showroomprice; ?></b></td>
                                </tr>
                             
                                <tr>
                                    <td class="text-end cname"><b>Sub Total :</b></td>
                                    <td class="text-right cname"><b>
                                        <?php echo $service_data->subtotal; ?></b></td>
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

        <a href="{{ url('quotationvehicle/quotationpdf/' . $service_data->id) }}" class="prints tagAforPdfBtn"><button
                type="button" class="btn btn-outline-secondary pdfButton">{{ trans('app.PDF') }}</button></a>

        <button type="button" class="btn btn-outline-secondary printbtn" id=""
            onclick="PrintElem('sales_print')">{{ trans('app.Print') }} </button>

        <a href="" class="prints tagAforCloseBtn"><button type="button" data-dismiss="modal"
                class="btn btn-outline-secondary closeButton">{{ trans('app.Close') }}</button></a>
    </div>

</div>
</div>

{{-- </html> --}}
