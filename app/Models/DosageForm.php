<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DosageForm extends Base
{
    use HasFactory;
    public $title = "Dạng bào chế";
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
                'name'      => 'Dạng bào chế',
                'type'      => 'text',
                'filter'    =>  'like',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|max:191'],
                'message_validate'  => [
                    'name.required' => 'Dạng bào chế không được bỏ trống',
                    'name.max' => 'Dạng bào chế không được vượt quá 191 ký tự'
                ]
            ),
            array(
                'field'     => 'description',
                'name'      => 'Mô tả Dạng bào chế',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            )
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }
}
