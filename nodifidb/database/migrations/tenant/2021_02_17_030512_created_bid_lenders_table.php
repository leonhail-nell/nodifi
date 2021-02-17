<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatedBidLendersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bid_lenders', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->unsignedInteger('bid_id');
            $table->string('lender_type')->nullable();
            $table->string('lender_name')->nullable();
            $table->string('lender_logo_class')->nullable();
            $table->string('loan_term')->nullable();
            $table->decimal('balloon_amount', 10, 2)->nullable();
            $table->decimal('rate_range_from', 10, 2)->nullable();
            $table->decimal('rate_range_to', 10, 2)->nullable();
            $table->decimal('payment_range_from', 10, 2)->nullable();
            $table->decimal('payment_range_to', 10, 2)->nullable();
            $table->decimal('required_loan_amount', 10, 2)->nullable();
            $table->decimal('loan_fees_amount', 10, 2)->nullable();
            $table->decimal('total_loan_amount', 10, 2)->nullable();
            $table->decimal('total_cost_range_from', 10, 2)->nullable();
            $table->decimal('total_cost_range_to', 10, 2)->nullable();
            $table->decimal('brokerage_commission_from', 10, 2)->nullable();
            $table->decimal('brokerage_commission_to', 10, 2)->nullable();
            $table->decimal('origination_fee', 10, 2)->nullable();
            $table->decimal('establishment_fee', 10, 2)->nullable();
            $table->decimal('risk_fee', 10, 2)->nullable();
            $table->decimal('ppsr_fee', 10, 2)->nullable();
            $table->decimal('monthly_account_fee', 10, 2)->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
            $table->foreign('bid_id')->references('id')->on('bids')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bid_lenders', function (Blueprint $table) {
            $table->dropForeign(['application_id']);
        });

        Schema::dropIfExists('bid_lenders');
    }
}
