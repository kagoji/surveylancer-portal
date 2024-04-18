<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReferanceInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('referance_infos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('cv_id')->default(0);
            $table->string('ref_fast_name')->nullable();
            $table->string('ref_last_name')->nullable();
            $table->string('ref_designation')->nullable();
            $table->string('ref_contact_number')->nullable();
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
        Schema::dropIfExists('referance_infos');
    }
}
