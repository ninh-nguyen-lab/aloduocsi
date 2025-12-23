<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Base
{
    use HasFactory;
    public $title = "Dược liệu";
    public $filter = true;
    protected $fillable = [
        'name',
        'sub_title',
        'description',
        'content',
        'element',
        'function',
        'used',
        'remedy',
        'note',
        'consult',
        'status'
    ];

    public function configs() {
        $defaultConfigs = parent::defaultListConfigs();
        $listingConfigs = array(
            array(
                'field'     => 'name',
                'name'      => 'Tên dược liệu',
                'type'      => 'text',
                'sort'      => true,
                'filter'    => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|unique:medicines|max:191'],
                'message_validate'  => [
                    'name.required' => 'Tên dược liệu không được bỏ trống',
                    'name.unique' => 'Tên được liệu không được trùng',
                    'name.max' => 'Tên dược liệu không được vượt quá 191 ký tự'
                ]
            ), array(
                'field'     => 'sub_title',
                'name'      => 'Tiêu đề phụ',
                'type'      => 'text',
                'sort'      => true,
                'filter'    => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['sub_title' => 'required|max:255'],
                'message_validate'  => [
                    'sub_title.required' => 'Tiêu đề phụ không được bỏ trống',
                    'sub_title.max' => 'Tiêu đề phụ không được vượt quá 255 ký tự'
                ]
            ), array(
                'field'     => 'description',
                'name'      => 'Mô tả ngắn',
                'type'      => 'textarea',
                'listing'   => false,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['description' => 'required'],
                'message_validate'  => [
                    'description.required' => 'Mô tả ngắn không được bỏ trống'
                ]
            ), array(
                'field'     => 'content',
                'name'      => 'Mô tả dược liệu',
                'type'      => 'ckeditor',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['content' => 'required'],
                'message_validate'  => [
                    'content.required' => 'Mô tả dược liệu không được bỏ trống'
                ]
            ), array(
                'field'     => 'element',
                'name'      => 'Thành phần hóa học',
                'type'      => 'ckeditor',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ), array(
                'field'     => 'function',
                'name'      => 'Tác dụng dược lý',
                'type'      => 'ckeditor',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ), array(
                'field'     => 'used',
                'name'      => 'Liều dùng, cách dùng',
                'type'      => 'ckeditor',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ), array(
                'field'     => 'remedy',
                'name'      => 'Bài thuốc',
                'type'      => 'ckeditor',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ), array(
                'field'     => 'note',
                'name'      => 'Lưu ý khi sử dụng',
                'type'      => 'ckeditor',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ), array(
                'field'     => 'consult',
                'name'      => 'Nguồn tham khảo',
                'type'      => 'ckeditor',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ), array(
                'field'     => 'slug',
                'name'      => 'Đường dẫn',
                'type'      => 'slug',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true
            )
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }
}
