<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('id')->autoIncrement()->comment('Mã Đơn hàng');
            $table->dateTime('order_time')->useCurrent()->comment('Thời điểm đặt hàng # Thời điểm đặt hàng');
            $table->text('note')->nullable()->comment('Ghi chú # Ghi chú của đơn hàng');
            $table->unsignedTinyInteger('paid')->default('0')->comment('Đã thanh toán # Đã thanh toán tiền: 0-Chưa thanh toán, 1-Đã thanh toán');
            $table->unsignedTinyInteger('c_id')->nullable()->comment('Khách hàng # c_id # c_name # Mã khách hàng');
            $table->unsignedTinyInteger('p_id')->nullable()->comment('Phương thức thanh toán # Phương thức thanh toán');
            $table->unsignedSmallInteger('ap_id')->nullable()->comment('Nhân viên tiếp nhận # ap_id # ap_name # Nhân viên tiếp nhận đơn hàng');
            $table->dateTime('process_time')->useCurrent()->comment('Thời điểm tiếp nhận # Thời điểm tiếp nhận đơn hàng');
            $table->unsignedSmallInteger('ad_id')->nullable()->comment('Nhân viên xử lý giao # ad_id # ad_name # Nhân viên xử lý giao');
            $table->dateTime('delivery_time')->useCurrent()->comment('Thời điểm xử lý giao # Thời điểm xử lý giao đơn hàng');
            $table->text('delivery_notes')->nullable()->comment('Ghi chú # Ghi chú giao hàng');
            $table->unsignedTinyInteger('d_id')->nullable()->comment('Dịch vụ giao hàng # d_id # d_name # Mã dịch vụ giao hàng');
            $table->string('province_code', 20)->nullable()->comment('Tỉnh/Thành # Mã Tỉnh/Thành');
            $table->string('district_code', 20)->nullable()->comment('Quận/Huyện # Mã Quận/Huyện');
            $table->string('ward_code', 20)->nullable()->comment('Xã/Phường # Mã Xã/Phường');
            $table->unsignedTinyInteger('status')->default('1')->comment('Trạng thái # Trạng thái đơn hàng: 1-nhận đơn, 2-xử lý đơn, 3-giao hàng, 4-hoàn tất, 5-đổi trả, 6-hủy');
            $table->timestamps();

            $table->foreign('c_id') //cột khóa ngoại là cột `c_id` trong table `orders`
                ->references('id')->on('customers') //cột sẽ tham chiếu đến là cột `id` trong table `customers`
                ->onDelete('CASCADE')
                ->onUpdate('CASCADE');
            $table->foreign('p_id') //cột khóa ngoại là cột `p_id` trong table `orders`
                ->references('id')->on('payment_methods') //cột sẽ tham chiếu đến là cột `id` trong table `payment_methods`
                ->onDelete('CASCADE')
                ->onUpdate('CASCADE');
            $table->foreign('ap_id') //cột khóa ngoại là cột `ap_id` trong table `orders`
                ->references('id')->on('admins') //cột sẽ tham chiếu đến là cột `id` trong table `admins`
                ->onDelete('CASCADE')
                ->onUpdate('CASCADE');
            $table->foreign('ad_id') //cột khóa ngoại là cột `ad_id` trong table `orders`
                ->references('id')->on('admins') //cột sẽ tham chiếu đến là cột `id` trong table `admins`
                ->onDelete('CASCADE')
                ->onUpdate('CASCADE');
            $table->foreign('d_id') //cột khóa ngoại là cột `d_id` trong table `orders`
                ->references('id')->on('deliveries') //cột sẽ tham chiếu đến là cột `id` trong table `deliveries`
                ->onDelete('CASCADE')
                ->onUpdate('CASCADE');
            $table->foreign('province_code') //cột khóa ngoại là cột `province_code` trong table `orders`
                ->references('code')->on('provinces') //cột sẽ tham chiếu đến là cột `code` trong table `provinces`
                ->onDelete('CASCADE')
                ->onUpdate('CASCADE');
            $table->foreign('district_code') //cột khóa ngoại là cột `district_code` trong table `orders`
                ->references('code')->on('districts') //cột sẽ tham chiếu đến là cột `code` trong table `districts`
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
        Schema::dropIfExists('orders');
    }
}
