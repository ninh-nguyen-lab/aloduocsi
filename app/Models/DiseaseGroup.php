<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiseaseGroup extends Base
{
    use HasFactory;
    public $title = "Nhóm bệnh";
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
                'name'      => 'Tên nhóm bệnh',
                'type'      => 'text',
                'filter'    =>  'like',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|max:191'],
                'message_validate'  => [
                    'name.required' => 'Tên nhóm bệnh không được bỏ trống',
                    'name.max' => 'Tên nhóm bệnh không được vượt quá 191 ký tự'
                ]
            ),
            array(
                'field'     => 'image',
                'name'      => 'Ảnh nhóm bệnh',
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
                'name'      => 'Mô tả nhóm bệnh',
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
        return $this->hasMany(Sick::class, 'd_id', 'id')->where('status','=', 2);
    }
}
