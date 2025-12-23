<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBodyPartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('body_parts', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('id')->autoIncrement()->comment('Mã bộ phận cơ thể');
            $table->string('name', 100)->comment('Bộ phận cơ thể # Bộ phận cơ thể');
            $table->string('image', 255)->nullable()->comment('Hình Bộ phận cơ thể # Hình Bộ phận cơ thể');
            $table->text('description')->nullable()->comment('Mô tả # Mô tả về Bộ phận cơ thể');
            $table->string('slug', 255)->comment('Đường dẫn liên kết');
            $table->tinyInteger('status')->default('2')->comment('Trạng thái # Trạng thái : 1-khóa, 2-khả dụng');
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
        Schema::dropIfExists('body_parts');
    }
}
