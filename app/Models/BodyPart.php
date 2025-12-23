<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BodyPart extends Base
{
    use HasFactory;
    public $title = "Bộ phận cơ thể";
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
                'sort'      => false,
                'listing'   => true,
                'editing'   => false
            ),
            array(
                'field'     => 'name',
                'name'      => 'Tên bộ phận cơ thể',
                'type'      => 'text',
                'filter'    =>  'like',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|max:191'],
                'message_validate'  => [
                    'name.required' => 'Tên bộ phận cơ thể không được bỏ trống',
                    'name.max' => 'Tên bộ phận cơ thể không được vượt quá 191 ký tự'
                ]
            ),
            array(
                'field'     => 'image',
                'name'      => 'Ảnh bộ phận cơ thể',
                'type'      => 'image',
                'listing'   => true,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'description',
                'name'      => 'Mô tả bộ phận cơ thể',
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
        return $this->hasMany(Sick::class, 'b_id', 'id')->where('status','=', 2);
    }
}
