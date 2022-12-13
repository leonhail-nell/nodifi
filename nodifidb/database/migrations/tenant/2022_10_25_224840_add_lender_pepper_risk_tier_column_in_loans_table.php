<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLenderPepperRiskTierColumnInLoansTable extends Migration
{
    public function up()
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->string('lender_pepper_risk_tier')->after('actual_lender_quote_algorithm_slug')->nullable();
        });
    }
}
