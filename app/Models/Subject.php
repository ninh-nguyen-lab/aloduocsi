<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Base
{
    use HasFactory;
    public $title = "Đối tượng";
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
                'name'      => 'Tên đối tượng',
                'type'      => 'text',
                'filter'    =>  'like',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|max:255'],
                'message_validate'  => [
                    'name.required' => 'Tên đối tượng không được bỏ trống',
                    'name.max' => 'Tên đối tượng không được vượt quá 255 ký tự'
                ]
            ),
            array(
                'field'     => 'description',
                'name'      => 'Mô tả đối tượng',
                'type'      => 'ckeditor',
                'listing'   => true,
                'editing'   => true,
                'required'  => false
            )
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }
}
