<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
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
            'name' => 'required|min:3',
            'phone' => 'required|numeric|digits:10',
            'email' => 'email|nullable',
            'province_code' => 'required',
            'district_code' => 'required',
            'ward_code' => 'required',
            'address' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Vui lòng nhập họ và tên của bạn',
            'name.min' => 'Họ và tên phải lớn hơn 3 ký tự',
            'phone.required' => 'Vui lòng nhập số điện thoại của bạn',
            'phone.numeric' => 'Số điện thoại phải là chữ số',
            'phone.digits' => 'Số điện thoại phải có 10 chữ số',
            'email.email' => 'Vui lòng nhập đúng cấu trúc email',
            'province_code.required' => 'Vui lòng chọn Tỉnh/Thành Phố',
            'district_code.required' => 'Vui lòng chọn Quận/Huyện',
            'ward_code.required' => 'Vui lòng chọn Xã/Phường',
            'address.required' => 'Vui lòng nhập địa chỉ cụ thể',
        ];
    }
}
