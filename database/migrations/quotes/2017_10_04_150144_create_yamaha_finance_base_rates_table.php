<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('yamaha_finance_base_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('asset_type');
            $table->string('amount');
            $table->string('criteria');
            $table->string('rate');
            $table->timestamps();
        });
    }
};
