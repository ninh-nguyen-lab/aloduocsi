<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('id')->autoIncrement()->comment('Mã đối tượng');
            $table->string('name', 100)->comment('Tên đối tượng # Tên đối tượng');
            $table->text('description')->nullable()->comment('Mô tả đối tượng # Mô tả về đối tượng');
            $table->tinyInteger('status')->default('2')->comment('Trạng thái # Trạng thái đối tượng: 1-khóa, 2-khả dụng');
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
        Schema::dropIfExists('subjects');
    }
}
