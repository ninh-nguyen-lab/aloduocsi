<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBlogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id')->comment('Mã bài viết');
            $table->string('image', 200)->comment('Hình đại diện # Hình đại diện');
            $table->string('headline', 191)->unique()->comment('Tiêu đề # Tiêu đề');
            $table->text('description')->nullable()->comment('Mô tả # Mô tả về bài viết');
            $table->longText('content')->comment('Nội dung # Nội dung của bài viết');
            $table->string('tags')->nullable()->comment('Tag # Tag của bài viết');
            $table->text('keywords')->nullable()->comment('Keywords # Keywords của bài viết');
            $table->string('slug', 191)->comment('Đường dẫn liên kết');
            $table->unsignedTinyInteger('c_id')->comment('Danh mục bài viết # id # name # Mã danh mục');
            $table->tinyInteger('status')->default('2')->comment('Trạng thái # Trạng thái bài viết: 1-khóa, 2-khả dụng');
            $table->tinyInteger('outstanding')->default('1')->comment('Bài viết nổi bật # Bài viết nổi bật: 1-khóa, 2-khả dụng');
            $table->timestamps();

            $table->foreign('c_id') //cột khóa ngoại là cột `c_id` trong table `blogs`
                ->references('id')->on('categories') //cột sẽ tham chiếu đến là cột `id` trong table `categories`
                ->onDelete('CASCADE')
                ->onUpdate('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('blogs');
    }
}
