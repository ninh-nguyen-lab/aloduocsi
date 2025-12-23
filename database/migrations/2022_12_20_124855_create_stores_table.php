<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stores', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id')->autoIncrement()->comment('Mã cửa hàng');
            $table->string('name', 255)->comment('Tên cửa hàng # Tên cửa hàng');
            $table->string('image', 255)->comment('Hình cửa hàng # Hình cửa hàng');
            $table->string('address', 255)->comment('Địa chỉ cửa hàng # Địa chỉ cửa hàng');
            $table->string('operating_time', 255)->comment('Thời gian hoạt động cửa hàng # Thời gian hoạt động cửa hàng');
            $table->string('phone', 255)->comment('Điện thoại cửa hàng # Điện thoại cửa hàng');
            $table->text('description')->nullable()->comment('Mô tả cửa hàng # Mô tả về cửa hàng');
            $table->text('map')->nullable()->comment('Bản đồ # Bản đồ cửa hàng');
            $table->string('slug', 255)->unique()->comment('Đường dẫn liên kết');
            $table->tinyInteger('status')->default('2')->comment('Trạng thái # Trạng thái cửa hàng: 1-khóa, 2-khả dụng');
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
        Schema::dropIfExists('stores');
    }
}
