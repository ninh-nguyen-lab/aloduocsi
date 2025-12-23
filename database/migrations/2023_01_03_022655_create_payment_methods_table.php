<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentMethodsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('id')->autoIncrement()->comment('Mã Phương thức thanh toán');
            $table->string('name', 191)->comment('Phương thức thanh toán # Phương thức thanh toán');
            $table->string('icon', 255)->nullable()->comment('Icon # Icon Phương thức thanh toán');
            $table->string('image', 255)->nullable()->comment('Hình QR thanh toán # Hình QR thanh toán');
            $table->text('description')->nullable()->comment('Mô tả # Mô tả về Phương thức thanh toán');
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
        Schema::dropIfExists('payment_methods');
    }
}
