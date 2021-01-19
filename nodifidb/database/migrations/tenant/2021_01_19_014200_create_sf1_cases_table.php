<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSf1CasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sf1_cases', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('application_id');
            $table->string('account_name')->nullable();
            $table->string('application_type')->nullable();
            $table->string('status')->nullable();
            $table->string('stage')->nullable();
            $table->double('required_loan_amount', 10)->nullable();
            $table->string('case_number')->nullable();
            $table->string('case_owner_name')->nullable();
            $table->date('settlement_date')->nullable();
            $table->date('case_created_date')->nullable();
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
        Schema::dropIfExists('sf1_cases');
    }
}
