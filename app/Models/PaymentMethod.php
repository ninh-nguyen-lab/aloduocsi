<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Base
{
    use HasFactory;
    public $title = "Phương thức thanh toán";
    public $filter = true;
    protected $fillable = [
        'name',
        'image',
        'description',
        'slug',
        'status'
    ];

    public function configs() {
        $defaultConfigs = parent::defaultListConfigs();
        $listingConfigs = array(
            array(
                'field'     => 'name',
                'name'      => 'Tên Phương thức thanh toán',
                'type'      => 'text',
                'filter'    =>  'like',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|max:255'],
                'message_validate'  => [
                    'name.required' => 'Tên Phương thức thanh toán không được bỏ trống',
                    'name.max' => 'Tên Phương thức thanh toán không được vượt quá 255 ký tự'
                ]
            ),
            array(
                'field'     => 'icon',
                'name'      => 'Icon phương thức thanh toán',
                'type'      => 'image',
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['icon' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048'],
                'message_validate'  => [
                    'icon.required' => 'Hình ảnh Phương thức thanh toán bắt buộc phải chọn',
                    'icon.image' => 'Hình ảnh Phương thức thanh toán bắt buộc phải là file hình ảnh',
                    'icon.mimes' => 'Hình ảnh phải có đuôi là: jpg, jpeg, png, gif, webp',
                    'icon.max' => 'Hình ảnh Phương thức thanh toán bắt buộc kích thước nhỏ hơn 2048',
                ]
            ),
            array(
                'field'     => 'image',
                'name'      => 'Ảnh QR thanh toán',
                'type'      => 'image',
                'listing'   => true,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'description',
                'name'      => 'Mô tả Phương thức thanh toán',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'slug',
                'name'      => 'Đường dẫn',
                'type'      => 'slug',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
            ),
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }
}
