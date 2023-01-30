<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsForBidLendersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bid_lenders', function (Blueprint $table) {
            $table->string('payment_terms')->after('monthly_account_fee')->nullable();
            $table->decimal('base_rate', 4, 2)->after('payment_terms')->nullable();
            $table->decimal('customer_rate', 4, 2)->after('base_rate')->nullable();
            $table->decimal('brokerage_commission', 10, 2)->after('customer_rate')->nullable();
            $table->decimal('total_commission', 10, 2)->after('brokerage_commission')->nullable();
            $table->decimal('monthly_payment', 10, 2)->after('total_commission')->nullable();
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
            $table->dropColumn(['payment_terms', 'base_rate', 'customer_rate', 'brokerage_commission', 'total_commission', 'monthly_payment']);
        });
    }
}
