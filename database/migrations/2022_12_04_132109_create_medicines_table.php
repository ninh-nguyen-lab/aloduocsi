<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMedicinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id')->comment('Mã dược liệu');
            $table->string('name', 191)->comment('Tên dược liệu # Tên dược liệu');
            $table->string('sub_title', 255)->comment('Tiêu đề phụ # Tiêu đề phụ');
            $table->text('description')->comment('Mô tả ngắn # Mô tả ngắn về dược liệu');
            $table->text('content')->comment('Mô tả # Mô tả về dược liệu');
            $table->text('element')->nullable()->comment('Thành phần # Thành phần hóa học của dược liệu');
            $table->text('function')->nullable()->comment('Tác dụng # Tác dụng dược lý dược liệu');
            $table->text('used')->nullable()->comment('Liều dùng # Liều dùng, cách dùng dược liệu');
            $table->text('remedy')->nullable()->comment('Bài thuốc # Bài thuốc sử dụng dược liệu');
            $table->text('note')->nullable()->comment('Lưu ý # Lưu ý khi sử dụng dược liệu');
            $table->text('consult')->nullable()->comment('Nguồn tham khảo # Nguồn tham khảo dược liệu');
            $table->string('slug', 255)->unique()->comment('Đường dẫn liên kết');
            $table->tinyInteger('status')->default('2')->comment('Trạng thái # Trạng thái dược liệu: 1-khóa, 2-khả dụng');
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
        Schema::dropIfExists('medicines');
    }
}
