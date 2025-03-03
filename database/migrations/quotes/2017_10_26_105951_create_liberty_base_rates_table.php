<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('liberty_base_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('category');
            $table->string('row');
            $table->string('risk_grade');
            $table->string('rate');
            $table->timestamps();
        });
    }
};
