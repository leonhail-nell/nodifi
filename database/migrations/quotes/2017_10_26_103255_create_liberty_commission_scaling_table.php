<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('liberty_commission_scaling', function (Blueprint $table) {
            $table->increments('id');
            $table->string('term');
            $table->string('risk_grade');
            $table->string('commission_scaling');
            $table->timestamps();
        });
    }
};
