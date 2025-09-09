<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sf1_cases', function (Blueprint $table) {
            $table->string('new_used')->after('loan_term')->nullable();
            $table->integer('vehicle_purchase_price')->after('new_used')->nullable();
            $table->integer('cash_deposit')->after('vehicle_purchase_price')->nullable();
            $table->integer('trade_in_amount')->after('cash_deposit')->nullable();
            $table->integer('payout_amount')->after('trade_in_amount')->nullable();
            $table->double('quoted_bank_fees')->after('payout_amount')->nullable();
            $table->integer('balloon')->after('quoted_bank_fees')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sf1_cases', function (Blueprint $table) {
            $table->dropColumn([
                'new_used', 'vehicle_purchase_price', 'cash_deposit', 'trade_in_amount',
                'payout_amount', 'quoted_bank_fees', 'balloon',
            ]);
        });
    }
};
