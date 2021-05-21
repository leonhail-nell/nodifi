<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateSubsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subs', function (Blueprint $table) {
            $table->date('closed_date')->after('approval_date')->nullable();
            $table->string('sf_opportunity_id', 255)->after('sf_object_id')->nullable();
            $table->string('payment_terms', 255)->after('requested_payment_frequency')->nullable();
            $table->string('unsecured_loan_reason', 255)->after('payment_terms')->nullable();
            $table->decimal('total_bank_fees', 10, 2)->after('total_amount_financed')->nullable();
            $table->string('purchase_condition', 255)->after('asset_type')->nullable();
            $table->string('year_of_manufacture', 255)->after('purchase_condition')->nullable();
            $table->string('make', 255)->after('year_of_manufacture')->nullable();
            $table->string('model', 255)->after('make')->nullable();
            $table->string('variant', 255)->after('model')->nullable();
            $table->string('nvic', 255)->after('variant')->nullable();
            $table->decimal('purchase_price', 10, 2)->after('nvic')->nullable();
            $table->decimal('deposit', 10, 2)->after('purchase_price')->nullable();
            $table->decimal('trade_in_value', 10, 2)->after('deposit')->nullable();
            
            $table->decimal('balloon', 10, 2)->nullable()->change();
            
            $table->renameColumn('sf_object_id', 'sf_lead_id');
            $table->renameColumn('account_name', 'primary_applicant_name');
            $table->renameColumn('case_created_date', 'application_created_date');
            $table->renameColumn('case_number', 'application_number');
            $table->renameColumn('case_owner_name', 'credit_officer_name');
            $table->renameColumn('requested_payment_frequency', 'payment_frequency');
            $table->renameColumn('settlor_name', 'settlement_officer_name');
            $table->renameColumn('asset_sub_type', 'purchase_sub_type');
            $table->renameColumn('asset_type', 'purchase_type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('subs', function (Blueprint $table) {
            $table->dropColumn(['closed_date', 'sf_opportunity_id', 'payment_terms','unsecured_loan_reason','total_bank_fees','purchase_condition','year_of_manufacture','make','model','variant','nvic','purchase_price','deposit','trade_in_value']);
            
            $table->integer('balloon')->nullable()->change();
            
            $table->renameColumn('sf_lead_id', 'sf_object_id');
            $table->renameColumn('primary_applicant_name', 'account_name');
            $table->renameColumn('application_created_date', 'case_created_date');
            $table->renameColumn('application_number', 'case_number');
            $table->renameColumn('credit_officer_name', 'case_owner_name');
            $table->renameColumn('payment_frequency', 'requested_payment_frequency');
            $table->renameColumn('settlement_officer_name', 'settlor_name');
            $table->renameColumn('purchase_sub_type', 'asset_sub_type');
            $table->renameColumn('purchase_type', 'asset_type');
            
        });
    }
}
