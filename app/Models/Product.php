<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Base
{
    use HasFactory;

    public $title = "Sản Phẩm";
    protected $table = 'products';
    protected $fillable = ['name', 'price', 'price_sale', 'avatar', 'content', 'comment', 'status', 'm_id', 'pk_id'];
    protected $guarded = ['id'];
    protected $primaryKey = 'id';
    public function configs() {
        $defaultConfigs = parent::defaultListConfigs();
        $listingConfigs = array(
            array(
                'field'     => 'name',
                'name'      => 'Tên sản phẩm',
                'type'      => 'text',
                'filter'    => 'like',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['name' => 'required|unique:products|max:191'],
                'message_validate'  => [
                    'name.required' => 'Tên sản phẩm không được bỏ trống',
                    'name.unique' => 'Sản phẩm không được trùng',
                    'name.max' => 'Tên sản phẩm không được vượt quá 191 ký tự'
                ],
                'tab'       => 'information'
            ),
            array(
                'field'     => 'code',
                'name'      => 'Mã sản phẩm',
                'type'      => 'text',
                'filter'    => 'equal',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => false,
                'tab'       => 'information'
            ),
            array(
                'field'     => 'price',
                'name'      => 'Giá sản phẩm',
                'type'      => 'number',
                'filter'    => 'between',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['price' => 'required|numeric'],
                'message_validate'  => [
                    'price.required' => 'Giá sản phẩm không được bỏ trống',
                    'price.numeric' => 'Giá sản phẩm phải là chữ số'
                ],
                'tab'       => 'information'
            ),
            array(
                'field'     => 'price_sale',
                'name'      => 'Giá khuyến mãi',
                'type'      => 'number',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => false,
                'tab'       => 'information'
            ),
            array(
                'field'     => 'm_id',
                'name'      => 'Danh mục',
                'type'      => 'dropdownListMenu',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'dropdown_list' => ['model' => 'Menu', 'name' => 'list_menu'],
                'tab'       => 'information'
            ),
            array(
                'field'     => 'd_id',
                'name'      => 'Dạng bào chế',
                'type'      => 'dropdownListMenu',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => false,
                'dropdown_list' => ['model' => 'DosageForm', 'name' => 'list_dosageform'],
                'tab'       => 'extra'
            ),
            array(
                'field'     => 's_id',
                'name'      => 'Đối tượng',
                'type'      => 'dropdownList',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => false,
                'dropdown_list' => ['model' => 'Subject', 'name' => 'list_subject'],
                'tab'       => 'extra'
            ),
            array(
                'field'     => 'b_id',
                'name'      => 'Nhà sản xuất',
                'type'      => 'dropdownList',
                'sort'      => true,
                'listing'   => true,
                'editing'   => true,
                'required'  => false,
                'dropdown_list' => ['model' => 'Brand', 'name' => 'list_brand'],
                'tab'       => 'extra'
            ),
            array(
                'field'     => 'o_id',
                'name'      => 'Xuất xứ',
                'type'      => 'dropdownList',
                'sort'      => true,
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'dropdown_list' => ['model' => 'Origin', 'name' => 'list_origin'],
                'tab'       => 'extra'
            ),
            array(
                'field'     => 'ingredients',
                'name'      => 'Thành phần',
                'type'      => 'modal',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'tab'       => 'extra'
            ),
            array(
                'field'     => 'questions',
                'name'      => 'Câu hỏi thường gặp',
                'type'      => 'modal',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'tab'       => 'extra'
            ),
            array(
                'field'     => 'pk_id',
                'name'      => 'Quy cách',
                'type'      => 'dropdownList',
                'sort'      => true,
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'dropdown_list' => ['model' => 'Pack', 'name' => 'list_pack'],
                'tab'       => 'extra'
            ),
            array(
                'field'     => 'avatar',
                'name'      => 'Ảnh sản phẩm',
                'type'      => 'image',
                'listing'   => true,
                'editing'   => true,
                'required'  => true,
                'validate'  => ['avatar' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048'],
                'message_validate'  => [
                    'avatar.required' => 'Hình ảnh sản phẩm bắt buộc phải chọn',
                    'avatar.image' => 'Hình ảnh sản phẩm bắt buộc phải là file hình ảnh',
                    'avatar.mimes' => 'Hình ảnh phải có đuôi là: jpg, jpeg, png, gif, webp',
                    'avatar.max' => 'Hình ảnh sản phẩm bắt buộc kích thước nhỏ hơn 2048',
                ],
                'tab'       => 'information'
            ),
            array(
                'field'     => 'images',
                'name'      => 'Ảnh liên quan sản phẩm',
                'type'      => 'images',
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'model_images'  => ["store_as" => "photos", "model" => "Image", "foreign_id" => "p_id"],
                'validate'  => ['images.*' => 'image|mimes:jpg,jpeg,png,gif,webp|max:2048'],
                'message_validate'  => [
                    'images.image' => 'Hình ảnh liên quan sản phẩm bắt buộc phải là file hình ảnh',
                    'images.mimes' => 'Hình ảnh liên quan phải có đuôi là: jpg, jpeg, png, gif, webp',
                    'images.max' => 'Hình ảnh liên quan sản phẩm bắt buộc kích thước nhỏ hơn 2048',
                ],
                'tab'       => 'information'
            ),
            array(
                'field'     => 'description',
                'name'      => 'Giới thiệu công dụng',
                'type'      => 'textarea',
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'tab'       => 'information'
            ),
            array(
                'field'     => 'content',
                'name'      => 'Mô tả sản phẩm',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'tab'       => 'detail'
            ),
            array(
                'field'     => 'support',
                'name'      => 'Hỗ trợ',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'tab'       => 'information'
            ),
            array(
                'field'     => 'ingredient',
                'name'      => 'Thành phần',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'tab'       => 'detail'
            ),
            array(
                'field'     => 'uses',
                'name'      => 'Công dụng',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'tab'       => 'detail'
            ),
            array(
                'field'     => 'dosage',
                'name'      => 'Liều dùng',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'tab'       => 'detail'
            ),
            array(
                'field'     => 'side_effects',
                'name'      => 'Tác dụng phụ',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'tab'       => 'detail'
            ),
            array(
                'field'     => 'note',
                'name'      => 'Lưu ý',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'tab'       => 'detail'
            ),
            array(
                'field'     => 'conserve',
                'name'      => 'Bảo quản',
                'type'      => 'ckeditor',
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'tab'       => 'detail'
            ),
            array(
                'field'     => 'resistance',
                'name'      => 'Danh mục tăng sức đề kháng',
                'type'      => 'checkboxes',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'tab'       => 'extra'
            ),
            array(
                'field'     => 'slug',
                'name'      => 'Đường dẫn',
                'type'      => 'slug',
                'sort'      => false,
                'listing'   => false,
                'editing'   => true,
                'required'  => false,
                'tab'       => null
            ),
            array(
                'field'     => 'status',
                'name'      => 'Trạng thái',
                'type'      => 'status',
                'sort'      => false,
                'listing'   => true,
                'editing'   => false
            ),
        );

        return array_merge($listingConfigs, $defaultConfigs);
    }

    public function images(): HasMany
    {
        return $this->hasMany(Image::class, 'p_id', 'id');
    }

    public function ingredients(): HasMany
    {
        return $this->hasMany(Ingredient::class, 'p_id', 'id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'p_id', 'id');
    }

    public function menu(): HasOne
    {
        return $this->hasOne(Menu::class, 'id', 'm_id')->withDefault(['name' => '']);
    }

    public function dosageform(): HasOne
    {
        return $this->hasOne(DosageForm::class, 'id', 'd_id')->withDefault(['name' => '']);
    }

    public function subject(): HasOne
    {
        return $this->hasOne(Subject::class, 'id', 's_id')->withDefault(['name' => '']);
    }

    public function brand(): HasOne
    {
        return $this->hasOne(Brand::class, 'id', 'b_id')->withDefault(['name' => '']);
    }

    public function origin(): HasOne
    {
        return $this->hasOne(Origin::class, 'id', 'o_id')->withDefault(['name' => '']);
    }

    public function pack(): HasOne
    {
        return $this->hasOne(Pack::class, 'id', 'pk_id')->withDefault(['name' => '']);
    }
}
