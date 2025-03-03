<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('liberty_loan_size', function (Blueprint $table) {
            $table->increments('id');
            $table->string('applicable_row');
            $table->string('risk_grade');
            $table->string('loan_size');
            $table->timestamps();
        });
    }
};
