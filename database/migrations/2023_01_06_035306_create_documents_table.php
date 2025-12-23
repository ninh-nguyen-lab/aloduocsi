<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('id')->autoIncrement()->comment('Mã Tài liệu');
            $table->string('name', 191)->unique()->comment('Tài liệu # Tài liệu');
            $table->string('avatar', 255)->nullable()->comment('Hình đại diện # Hình đại diện Tài liệu');
            $table->text('description')->nullable()->comment('Mô tả # Mô tả về Tài liệu');
            $table->text('content')->nullable()->comment('Nội dung # Nội dung về Tài liệu');
            $table->string('slug', 191)->comment('Đường dẫn liên kết');
            $table->unsignedTinyInteger('status')->default('2')->comment('Trạng thái # Trạng thái : 1-khóa, 2-khả dụng');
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
        Schema::dropIfExists('documents');
    }
}
