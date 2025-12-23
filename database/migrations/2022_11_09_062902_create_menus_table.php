<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('id')->autoIncrement()->comment('Mã danh mục sản phẩm');
            $table->tinyInteger('parent_id')->comment('ID danh mục cha');
            $table->string('name', 191)->comment('Tên danh mục # Tên danh mục sản phẩm');
            $table->string('image', 200)->comment('Hình đại diện # Hình đại diện của danh mục');
            $table->text('description')->nullable()->comment('Thông tin # Thông tin về danh mục');
            $table->string('slug', 191)->unique();
            $table->string('icon', 255)->nullable()->comment('Icon # Icon danh mục sản phẩm');
            $table->tinyInteger('outstanding')->default('1')->comment('Nổi bật # Danh mục nỗi bật: 1-khóa, 2-khả dụng');
            $table->tinyInteger('status')->default('2')->comment('Trạng thái # Trạng thái danh mục sản phẩm: 1-khóa, 2-khả dụng');
            $table->timestamps();
            
            $table->unique(['name']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('menus');
    }
}
