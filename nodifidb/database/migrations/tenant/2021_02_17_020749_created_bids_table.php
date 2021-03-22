<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatedBidsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bids', function (Blueprint $table) {
            $table->increments('id');
            $table->string('guid')->nullable();
            $table->unsignedInteger('application_id');
            $table->text('recommendation_cost')->nullable();
            $table->text('recommendation_priorities')->nullable();
            $table->text('recommendation_needs_objectives')->nullable();
            $table->text('recommendation_circumstances')->nullable();
            $table->text('recommendation_other')->nullable();
            $table->text('alternative_summary')->nullable();
            $table->string('client_lender_preference')->nullable();
            $table->text('why_this_lender')->nullable();
            $table->unsignedInteger('client_budgeted_monthly_repayment')->nullable();
            $table->text('client_additional_payments')->nullable();
            $table->text('client_settlement')->nullable();
            $table->text('customer_priorities_ratings')->nullable();
            $table->text('other_priorities')->nullable();
            $table->string('referral_partner_name')->nullable();
            $table->decimal('referral_fee_estimate', 10, 2)->nullable();
            $table->unsignedTinyInteger('client_found_asset')->nullable();
            $table->string('asset_preference_type')->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bids', function (Blueprint $table) {
            $table->dropForeign(['application_id']);
        });

        Schema::dropIfExists('bids');
    }
}
