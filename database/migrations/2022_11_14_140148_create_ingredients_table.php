<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIngredientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ingredients', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('stt')->default('1')->comment('Số thứ tự # Số thứ tự thành phần của mỗi sản phẩm');
            $table->bigInteger('p_id')->unsigned()->comment('Sản phẩm # p_id # p_name # Mã sản phẩm');
            $table->string('name', 255)->comment('Tên thành phần # Tên thành phần');
            $table->string('content', 255)->comment('Hàm lượng thành phần # Hàm lượng thành phần');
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
        Schema::dropIfExists('ingredients');
    }
}
