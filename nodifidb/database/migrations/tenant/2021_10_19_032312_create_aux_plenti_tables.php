<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAuxPlentiTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        
        Schema::create('aux_plenti_people', function (Blueprint $table) {

            $table->increments('id');
            $table->unsignedInteger('application_id')->nullable();
            $table->unsignedInteger('person_id')->nullable();
            $table->string('residency')->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
            $table->foreign('person_id')->references('id')->on('people')->onDelete('cascade');
        });
        
        Schema::create('aux_plenti_incomes', function (Blueprint $table) {

            $table->increments('id');
            $table->unsignedInteger('application_id')->nullable();
            $table->unsignedInteger('income_id')->nullable();
            $table->string('industry')->nullable();
            $table->string('occupation')->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
            $table->foreign('income_id')->references('id')->on('incomes')->onDelete('cascade');
        });
        
        Schema::create('aux_plenti_loans', function (Blueprint $table) {

            $table->increments('id');
            $table->unsignedInteger('application_id')->nullable();
            $table->unsignedInteger('loan_id')->nullable();
            $table->text('customer_reason')->nullable();
            $table->text('customer_reason_explanation')->nullable();
            $table->text('customer_paid_method_when_loan_due')->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
            $table->foreign('loan_id')->references('id')->on('loans')->onDelete('cascade');
        });
        
       
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('aux_plenti_people');
        Schema::drop('aux_plenti_incomes');
        Schema::drop('aux_plenti_loans');
    }
}
