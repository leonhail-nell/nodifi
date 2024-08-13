<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->json('lender')->nullable()->default(null)->after('living_other_living_expenses');
        });

        Schema::table('incomes', function (Blueprint $table) {
            $table->json('lender')->nullable()->default(null)->after('work_allowance_net_monthly');
        });

        Schema::table('liabilities', function (Blueprint $table) {
            $table->json('lender')->nullable()->default(null)->after('to_be_paid_out');
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->json('lender')->nullable()->default(null)->after('submit_to_lender');
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->json('lender')->nullable()->default(null)->after('compliance_date');
        });
    }
};
