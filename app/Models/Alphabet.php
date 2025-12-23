<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alphabet extends Base
{
    use HasFactory;
    public $title = "Bảng chữ cái";
    public $filter = true;
    public $created = false;
    protected $fillable = [
        'name',
        'slug',
        'status'
    ];

    public function configs() {
        $defaultConfigs = parent::defaultListConfigs();
        $listingConfigs = array(
            array(
                'field'     => 'name',
                'name'      => 'Ký tự',
                'type'      => 'text',
                'filter'    => 'like',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|unique:alphabets|max:255'],
                'message_validate'  => [
                    'name.required' => 'Ký tự không được bỏ trống',
                    'name.unique' => 'Ký tự không được trùng',
                    'name.max' => 'Ký tự không được vượt quá 255 ký tự'
                ]
            ),
            array(
                'field'     => 'slug',
                'name'      => 'Đường dẫn',
                'type'      => 'slug',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            )
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }
}
