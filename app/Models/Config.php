<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Config extends Base
{
    use HasFactory;
    public $title = "Cấu hình";
    public $filter = false;
    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'favicon',
        'image',
        'headline',
        'keywords',
        'description',
        'tags',
        'analytics',
        'license',
        'management'
    ];

    public function configs() {
        $defaultConfigs = parent::defaultListConfigs();
        $listingConfigs = array(
            array(
                'field'     => 'name',
                'name'      => 'Tên công ty',
                'type'      => 'text',
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['headline' => 'required'],
                'message_validate'  => [
                    'headline.required' => 'Tên công ty không được bỏ trống'
                ]
            ),
            array(
                'field'     => 'address',
                'name'      => 'Địa chỉ',
                'type'      => 'text',
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['address' => 'required'],
                'message_validate'  => [
                    'address.required' => 'Địa chỉ công ty không được bỏ trống'
                ]
            ),
            array(
                'field'     => 'phone',
                'name'      => 'Số điện thoại',
                'type'      => 'text',
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['phone' => 'required|numeric|digits:10'],
                'message_validate'  => [
                    'phone.required' => 'Số điện thoại công ty không được bỏ trống',
                    'phone.numeric' => 'Số điện thoại phải là chữ số',
                    'phone.digits' => 'Số điện thoại phải có 10 chữ số'
                ]
            ),
            array(
                'field'     => 'hotline',
                'name'      => 'Số Hotline',
                'type'      => 'text',
                'listing'   => true,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'email',
                'name'      => 'Email',
                'type'      => 'text',
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['email' => 'required|email|max:255'],
                'message_validate'  => [
                    'email.required' => 'Email công ty không được bỏ trống',
                    'email.email' => 'Vui lòng nhập đúng email',
                    'email.max' => 'Email không được vượt quá 255 ký tự'
                ]
            ),
            array(
                'field'     => 'page_facebook',
                'name'      => 'Trang Facebook',
                'type'      => 'text',
                'listing'   => true,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'page_zalo',
                'name'      => 'Trang Zalo',
                'type'      => 'text',
                'listing'   => true,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'favicon',
                'name'      => 'Favicon',
                'type'      => 'favicon',
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['favicon' => 'required|file|mimes:ico|max:2048'],
                'message_validate'  => [
                    'favicon.required' => 'Favicon bắt buộc phải chọn',
                    // 'favicon.image' => 'Favicon bắt buộc phải là file hình ảnh',
                    'favicon.mimes' => 'Hình ảnh phải có đuôi là: ico',
                    'favicon.max' => 'Favicon bắt buộc kích thước nhỏ hơn 2048',
                ]
            ),
            array(
                'field'     => 'image',
                'name'      => 'Logo công ty',
                'type'      => 'image',
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['image' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048'],
                'message_validate'  => [
                    'image.required' => 'Logo công ty bắt buộc phải chọn',
                    'image.image' => 'Logo công ty bắt buộc phải là file hình ảnh',
                    'image.mimes' => 'Hình ảnh phải có đuôi là: jpg, jpeg, png, gif, webp',
                    'image.max' => 'Logo công ty bắt buộc kích thước nhỏ hơn 2048',
                ]
            ),
            array(
                'field'     => 'headline',
                'name'      => 'Tiêu đề web',
                'type'      => 'text',
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['headline' => 'required'],
                'message_validate'  => [
                    'headline.required' => 'Tiêu đề trang web không được bỏ trống'
                ]
            ),
            array(
                'field'     => 'keywords',
                'name'      => 'Keywords',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'description',
                'name'      => 'Mô tả trang web',
                'type'      => 'ckeditor',
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['description' => 'required'],
                'message_validate'  => [
                    'description.required' => 'Mô tả trang web không được bỏ trống'
                ]
            ),
            array(
                'field'     => 'content',
                'name'      => 'Nội dung footer',
                'type'      => 'ckeditor',
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['content' => 'required'],
                'message_validate'  => [
                    'content.required' => 'Nội dung footer không được bỏ trống'
                ]
            ),
            array(
                'field'     => 'tags',
                'name'      => 'Tags',
                'type'      => 'tag',
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'analytics',
                'name'      => 'Analytics',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'license',
                'name'      => 'Giấy phép',
                'type'      => 'text',
                'listing'   => false,
                'editing'   => false,
                'required'  => false
            ),
            array(
                'field'     => 'management',
                'name'      => 'Quản lý nội dung',
                'type'      => 'text',
                'listing'   => false,
                'editing'   => false,
                'required'  => false
            ),
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }
}
