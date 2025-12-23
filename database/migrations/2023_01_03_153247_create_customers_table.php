<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('id')->autoIncrement()->comment('Mã Khách hàng');
            $table->string('username', 50)->nullable()->comment('Tài khoản # Tài khoản');
            $table->string('password', 255)->nullable()->comment('Mật khẩu # Mật khẩu');
            $table->string('name', 255)->comment('Khách hàng # Khách hàng');
            $table->string('avatar', 255)->nullable()->comment('Hình đại diện # Hình đại diện');
            $table->unsignedTinyInteger('sex')->default('1')->comment('Giới tính # Giới tính: 0-Nữ, 1-Nam, 2-Khác');
            $table->string('email', 255)->nullable()->comment('Email # Email');
            $table->dateTime('birthday')->useCurrent()->comment('Ngày sinh # Ngày sinh');
            $table->string('address', 255)->nullable()->comment('Địa chỉ # Địa chỉ');
            $table->string('phone', 10)->nullable()->comment('Điện thoại # Điện thoại');
            $table->unsignedTinyInteger('status')->default('3')->comment('Trạng thái # Trạng thái khách hàng: 1-khóa, 2-khả dụng, 3-chưa kích hoạt');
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
        Schema::dropIfExists('customers');
    }
}
