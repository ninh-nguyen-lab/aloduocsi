<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;

class Admin extends Base implements AuthenticatableContract
{
    use HasFactory;
    use Authenticatable;
    public $title = "Quản trị viên";

    public function configs() {
        $defaultConfigs = parent::defaultListConfigs();
        $listingConfigs = array(
            array(
                'field' => 'id',
                'name'  => 'ID',
                'type'  => 'text',
                'sort'      => false,
                'listing'   => true,
                'editing'   => false
            ),
            array(
                'field' => 'name',
                'name'  => 'Tên quản trị viên',
                'type'  => 'text',
                'filter'    => true,
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'validate'  => 'required|max:100'
            ),
            array(
                'field' => 'email',
                'name'  => 'Email',
                'type'  => 'text',
                'filter'    => true,
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'validate'  => 'required'
            )
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }
}
