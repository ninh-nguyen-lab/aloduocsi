<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Base
{
    use HasFactory;
    public $title = "Thư mục";
    public $filter = false;
    public $recursive = true;
    protected $fillable = [
        'parent_id',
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
                'field'     => 'name',
                'name'      => 'Tên thư mục',
                'type'      => 'text',
                'filter'    =>  'like',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|unique:categories|max:191'],
                'message_validate'  => [
                    'name.required' => 'Tên thư mục không được bỏ trống',
                    'name.unique' => 'Thư mục không được trùng',
                    'name.max' => 'Tên thư mục không được vượt quá 191 ký tự'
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
                'dropdown_list' => ['model' => 'Category', 'name' => 'list_category', "default_value" => 0, "default_text" => "Danh Mục Cha"]
            ),
            array(
                'field'     => 'image',
                'name'      => 'Ảnh danh mục',
                'type'      => 'image',
                'listing'   => true,
                'editing'   => true,
                'required'  => false,
                'validate'  => ['image' => 'image|mimes:jpg,jpeg,png,gif,webp|max:2048'],
                'message_validate'  => [
                    'image.image' => 'Hình ảnh danh mục bắt buộc phải là file hình ảnh',
                    'image.mimes' => 'Hình ảnh phải có đuôi là: jpg, jpeg, png, gif, webp',
                    'image.max' => 'Hình ảnh danh mục bắt buộc kích thước nhỏ hơn 2048',
                ]
            ),
            array(
                'field'     => 'description',
                'name'      => 'Mô tả thư mục',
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
                'field'     => 'status',
                'name'      => 'Trạng thái',
                'type'      => 'status',
                'sort'      => true,
                'listing'   => true,
                'editing'   => false
            )
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }

    public function blogs()
    {
        return $this->hasMany(Blog::class, 'c_id', 'id')->where('status','=', 2);
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')->where('status','=', 2);
    }

    public function parent() {
        return $this->belongsTo(self::class, 'parent_id');
    }
}
