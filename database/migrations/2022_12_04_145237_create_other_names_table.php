<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtherNamesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('other_names', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedTinyInteger('stt')->default('1')->comment('Số thứ tự # Số thứ tự tên');
            $table->bigInteger('s_id')->unsigned()->comment('Dược chất # s_id # s_name # Mã dược chất');
            $table->string('name', 255)->comment('Tên dược chất # Tên dược chất');
            $table->text('content')->comment('Tên khác # Tên khác');
            $table->timestamps();
            $table->primary(['stt', 's_id']);
            $table->foreign('s_id')->references('id')->on('substances')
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
        Schema::dropIfExists('other_names');
    }
}
