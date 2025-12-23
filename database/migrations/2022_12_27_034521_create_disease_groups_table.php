<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiseaseGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('disease_groups', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('id')->autoIncrement()->comment('Mã nhóm bệnh');
            $table->string('name', 191)->comment('Nhóm bệnh # Nhóm bệnh');
            $table->string('image', 255)->nullable()->comment('Hình nhóm bệnh # Hình nhóm bệnh');
            $table->text('description')->nullable()->comment('Mô tả # Mô tả về nhóm bệnh');
            $table->string('slug', 255)->unique()->comment('Đường dẫn liên kết');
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
        Schema::dropIfExists('disease_groups');
    }
}
