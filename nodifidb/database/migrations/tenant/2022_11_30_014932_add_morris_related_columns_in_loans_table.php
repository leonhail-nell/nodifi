<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMorrisRelatedColumnsInLoansTable extends Migration
{
    public function up()
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->string('lender_morris_business_description')->nullable()->after('actual_lender_quote_algorithm_slug');
            $table->string('lender_morris_source_of_business')->nullable()->after('lender_morris_business_description');
            $table->string('lender_morris_loan_purpose')->nullable()->after('lender_morris_source_of_business');
            $table->string('lender_morris_credit_history')->nullable()->after('lender_morris_loan_purpose');
        });
    }
}
