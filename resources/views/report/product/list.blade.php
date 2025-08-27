@extends('layouts.app')
@section('content')

  
  <style>
  button.btn.btn-default.buttons-print {
    border: 1px solid black;
    margin-right: 10px;
  }
  button.btn.btn-default.buttons-excel {
    border: 1px solid black;
  }

  </style>

  <div class="right_col servi"
    role="main">
    <div class="page-title">
      <div class="nav_menu">
        <nav>
          <div class="nav toggle">
            <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp
                {{ trans('app.Report') }}</span></a>
          </div>
          @include('dashboard.profile')
        </nav>
      </div>
    </div>

    <div class="x_content">
      <ul class="nav nav-tabs">
        <li class="nav-item">
          @can('report_view')
            <a href="{!! url('/report/salesreport') !!}"
              class="nav-link nav-link-not-active"><span class="visible-xs"></span> <i
                class="fa fa-tty fa-lg">&nbsp;</i><b>{{ trans('app.Vehicle Sales') }}</b></a>
          @endcan
        </li>
        <li class="nav-item">
          @can('report_view')
            <a href="{!! url('/report/servicereport') !!}"
              class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                class="fa-brands fa-slack fa-lg">&nbsp;</i><b>{{ trans('app.Services') }}</b></a>
          @endcan
        </li>
        <li class="nav-item">
          @can('report_view')
            <a href="{!! url('/report/productreport') !!}"
              class="nav-link active"><span class="visible-xs"></span><i
                class="fa-brands fa-product-hunt fa-lg">&nbsp;</i><b>{{ trans('app.Product Stock') }}</b></a>
          @endcan
        </li>
        <li class="nav-item">
          @can('report_view')
            <a href="{!! url('/report/productuses') !!}"
              class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                class="fa-brands fa-product-hunt fa-lg">&nbsp;</i><b>{{ trans('app.Product Usage') }}</b></a>
          @endcan
        </li>
        <li class="nav-item">
          @can('report_view')
            <a href="{!! url('/report/servicebyemployee') !!}"
              class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                class="fa-brands fa-slack fa-lg">&nbsp;</i><b>{{ trans('app.Emp. Services') }}</b></a>
          @endcan
        </li>
      </ul>
    </div>

    <div class="row">
      <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12">
        <div class="x_panel">
          <div class="x_content">
            <form method="post"
              action="{!! url('/report/record_product') !!}"
              enctype="multipart/form-data"
              class="form-horizontal upperform">
              <div class="row mt-3">
              <div class="row col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 has-feedback">
                <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                  for="option">{{ trans('app.Manufacturer Name') }} <label class="color-danger">*</label> </label>
                <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8">
                  <select class="form-control select_producttype"
                    name="s_product"
                    m_url="{!! url('/report/producttype/name') !!}"
                    required>
                    <option value="all"
                      <?php if ($all_product == 'all') {
                          echo 'selected';
                      } ?>>{{ trans('app.All') }}</option>
                    @if (!empty($Select_product))
                      @foreach ($Select_product as $Select_products)
                        <option value="{{ $Select_products->id }}"
                          <?php if ($Select_products->id == $all_product) {
                              echo 'selected';
                          } ?>>{{ $Select_products->type }}</option>
                      @endforeach
                    @endif
                  </select>

                </div>
              </div>

              <div class="row col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-6 col-xs-6 has-feedback">
                <label class="control-label col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-4 col-xs-4"
                  for="option">{{ trans('app.Product Name') }} <label class="color-danger">*</label> </label>
                <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-8 col-sm-8 col-xs-8">
                  <select class="form-control select_productname"
                    name="product_name"
                    required>
                    <option value="item"
                      <?php if ($all_item == 'item') {
                          echo 'selected';
                      } ?>>{{ trans('app.Items') }}</option>
                    @if (!empty($productname))
                      @foreach ($productname as $productreports)
                        <option value="{{ $productreports->id }}"
                          <?php if ($productreports->id == $all_item) {
                              echo 'selected';
                          } ?>>{{ $productreports->name }}</option>
                      @endforeach
                    @endif
                  </select>

                </div>
              </div>
            </div>
              <input type="hidden"
                name="_token"
                value="{{ csrf_token() }}">
              <div class="row mt-3">
                <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-12 col-xs-12 text-end">
                  <button type="submit"
                    class="btn btn-success">{{ trans('app.Go') }}</button>
                </div>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">

        <div class="x_panel table_up_div">
          <table id="datatable1"
            class="table table-striped jambo_table">
            <thead>
              <tr>
                <th>#</th>
                <th>{{ trans('app.Purchase Number') }}</th>
                <th>{{ trans('app.Product Number') }}</th>
                <th>{{ trans('app.Manufacturer Name') }}</th>
                <th>{{ trans('app.Product Name') }}</th>
                <th>{{ trans('app.Purchase Date') }}</th>
                <th>{{ trans('app.Supplier Name') }}</th>
                <th>{{ trans('app.Price') }} (<?php echo getCurrencySymbols(); ?>)</th>
                <th>{{ trans('app.Stock') }} </th>
              </tr>
            </thead>


            <tbody>
              <?php $i = 1; ?>
              @if (!empty($productreport))
                @foreach ($productreport as $productreports)
                  <tr>
                    <td>{{ $i }}</td>
                    <td>
                      <a href="{!! url('/purchase/list/pview/' . $productreports->purchase_id) !!}">
                        <!-- {{ getPurchaseCode($productreports->purchase_id) }} -->
                        {{ getLatestPurchaseCode($productreports->product_id) }}
                      </a>
                    </td>

                    <td>
                      <a href="{!! url('/product/list/' . $productreports->id) !!}">
                        {{ $productreports->product_no }}
                      </a>
                    </td>
                    <td>{{ getProductName($productreports->product_type_id) }}</td>
                    <td>{{ $productreports->name }}</td>
                    <!-- <td>{{ date(getDateFormat(), strtotime(getPurchaseDate($productreports->purchase_id))) }}</td> -->
                    <td>{{ date(getDateFormat(), strtotime(getLatestPurchaseDate($productreports->product_id))) }}</td>
                    <td>{{ getSupplierName(getPurchaseSupplier($productreports->purchase_id)) }}</td>
                    <td>{{ $productreports->price }}</td>
                    <td>{{ getTotalStock($productreports->id) }}</td>


                  </tr>
                  <?php $i++; ?>
                @endforeach
              @endif
            </tbody>
          </table>
        </div>

      </div>

    </div>
  </div>
 

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
  <!-- language change in user selected -->
  
  <script>
    
    $(document).ready(function() {

      var pdf =  "{{ trans('app.PDF') }}";
      var print =  "{{ trans('app.print') }}";
      var excel =  "{{ trans('app.excel') }}";

      $('#datatable1').DataTable({
        responsive: true,
        dom: 'Bfrtip',
        
        buttons: [
          { extend: 'pdf', text: pdf },
          { extend: 'print', text: print },
          { extend: 'excel', text: excel }
        ],
        "language": {

          "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/<?php echo getLanguageChange();
          ?>.json"
        },
        aoColumnDefs: [{
          bSortable: false,
          aTargets: [-1]
        }]
      });
    });


    $('.select_producttype').change(function() {
        var m_id = $(this).val();

        var url = $(this).attr('m_url');

        $.ajax({
          type: 'GET',
          url: url,
          data: {
            m_id: m_id
          },
          success: function(response) {
            $('.select_productname').html(response);
          }
        });
      });

  </script>
  

@endsection
