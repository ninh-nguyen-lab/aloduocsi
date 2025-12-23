<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_details', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('id')->autoIncrement()->comment('Mã chi tiết Đơn hàng');
            $table->unsignedTinyInteger('o_id')->comment('Đơn hàng # o_id # o_name # Mã đơn hàng');
            $table->unsignedBigInteger('p_id')->comment('Sản phẩm # p_id # p_name # Mã sản phẩm');
            $table->unsignedSmallInteger('qty')->default('1')->comment('Số lượng # Số lượng sản phẩm đặt mua');
            $table->unsignedInteger('price')->default('1')->comment('Đơn giá # Giá bán');
            $table->timestamps();
            $table->primary(['p_id', 'o_id']);

            $table->foreign('o_id')->references('id')->on('orders')
                ->onUpdate('cascade')
                ->onDelete('cascade');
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
        Schema::dropIfExists('order_details');
    }
}
