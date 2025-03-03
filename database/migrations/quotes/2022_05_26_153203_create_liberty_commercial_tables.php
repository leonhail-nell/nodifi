<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('liberty_commercial_base_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('tier');
            $table->string('max_ltv');
            $table->string('age');
            $table->decimal('rate', 5, 2);
        });

        Schema::create('liberty_commercial_max_naf_fees', function (Blueprint $table) {
            $table->increments('id');
            $table->string('tier');
            $table->string('loan_size');
            $table->string('age');
            $table->decimal('rate', 5, 2);
        });
    }
};
