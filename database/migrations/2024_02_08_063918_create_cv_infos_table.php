<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCvInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cv_infos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('user_id')->default(0);
            $table->string('uuid')->nullable();
            $table->string('fast_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone_number')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('gender')->nullable();
            $table->string('religion')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('nationality')->nullable();
            $table->string('nid')->index()->nullable();
            $table->string('present_address')->nullable();
            $table->string('permanent_address')->nullable();
            $table->string('user_status')->default(0);
            $table->string('user_profile_image')->nullable();
//            $table->dateTime('created_at')->nullable();
//            $table->dateTime('updated_at')->nullable();
            $table->timestamps();

            /*$table->string('participate_nid')->index()->nullable();
            $table->string('participate_gender')->index()->nullable();
            $table->string('participate_religion')->index()->nullable();
            $table->string('participate_occupation')->index()->nullable();
            $table->string('participate_mobile')->unique()->index();
            $table->float('participate_total_earn')->default(0);
            $table->float('participate_total_paid_earn')->default(0);
            $table->integer('participate_number_of_campaign')->default(0);
            $table->string('agreed_user')->default(0);*/
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cv_infos');
    }
}
