<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLenderPepperColumnsInExpensesTable extends Migration
{
    public function up()
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->double('lender_pepper_living_basic', 7)->nullable();
            $table->double('lender_pepper_living_clothing', 7)->nullable();
            $table->double('lender_pepper_living_household', 7)->nullable();
            $table->double('lender_pepper_living_travel', 7)->nullable();
            $table->double('lender_pepper_living_additional_vehicle', 7)->nullable();
            $table->double('lender_pepper_living_utilities', 7)->nullable();
            $table->double('lender_pepper_living_owner_occupied', 7)->nullable();
            $table->double('lender_pepper_living_investment', 7)->nullable();
            $table->double('lender_pepper_living_home_insurance', 7)->nullable();
            $table->double('lender_pepper_living_vehicle_insurance', 7)->nullable();
            $table->double('lender_pepper_living_life_insurance', 7)->nullable();
            $table->double('lender_pepper_living_medical', 7)->nullable();
            $table->string('lender_pepper_living_description')->nullable();
        });
    }
}
