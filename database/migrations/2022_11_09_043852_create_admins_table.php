<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->smallIncrements('id')->comment('Mã nhân viên, 1-chưa phân công');
            $table->string('username', 50)->comment('Tài khoản # Tài khoản');
            $table->string('password', 256)->comment('Mật khẩu # Mật khẩu');
            $table->string('name', 100)->comment('Họ tên # Họ tên');
            $table->unsignedTinyInteger('gender')->default('1')->comment('Giới tính # Giới tính: 0-Nữ, 1-Nam, 2-Khác');
            $table->string('email', 100)->comment('Email # Email');
            $table->dateTime('birthday')->comment('Ngày sinh # Ngày sinh');
            $table->string('address', 250)->comment('Địa chỉ # Địa chỉ');
            $table->string('phone', 11)->comment('Điện thoại # Điện thoại');
            $table->string('avatar', 2048)->comment('Ảnh đại diện # Ảnh đại diện');
            $table->tinyInteger('status')->default('2')->comment('Trạng thái # Trạng thái nhân viên: 1-khóa, 2-khả dụng');
            $table->timestamps();
            $table->unsignedTinyInteger('r_id')->comment('Quyền # Mã quyền: 1-Giám đốc, 2-Quản trị, 3-Quản lý kho, 4-Kế toán, 5-Nhân viên bán hàng, 6-Nhân viên giao hàng');
            
            $table->unique(['username', 'email', 'phone']);
            $table->foreign('r_id')->references('id')->on('roles')->onDelete('CASCADE')->onUpdate('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('admins');
    }
}
