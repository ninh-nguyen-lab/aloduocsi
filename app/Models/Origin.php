<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Origin extends Base
{
    use HasFactory;
    public $title = "Xuất xứ";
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
                'name'      => 'Nơi xuất xứ',
                'type'      => 'text',
                'filter'    =>  'like',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|unique:origins|max:191'],
                'message_validate'  => [
                    'name.required' => 'Nơi xuất xứ không được bỏ trống',
                    'name.unique' => 'Nơi xuất xứ không được trùng',
                    'name.max' => 'Nơi xuất xứ không được vượt quá 191 ký tự'
                ]
            ),
            array(
                'field'     => 'description',
                'name'      => 'Mô tả xuất xứ',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            )
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }
}
