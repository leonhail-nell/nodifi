<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLenderFieldsAndRemoveAuxNowFinance extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::drop('aux_now_finance_expenses');
        Schema::drop('aux_now_finance_incomes');

        Schema::table('incomes', function (Blueprint $table) {
            $table->string('lender_now_finance_partner_employed')->after('lender_plenti_occupation')->nullable();
        });
        
        Schema::table('expenses', function (Blueprint $table) {
            $table->double('lender_now_finance_accommodations_payed_by_partner',2)->after('living_other_living_expenses')->nullable();
            $table->double('lender_now_finance_living_expenses_payed_by_partner',2)->after('lender_now_finance_accommodations_payed_by_partner')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('incomes', function (Blueprint $table) {
            $table->dropColumn(['lender_now_finance_partner_employed']);
        });
        
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn(['lender_now_finance_accommodations_payed_by_partner','lender_now_finance_living_expenses_payed_by_partner']);
        });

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
}
