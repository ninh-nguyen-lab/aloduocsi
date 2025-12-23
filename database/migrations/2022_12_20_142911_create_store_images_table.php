<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_images', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('stt')->default('1')->comment('Số thứ tự # Số thứ tự hình ảnh của mỗi cửa hàng');
            $table->bigInteger('s_id')->unsigned()->comment('Cửa hàng # s_id # s_name # Mã cửa hàng');
            $table->string('name', 255)->comment('Tên hình ảnh # Tên hình ảnh (không bao gồm đường dẫn)');
            $table->timestamps();
            $table->primary(['stt', 's_id']);
            $table->foreign('s_id')->references('id')->on('stores')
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
        Schema::dropIfExists('store_images');
    }
}
