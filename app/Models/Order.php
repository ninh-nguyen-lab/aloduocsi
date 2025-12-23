<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Base
{
    use HasFactory;
    public $title = "Đơn hàng";
    public $filter = true;
    public $created = false;
    public $delete = false;
    protected $fillable = [
        'note',
        'total',
        'c_id',
        'p_id',
        'province_code',
        'district_code',
        'ward_code',
        'status'
    ];

    public function configs() {
        $defaultConfigs = parent::defaultListConfigs(true, false, false);
        $listingConfigs = array(
            array(
                'field'     => 'order_time',
                'name'      => 'Thời điểm đặt hàng',
                'type'      => 'text',
                'sort'      => true,
                'listing'   => true,
                'detail'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'c_id',
                'name'      => 'Tên khách hàng',
                'type'      => 'dropdownList',
                'sort'      => true,
                'listing'   => true,
                'detail'   => true,
                'required'  => false,
                'dropdown_list' => ['model' => 'Customer', 'name' => 'list_customer', 'value' => "name"],
            ),
            array(
                'field'     => 'phone',
                'name'      => 'Số điện thoại',
                'type'      => 'relationship',
                'sort'      => true,
                'listing'   => true,
                'detail'   => true,
                'required'  => false,
                'relationship_list' => ['model' => 'Customer', 'name' => 'list_customer'],
            ),
            array(
                'field'     => 'email',
                'name'      => 'Email',
                'type'      => 'relationship',
                'sort'      => true,
                'listing'   => false,
                'detail'    => true,
                'required'  => false,
                'relationship_list' => ['model' => 'Customer', 'name' => 'list_customer'],
            ),
            array(
                'field'     => 'address',
                'name'      => 'Địa chỉ giao',
                'type'      => 'relationship',
                'sort'      => true,
                'listing'   => true,
                'detail'   => true,
                'required'  => false,
                'relationship_list' => ['model' => 'Customer', 'name' => 'list_customer'],
            ),
            array(
                'field'     => 'p_id',
                'name'      => 'Phương thức thanh toán',
                'type'      => 'dropdownList',
                'sort'      => true,
                'listing'   => true,
                'detail'   => true,
                'required'  => false,
                'dropdown_list' => ['model' => 'PaymentMethod', 'name' => 'list_paymentMethod', 'value' => "name"],
            ),
            array(
                'field'     => 'total',
                'name'      => 'Tổng tiền',
                'filter'    => 'like',
                'type'      => 'price',
                'sort'      => true,
                'listing'   => true,
                'detail'   => true,
                'required'  => false
            ),   
            array(
                'field'     => 'note',
                'name'      => 'Ghi chú đơn hàng',
                'type'      => 'text',
                'listing'   => true,
                'detail'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'order_detail',
                'name'      => 'Chi tiết đơn hàng',
                'type'      => 'table',
                'sort'      => false,
                'listing'   => false,
                'detail'    => true,
                'required'  => false,
                'table_list' => ['model' => 'OrderDetail', 'name' => 'list_orderDetail'],
            ),        
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }

    public function orderDetail()
    {
        return $this->hasMany(OrderDetail::class, 'o_id', 'id');
    }

    public function customer()
    {
        return $this->hasOne(Customer::class, 'id', 'c_id')->withDefault(['name' => '']);
    }

    public function paymentMethod()
    {
        return $this->hasOne(PaymentMethod::class, 'id', 'p_id')->withDefault(['name' => '']);
    }
}
