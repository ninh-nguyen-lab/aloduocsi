<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Substance extends Base
{
    use HasFactory;
    public $title = "Dược chất";
    public $filter = true;
    protected $fillable = [
        'name',
        'headline',
        'description',
        'assign',
        'contraindications',
        'used',
        'side_effects',
        'note',
        'overdose',
        'pharmacodynamic',
        'pharmacokinetics',
        'interactive',
        'consult',
        'status'
    ];

    public function configs() {
        $defaultConfigs = parent::defaultListConfigs();
        $listingConfigs = array(
            array(
                'field'     => 'name',
                'name'      => 'Tên dược chất',
                'type'      => 'text',
                'sort'      => true,
                'filter'    => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|unique:substances|max:191'],
                'message_validate'  => [
                    'name.required' => 'Tên dược chất không được bỏ trống',
                    'name.unique' => 'Tên dược chất không được trùng',
                    'name.max' => 'Tên dược chất không được vượt quá 191 ký tự'
                ]
            ), array(
                'field'     => 'headline',
                'name'      => 'Tiêu đề',
                'type'      => 'text',
                'sort'      => true,
                'filter'    => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['headline' => 'required|max:255'],
                'message_validate'  => [
                    'headline.required' => 'Tiêu đề không được bỏ trống',
                    'headline.max' => 'Tiêu đề không được vượt quá 255 ký tự'
                ]
            ), array(
                'field'     => 'other_name',
                'name'      => 'Tên gọi khác',
                'type'      => 'modal',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'model'     => "OtherName"
            ), array(
                'field'     => 'description',
                'name'      => 'Mô tả dược chất',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['description' => 'required'],
                'message_validate'  => [
                    'description.required' => 'Mô tả dược chất không được bỏ trống'
                ]
            ), array(
                'field'     => 'assign',
                'name'      => 'Chỉ định',
                'type'      => 'ckeditor',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ), array(
                'field'     => 'contraindications',
                'name'      => 'Chống chỉ định',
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
                'field'     => 'side_effects',
                'name'      => 'Tác dụng phụ',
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
                'field'     => 'overdose',
                'name'      => 'Quá liều và quên liều',
                'type'      => 'ckeditor',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ), array(
                'field'     => 'pharmacodynamic',
                'name'      => 'Dược lực học',
                'type'      => 'ckeditor',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ), array(
                'field'     => 'pharmacokinetics',
                'name'      => 'Dược động học',
                'type'      => 'ckeditor',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false
            ), array(
                'field'     => 'interactive',
                'name'      => 'Tương tác thuốc',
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

    public function other_name(): HasMany
    {
        return $this->hasMany(OtherName::class, 's_id', 'id');
    }
}
