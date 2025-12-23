<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBrandsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('id')->autoIncrement()->comment('Thương hiệu');
            $table->string('name', 100)->comment('Thương hiệu # Thương hiệu của sản phẩm');
            $table->string('avatar', 200)->nullable()->comment('Hình đại diện # Hình đại diện của thương hiệu');
            $table->text('description')->comment('Mô tả # Mô tả về thương hiệu');
            $table->string('slug', 255)->unique()->comment('Đường dẫn liên kết');
            $table->tinyInteger('status')->default('2')->comment('Trạng thái # Trạng thái thương hiệu: 1-khóa, 2-khả dụng');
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
        Schema::dropIfExists('brands');
    }
}
