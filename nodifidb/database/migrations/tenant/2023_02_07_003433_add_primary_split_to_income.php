<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPrimarySplitToIncome extends Migration
{
    public function up()
    {
        Schema::table('incomes', function (Blueprint $table) {
            $table->integer('primary_income_split')->default(100)->after('lender_pepper_occupation');
        });
    }
}
