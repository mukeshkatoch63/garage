<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuotationAddEditFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'Customername' => 'required',
            'customer_name' => 'required',
            'vehicle_name' => 'required',
            'vehicle_model_no' => 'required',
            'mobile' => 'required|min:6|max:16|regex:/^[- +()]*[0-9][- +()0-9]*$/',
            'email' => 'required',
            'country_id' => 'required',
            'vehicalname' => 'required',
            'date' => 'required',
            'repair_cat' => 'required',
            'address' => 'required',
            'charge' => 'required|regex:/^[0-9]*$/',
            //'title' => 'regex:/^[a-zA-Z][a-zA-Z0-9\s\.\-\_]*$/',
            'title' => 'regex:/^[(a-zA-Z0-9\s)\p{L}]+$/u',
            'branch' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'Customername.required' => trans('app.Customer name is required.'),
            'customer_name.required' => trans('app.Customer name is required.'),
            'vehicalname.required' => trans('app.Vehicle name is required.'),
            'vehicle_model_no.required' => "Vehicle Model No is required",
            'vehicle_name.required' => trans('app.Vehicle name is required.'),
            'email.required' => trans('app.Email is required.'),
            'email.email'  => trans('app.Please enter a valid email address. Like : sales@dasinfomedia.com'),
         //   'email.unique' => trans('app.Email you entered is already registered.'),
            'date.required' => trans('app.Service date is required.'),
            'repair_cat.required' => trans('app.Repair category is required.'),
            'charge.required' => trans('app.Service charge is required.'),    
            'charge.regex'  => trans('app.Service charge is only number data.'),  
            'title.regex'  => trans('app.First character is an alphabet after alphanumeric, space, dot, comma, hyphen and underscore are allowed.'),
            'branch.required' => trans('app.Branch field is required.'),
            'country_id.required' => trans('app.Country field is required.'),
            'address.required'  => trans('app.Address field is required.'),
        ];
    }
}
