<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubstancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('substances', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id')->comment('Mã dược chất');
            $table->string('name', 191)->comment('Tên dược chất # Tên dược chất');
            $table->string('headline', 255)->comment('Tiêu đề # Tiêu đề');
            $table->text('description')->comment('Mô tả # Mô tả về dược chất');
            $table->text('assign')->nullable()->comment('Chỉ định # Chỉ định của dược chất');
            $table->text('contraindications')->nullable()->comment('Chống chỉ định # Chống chỉ định của dược chất');
            $table->text('used')->nullable()->comment('Liều dùng # Liều dùng, cách dùng dược chất');
            $table->text('side_effects')->nullable()->comment('Tác dụng phụ # Tác dụng phụ của dược chất');
            $table->text('note')->nullable()->comment('Lưu ý # Lưu ý khi sử dụng dược chất');
            $table->text('overdose')->nullable()->comment('Quá liều # Quá liều và quên liều khi sử dụng dược chất');
            $table->text('pharmacodynamic')->nullable()->comment('Dược lực học # Dược lực học khi sử dụng dược chất');
            $table->text('pharmacokinetics')->nullable()->comment('Dược động học # Dược động học khi sử dụng dược chất');
            $table->text('interactive')->nullable()->comment('Tương tác # Tương tác thuốc khi sử dụng dược chất');
            $table->text('consult')->nullable()->comment('Nguồn tham khảo # Nguồn tham khảo dược chất');
            $table->string('slug', 255)->unique()->comment('Đường dẫn liên kết');
            $table->tinyInteger('status')->default('2')->comment('Trạng thái # Trạng thái dược chất: 1-khóa, 2-khả dụng');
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
        Schema::dropIfExists('substances');
    }
}
