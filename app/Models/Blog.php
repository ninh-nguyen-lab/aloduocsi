<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Blog extends Base
{
    use HasFactory;
    public $title = "Bài viết";
    public $filter = true;
    public $resize = [
        [
            'name'      => 'small',
            'width'     => 300,
            'height'    => 169
        ], [
            'name'      => 'medium',
            'width'     => 600,
            'height'    => 338
        ], [
            'name'      => 'large',
            'width'     => 676,
            'height'    => 380
        ]
    ];
    protected $fillable = [
        'image',
        'headline',
        'description',
        'content',
        'tags',
        'keywords',
        'slug',
        'c_id',
        'status',
        'outstanding'
    ];

    public function configs() {
        $defaultConfigs = parent::defaultListConfigs();
        $listingConfigs = array(
            array(
                'field'     => 'headline',
                'name'      => 'Tiêu đề',
                'type'      => 'text',
                'filter'    =>  'like',
                'sort'      => false,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['headline' => 'required|unique:blogs|max:191'],
                'message_validate'  => [
                    'headline.required' => 'Tiêu đề không được bỏ trống',
                    'headline.unique' => 'Tiêu đề không được trùng',
                    'headline.max' => 'Tiêu đề không được vượt quá 191 ký tự'
                ]
            ),
            array(
                'field'     => 'c_id',
                'name'      => 'Thư mục',
                'type'      => 'dropdownListMenu',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => false,
                'dropdown_list' => ['model' => 'Category', 'name' => 'list_category']
            ),
            array(
                'field'     => 'outstanding',
                'name'      => 'Bài nổi bật',
                'type'      => 'checkboxes',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'image',
                'name'      => 'Ảnh đại diện',
                'type'      => 'image',
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['image' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048'],
                'message_validate'  => [
                    'image.required' => 'Hình ảnh đại diện bắt buộc phải chọn',
                    'image.image' => 'Hình ảnh đại diện bắt buộc phải là file hình ảnh',
                    'image.mimes' => 'Hình ảnh phải có đuôi là: jpg, jpeg, png, gif, webp',
                    'image.max' => 'Hình ảnh đại diện bắt buộc kích thước nhỏ hơn 2048',
                ]
            ),
            array(
                'field'     => 'description',
                'name'      => 'Mô tả bài viết',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['description' => 'required'],
                'message_validate'  => [
                    'description.required' => 'Mô tả bài viết không được bỏ trống'
                ]
            ),
            array(
                'field'     => 'content',
                'name'      => 'Nội dung',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => true
            ),
            array(
                'field'     => 'tags',
                'name'      => 'Tags',
                'type'      => 'tag',
                'filter'    => 'like',
                'listing'   => true,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'keywords',
                'name'      => 'Keywords',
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
                'editing'   => true,
                'required'  => false
            ),
            // array(
            //     'field'     => 'outstanding',
            //     'name'      => 'Bài viết nổi bật',
            //     'type'      => 'status',
            //     'sort'      => false,
            //     'listing'   => true,
            //     'editing'   => true,
            //     'required'  => false
            // ),
            array(
                'field'     => 'status',
                'name'      => 'Trạng thái',
                'type'      => 'status',
                'sort'      => true,
                'listing'   => true,
                'editing'   => false
            ),
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }

    public function category(): HasOne
    {
        return $this->hasOne(Category::class, 'id', 'c_id')->withDefault(['name' => '']);
    }
}
