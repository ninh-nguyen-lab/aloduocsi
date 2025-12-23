<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sick extends Base
{
    use HasFactory;
    public $title = "Bệnh";
    public $filter = true;
    protected $fillable = [
        'image',
        'name',
        'description',
        'content',
        'symptom',
        'causes',
        'risks',
        'cure',
        'living_mode',
        'tags',
        'keywords',
        'slug',
        'b_id',
        'c_id',
        'd_id',
        'status',
        'seasonal_illness'
    ];

    public function configs() {
        $defaultConfigs = parent::defaultListConfigs();
        $listingConfigs = array(
            array(
                'field'     => 'name',
                'name'      => 'Tên bệnh',
                'type'      => 'text',
                'filter'    => 'like',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|unique:sicks|max:191'],
                'message_validate'  => [
                    'name.required' => 'Tên bệnh không được bỏ trống',
                    'name.unique' => 'Tên bệnh không được trùng',
                    'name.max' => 'Tên bệnh không được vượt quá 191 ký tự'
                ]
            ),
            array(
                'field'     => 'headline',
                'name'      => 'Tiêu đề bài viết',
                'type'      => 'text',
                'filter'    => 'like',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['headline' => 'required|max:255'],
                'message_validate'  => [
                    'headline.required' => 'Tiêu đề không được bỏ trống',
                    'headline.max' => 'Tiêu đề không được vượt quá 255 ký tự'
                ]
            ),
            array(
                'field'     => 'image',
                'name'      => 'Ảnh đại diện',
                'type'      => 'image',
                'listing'   => false,
                'editing'   => false,
                'required'  => false
            ),
            array(
                'field'     => 'images',
                'name'      => 'Ảnh liên quan đến bệnh',
                'type'      => 'images',
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'model_images'  => ["store_as" => "sicks", "model" => "SickImage", "foreign_id" => "s_id"],
                'validate'  => ['images.*' => 'image|mimes:jpg,jpeg,png,gif,webp|max:2048'],
                'message_validate'  => [
                    'images.image' => 'Hình ảnh liên quan bệnh bắt buộc phải là file hình ảnh',
                    'images.mimes' => 'Hình ảnh liên quan phải có đuôi là: jpg, jpeg, png, gif, webp',
                    'images.max' => 'Hình ảnh liên quan bệnh bắt buộc kích thước nhỏ hơn 2048',
                ]
            ),
            array(
                'field'     => 'seasonal_illness',
                'name'      => 'Bệnh theo mùa',
                'type'      => 'checkboxes',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'b_id',
                'name'      => 'Bộ phận cơ thể',
                'type'      => 'dropdownListParent',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => false,
                'dropdown_list' => ['model' => 'BodyPart', 'name' => 'list_bodyPart', "default_value" => null, "default_text" => "Không thuộc"]
            ),
            array(
                'field'     => 'c_id',
                'name'      => 'Bệnh thường gặp',
                'type'      => 'dropdownListParent',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => false,
                'dropdown_list' => ['model' => 'CommonDisease', 'name' => 'list_commonDisease', "default_value" => null, "default_text" => "Không thuộc"]
            ),
            array(
                'field'     => 'd_id',
                'name'      => 'Nhóm bệnh',
                'type'      => 'dropdownListParent',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => false,
                'dropdown_list' => ['model' => 'DiseaseGroup', 'name' => 'list_diseaseGroup', "default_value" => null, "default_text" => "Không thuộc"]
            ),
            array(
                'field'     => 'description',
                'name'      => 'Mô tả bệnh',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['description' => 'required'],
                'message_validate'  => [
                    'description.required' => 'Mô tả bệnh không được bỏ trống'
                ]
            ),
            array(
                'field'     => 'content',
                'name'      => 'Tìm hiểu chung',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => true,
                'message_validate'  => [
                    'content.required' => 'Tìm hiểu chung không được bỏ trống'
                ]
            ),
            array(
                'field'     => 'symptom',
                'name'      => 'Triệu chứng',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'causes',
                'name'      => 'Nguyên nhân',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'risks',
                'name'      => 'Nguy cơ',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'cure',
                'name'      => 'Điều trị',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'living_mode',
                'name'      => 'Chế độ sinh hoạt',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ),
            array(
                'field'     => 'reference',
                'name'      => 'Nguồn tham khảo',
                'type'      => 'ckeditor',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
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

    public function images()
    {
        return $this->hasMany(SickImage::class, 's_id', 'id');
    }

    public function bodyPart()
    {
        return $this->hasOne(BodyPart::class, 'id', 'b_id')->withDefault(['name' => '']);
    }

    public function commonDisease()
    {
        return $this->hasOne(CommonDisease::class, 'id', 'c_id')->withDefault(['name' => '']);
    }

    public function diseaseGroup()
    {
        return $this->hasOne(DiseaseGroup::class, 'id', 'd_id')->withDefault(['name' => '']);
    }
}
