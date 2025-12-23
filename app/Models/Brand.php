<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Base
{
    use HasFactory;

    public $title = "Thương hiệu";
    public $filter = true;
    protected $fillable = [
        'name',
        'avatar',
        'description',
        'status'
    ];

    public function configs() {
        $defaultConfigs = parent::defaultListConfigs();
        $listingConfigs = array(
            array(
                'field'     => 'name',
                'name'      => 'Tên thương hiệu',
                'type'      => 'text',
                'filter'    =>  'like',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|unique:brands|max:100'],
                'message_validate'  => [
                    'name.required' => 'Tên thương hiệu không được bỏ trống',
                    'name.unique' => 'Thương hiệu không được trùng',
                    'name.max' => 'Tên thương hiệu không được vượt quá 100 ký tự'
                ]
            ),
            array(
                'field'     => 'avatar',
                'name'      => 'Ảnh thương hiệu',
                'type'      => 'image',
                'listing'   => true,
                'editing'   => true,
                'required'  => false,
            ),
            array(
                'field'     => 'description',
                'name'      => 'Mô tả thương hiệu',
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
