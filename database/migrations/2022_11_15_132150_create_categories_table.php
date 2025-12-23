<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('id')->autoIncrement()->comment('Mã thư mục');
            $table->tinyInteger('parent_id')->comment('ID thư mục cha');
            $table->string('name', 191)->comment('Thư mục # Thư mục bài viết');
            $table->string('image', 200)->nullable()->comment('Hình đại diện # Hình đại diện của danh mục');
            $table->text('description')->nullable()->comment('Mô tả # Mô tả về thư mục bài viết');
            $table->string('slug', 191)->unique();
            $table->tinyInteger('status')->default('2')->comment('Trạng thái # Trạng thái thư mục: 1-khóa, 2-khả dụng');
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
        Schema::dropIfExists('categories');
    }
}
