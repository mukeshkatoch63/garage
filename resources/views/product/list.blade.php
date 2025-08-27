@extends('layouts.app')
@section('content')
  <!-- page content -->
  <div class="right_col"
    role="main">
    <div class="">
      <div class="page-title">
        <div class="nav_menu">
          <nav>
            <div class="nav toggle">
              <a id="menu_toggle"><i class="fa fa-bars"></i><span class="titleup">&nbsp;
                  {{ trans('app.Product') }}</span></a>
            </div>
            @include('dashboard.profile')
          </nav>
        </div>
      </div>
      @include('success_message.message')
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
          {{-- nav tabs new code start --}}
          <ul class="nav nav-tabs">
            <li class="nav-item">
              @can('product_view')
                <a href="{!! url('/product/list') !!}"
                  class="nav-link active"><span class="visible-xs"></span> <i
                    class="fa fa-list fa-lg">&nbsp;</i><b>{{ trans('app.Product List') }}</b></a>
              @endcan
            </li>
            <li class="nav-item">
              @can('product_add')
                <a href="{!! url('/product/add') !!}"
                  class="nav-link nav-link-not-active"><span class="visible-xs"></span><i
                    class="fa fa-plus-circle fa-lg">&nbsp;</i><b>{{ trans('app.Add Product') }}</b></a>
              @endcan
            </li>
          </ul>
          {{-- nav tabs new code end --}}

          <div class="x_panel table_up_div">
            <table id="datatable"
              class="table table-striped jambo_table"
              style="margin-top:20px; width:100%;">
              <thead>
                <tr>
                  <th>#</th>
                  <th>{{ trans('app.Product Number') }}</th>
                  <th>{{ trans('app.Manufacturer Name') }}</th>
                  <th>{{ trans('app.Product Name') }}</th>
                  <th>{{ trans('app.Price') }} (<?php echo getCurrencySymbols(); ?>)</th>
                  <th>{{ trans('app.Supplier Name') }}</th>
                  <th>{{ trans('app.Company Name') }}</th>

                  <!-- Custom Field Data Label Name-->
                  @if (!empty($tbl_custom_fields))
                    @foreach ($tbl_custom_fields as $tbl_custom_field)
                      <th>{{ $tbl_custom_field->label }}</th>
                    @endforeach
                  @endif
                  <!-- Custom Field Data End -->

                  <th>{{ trans('app.Action') }}</th>
                </tr>
              </thead>
              <tbody>
                <?php $i = 1; ?>
                @foreach ($product as $products)
                  <tr>
                    <td>{{ $i }}</td>
                    <td>{{ $products->product_no }}</td>
                    <td>{{ getProductName($products->product_type_id) }}</td>
                    <td>{{ $products->name }}</td>
                    <td>{{ $products->price }}</td>
                    <td>{{ getSupplierFullName($products->supplier_id) }}</td>
                    <td>{{ getCompanyNames($products->supplier_id) }}</td>

                    <!-- Custom Field Data Value-->
                    @if (!empty($tbl_custom_fields))
                      @foreach ($tbl_custom_fields as $tbl_custom_field)
                        <?php
                        $tbl_custom = $tbl_custom_field->id;
                        $userid = $products->id;
                        
                        $datavalue = getCustomDataProduct($tbl_custom, $userid);
                        ?>

                        @if ($tbl_custom_field->type == 'radio')
                          @if ($datavalue != '')
                            <?php
                            $radio_selected_value = getRadioSelectedValue($tbl_custom_field->id, $datavalue);
                            ?>
                            <td>{{ $radio_selected_value }}</td>
                          @else
                            <td>{{ trans('app.Data not available') }}</td>
                          @endif
                        @else
                          @if ($datavalue != null)
                            <td>{{ $datavalue }}</td>
                          @else
                            <td>{{ trans('app.Data not available') }}</td>
                          @endif
                        @endif
                      @endforeach
                    @endif
                    <!-- Custom Field Data End -->

                    <td>
                      @can('product_edit')
                        <a href="{!! url('/product/list/edit/' . $products->id) !!}"><button type="button"
                            class="btn btn-round btn-success editBtnCss">{{ trans('app.Edit') }}</button></a>
                      @endcan

                      @can('product_delete')
                        <a url="{!! url('/product/list/delete/' . $products->id) !!}"
                          class="sa-warning"><button type="button"
                            id="deleteBtnCss"
                            class="btn btn-round btn-danger mt-1">{{ trans('app.Delete') }}</button></a>
                      @endcan
                    </td>
                  </tr>
                  <?php $i++; ?>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- /page content -->

  <!-- Scripts starting -->
  <script src="{{ URL::asset('vendors/jquery/dist/jquery.min.js') }}"></script>
  <script>
    $(document).ready(function() {
      $('#datatable').DataTable({
        responsive: true,
        "language": {

          "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/<?php echo getLanguageChange();
          ?>.json"
        },
        aoColumnDefs: [{
          bSortable: false,
          aTargets: [-1]
        }]
      });


      $('body').on('click', '.sa-warning', function() {
        var url = $(this).attr('url');
        var msg1 = "{{ trans('app.Are You Sure?') }}";
        var msg2 = "{{ trans('app.You will not be able to recover this data afterwards!') }}";
        var msg3 = "{{ trans('app.Cancel') }}";
        var msg4 = "{{ trans('app.Yes, delete!') }}";

        swal({
          title: msg1,
          text: msg2,
          icon: 'warning',
          cancelButtonColor: '#C1C1C1',
          buttons: [msg3, msg4],
          dangerMode: true,
        }).then((willDelete) => {
          if (willDelete) {
            window.location.href = url;
          }
        });
      });
    });
  </script>
@endsection
