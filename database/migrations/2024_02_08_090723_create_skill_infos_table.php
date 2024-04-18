<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSkillInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('skill_infos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('cv_id')->default(0);
            $table->string('skill_name')->nullable();
            $table->string('where_learn')->nullable();
//            $table->dateTime('created_at')->nullable();
//            $table->dateTime('updated_at')->nullable();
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
        Schema::dropIfExists('skill_infos');
    }
}
