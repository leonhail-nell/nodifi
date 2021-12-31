<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAuxNowFinanceTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aux_now_finance_expenses', function (Blueprint $table) {

            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->unsignedInteger('expense_id');
            $table->float('accommodations_payed_by_partner')->nullable();
            $table->float('living_expenses_payed_by_partner')->nullable();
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
        Schema::dropIfExists('aux_now_finance_expenses');
    }
}
