<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Base
{
    use HasFactory;
    public $title = "Slider";
    public $filter = false;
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
                'name'      => 'Tên slider',
                'type'      => 'text',
                'sort'      => false,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|max:100'],
                'message_validate'  => [
                    'name.required' => 'Tên slider không được bỏ trống',
                    'name.max' => 'Tên slider không được vượt quá 100 ký tự'
                ]
            ),
            array(
                'field'     => 'image',
                'name'      => 'Ảnh slider',
                'type'      => 'image',
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['image' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048'],
                'message_validate'  => [
                    'image.required' => 'Hình ảnh slider bắt buộc phải chọn',
                    'image.image' => 'Hình ảnh slider bắt buộc phải là file hình ảnh',
                    'image.mimes' => 'Hình ảnh phải có đuôi là: jpg, jpeg, png, gif, webp',
                    'image.max' => 'Hình ảnh slider bắt buộc kích thước nhỏ hơn 2048',
                ]
            ),
            array(
                'field'     => 'image_m',
                'name'      => 'Ảnh slider mobile',
                'type'      => 'image',
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['image_m' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048'],
                'message_validate'  => [
                    'image_m.required' => 'Hình ảnh slider mobile bắt buộc phải chọn',
                    'image_m.image' => 'Hình ảnh slider mobile bắt buộc phải là file hình ảnh',
                    'image_m.mimes' => 'Hình ảnh phải có đuôi là: jpg, jpeg, png, gif, webp',
                    'image_m.max' => 'Hình ảnh slider mobile bắt buộc kích thước nhỏ hơn 2048',
                ]
            ),
            array(
                'field'     => 'description',
                'name'      => 'Mô tả slider',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'link',
                'name'      => 'Đường dẫn',
                'type'      => 'text',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'status',
                'name'      => 'Trạng thái',
                'type'      => 'status',
                'sort'      => true,
                'listing'   => true,
                'editing'   => false
            ),
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }
}
