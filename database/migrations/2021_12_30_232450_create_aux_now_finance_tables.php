<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('aux_now_finance_expenses', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->unsignedInteger('expense_id');
            $table->float('accommodations_payed_by_partner')->nullable();
            $table->float('living_expenses_payed_by_partner')->nullable();
            $table->timestamps();
        });

        Schema::create('aux_now_finance_incomes', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->unsignedInteger('income_id');
            $table->tinyInteger('partner_employed')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::drop('aux_now_finance_expenses');
        Schema::drop('aux_now_finance_incomes');
    }
};
