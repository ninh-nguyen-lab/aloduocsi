<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id')->comment('Mã sản phẩm');
            $table->string('name', 191)->comment('Tên sản phẩm # Tên sản phẩm');
            $table->unsignedInteger('price')->default('0')->comment('Giá gốc # Giá gốc của sản phẩm');
            $table->unsignedInteger('price_sale')->default('0')->comment('Giá bán # Giá bán hiện tại của sản phẩm');
            $table->string('avatar', 200)->comment('Hình đại diện # Hình đại diện của sản phẩm');
            $table->text('description')->nullable()->comment('Mô tả # Mô tả về sản phẩm');
            $table->text('support')->nullable()->comment('Hỗ trợ # Hỗ trợ của sản phẩm');
            $table->longText('content')->comment('Thông tin # Thông tin về sản phẩm');
            $table->text('ingredient')->nullable()->comment('Thành phần # Thành phần của sản phẩm');
            $table->text('uses')->nullable()->comment('Công dụng # Công dụng của sản phẩm');
            $table->text('dosage')->nullable()->comment('Liều dùng # Liều dùng của sản phẩm');
            $table->text('side_effects')->nullable()->comment('Tác dụng phụ # Tác dụng phụ của sản phẩm');
            $table->text('note')->nullable()->comment('Lưu ý # Lưu ý của sản phẩm');
            $table->text('conserve')->nullable()->comment('Bảo quản # Bảo quản sản phẩm');
            $table->string('code', 200)->comment('Mã sản phẩm # Mã của sản phẩm');
            $table->string('vote', 50)->default('0;0;0;0;0')->comment('Chất lượng # Chất lượng của sản phẩm (1-5 sao), định dạng: 1;2;3;4;5');
            $table->string('slug', 255)->unique()->comment('Đường dẫn liên kết');
            $table->tinyInteger('status')->default('2')->comment('Trạng thái # Trạng thái sản phẩm: 1-khóa, 2-khả dụng');
            $table->string('m_slug', 255)->nullable()->comment('Đường dẫn danh mục');
            $table->unsignedTinyInteger('m_id')->comment('Loại sản phẩm # m_id # m_name # Mã loại sản phẩm');
            $table->unsignedTinyInteger('d_id')->nullable()->comment('Dạng bào chế # d_id # d_name # Dạng bào chế');
            $table->unsignedTinyInteger('o_id')->nullable()->comment('Xuất xứ # o_id # o_name # Mã xuất xứ');
            $table->unsignedTinyInteger('pk_id')->nullable()->comment('Quy cách # pk_id # pk_name # Quy cách');
            $table->unsignedTinyInteger('b_id')->nullable()->comment('Thương hiệu # b_id # b_name # Thương hiệu');
            $table->unsignedTinyInteger('s_id')->nullable()->comment('Đối tượng # o_id # o_name # Đối tượng');
            $table->timestamps();
            
            $table->unique(['name']);
            $table->foreign('m_id') //cột khóa ngoại là cột `m_id` trong table `products`
                ->references('id')->on('menus') //cột sẽ tham chiếu đến là cột `id` trong table `menus`
                ->onDelete('CASCADE')
                ->onUpdate('CASCADE');
            $table->foreign('d_id') //cột khóa ngoại là cột `d_id` trong table `products`
                ->references('id')->on('dosage_forms') //cột sẽ tham chiếu đến là cột `id` trong table `dosage_forms`
                ->onDelete('CASCADE')
                ->onUpdate('CASCADE');
            $table->foreign('o_id') //cột khóa ngoại là cột `o_id` trong table `products`
                ->references('id')->on('origins') //cột sẽ tham chiếu đến là cột `id` trong table `origins`
                ->onDelete('CASCADE')
                ->onUpdate('CASCADE');
            $table->foreign('pk_id') //cột khóa ngoại là cột `pk_id` trong table `products`
                ->references('id')->on('packs') //cột sẽ tham chiếu đến là cột `id` trong table `packs`
                ->onDelete('CASCADE')
                ->onUpdate('CASCADE');
            $table->foreign('b_id') //cột khóa ngoại là cột `b_id` trong table `products`
                ->references('id')->on('brands') //cột sẽ tham chiếu đến là cột `id` trong table `brands`
                ->onDelete('CASCADE')
                ->onUpdate('CASCADE');
            $table->foreign('s_id') //cột khóa ngoại là cột `s_id` trong table `products`
                ->references('id')->on('subjects') //cột sẽ tham chiếu đến là cột `id` trong table `subjects`
                ->onDelete('CASCADE')
                ->onUpdate('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
}
