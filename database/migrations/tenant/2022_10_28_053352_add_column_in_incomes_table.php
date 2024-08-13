<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('incomes', function (Blueprint $table) {
            $table->string('lender_pepper_industry')->after('lender_society_one_occupation')->nullable();
            $table->string('lender_pepper_occupation')->after('lender_pepper_industry')->nullable();
        });
    }
};
