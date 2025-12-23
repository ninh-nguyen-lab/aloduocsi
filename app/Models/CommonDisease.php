<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommonDisease extends Base
{
    use HasFactory;
    public $title = "Bệnh thường gặp";
    public $filter = true;
    public $created = false;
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
                'field'     => 'id',
                'name'      => 'ID',
                'type'      => 'text',
                'filter'    => 'equal',
                'sort'      => true,
                'listing'   => true,
                'editing'   => false
            ),
            array(
                'field'     => 'name',
                'name'      => 'Tên bệnh thường gặp',
                'type'      => 'text',
                'filter'    =>  'like',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|max:191'],
                'message_validate'  => [
                    'name.required' => 'Tên bệnh thường gặp không được bỏ trống',
                    'name.max' => 'Tên bệnh thường gặp không được vượt quá 191 ký tự'
                ]
            ),
            array(
                'field'     => 'image',
                'name'      => 'Ảnh bệnh thường gặp',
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
                'field'     => 'description',
                'name'      => 'Mô tả bệnh thường gặp',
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

    public function sicks()
    {
        return $this->hasMany(Sick::class, 'c_id', 'id')->where('status','=', 2);
    }
}
