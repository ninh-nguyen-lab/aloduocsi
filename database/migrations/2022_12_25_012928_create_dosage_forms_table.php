<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDosageFormsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dosage_forms', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('id')->autoIncrement()->comment('Mã dạng bào chế');
            $table->string('name', 191)->comment('Dạng bào chế # Dạng bào chế');
            $table->text('description')->nullable()->comment('Mô tả # Mô tả về dạng bào chế');
            $table->tinyInteger('status')->default('2')->comment('Trạng thái # Trạng thái: 1-khóa, 2-khả dụng');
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
        Schema::dropIfExists('dosage_forms');
    }
}
