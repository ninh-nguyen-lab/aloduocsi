<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConfigsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('configs', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id')->comment('Mã cấu hình');
            $table->string('name', 255)->comment('Tên # Tên công ty');
            $table->string('address', 255)->comment('Địa chỉ # Địa chỉ công ty');
            $table->string('phone', 255)->comment('Số điện thoại # Số điện thoại công ty');
            $table->string('email', 255)->comment('Email # Email công ty');
            $table->string('page_facebook', 255)->nullable()->comment('Page Facebook # Page Facebook');
            $table->string('page_zalo', 255)->nullable()->comment('Page Zalo # Page Zalo');
            $table->string('favicon', 255)->comment('Favicon # Favicon công ty');
            $table->string('image', 255)->comment('Logo # Logo công ty');
            $table->string('headline', 255)->comment('Tiêu đề # Tiêu đề');
            $table->text('keywords')->nullable()->comment('Keywords # Keywords của công ty');
            $table->text('description')->nullable()->comment('Mô tả # Mô tả về công ty');
            $table->text('content')->nullable()->comment('Nội dung footer # Nội dung footer');
            $table->string('tags')->nullable()->comment('Tag # Tag của công ty');
            $table->text('analytics')->nullable()->comment('Thống kê # Thống kê');
            $table->string('license', 255)->nullable()->comment('Giấy phép # Giấy phép công ty');
            $table->string('management', 255)->nullable()->comment('Quản lý nội dung # Quản lý nội dung công ty');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('configs');
    }
}
