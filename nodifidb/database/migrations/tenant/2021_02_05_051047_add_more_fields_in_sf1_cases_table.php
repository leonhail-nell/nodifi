<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMoreFieldsInSf1CasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sf1_cases', function (Blueprint $table) {
            $table->string('settlor_name')->after('case_owner_name')->nullable();
            $table->string('sale_type')->after('settlor_name')->nullable();
            $table->string('asset_type')->after('sale_type')->nullable();
            $table->string('asset_sub_type')->after('asset_type')->nullable();
            $table->string('lender')->after('asset_sub_type')->nullable();
            $table->string('loan_reference')->after('lender')->nullable();
            $table->string('loan_product')->after('loan_reference')->nullable();
            $table->string('loan_term')->after('loan_product')->nullable();
            $table->double('origination_fee', 10)->after('loan_term')->nullable();
            $table->double('regular_monthly_payment', 10)->after('origination_fee')->nullable();
            $table->string('requested_payment_frequency')->after('regular_monthly_payment')->nullable();
            $table->double('total_amount_financed', 16)->after('requested_payment_frequency')->nullable();
            $table->decimal('base_rate', 4, 2)->after('total_amount_financed')->nullable();
            $table->decimal('loan_rate', 4, 2)->after('base_rate')->nullable();
            $table->double('brokerage_inc_gst', 10)->after('loan_rate')->nullable();
            $table->date('approval_date')->after('case_created_date')->nullable();
            $table->double('total_income', 16)->after('approval_date')->nullable();
            $table->double('total_expenses', 16)->after('total_income')->nullable();
            $table->double('total_surplus', 16)->after('total_expenses')->nullable();
            $table->double('total_assets', 16)->after('total_surplus')->nullable();
            $table->double('total_liabilities', 16)->after('total_assets')->nullable();
            $table->double('total_net_position', 16)->after('total_liabilities')->nullable();
            $table->text('approval_conditions')->after('total_net_position')->nullable();
            $table->longText('settlement_docs_req')->after('approval_conditions')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sf1_cases', function (Blueprint $table) {
            $table->dropColumn([
                'settlor_name', 'sale_type', 'asset_type', 'asset_sub_type', 'lender', 'loan_reference',
                'loan_product', 'loan_term', 'origination_fee', 'regular_monthly_payment', 'requested_payment_frequency',
                'total_amount_financed', 'base_rate', 'loan_rate', 'brokerage_inc-gst', 'approval_date', 'total_income',
                'total_expenses', 'total_surplus', 'total_assets', 'total_liabilities', 'total_net_position', 'approval_conditions',
                'settlement_docs_req',
            ]);
        });
    }
}
