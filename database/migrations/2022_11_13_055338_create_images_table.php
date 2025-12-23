<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('images', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('stt')->default('1')->comment('Số thứ tự # Số thứ tự hình ảnh của mỗi sản phẩm');
            $table->bigInteger('p_id')->unsigned()->comment('Sản phẩm # p_id # p_name # Mã sản phẩm');
            $table->string('name', 255)->comment('Tên hình ảnh # Tên hình ảnh (không bao gồm đường dẫn)');
            $table->timestamps();
            $table->primary(['stt', 'p_id']);
            $table->foreign('p_id')->references('id')->on('products')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('images');
    }
}
