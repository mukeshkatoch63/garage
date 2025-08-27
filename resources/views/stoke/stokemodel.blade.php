<script>

  function printdiv(el) {

    var restorepage = $('body').html();
    var printcontent = $('#' + el).clone();
    $('body').empty().html(printcontent);
    window.print();

    $('body').html(restorepage);
    window.location.reload();
  }

</script>

<div id="stockprint">
  <table width="100%"
    border="0">
    <tbody> 
      <tr>
        <td align="left">
          <?php $nowdate = date('Y-m-d'); ?>
          {{ trans('app.Date') }} :<?php echo date(getDateFormat(), strtotime($nowdate)); ?> </td>
      </tr>
    </tbody>
  </table>
  <table width="100%"
    border="0">
    <tbody>
      <tr>
        <td width="70%">
            <h4 class="text-center">{{ $logo->system_name }}</h4>

            <img src="../public/general_setting/<?php echo $logo->logo_image; ?>"
              width="230px"
              height="70px"
              style="position: absolute;left: 30px;">

        </td>

      </tr>
    </tbody>
  </table>
  <br />
  <br />
  <br />
  <br />
  </hr>
  <table width="100%"
    border="0">
    <tbody>
      <tr>
        <td align="left">
          <h4 class="text-center">{{ trans('app.Stock Information') }}</h4>
        </td>
      </tr>
    </tbody>
  </table>
  
  <div class="table-responsive">
    <table class="table table-bordered table-responsive"
      {{-- width="100%" --}}
      border="1"
      style="border-collapse:collapse;">
      <thead>
        <tr>
          <th class="text-center">{{ trans('app.Category') }}</th>
          <th class="text-center">{{ trans('app.Product Code') }}</th>
          <th class="text-center">{{ trans('app.Manufacturer Name') }}</th>
          <th class="text-center">{{ trans('app.Product Name') }}</th>
          <th class="text-center">{{ trans('app.Purchase Date') }}</th>
          <th class="text-center">{{ trans('app.Supplier Name') }}</th>
          <th class="text-center">{{ trans('app.Quantity') }}</th>
        </tr>
      </thead>
      <tbody>

        <?php  $total=0;
					// if(!empty($stockdata))
					if(count($stockdata) !== 0)
					{
						
					 foreach($stockdata as $stockdatas)
					 {?>
        <tr>
          <td class="text-center"><?php echo getCategory($stockdatas->category); ?></td>
          <td class="text-center"><?php echo $stockdatas->product_no; ?></td>
          <td class="text-center"><?php echo getProductName($stockdatas->product_type_id); ?></td>
          <td class="text-center"><?php echo $stockdatas->name; ?></td>
          <td class="text-center"><?php echo date(getDateFormat(), strtotime($stockdatas->date)); ?></td>
          <td class="text-center"><?php echo getSupplierName($stockdatas->supplier_id); ?></td>
          <td class="text-center"><?php echo $stockdatas->qty; ?></td>
          <?php $total += $stockdatas->qty; ?>
        </tr>
        <?php } } else {
        ?>
        <tr>
          <td class="text-center"
            colspan="7">{{ trans('app.No data available in table.') }}</td>
        </tr>
        <?php
    }
?>
      </tbody>
    </table>
  </div>
  <table class="table"
    style="border:1px solid #ddd"
    width="100%">
    <tbody>
      <tr>
        <td colspan="2"
          class="text-right"
          align="right">{{ trans('app.Total Stock:') }} &nbsp; &nbsp; <?php echo $total; ?></td>
      </tr>
    </tbody>
  </table>
  <table class="table"
    style="border:1px solid #ddd"
    width="100%">
    <tbody>
      <tr>
        <td colspan="2"
          class="text-right"
          align="right">{{ trans('app.Sales Stock:') }} &nbsp; &nbsp; <?php echo $celltotal; ?></td>
      </tr>
    </tbody>
  </table>
  <table class="table"
    style="border:1px solid #ddd"
    width="100%">
    <tbody>
      <tr>
        <td colspan="2"
          class="text-right"
          align="right">{{ trans('app.Service Stock') }}: &nbsp; &nbsp; <?php echo $product_service_stocks_total; ?></td>
      </tr>
    </tbody>
  </table>
  <table class="table"
    style="border:1px solid #ddd"
    width="100%">
    <tbody>
      <tr> <?php $Currentstock = $total - $sale_service_stock; ?>
        <td colspan="2"
          class="text-right"
          align="right">{{ trans('app.Current Stock:') }} &nbsp; &nbsp; <?php echo $Currentstock; ?></td>
      </tr>
    </tbody>
  </table>
</div>
<div class="modal-footer">
  <button type="button"
    class="btn btn-secondary printbtn"
    id=""
    onclick="printdiv('stockprint')">{{ trans('app.Print') }} </button>
  <a href="{!! url('/stoke/list') !!}"
    class="prints"><input type="submit"
      class="btn btn-secondary "
      data-bs-dismiss="modal"
      value={{ trans('app.Close') }}></a>
  {{-- <button type="button"
      class="btn btn-secondary"
      data-bs-dismiss="modal">{{ trans('app.Close') }}</button> --}}
</div>
