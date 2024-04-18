<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEducationInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('education_infos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('cv_id')->default(0);
            $table->string('level_of_education')->nullable();
            $table->string('board')->nullable();
            $table->string('institute_name')->nullable();
            $table->string('result_type')->nullable();
            $table->string('result')->nullable();
            $table->string('passing_year')->nullable();
            $table->string('duration')->nullable();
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
        Schema::dropIfExists('education_infos');
    }
}
