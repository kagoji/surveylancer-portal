<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrainingInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('training_infos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('cv_id')->default(0);
            $table->string('training_title')->nullable();
            $table->string('country')->nullable();
            $table->string('topic_cover')->nullable();
            $table->string('training_year')->nullable();
            $table->string('institute_name')->nullable();
            $table->string('duration')->nullable();
            $table->string('location')->nullable();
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
        Schema::dropIfExists('training_infos');
    }
}
