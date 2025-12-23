<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Base
{
    use HasFactory;
    public $title = "Banner";
    public $filter = false;
    public $created = false;
    public $timestamps = false;
    
    protected $fillable = [
        'name',
        'description',
        'image',
        'image_m',
        'link',
    ];

    public function configs() {
        $defaultConfigs = parent::defaultListConfigs(false, true, false);
        $listingConfigs = array(
            array(
                'field'     => 'name',
                'name'      => 'Tên banner',
                'type'      => 'text',
                'sort'      => false,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|unique:banners|max:191'],
                'message_validate'  => [
                    'name.required' => 'Tên banner không được bỏ trống',
                    'name.unique' => 'Tên banner không được trùng',
                    'name.max' => 'Tên banner không được vượt quá 191 ký tự'
                ]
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
                'field'     => 'image',
                'name'      => 'Ảnh banner',
                'type'      => 'image',
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['image' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048'],
                'message_validate'  => [
                    'image.required' => 'Hình ảnh banner bắt buộc phải chọn',
                    'image.image' => 'Hình ảnh banner bắt buộc phải là file hình ảnh',
                    'image.mimes' => 'Hình ảnh phải có đuôi là: jpg, jpeg, png, gif, webp',
                    'image.max' => 'Hình ảnh banner bắt buộc kích thước nhỏ hơn 2048',
                ]
            ),
            array(
                'field'     => 'image_m',
                'name'      => 'Ảnh banner mobile',
                'type'      => 'image',
                'listing'   => true,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'description',
                'name'      => 'Mô tả banner',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            )
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }
}
