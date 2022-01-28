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

        Schema::table('incomes', function (Blueprint $table) {
            $table->string('lender_plenti_industry')->after('work_allowance_net_monthly')->nullable();
            $table->string('lender_plenti_occupation')->after('lender_plenti_industry')->nullable();
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->string('lender_plenti_customer_reason')->after('finance_for_business_purposes')->nullable();
            $table->string('lender_plenti_customer_reason_explanation')->after('lender_plenti_customer_reason')->nullable();
            $table->string('lender_plenti_customer_paid_method_when_loan_due')->after('lender_plenti_customer_reason_explanation')->nullable();
        });

        Schema::table('people', function (Blueprint $table) {
            $table->string('lender_plenti_residency')->after('visa')->nullable();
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
            $table->dropColumn(['lender_plenti_industry', 'lender_plenti_occupation']);
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn(['lender_plenti_customer_reason', 'lender_plenti_customer_reason_explanation', 'lender_plenti_customer_paid_method_when_loan_due']);
        });

        Schema::table('people', function (Blueprint $table) {
            $table->dropColumn(['lender_plenti_residency']);
        });

        Schema::create('aux_plenti_people', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id')->after('id')->nullable();
            $table->unsignedInteger('person_id')->after('application_id')->nullable();
            $table->string('residency')->nullable();
            $table->timestamps();
        });

        Schema::create('aux_plenti_incomes', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id')->after('id')->nullable();
            $table->unsignedInteger('income_id')->after('application_id')->nullable();
            $table->string('industry')->nullable();
            $table->string('occupation')->nullable();
            $table->timestamps();
        });

        Schema::create('aux_plenti_loans', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id')->after('id')->nullable();
            $table->unsignedInteger('loan_id')->after('application_id')->nullable();
            $table->text('customer_reason')->nullable();
            $table->text('customer_reason_explanation')->nullable();
            $table->text('customer_paid_method_when_loan_due')->nullable();
            $table->timestamps();
        });
    }
}
