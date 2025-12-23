<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSlidersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sliders', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id')->comment('Mã slider');
            $table->string('name', 191)->comment('Tên slider # Tên slider');
            $table->string('image', 200)->comment('Hình slider # Hình slider');
            $table->string('image_m', 200)->comment('Hình slider mobile # Hình slider mobile');
            $table->text('description')->nullable()->comment('Mô tả # Mô tả về slider');
            $table->string('link', 255)->unique()->comment('Đường dẫn liên kết');
            $table->tinyInteger('status')->default('2')->comment('Trạng thái # Trạng thái slider: 1-khóa, 2-khả dụng');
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
        Schema::dropIfExists('sliders');
    }
}
