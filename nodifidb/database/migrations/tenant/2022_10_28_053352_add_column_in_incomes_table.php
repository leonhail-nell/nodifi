<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnInIncomesTable extends Migration
{
    public function up()
    {
        Schema::table('incomes', function (Blueprint $table) {
            $table->string('lender_pepper_industry')->after('lender_society_one_occupation')->nullable();
            $table->string('lender_pepper_occupation')->after('lender_pepper_industry')->nullable();
        });
    }
}
