<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSicksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sicks', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id')->comment('Mã bệnh');
            $table->string('image', 255)->nullable()->comment('Hình đại diện # Hình đại diện');
            $table->string('headline', 255)->comment('Tiêu đề # Tiêu đề');
            $table->string('name', 191)->unique()->comment('Tên bệnh # Tên bệnh');
            $table->text('description')->nullable()->comment('Mô tả # Mô tả về bệnh');
            $table->longText('content')->comment('Nội dung # Nội dung của bệnh');
            $table->longText('symptom')->nullable()->comment('Triệu chứng # Triệu chứng của bệnh');
            $table->longText('causes')->nullable()->comment('Nguyên nhân # Nguyên nhân của bệnh');
            $table->longText('risks')->nullable()->comment('Nguy cơ # Ngy cơ mắc bệnh');
            $table->longText('cure')->nullable()->comment('Điều trị # Điều trị bệnh');
            $table->longText('living_mode')->nullable()->comment('Chế độ sinh hoạt # Chế độ sinh hoạt');
            $table->longText('reference')->nullable()->comment('Nguồn tham khảo # Nguồn tham khảo bệnh');
            $table->string('tags')->nullable()->comment('Tag # Tag của bệnh');
            $table->text('keywords')->nullable()->comment('Keywords # Keywords của bệnh');
            $table->string('slug', 255)->comment('Đường dẫn liên kết');
            $table->unsignedTinyInteger('b_id')->nullable()->comment('Bộ phận cơ thể # Bộ phận cơ thể');
            $table->unsignedTinyInteger('c_id')->nullable()->comment('Bệnh thường gặp # Bệnh thường gặp');
            $table->unsignedTinyInteger('d_id')->nullable()->comment('Nhóm bệnh # Nhóm bệnh');
            $table->tinyInteger('status')->default('2')->comment('Trạng thái # Trạng thái bệnh: 1-khóa, 2-khả dụng');
            $table->tinyInteger('seasonal_illness')->default('1')->comment('Bệnh theo mùa # Bệnh theo mùa: 1-khóa, 2-khả dụng');
            $table->timestamps();

            $table->foreign('b_id') //cột khóa ngoại là cột `b_id` trong table `sicks`
                ->references('id')->on('body_parts') //cột sẽ tham chiếu đến là cột `id` trong table `body_parts`
                ->onDelete('CASCADE')
                ->onUpdate('CASCADE');
            $table->foreign('c_id') //cột khóa ngoại là cột `c_id` trong table `sicks`
                ->references('id')->on('common_diseases') //cột sẽ tham chiếu đến là cột `id` trong table `common_diseases`
                ->onDelete('CASCADE')
                ->onUpdate('CASCADE');
            $table->foreign('d_id') //cột khóa ngoại là cột `d_id` trong table `sicks`
                ->references('id')->on('disease_groups') //cột sẽ tham chiếu đến là cột `id` trong table `disease_groups`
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
        Schema::dropIfExists('sicks');
    }
}
