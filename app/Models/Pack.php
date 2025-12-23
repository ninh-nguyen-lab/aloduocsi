<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pack extends Base
{
    use HasFactory;
    public $title = "Quy cách đóng gói";
    public $filter = true;
    protected $fillable = [
        'name',
        'description',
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
                'name'      => 'Quy cách đóng gói',
                'type'      => 'text',
                'filter'    =>  'like',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|unique:packs|max:100'],
                'message_validate'  => [
                    'name.required' => 'Quy cách đóng gói không được bỏ trống',
                    'name.unique' => 'Quy cách đóng gói không được trùng',
                    'name.max' => 'Quy cách đóng gói không được vượt quá 100 ký tự'
                ]
            ),
            array(
                'field'     => 'description',
                'name'      => 'Mô tả quy cách đóng gói',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['description' => 'required'],
                'message_validate'  => [
                    'description.required' => 'Mô tả quy cách đóng gói không được bỏ trống'
                ]
            )
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }
}
