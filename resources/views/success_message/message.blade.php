@if (session('message'))
  <div class="row massage">
    <div class="col-md-12 col-sm-12 col-xs-12">
      <div class="checkbox checkbox-success checkbox-circle mb-2 alert alert-success alert-dismissible fade show">

        @if (session('message') == 'Successfully Submitted')
          <label for="checkbox-10 colo_success"
            style="margin-left: 20px;font-weight: 600;"> {{ trans('app.Successfully Submitted') }} </label>
        @elseif(session('message') == 'Successfully Updated')
          <label for="checkbox-10 colo_success"
            style="margin-left: 20px;font-weight: 600;"> {{ trans('app.Successfully Updated') }} </label>
        @elseif(session('message') == 'Successfully Deleted')
          <label for="checkbox-10 colo_success"
            style="margin-left: 20px;font-weight: 600;"> {{ trans('app.Successfully Deleted') }} </label>
        @elseif(session('message') == 'Data not available')
            <label for="checkbox-10 colo_success" style="margin-left: 20px;font-weight: 600;"> {{ trans('app.Data not available') }}</label>
        @elseif(session('message') == 'Date is already inserted')
            <label for="checkbox-10 colo_success" style="margin-left: 20px;font-weight: 600;"> {{ trans('app.Date is already inserted') }}</label>
        @elseif(session('message') == 'Please select time which is greater than start time')
            <label for="checkbox-10 colo_success" style="margin-left: 20px;font-weight: 600;"> {{ trans('app.Please select time which is greater than start time') }}</label>
        @elseif(session('message') == 'This color is used with a vehicle record. So you can not delete it.')
            <label for="checkbox-10 colo_success" style="margin-left: 20px;font-weight: 600;"> {{ trans('app.This color is used with a vehicle record. So you can not delete it.') }}</label>
        @elseif(session('message') == 'Successfully Sent')
            <label for="checkbox-10 colo_success" style="margin-left: 20px;font-weight: 600;"> {{ trans('app.Successfully Sent') }}</label>
        @elseif(session('message') == 'Error! Something went wrong.')
            <label for="checkbox-10 colo_success" style="margin-left: 20px;font-weight: 600;"> {{ trans('app.Error! Something went wrong.') }}</label>
        @elseif(session('message') == 'Duplicate Data')
            <label for="checkbox-10 colo_success" style="margin-left: 20px;font-weight: 600;"> {{ trans('app.Duplicate Data') }}</label>
        @endif
        <button type="button"
          class="btn-close"
          data-bs-dismiss="alert"
          aria-label="Close"
          style="padding: 1rem 0.75rem;"></button>
      </div>
    </div>
  </div>
@endif
