<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProfessionalInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('professional_infos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('cv_id')->default(0);
            $table->string('company_name')->nullable();
            $table->string('designation')->nullable();
            $table->date('date_of_join')->nullable();
            $table->date('date_of_leave')->nullable();
            $table->string('is_current')->nullable();
            $table->string('responsibility')->nullable();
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
        Schema::dropIfExists('professional_infos');
    }
}
