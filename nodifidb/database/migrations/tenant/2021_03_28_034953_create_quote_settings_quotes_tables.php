<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuoteSettingsQuotesTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quotes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->morphs('quoteable');
            $table->text('results')->nullable();
            $table->timestamps();
        });

        Schema::create('quote_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('user_id')->unsigned();
            $table->tinyInteger('active')->default(1);
            $table->string('loan_product')->nullable();
            $table->double('amount_required', 10)->nullable();
            $table->string('term_requested')->nullable();
            $table->double('balloon_requested', 10)->nullable();
            $table->string('asset_type')->nullable();
            $table->string('sub_asset_type')->nullable();
            $table->string('vendor_type')->nullable();
            $table->string('vehicle_condition')->nullable();
            $table->string('vehicle_year', 4)->nullable();
            $table->string('nvic')->nullable();
            $table->double('trade_low', 10)->nullable();
            $table->double('trade_value', 10)->nullable();
            $table->double('retail_value', 10)->nullable();
            $table->string('applicant_type')->nullable();
            $table->string('residential_status')->nullable();
            $table->string('employment_type')->nullable();
            $table->string('credit_history')->nullable();
            $table->string('requested_broker_fee')->nullable();
            $table->string('requested_writing_rate', 10)->nullable();
            $table->string('term_current_employment')->nullable();
            $table->string('previous_bankrupt', 20)->nullable();
            $table->double('vehicle_purchase_price', 10)->nullable();
            $table->double('deposit', 10)->nullable();
            $table->integer('cheapest_payment_id_ref')->nullable();
            $table->integer('biggest_earn_id')->nullable();
            $table->string('term_current_residential')->nullable();
            $table->double('payout_amount', 10)->nullable();
            $table->string('business_in_operation_term')->nullable();
            $table->string('abn_registered_term')->nullable();
            $table->string('gst_registered_term')->nullable();
            $table->string('term_previous_residential')->nullable();
            $table->string('term_previous_employment')->nullable();
            $table->string('gap_between_jobs')->nullable();
            $table->string('vehicle_make')->nullable();
            $table->string('vehicle_model')->nullable();
            $table->string('vehicle_variant')->nullable();
            $table->string('vehicle_series')->nullable();
            $table->string('vehicle_transmission')->nullable();
            $table->string('vehicle_fuel_type')->nullable();
            $table->string('vehicle_body_type')->nullable();
            $table->string('vehicle_glasses_description')->nullable();
            $table->string('vehicle_doors')->nullable();
            $table->string('vehicle_gross_mass')->nullable();
            $table->string('vehicle_rrp')->nullable();
            $table->string('selected_lender')->nullable();
            $table->string('quoted_alternative_lender')->nullable();
            $table->string('business_income_verification_method')->nullable();
            $table->string('status', 40)->nullable();
            $table->string('applicant1_firstname', 50)->nullable();
            $table->string('applicant1_lastname', 50)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('legal_entity_name', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('credit_score_range')->nullable();
            $table->string('payment_terms')->nullable();
            $table->string('preferred_call_time')->nullable();
            $table->string('email')->nullable();
            $table->string('mobile')->nullable();
            $table->string('postcode')->nullable();
            $table->string('customer_discount_rate', 10)->nullable();
            $table->timestamps();

            // foreign keys
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('quote_settings', function(Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::dropIfExists('quotes');
        Schema::dropIfExists('quote_settings');
    }
}
