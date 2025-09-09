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
        Schema::table('people', function (Blueprint $table) {
            $table->string('lender_society_one_visa_status')->after('lender_plenti_residency')->nullable();
        });
        Schema::table('incomes', function (Blueprint $table) {
            $table->string('lender_society_one_occupation')->after('lender_now_finance_partner_employed')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table->dropColumn(['lender_society_one_visa_status']);
        });
        Schema::table('incomes', function (Blueprint $table) {
            $table->dropColumn(['lender_society_one_occupation']);
        });
    }
};
