<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('id')->autoIncrement()->comment('Mã Dịch vụ giao hàng');
            $table->string('name', 191)->unique()->comment('Dịch vụ giao hàng # Dịch vụ giao hàng');
            $table->integer('cost')->default('0')->comment('Phí giao hàng # Phí giao hàng');
            $table->string('avatar', 255)->nullable()->comment('Hình đại diện # Hình đại diện dịch vụ giao hàng');
            $table->text('description')->nullable()->comment('Mô tả # Mô tả về Dịch vụ giao hàng');
            $table->string('slug', 255)->comment('Đường dẫn liên kết');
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
        Schema::dropIfExists('deliveries');
    }
}
