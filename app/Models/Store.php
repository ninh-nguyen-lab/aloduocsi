<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Base
{
    use HasFactory;
    public $title = "Cửa hàng";
    protected $table = 'stores';
    protected $fillable = ['name', 'image', 'address', 'operating_time', 'phone', 'description', 'map', 'status'];
    protected $guarded = ['id'];
    protected $primaryKey = 'id';
    public function configs() {
        $defaultConfigs = parent::defaultListConfigs();
        $listingConfigs = array(
            array(
                'field'     => 'name',
                'name'      => 'Tên cửa hàng',
                'type'      => 'text',
                'filter'    =>  'like',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|max:191'],
                'message_validate'  => [
                    'name.required' => 'Tên cửa hàng không được bỏ trống',
                    'name.max' => 'Tên cửa hàng không được vượt quá 191 ký tự'
                ]
            ),
            array(
                'field'     => 'image',
                'name'      => 'Ảnh cửa hàng',
                'type'      => 'image',
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['image' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048'],
                'message_validate'  => [
                    'image.required' => 'Hình ảnh cửa hàng bắt buộc phải chọn',
                    'image.image' => 'Hình ảnh cửa hàng bắt buộc phải là file hình ảnh',
                    'image.mimes' => 'Hình ảnh phải có đuôi là: jpg, jpeg, png, gif, webp',
                    'image.max' => 'Hình ảnh cửa hàng bắt buộc kích thước nhỏ hơn 2048',
                ]
            ),
            array(
                'field'     => 'images',
                'name'      => 'Ảnh liên quan cửa hàng',
                'type'      => 'images',
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'model_images'  => ["store_as" => "stores", "model" => "StoreImage", "foreign_id" => "s_id"],
                'validate'  => ['images.*' => 'image|mimes:jpg,jpeg,png,gif,webp|max:2048'],
                'message_validate'  => [
                    'images.image' => 'Hình ảnh liên quan cửa hàng bắt buộc phải là file hình ảnh',
                    'images.mimes' => 'Hình ảnh liên quan phải có đuôi là: jpg, jpeg, png, gif, webp',
                    'images.max' => 'Hình ảnh liên quan cửa hàng bắt buộc kích thước nhỏ hơn 2048',
                ]
            ),
            array(
                'field'     => 'address',
                'name'      => 'Địa chỉ cửa hàng',
                'type'      => 'text',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'operating_time',
                'name'      => 'Thời gian hoạt động',
                'type'      => 'text',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'phone',
                'name'      => 'Điện thoại',
                'type'      => 'text',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'description',
                'name'      => 'Giới thiệu cửa hàng',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'map',
                'name'      => 'Bản đồ',
                'type'      => 'textarea',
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
                'editing'   => true
            ),
            array(
                'field'     => 'status',
                'name'      => 'Trạng thái',
                'type'      => 'status',
                'sort'      => false,
                'listing'   => true,
                'editing'   => false
            )
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }

    public function images(): HasMany
    {
        return $this->hasMany(StoreImage::class, 's_id', 'id');
    }
}
