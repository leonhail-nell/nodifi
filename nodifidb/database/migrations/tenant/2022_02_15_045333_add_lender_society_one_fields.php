<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLenderSocietyOneFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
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
     *
     * @return void
     */
    public function down()
    {
        Schema::table('people', function (Blueprint $table) {
            $table->dropColumn(['lender_society_one_visa_status']);
        });
        Schema::table('incomes', function (Blueprint $table) {
            $table->dropColumn(['lender_society_one_occupation']);
        });
    }
}
