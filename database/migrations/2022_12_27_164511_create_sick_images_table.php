<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSickImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sick_images', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('stt')->default('1')->comment('Số thứ tự # Số thứ tự hình ảnh của bệnh');
            $table->bigInteger('s_id')->unsigned()->comment('Bệnh # s_id # s_name # Mã bệnh');
            $table->string('name', 255)->comment('Tên hình ảnh # Tên hình ảnh (không bao gồm đường dẫn)');
            $table->timestamps();
            $table->primary(['stt', 's_id']);
            $table->foreign('s_id')->references('id')->on('sicks')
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
        Schema::dropIfExists('sick_images');
    }
}
