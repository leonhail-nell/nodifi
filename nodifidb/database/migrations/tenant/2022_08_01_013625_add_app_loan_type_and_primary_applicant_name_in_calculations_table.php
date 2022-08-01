<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAppLoanTypeAndPrimaryApplicantNameInCalculationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('calculations', function (Blueprint $table) {
            $table->string('app_loan_type', 255)->after('primary_applicant_type')->nullable();
            $table->string('primary_applicant_name', 255)->after('app_loan_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('calculations', function (Blueprint $table) {
            $table->dropColumn(['app_loan_type', 'primary_applicant_name']);
        });
    }
}
