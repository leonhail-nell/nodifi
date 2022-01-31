<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLenderFieldsAndRemoveAuxResources extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::drop('aux_plenti_people');
        Schema::drop('aux_plenti_incomes');
        Schema::drop('aux_plenti_loans');
        Schema::drop('aux_now_finance_expenses');
        Schema::drop('aux_now_finance_incomes');

        Schema::table('incomes', function (Blueprint $table) {
            $table->string('lender_plenti_industry')->after('work_allowance_net_monthly')->nullable();
            $table->string('lender_plenti_occupation')->after('lender_plenti_industry')->nullable();
            $table->string('lender_now_finance_partner_employed')->after('lender_plenti_occupation')->nullable();
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->string('lender_plenti_customer_reason')->after('finance_for_business_purposes')->nullable();
            $table->string('lender_plenti_customer_reason_explanation')->after('lender_plenti_customer_reason')->nullable();
            $table->string('lender_plenti_customer_paid_method_when_loan_due')->after('lender_plenti_customer_reason_explanation')->nullable();
        });

        Schema::table('people', function (Blueprint $table) {
            $table->string('lender_plenti_residency')->after('visa')->nullable();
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
            $table->dropColumn(['lender_plenti_industry', 'lender_plenti_occupation', 'lender_now_finance_partner_employed']);
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn(['lender_plenti_customer_reason', 'lender_plenti_customer_reason_explanation', 'lender_plenti_customer_paid_method_when_loan_due']);
        });

        Schema::table('people', function (Blueprint $table) {
            $table->dropColumn(['lender_plenti_residency']);
        });
        
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn(['lender_now_finance_accommodations_payed_by_partner','lender_now_finance_living_expenses_payed_by_partner']);
        });

        Schema::create('aux_plenti_people', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id')->nullable();
            $table->unsignedInteger('person_id')->nullable();
            $table->string('residency')->nullable();
            $table->timestamps();
        });

        Schema::create('aux_plenti_incomes', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id')->nullable();
            $table->unsignedInteger('income_id')->nullable();
            $table->string('industry')->nullable();
            $table->string('occupation')->nullable();
            $table->timestamps();
        });

        Schema::create('aux_plenti_loans', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id')->nullable();
            $table->unsignedInteger('loan_id')->nullable();
            $table->text('customer_reason')->nullable();
            $table->text('customer_reason_explanation')->nullable();
            $table->text('customer_paid_method_when_loan_due')->nullable();
            $table->timestamps();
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
