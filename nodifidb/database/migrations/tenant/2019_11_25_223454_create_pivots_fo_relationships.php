<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePivotsFoRelationships extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asset_income', function (Blueprint $table) {
            $table->integer('asset_id')->unsigned();
            $table->integer('income_id')->unsigned();
        });

        Schema::create('asset_liability', function (Blueprint $table) {
            $table->integer('asset_id')->unsigned()->nullable();
            $table->integer('liability_id')->unsigned()->nullable();
        });

        Schema::create('asset_expense', function (Blueprint $table) {
            $table->integer('asset_id')->unsigned()->nullable();
            $table->integer('expense_id')->unsigned()->nullable();
        });

        Schema::create('expense_liability', function (Blueprint $table) {
            $table->integer('expense_id')->unsigned()->nullable();
            $table->integer('liability_id')->unsigned()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('asset_income');
        Schema::dropIfExists('asset_liability');
        Schema::dropIfExists('asset_expense');
        Schema::dropIfExists('expense_liability');
    }
}
