<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommonDiseasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('common_diseases', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('id')->autoIncrement()->comment('Mã Bệnh thường gặp');
            $table->string('name', 191)->comment('Bệnh thường gặp # Bệnh thường gặp');
            $table->string('image', 255)->nullable()->comment('Hình Bệnh thường gặp # Hình Bệnh thường gặp');
            $table->text('description')->nullable()->comment('Mô tả # Mô tả về Bệnh thường gặp');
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
        Schema::dropIfExists('common_diseases');
    }
}
