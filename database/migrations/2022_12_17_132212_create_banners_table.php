<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBannersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('id')->autoIncrement()->comment('Mã Banner');
            $table->string('name', 191)->comment('Tên Banner # Tên Banner');
            $table->string('image', 255)->comment('Hình Banner web # Hình Banner web');
            $table->string('image_m', 255)->nullable()->comment('Hình Banner mobile # Hình Banner mobile');
            $table->text('description')->nullable()->comment('Mô tả banner # Mô tả banner');
            $table->string('link', 255)->nullable()->comment('Đường dẫn banner # Đường dẫn banner');
            $table->string('banner_key', 255)->comment('Khóa Banner # Khóa Banner');
            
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
        Schema::dropIfExists('banners');
    }
}
