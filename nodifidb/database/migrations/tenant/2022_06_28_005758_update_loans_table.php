<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateLoansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->double('actual_writing_rate')->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->double('actual_account_fee')->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->double('actual_broker_fee')->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->double('actual_bank_fees')->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->double('actual_broker_commission_inc_gst')->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->double('actual_customer_rate')->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->double('actual_base_rate')->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->double('actual_balloon')->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->double('actual_naf')->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->string('actual_payment_terms', 50)->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->double('actual_monthly_payments')->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->integer('actual_term_months')->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->string('actual_payment_frequency', 255)->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->double('actual_required_loan_amount')->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->double('requested_balloon')->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->string('requested_payment_terms', 50)->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->integer('requested_term_months')->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->double('requested_required_loan_amount')->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
            $table->string('selected_lender_quote_algorithm_slug', 255)->after('lender_plenti_customer_paid_method_when_loan_due')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn([
                'actual_writing_rate',
                'actual_account_fee',
                'actual_broker_fee',
                'actual_bank_fees',
                'actual_broker_commission_inc_gst',
                'actual_customer_rate',
                'actual_base_rate',
                'actual_balloon',
                'actual_naf',
                'actual_payment_terms',
                'actual_monthly_payments',
                'actual_term_months',
                'actual_payment_frequency',
                'actual_required_loan_amount',
                'requested_balloon',
                'requested_payment_terms',
                'requested_term_months',
                'requested_required_loan_amount',
                'selected_lender_quote_algorithm_slug'
            ]);
        });
    }
}
