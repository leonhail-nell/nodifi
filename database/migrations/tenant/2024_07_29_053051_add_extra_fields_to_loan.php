<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->double('payout_quote', 10)->nullable();
            $table->dateTime('payout_expiry')->nullable();
            $table->double('actual_payout_amount', 10)->nullable();
            $table->double('actual_other_bank_fees', 10)->nullable();
            $table->boolean('origination_fee_financed')->default(true);
            $table->boolean('risk_fee_financed')->default(true);
            $table->boolean('ppsr_fee_financed')->default(true);
            $table->boolean('other_bank_fees_financed')->default(true);
            $table->boolean('bank_fees_financed')->default(true);
        });
    }
};
