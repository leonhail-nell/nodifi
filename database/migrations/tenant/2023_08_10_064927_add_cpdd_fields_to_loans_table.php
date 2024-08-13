<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->after('quoted_account_fee', function (Blueprint $table) {
                $table->decimal('quoted_ppsr_fee', 10, 2)->nullable()->default(null);
                $table->decimal('quoted_risk_fee', 10, 2)->nullable()->default(null);
            });

            $table->after('actual_total_amount_financed', function (Blueprint $table) {
                $table->decimal('actual_ppsr_fee', 10, 2)->nullable()->default(null);
                $table->decimal('actual_risk_fee', 10, 2)->nullable()->default(null);
            });
        });
    }
};
