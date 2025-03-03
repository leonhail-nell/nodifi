<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('firstmac_green_car', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nvic');
            $table->string('manufacturer_name');
            $table->string('model_name');
            $table->string('variant_name');
            $table->string('engine_capacity');
            $table->string('fuel_name');
            $table->string('transmission_name');
        });
    }
};
