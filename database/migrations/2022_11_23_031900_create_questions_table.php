<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('stt')->default('1')->comment('Số thứ tự # Số thứ tự câu hỏi của mỗi sản phẩm');
            $table->bigInteger('p_id')->unsigned()->comment('Sản phẩm # p_id # p_name # Mã sản phẩm');
            $table->string('name', 255)->comment('Tên câu hỏi # Tên câu hỏi');
            $table->text('content')->comment('Nội dung câu hỏi # Nội dung câu hỏi');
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
        Schema::dropIfExists('questions');
    }
}
