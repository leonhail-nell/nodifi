<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('application_id');
            $table->string('kind_id', 30)->nullable();
            $table->string('finance_for_business_purposes', 20)->nullable();
            $table->string('applicant_1_first_name', 40)->nullable();
            $table->string('applicant_1_middle_name', 40)->nullable();
            $table->string('applicant_1_last_name', 80)->nullable();
            $table->string('applicant_1_email', 80)->nullable();
            $table->string('applicant_1_mobile', 20)->nullable();
            $table->string('applicant_1_other_phone', 20)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('leads');
    }
}
