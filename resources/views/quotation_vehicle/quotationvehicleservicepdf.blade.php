<html dir="{{ getLangCode() === 'ar' ? 'rtl' : '' }}">

<head>
  <meta http-equiv="Content-Type"
    content="text/html; charset=utf-8" />

  <style type="text/css">
    @if (getLangCode() === 'hi')body,
    p,
    td,
    div,
    th {
      font-family: freeserif;
    }

  @elseif (getLangCode() === 'gu') body,
    p,
    td,
    div,
    th {
      font-family: freeserif;
    }

  @elseif (getLangCode() === 'ja') body,
    p,
    td,
    div,
    th {
      font-family: freeserif;
    }

  @elseif (getLangCode() === 'zhcn') body,
    p,
    td,
    div,
    th {
      font-family: DejaVu Sans, freeserif; // not working
    }

  @elseif (getLangCode() === 'th') body,
    p,
    td,
    div,
    th,
    strong {
      font-family: bitstreamcyberbit, freeserif, garuda, norasi, quivira;
    }

  @elseif (getLangCode() === 'mr') body,
    p,
    td,
    div,
    th {
      font-family: freeserif;
    }

  @elseif (getLangCode() === 'ta') body,
    p,
    td,
    div,
    th,
    strong {
      font-family: ind_ta_1_001, freeserif;
    }

  @else body,
    p,
    td,
    div,
    th,
    strong {
      font-family: freeserif;
    }

    @endif
    /* * {
      font-family: freeserif;
    }
    body, p, td, div, th { font-family: freesans; } */
  </style>
</head>
<style>
  body {
    font-family: 'Helvetica';
    font-style: normal;
    font-weight: normal;
    color: #333;
  }

  .itemtable th,
  td {
    padding: 0px 14px 6px 14px;
    font-size: 12px;
  }

  #imggrapish {
    margin-top: -50px;
    margin-left: 25px;
  }

  page[size="A4"] {
    background: white;
    width: 21cm;
    height: 29.7cm;
    display: block;
    margin: 0 auto;
    margin-bottom: 0.5cm;
  }

  @media print {

    body,
    page[size="A4"] {
      margin: 0;
      box-shadow: 0;
    }
  }
</style>

<body>
  <div class="row "
    id="invoice_print">
    <table width="100%"
      border="0"
      style="margin:0px 8px 0px 8px;">
      <tr>
        <td align="left"
          style="font-size:18px;">{{ trans('app.Quotation Service Details') }}</td>
      </tr>
    </table>
    <div id="imggrapish"
      class="col-md-12 col-sm-12 col-xs-12">
      <table width="100%"
        border="0">
        <thead></thead>
        <tfoot></tfoot>
        <tbody>
          <tr>
            <td align="right">
              <?php $nowdate = date('Y-m-d'); ?>
              <strong>{{ trans('app.Date') }} : </strong><?php echo date(getDateFormat(), strtotime($nowdate)); ?>
            </td>
          </tr>
        </tbody>
      </table>
      <br />
      <table width="100%"
        border="0">
        <thead></thead>
        <tfoot></tfoot>
        <tbody>
          <tr>
            <td colspan="3"
              align="center">
              <h3 style="font-size:18px;"><?php echo $logo->system_name; ?></h3>
            </td>
          </tr>
          <tr>
            <td width="15%"
              style="vertical-align:top;float:left; width:15%;"
              align="left">
              <span style="width:100%;">
                <img src="{{ base_path() }}/public/general_setting/<?php echo $logo->logo_image; ?>"
                  width="230px"
                  height="70px">
              </span>
            </td>
            <td width="30%"
              style="vertical-align:top;float:left;">
              <span style="float:left;">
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
              </span>
            </td>

            <td valign="top"
              style="valign:top;float:left; width:50%;"
              width="50%">
              <b>{{ trans('app.Name:') }}</b> <?php echo $tbl_services->customer_name;
              echo '<hr/>'; ?>
              <b>{{ trans('app.Address:') }}</b> <?php echo $tbl_services->address;
              echo ' ,';
              echo getCityName("$tbl_services->city_id"); ?><?php echo ','; ?><?php echo getStateName("$tbl_services->state_id,");
              echo ' ,';
              echo getCountryName($tbl_services->country_id);
              echo '<hr/>'; ?>
              <b>{{ trans('app.Contact:') }}</b> <?php echo "$tbl_services->mobile_no";
              echo '<hr/>'; ?>
              <b>{{ trans('app.Email :') }}</b> <?php echo $tbl_services->email;
              echo '<hr/>'; ?>
             
            </td>
          </tr>
        </tbody>
      </table>
      <br />

      <hr />
      <table class="table table-bordered"
        border="1"
        width="100%"
        style="border-collapse:collapse;">
        <thead></thead>
        <tfoot></tfoot>
        <tbody class="itemtable">
          <tr>
            <th align="center"
              style="padding:8px;">{{ trans('app.Quotation Number') }}</th>
            <th align="center"
              style="padding:8px;">{{ trans('app.Vehicle Name') }}</th>
            <th align="center"
              style="padding:8px;">Vehicle Model No</th>
            <th align="center"
              style="padding:8px;">{{ trans('app.Date') }}</th>
          </tr>

          <tr>
            <td align="center"
              style="padding:8px;">
              <?php echo $tbl_services->Quo_no; ?>
            </td>
            <td align="center"
              style="padding:8px;"><?php echo $tbl_services->vehicle_name; ?></td>
            <td align="center"
              style="padding:8px;"><?php echo $tbl_services->vehicle_model_no; ?></td>
            <td align="center"
              style="padding:8px;"><?php echo date(getDateFormat(), strtotime($tbl_services->service_date)); ?></td>

          </tr>
        
        </tbody>
      </table>
      <br />
      <table class="table table-bordered itemtable"
        width="100%"
        border="1"
        style="border-collapse:collapse;">
        <tr style="background-color:#4E5E6A;color:#fff; border-right: 0px;border-left: 0px;">
          <th align="center"
            style="font-size:14px;padding:8px;border-left: 0px; border-right: 0px;"
            colspan="7">ALL DETAILS</th>
        </tr>
        <tr>
          <th align="center"
            style="padding:8px;">#</th>
          <th align="center"
            style="padding:8px;"
            colspan="2">Insurance</th>
          <th align="center"
            style="padding:8px;">RTO</th>
          <th align="center"
            style="padding:8px;"
            colspan="2">TLS</th>
          <th align="center"
            style="padding:8px;">Accessories</th>
            <th align="center"
            style="padding:8px;">Other</th>
        </tr>
        
        <tr>
          <td align="center"
            style="padding:8px;">1</td>
          <td align="center"
            style="padding:8px;"
            colspan="2"><?php echo $tbl_services->insurance; ?></td>
          <td align="center"
            style="padding:8px;"><?php echo $tbl_services->RTO; ?></td>
          <td align="center"
            style="padding:8px;"
            colspan="2"><?php echo $tbl_services->TCS; ?></td>
          <td align="center"
            style="padding:8px;"><?php echo $tbl_services->accessories; ?></td>
            <td align="center"
            style="padding:8px;"><?php echo $tbl_services->other; ?></td>
          
        </tr>
      </table>
      <!-- Custom Field Of Invoice Module-->

      <br />
      <table class="table table-bordered itemtable"
        width="100%"
        border="1"
        style="border-collapse:collapse;">
        <thead></thead>
        <tfoot></tfoot>
        <tbody>
          <tr>
            <td align="right"
              style="padding:8px;"
              width="80%"><b>EX Showroom Price  :</b></td>
            <td align="right"
              style="padding:8px;"><b><?php echo $tbl_services->showroomprice; ?></b></td>
          </tr>
         

          <tr>
            <td align="right"
              style="padding:8px;"
              width="80%"><b>{{ trans('app.Grand Total') }} :</b></td>
            <td align="right"
              style="padding:8px;"><b><?php echo $tbl_services->subtotal; ?></b></td>
          </tr>
        </tbody>
      </table>

    </div>
  </div>

  <!-- <div class="modal-footer">
   <div class="col-md-12 col-sm-12 col-xs-12" >
            <h4 class="text-danger" style="text-align: center;">
            <b>{{ trans('app.Any kind of Tax not included inside quotation') }}</b>
            </h4>
        </div>
    </div> -->
</body>

</html>
