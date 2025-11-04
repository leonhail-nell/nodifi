<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table->boolean('lender_pepper_increase_loan_amount')->nullable()->default(null)->change();
            $table->boolean('lender_pepper_is_balloon_payment')->nullable()->default(null)->change();
            $table->boolean('lender_pepper_is_planning_to_retire')->nullable()->default(null)->change();
        });
    }
};
