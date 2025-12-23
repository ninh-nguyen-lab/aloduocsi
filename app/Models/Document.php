<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Base
{
    use HasFactory;
    public $title = "Tài liệu";
    public $filter = true;
    public $created = false;
    protected $fillable = [
        'name',
        'avatar',
        'description',
        'content',
        'slug',
        'status'
    ];

    public function configs() {
        $defaultConfigs = parent::defaultListConfigs();
        $listingConfigs = array(
            array(
                'field'     => 'name',
                'name'      => 'Tên Tài liệu',
                'type'      => 'text',
                'filter'    =>  'like',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|max:191'],
                'message_validate'  => [
                    'name.required' => 'Tên Tài liệu không được bỏ trống',
                    'name.max' => 'Tên Tài liệu không được vượt quá 191 ký tự'
                ]
            ),
            array(
                'field'     => 'avatar',
                'name'      => 'Ảnh Tài liệu',
                'type'      => 'image',
                'listing'   => true,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'description',
                'name'      => 'Mô tả Tài liệu',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'content',
                'name'      => 'Nội dung Tài liệu',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['content' => 'required'],
                'message_validate'  => [
                    'content.required' => 'Tên Tài liệu không được bỏ trống'
                ]
            ),
            array(
                'field'     => 'status',
                'name'      => 'Trạng thái',
                'type'      => 'status',
                'sort'      => true,
                'listing'   => true,
                'editing'   => false
            )
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }
}
