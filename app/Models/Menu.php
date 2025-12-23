<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Base
{
    use HasFactory;

    public $title = "Danh mục";
    public $filter = false;
    public $recursive = true;
    protected $fillable = [
        'name',
        'parent_id',
        'image',
        'description',
        'content',
        'slug',
        'status'
    ];

    public function configs() {
        $defaultConfigs = parent::defaultListConfigs();
        $listingConfigs = array(
            array(
                'field'     => 'name',
                'name'      => 'Tên danh mục',
                'type'      => 'text',
                'sort'      => false,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|unique:menus|max:191'],
                'message_validate'  => [
                    'name.required' => 'Tên danh mục không được bỏ trống',
                    'name.unique' => 'Danh mục không được trùng',
                    'name.max' => 'Tên danh mục không được vượt quá 191 ký tự'
                ]
            ),
            array(
                'field'     => 'parent_id',
                'name'      => 'Danh mục cha',
                'type'      => 'dropdownListParent',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'dropdown_list' => ['model' => 'Menu', 'name' => 'list_menu', "default_value" => 0, "default_text" => "Danh Mục Cha"]
            ),
            array(
                'field'     => 'image',
                'name'      => 'Ảnh danh mục',
                'type'      => 'image',
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['image' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048'],
                'message_validate'  => [
                    'image.required' => 'Hình ảnh danh mục bắt buộc phải chọn',
                    'image.image' => 'Hình ảnh danh mục bắt buộc phải là file hình ảnh',
                    'image.mimes' => 'Hình ảnh phải có đuôi là: jpg, jpeg, png, gif, webp',
                    'image.max' => 'Hình ảnh danh mục bắt buộc kích thước nhỏ hơn 2048',
                ]
            ),
            array(
                'field'     => 'description',
                'name'      => 'Mô tả danh mục',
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
                'editing'   => true
            ),
            array(
                'field'     => 'outstanding',
                'name'      => 'Nổi bật',
                'type'      => 'status',
                'sort'      => true,
                'listing'   => true,
                'editing'   => false
            )
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }

    public function productsBySlug(): HasMany
    {
        return $this->hasMany(Product::class, 'm_slug', 'slug')->where('status','=', 2);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'm_id', 'id')->where('status','=', 2);
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')->where('status','=', 2);
    }

    public function childrenProducts()
    {
        return $this->hasManyThrough(Product::class, self::class, 'parent_id', 'm_id', 'id')->where(['products.status' => 2, 'menus.status' => 2]);
    }

    public function parent() {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function getProductCount()
    {
        return $this->products()->count() + $this->childrenProducts()->count();
    }
}
